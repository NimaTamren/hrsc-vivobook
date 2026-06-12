<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Employee;
use App\Models\TransportRate;
use App\Models\Contractor;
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
        $activePeriod = \App\Models\RatePeriod::where('is_active', true)->first();

        if (!$activePeriod) {
            return redirect()->route('dashboard')->with('error', 'Belum ada Periode Tarif yang aktif. Hubungi HR Manager.');
        }

        // --- REVISI 1: Filter Dropdown Vendor ---
        // Hanya tampilkan vendor yang memiliki pegawai dengan status Aktif/Active/Pending
        $contractors = Contractor::whereHas('employees', function ($query) {
            $query->whereIn('status', ['Aktif', 'Active', 'Pending']);
        })->orderBy('name')->get();

        return view('claims.create', compact('contractors'));
    }

    // --- FITUR BARU: AJAX AMBIL PEGAWAI & HITUNG HARGA OTOMATIS ---
    public function getEmployeesByContractor(Request $request)
    {
        $request->validate(['contractor_id' => 'required']);

        // --- REVISI 2: Filter AJAX Pemanggilan Karyawan ---
        // Mencari berdasarkan $request->contractor_id (yang isinya kode string spt W-0043 dari frontend)
        $employees = Employee::where('contractor_id', $request->contractor_id)
            ->whereIn('status', ['Aktif', 'Active', 'Pending'])
            ->select('id', 'name', 'nik', 'no_id', 'position', 'department', 'office_location', 'province', 'regency', 'district', 'join_date')
            ->orderBy('name')
            ->get();

        $activePeriod = \App\Models\RatePeriod::where('is_active', true)->first();
        $rates = TransportRate::where('period_id', $activePeriod->id ?? 0)->get();

        $result = [];
        foreach ($employees as $emp) {

            // Logika pencocokan harga Super Canggih (Anti Huruf Besar/Kecil & Scan 3 Level Lokasi)
            $rate = $rates->first(function ($item) use ($emp) {
                // 1. Departemen harus sama persis (abaikan huruf besar/kecil & spasi berlebih)
                $matchDept = strtolower(trim($item->department)) === strtolower(trim($emp->department));

                // 2. Lokasi bisa cocok dengan Provinsi ATAU Kabupaten ATAU Kecamatan
                $rateOrigin = strtolower(trim($item->origin));
                $matchLoc = ($rateOrigin === strtolower(trim($emp->province))) ||
                    ($rateOrigin === strtolower(trim($emp->regency))) ||
                    ($rateOrigin === strtolower(trim($emp->district)));

                return $matchDept && $matchLoc;
            });

            $amount_in = $rate ? $rate->amount_in : 0;
            $amount_out = $rate ? $rate->amount_out : 0;

            // Cek Kelayakan (Eligibility)
            $eligibility = $this->claimService->checkEligibility($emp);
            $alreadyClaimedIn = Claim::where('employee_id', $emp->id)->where('type', 'CLAIM_IN')->exists();
            $isPlantation = stripos($emp->department, 'Plantation') !== false;

            if ($eligibility['eligible'] && $alreadyClaimedIn) {
                $eligibility['eligible'] = false;
                $eligibility['message'] = 'Sudah pernah CLAIM IN.';
            }

            // Tentukan lokasi apa yang berhasil terdeteksi untuk ditampilkan (Prioritas: Provinsi)
            $displayLocation = $emp->province ?? ($emp->regency ?? ($emp->district ?? '-'));

            $result[] = [
                'id' => $emp->id,
                'no_id' => $emp->no_id ?? '-',
                'nik' => $emp->nik,
                'name' => $emp->name,
                'position' => $emp->position ?? '-',
                'department' => $emp->department,
                'office_location' => $emp->office_location ?? '-',
                'province' => $displayLocation, // Tampilkan lokasi KTP yang valid
                'amount_in' => $amount_in,
                'amount_out' => $amount_out,
                'eligible' => $eligibility['eligible'],
                'eligibility_message' => $eligibility['message'] ?? 'Memenuhi Syarat',
                'is_plantation' => $isPlantation
            ];
        }

        return response()->json($result);
    }

    // --- SIMPAN BATCH (MASSAL) ---
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:CLAIM_IN,CLAIM_OUT',
            'date_claim' => 'required|date',
            'participants' => 'required|string',
        ]);

        $participants = json_decode($request->participants, true);
        if (empty($participants)) {
            return redirect()->back()->withErrors(['msg' => 'Tidak ada pegawai yang dipilih untuk diklaim.']);
        }

        $successCount = 0;

        foreach ($participants as $p) {
            $emp = Employee::find($p['id']);
            if (!$emp) continue;

            // Double proteksi backend
            if ($request->type === 'CLAIM_IN') {
                $exists = Claim::where('employee_id', $emp->id)->where('type', 'CLAIM_IN')->exists();
                if ($exists) continue; // Skip jika sudah pernah
            }
            if ($request->type === 'CLAIM_OUT') {
                if (stripos($emp->department, 'Plantation') !== false) continue; // Skip jika Plantation
            }

            Claim::create([
                'employee_id' => $emp->id,
                'type' => $request->type,
                'date_claim' => $request->date_claim,
                'amount' => $p['amount'],
                'notes' => $request->notes ?? '-',
                'department_snapshot' => $emp->department,
                'origin' => $emp->province ?? '-', // Otomatis dari KTP
                'destination' => 'Site',
                'status' => 'Pending',
            ]);
            $successCount++;
        }

        return redirect()->route('claims.index')->with('success', "$successCount Data Klaim berhasil diajukan!");
    }

    public function record(Request $request)
    {
        $query = Claim::with(['employee.contractor']);
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date_claim', [$request->start_date, $request->end_date]);
        }
        $claims = $query->orderBy('date_claim', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->appends($request->all());
        return view('claims.record', compact('claims'));
    }

    public function printSelected(Request $request)
    {
        $request->validate([
            'claim_ids' => 'required|array',
            'claim_ids.*' => 'exists:claims,id',
        ]);
        $claims = Claim::with(['employee.contractor'])
            ->whereIn('id', $request->claim_ids)
            ->orderBy('date_claim', 'asc')
            ->get();
        return view('claims.print_selected', compact('claims'));
    }
}
