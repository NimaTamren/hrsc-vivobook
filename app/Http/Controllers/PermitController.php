<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Permit;
use App\Models\Regency;
use App\Models\Contractor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PermitController extends Controller
{
    public function create()
    {
        $regencies = Regency::where('province_id', '18')->get();
        $contractors = Contractor::orderBy('name')->get();

        $permitHistory = Permit::whereNotNull('letter_reference')
            ->where('letter_reference', '!=', '')
            ->select('letter_reference', 'contractor_name', 'destination', 'created_at', DB::raw('count(*) as total_people'))
            ->groupBy('letter_reference', 'contractor_name', 'destination', 'created_at')
            ->latest() // Urutkan dari yang terbaru
            ->paginate(10); // Batasi 10 per halaman (otomatis bikin link page)

        // Kita kirim variable baru bernama $permitHistory
        return view('permits.create', compact('regencies', 'permitHistory', 'contractors'));
    }

    // --- HALAMAN RIWAYAT LENGKAP (PAGING) ---
    public function history(Request $request)
    {
        $query = Permit::query();

        // Filter Pencarian (Opsional, jika nanti butuh cari nomor surat)
        if ($request->filled('search')) {
            $query->where('letter_reference', 'like', '%' . $request->search . '%')
                ->orWhere('contractor_name', 'like', '%' . $request->search . '%');
        }

        // Ambil data dikelompokkan per Surat
        $histories = $query->select(
            'letter_reference',
            'contractor_name',
            'destination',
            'created_at',
            'type',
            DB::raw('count(*) as total_people'),
            DB::raw('GROUP_CONCAT(guest_name SEPARATOR ", ") as guest_names') // Opsional: Intip nama tamu
        )
            ->whereNotNull('letter_reference')
            ->groupBy('letter_reference', 'contractor_name', 'destination', 'created_at', 'type')
            ->latest()
            ->paginate(10); // Paging 10 per halaman

        return view('permits.history', compact('histories'));
    }

    // --- LOGIKA SIMPAN & GENERATE NOMOR ---
    public function store(Request $request)
    {
        $request->validate([
            'contractor_name' => 'required|string',
            'department' => 'nullable|string',
            'office_location' => 'nullable|string',
            'type' => 'required|in:Keluar Kembali,Keluar Selamanya',
            'participants' => 'required|string',
        ]);

        $participants = json_decode($request->participants, true);

        if (empty($participants)) {
            return back()->with('error', 'Daftar tenaga kerja kosong!');
        }

        // 1. SIAPKAN KOMPONEN NOMOR SURAT
        $initial = $this->getInitials($request->contractor_name); // Ambil inisial Vendor
        $romawi = $this->getRomawi(now()->month); // Bulan Romawi
        $year = now()->year; // Tahun
        $staticStr = "PERMIT";

        // Format yang dicari untuk urutan: %/INITIAL/PERMIT/ROMAWI/TAHUN
        // Kita cari nomor terakhir di TAHUN ini untuk mereset counter setiap ganti tahun
        $lastPermit = Permit::whereYear('created_at', $year)
            ->where('letter_reference', 'LIKE', "%/$initial/$staticStr/$romawi/$year")
            ->orderBy('id', 'desc')
            ->first();

        // 2. HITUNG NOMOR URUT (0001)
        if ($lastPermit) {
            // Pecah string: 0001/PTP/PERMIT/II/2026
            // Ambil bagian pertama (0001)
            $parts = explode('/', $lastPermit->letter_reference);
            $lastNumber = intval($parts[0]);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        // Format: 0001/ABC/PERMIT/II/2026
        $letterReference = sprintf("%04d/%s/%s/%s/%s", $newNumber, $initial, $staticStr, $romawi, $year);

        // 3. SIMPAN DATA
        foreach ($participants as $person) {
            $employeeId = isset($person['employee_id']) && $person['employee_id'] ? $person['employee_id'] : null;
            $guestName = isset($person['guest_name']) ? $person['guest_name'] : null;
            $category = $person['permission_category'] ?? 'Izin';
            $notes = $person['notes'] ?? '-';
            $personDestination = $person['destination'] ?? $request->destination ?? '-';

            Permit::create([
                'letter_reference' => $letterReference,
                'employee_id' => $employeeId,
                'guest_name' => $guestName,
                'contractor_name' => $request->contractor_name,
                'department' => $request->department,
                'office_location' => $request->office_location,
                'destination' => $personDestination,
                'permission_category' => $category,
                'notes' => $notes,
                'type' => $request->type,
                'date_out' => now(),
                'status' => ($request->type == 'Keluar Selamanya') ? 'Closed' : 'Open',
            ]);

            // Auto Non-Aktif jika Keluar Selamanya
            if ($request->type == 'Keluar Selamanya' && $employeeId) {
                $employee = Employee::find($employeeId);
                if ($employee) {
                    $employee->update(['status' => 'Non-Aktif']);
                }
            }
        }

        return redirect()->route('permits.print', ['ref' => $letterReference]);
    }

    // --- HELPER FUNCTIONS ---

    // Mengubah "PT. Maju Mundur Jaya" menjadi "MMJ" (Mengabaikan PT/CV)
    private function getInitials($string)
    {
        // Hapus PT. CV. dll agar inisial lebih relevan
        $cleanName = preg_replace('/\b(PT|CV|UD|TB)\b\.?/i', '', $string);
        $words = explode(' ', trim($cleanName));
        $initials = '';

        foreach ($words as $w) {
            if (!empty($w)) {
                $initials .= strtoupper($w[0]);
            }
        }

        // Batasi max 4 huruf biar tidak kepanjangan, minimal 2
        return substr($initials, 0, 4) ?: 'GEN';
    }

    private function getRomawi($month)
    {
        $map = [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
            8 => 'VIII',
            9 => 'IX',
            10 => 'X',
            11 => 'XI',
            12 => 'XII'
        ];
        return $map[$month];
    }

    // --- API & PRINT --- (Tidak Berubah)
    public function searchEmployee(Request $request)
    {
        $keyword = $request->query('query');
        $contractorId = $request->query('contractor_id');

        if (!$contractorId && (!$keyword || strlen($keyword) < 1)) {
            return response()->json([]);
        }

        $query = Employee::select('id', 'name', 'nik', 'no_id')
            ->where('status', 'Aktif');

        if ($contractorId) {
            $query->where('contractor_id', $contractorId);
        }

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'LIKE', "%{$keyword}%")
                    ->orWhere('nik', 'LIKE', "%{$keyword}%")
                    ->orWhere('no_id', 'LIKE', "%{$keyword}%");
            });
        }

        $employees = $query->orderBy('name')->limit(10)->get();
        return response()->json($employees);
    }

    public function getEmployeesByContractor(Request $request)
    {
        $request->validate(['contractor_id' => 'required']);
        $employees = Employee::where('contractor_id', $request->contractor_id)
            ->where('status', 'Aktif')
            ->select('id', 'name', 'nik', 'no_id', 'position')
            ->orderBy('name')
            ->get();
        return response()->json($employees);
    }

    public function checkEmployee(Request $request)
    {
        $request->validate(['nik' => 'required']);
        $keyword = $request->nik;
        $contractorId = $request->contractor_id;

        $query = Employee::with('contractor')
            ->where(function ($q) use ($keyword) {
                $q->where('nik', $keyword)->orWhere('no_id', $keyword);
            });

        $employee = $query->first();

        if ($employee) {
            if ($contractorId && $employee->contractor_id != $contractorId) {
                return response()->json(['status' => 'error', 'message' => 'Salah Vendor!'], 400);
            }

            // --- TAMBAHAN LOGIKA DINAMIS KABUPATEN ---
            $regencies = [];
            if ($employee->province && $employee->province !== '-') {
                // Cari ID Provinsi berdasarkan nama provinsinya
                $province = \App\Models\Province::where('name', $employee->province)->first();
                if ($province) {
                    $regencies = \App\Models\Regency::where('province_id', $province->id)
                        ->select('name')->get();
                }
            }

            // Jika provinsi tidak ditemukan / kosong, kembalikan ke default (Lampung = 18)
            if (empty($regencies) || count($regencies) == 0) {
                $regencies = \App\Models\Regency::where('province_id', '18')
                    ->select('name')->get();
            }
            // -----------------------------------------

            return response()->json([
                'status' => 'success',
                'data' => [
                    'id' => $employee->id,
                    'no_id' => $employee->no_id,
                    'nik' => $employee->nik,
                    'name' => $employee->name,
                    'contractor' => $employee->contractor ? $employee->contractor->name : '-',
                    'department' => $employee->department,
                    'office_location' => $employee->office_location,
                    'photo_url' => $employee->photo_path ? asset('storage/' . $employee->photo_path) : null,
                ],
                'regencies' => $regencies // Kirim data kabupaten ke frontend
            ]);
        }
        return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan!'], 404);
    }

    public function print(Request $request)
    {
        // Ambil data dari ?ref=...
        $reference = $request->query('ref');

        if (!$reference) {
            return abort(404, 'Parameter referensi tidak ditemukan');
        }

        $permits = Permit::with('employee')
            ->where('letter_reference', $reference)
            ->get();

        if ($permits->isEmpty()) {
            return abort(404, 'Surat Jalan tidak ditemukan: ' . $reference);
        }

        $header = $permits->first();

        return view('permits.print', compact('permits', 'header'));
    }
}
