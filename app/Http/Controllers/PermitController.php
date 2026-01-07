<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Permit;
use App\Models\Regency;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PermitController extends Controller
{
    public function create()
    {
        $regencies = Regency::where('province_id', '18')->get();

        $todayPermits = Permit::whereDate('created_at', now())
            ->whereNotNull('letter_reference') // <--- TAMBAHAN PENTING: Abaikan data null
            ->where('letter_reference', '!=', '') // Pastikan tidak string kosong
            ->select('letter_reference', 'contractor_name', 'destination', 'created_at', DB::raw('count(*) as total_people'))
            ->groupBy('letter_reference', 'contractor_name', 'destination', 'created_at')
            ->latest()
            ->get();

        return view('permits.create', compact('regencies', 'todayPermits'));
    }

    public function checkEmployee(Request $request)
    {
        // AJAX: Scan QR / Input Manual ID
        $request->validate(['nik' => 'required']);
        $keyword = $request->nik;

        // REVISI BUG FIX: Cari berdasarkan NIK -ATAU- NO_ID
        $employee = Employee::with('contractor')
            ->where('nik', $keyword)
            ->orWhere('no_id', $keyword) // <--- Tambahan logika pencarian ID
            ->first();

        if ($employee) {
            return response()->json([
                'status' => 'success',
                'data' => [
                    'id' => $employee->id,
                    'no_id' => $employee->no_id, // Kirim No ID juga untuk display
                    'nik' => $employee->nik,
                    'name' => $employee->name,
                    'contractor' => $employee->contractor ? $employee->contractor->name : '-',
                    'department' => $employee->department,
                    'office_location' => $employee->office_location,
                    'photo_url' => $employee->photo_path ? asset('storage/' . $employee->photo_path) : null,
                ]
            ]);
        }

        return response()->json(['status' => 'error', 'message' => 'Data Pegawai tidak ditemukan!'], 404);
    }

    public function store(Request $request)
    {
        $request->validate([
            'contractor_name' => 'required|string',
            'department' => 'nullable|string',
            'office_location' => 'nullable|string',
            'destination' => 'required|string',
            'type' => 'required|in:Keluar Kembali,Keluar Selamanya',
            // permission_category & notes sekarang opsional di header, karena ada di peserta
            'participants' => 'required|string',
        ]);

        $participants = json_decode($request->participants, true);

        if (empty($participants)) {
            return back()->with('error', 'Daftar tenaga kerja kosong!');
        }

        $letterReference = 'PMT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

        foreach ($participants as $person) {
            $employeeId = isset($person['employee_id']) && $person['employee_id'] ? $person['employee_id'] : null;
            $guestName = isset($person['guest_name']) ? $person['guest_name'] : null;

            // AMBIL ALASAN DARI DATA PESERTA (INDIVIDU)
            // Jika tidak ada di peserta (data lama), fallback ke default 'Izin'
            $category = $person['permission_category'] ?? 'Izin';
            $notes = $person['notes'] ?? '-';

            Permit::create([
                'letter_reference' => $letterReference,
                'employee_id' => $employeeId,
                'guest_name' => $guestName,

                'contractor_name' => $request->contractor_name,
                'department' => $request->department,
                'office_location' => $request->office_location,
                'destination' => $request->destination,
                'type' => $request->type,
                'date_out' => now(),
                'status' => ($request->type == 'Keluar Selamanya') ? 'Closed' : 'Open',

                // Simpan Data Individu
                'permission_category' => $category,
                'notes' => $notes,
            ]);

            if ($request->type == 'Keluar Selamanya' && $employeeId) {
                $employee = Employee::find($employeeId);
                if ($employee) {
                    $employee->update(['status' => 'Non-Aktif']);
                }
            }
        }

        return redirect()->route('permits.print', $letterReference);
    }

    public function print($reference)
    {
        $permits = Permit::with('employee')
            ->where('letter_reference', $reference)
            ->get();

        if ($permits->isEmpty()) {
            return abort(404, 'Surat Jalan tidak ditemukan');
        }

        // Ambil data header dari record pertama (karena sama semua)
        $header = $permits->first();

        return view('permits.print', compact('permits', 'header'));
    }
}
