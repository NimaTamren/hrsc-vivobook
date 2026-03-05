<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Employee;
use App\Models\TransportRate;
use App\Services\ClaimService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    protected $claimService;

    public function __construct(ClaimService $claimService)
    {
        $this->claimService = $claimService;
    }

    public function index()
    {
        // 1. Ambil Periode Aktif Dulu
        $activePeriod = \App\Models\RatePeriod::where('is_active', true)->first();

        if (!$activePeriod) {
            // Error handling jika belum ada periode tarif sama sekali
            return redirect()->route('dashboard')->with('error', 'Belum ada Periode Tarif yang aktif. Hubungi HR Manager.');
        }

        // 2. Ambil Rates BERDASARKAN active period_id
        $rates = TransportRate::where('period_id', $activePeriod->id)->get();

        $areas = TransportRate::where('period_id', $activePeriod->id)
            ->select('origin')
            ->distinct()
            ->pluck('origin');

        // Logic $todaysClaims sudah DIHAPUS karena pindah ke halaman Record.

        return view('claims.create', compact('areas', 'rates'));
    }
    public function searchEmployeeSuggestions(Request $request)
    {
        $keyword = $request->query('query');

        if (!$keyword) {
            return response()->json([]);
        }

        // Cari ID atau Nama yang mirip (Limit 10 biar ringan)
        $employees = Employee::select('id', 'no_id', 'nik', 'name')
            ->where('no_id', 'like', "%{$keyword}%")
            ->orWhere('name', 'like', "%{$keyword}%")
            ->limit(10)
            ->get();

        return response()->json($employees);
    }

    public function checkEmployee(Request $request)
    {
        // ... (LOGIKA INI TETAP SAMA SEPERTI YANG SUDAH PERFECT SEBELUMNYA) ...
        try {
            $request->validate(['no_id' => 'required']);
            $keyword = $request->no_id;

            $employee = Employee::with(['contractor'])
                ->where('no_id', $keyword)
                ->orWhere('nik', 'like', "%{$keyword}%")
                ->orWhere('name', 'like', "%{$keyword}%")
                ->first();

            if (!$employee) {
                return response()->json([
                    'status' => 'not_found',
                    'message' => 'Data tidak ditemukan. Pastikan No. ID / NIK benar.'
                ], 404);
            }

            $eligibility = $this->claimService->checkEligibility($employee);

            $alreadyClaimedIn = Claim::where('employee_id', $employee->id)
                ->where('type', 'CLAIM_IN')
                ->exists();

            $canClaimOut = true;
            if (stripos($employee->department, 'Plantation') !== false) {
                $canClaimOut = false;
            }

            if ($eligibility['eligible'] === true) {
                if ($alreadyClaimedIn) {
                    $eligibility['eligible'] = false;
                    $eligibility['message'] = 'GAGAL: Pegawai ini SUDAH PERNAH mengambil jatah Klaim Kedatangan (CLAIM IN).';
                }
            }

            return response()->json([
                'status' => 'found',
                'employee' => [
                    'id' => $employee->id,
                    'no_id' => $employee->no_id,
                    'nik' => $employee->nik,
                    'name' => $employee->name,
                    'gender' => $employee->gender ?? '-',
                    'date_of_birth' => $employee->birth_date ?? $employee->birth_date, // Safety check kolom
                    'join_date' => $employee->join_date,
                    'address' => $employee->address ?? '-',
                    'district' => $employee->district ?? '-',
                    'regency' => $employee->regency ?? '-',
                    'province' => $employee->province ?? '-',
                    'department' => $employee->department,
                    'office_location' => $employee->office_location ?? 'Site',
                    'contractor' => $employee->contractor->name ?? '-',
                    'status_employee' => $employee->status ?? 'Aktif',
                ],
                'eligibility' => $eligibility,
                'rules' => [
                    'can_claim_out' => $canClaimOut
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Server Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        // ... (LOGIKA INI JUGA TETAP SAMA - DOUBLE PROTECTION) ...
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type' => 'required|in:CLAIM_IN,CLAIM_OUT',
            'origin' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'date_claim' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        if ($validated['type'] === 'CLAIM_IN') {
            $exists = Claim::where('employee_id', $validated['employee_id'])
                ->where('type', 'CLAIM_IN')
                ->exists();

            if ($exists) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['msg' => 'GAGAL SIMPAN: Pegawai ini sudah pernah mengambil jatah CLAIM IN sebelumnya!']);
            }
        }

        $employee = Employee::find($validated['employee_id']);
        if ($validated['type'] === 'CLAIM_OUT') {
            if (stripos($employee->department, 'Plantation') !== false) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['msg' => 'GAGAL SIMPAN: Departemen Plantation tidak diperbolehkan mengambil CLAIM OUT.']);
            }
        }

        Claim::create([
            'employee_id' => $validated['employee_id'],
            'type' => $validated['type'],
            'date_claim' => $validated['date_claim'],
            'amount' => $validated['amount'],
            'notes' => $validated['notes'],
            'department_snapshot' => $employee->department,
            'origin' => $validated['origin'],
            'destination' => 'Site',
            'status' => 'Pending',
        ]);

        return redirect()->route('claims.index')->with('success', 'Klaim berhasil diajukan!');
    }

    // --- FITUR BARU: HALAMAN REKAP DATA (RECORD) ---
    public function record(Request $request)
    {
        // Ambil semua data klaim beserta relasi pegawainya
        $query = Claim::with(['employee.contractor']);

        // Fitur Filter by Date (Opsional, sangat berguna)
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date_claim', [$request->start_date, $request->end_date]);
        }

        // Urutkan dari data terbaru
        $claims = $query->orderBy('date_claim', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20) // Pagination 20 baris per halaman
            ->appends($request->all());

        return view('claims.record', compact('claims'));
    } // <--- INI DIA YANG HILANG! PENUTUP FUNGSI RECORD

    // --- FITUR BARU: CETAK BATCH DATA TERPILIH DARI RECORD ---
    public function printSelected(Request $request)
    {
        $request->validate([
            'claim_ids' => 'required|array',
            'claim_ids.*' => 'exists:claims,id',
        ]);

        // Ambil data klaim berdasarkan ID yang dicentang
        $claims = Claim::with(['employee.contractor'])
            ->whereIn('id', $request->claim_ids)
            ->orderBy('date_claim', 'asc') // Urutkan berdasarkan tanggal klaim
            ->get();

        // Lempar ke halaman khusus print
        return view('claims.print_selected', compact('claims'));
    }
}
