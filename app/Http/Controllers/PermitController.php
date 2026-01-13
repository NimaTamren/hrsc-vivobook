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

        $todayPermits = Permit::whereDate('created_at', now())
            ->whereNotNull('letter_reference')
            ->where('letter_reference', '!=', '')
            ->select('letter_reference', 'contractor_name', 'destination', 'created_at', DB::raw('count(*) as total_people'))
            ->groupBy('letter_reference', 'contractor_name', 'destination', 'created_at')
            ->latest()
            ->get();

        return view('permits.create', compact('regencies', 'todayPermits', 'contractors'));
    }

    public function searchEmployee(Request $request)
    {
        $keyword = $request->query('query');

        if (!$keyword || strlen($keyword) < 2) {
            return response()->json([]);
        }

        $employees = Employee::select('id', 'name', 'nik', 'no_id')
            ->where('name', 'LIKE', "%{$keyword}%")
            ->orWhere('nik', 'LIKE', "%{$keyword}%")
            ->orWhere('no_id', 'LIKE', "%{$keyword}%")
            ->limit(10)
            ->get();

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

        $employee = Employee::with('contractor')
            ->where('nik', $keyword)
            ->orWhere('no_id', $keyword)
            ->first();

        if ($employee) {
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
            // 'destination' dihapus dari sini karena sekarang per orang
            'type' => 'required|in:Keluar Kembali,Keluar Selamanya',
            'participants' => 'required|string',
        ]);

        $participants = json_decode($request->participants, true);

        if (empty($participants)) {
            return back()->with('error', 'Daftar tenaga kerja kosong!');
        }

        $prefix = 'PMT-' . now()->format('Ym') . '-';

        $lastPermit = Permit::where('letter_reference', 'LIKE', $prefix . '%')
            ->orderBy('id', 'desc')
            ->first();

        if ($lastPermit) {
            $lastNumber = intval(substr($lastPermit->letter_reference, -4));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        $letterReference = $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

        foreach ($participants as $person) {
            $employeeId = isset($person['employee_id']) && $person['employee_id'] ? $person['employee_id'] : null;
            $guestName = isset($person['guest_name']) ? $person['guest_name'] : null;

            $category = $person['permission_category'] ?? 'Izin';
            $notes = $person['notes'] ?? '-';

            // REVISI: Ambil destination dari data personal, bukan global request
            $personDestination = $person['destination'] ?? $request->destination ?? '-';

            Permit::create([
                'letter_reference' => $letterReference,
                'employee_id' => $employeeId,
                'guest_name' => $guestName,

                'contractor_name' => $request->contractor_name,
                'department' => $request->department,
                'office_location' => $request->office_location,

                // DATA PER ORANG
                'destination' => $personDestination,
                'permission_category' => $category,
                'notes' => $notes,

                'type' => $request->type,
                'date_out' => now(),
                'status' => ($request->type == 'Keluar Selamanya') ? 'Closed' : 'Open',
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

        $header = $permits->first();

        return view('permits.print', compact('permits', 'header'));
    }
}
