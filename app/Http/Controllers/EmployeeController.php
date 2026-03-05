<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Employee;
use App\Models\Contractor;
use App\Models\Province;
use App\Models\Regency;
use App\Models\District;
use App\Models\EmployeeHistory;
use App\Http\Requests\StoreEmployeeRequest;
use App\Services\InternalApiService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use FPDF;

class EmployeeController extends Controller
{
    // --- KONFIGURASI UKURAN KARTU & KERTAS ---
    private $cardW = 85.6;
    private $cardH = 54;
    private $gapX = 10;
    private $gapY = 2;
    private $startX = 10;
    private $startY = 5;

    public function index(Request $request)
    {
        $query = Employee::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                    ->orWhere('nik', 'LIKE', '%' . $search . '%');
            });
        }

        if ($request->filled('filter_department')) {
            $query->where('department', $request->filter_department);
        }

        if ($request->filled('filter_contractor')) {
            $query->where('contractor_id', $request->filter_contractor);
        }

        if ($request->filled('filter_join_date')) {
            $query->whereDate('join_date', $request->filter_join_date);
        }

        $employees = $query->latest()->paginate(10)->appends($request->all());

        $departments = Employee::whereNotNull('department')
            ->where('department', '!=', '')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        $contractors = Contractor::orderBy('name')->get();

        return view('employees.index', compact('employees', 'departments', 'contractors'));
    }

    public function create()
    {
        $api = new \App\Services\InternalApiService();

        $vendorsApi = $api->getVendors();

        if (!empty($vendorsApi)) {
            foreach ($vendorsApi as $v) {
                \App\Models\Contractor::updateOrCreate(
                    ['code' => $v['kode_vendor']],
                    [
                        'name'    => $v['nama_vendor'],
                        'address' => $v['alamat'],
                        'owner'   => '-'
                    ]
                );
            }
        }

        $contractors = \App\Models\Contractor::orderBy('name')->get();
        $picsApi = $api->getSupervisors();
        $pics = collect($picsApi)->sortBy('nama')->values()->all();

        $positions = [
            'Ketua Rombongan',
            'Kontraktor',
            'Mandor',
            'Motoris Klotok',
            'Operator',
            'Pelaksana',
            'Tenaga Borongan',
            'Tenaga Harian',
            'Tenaga Kantin',
            'Tenaga Masak',
            'Tenaga Timbun'
        ];

        $groupLeaders = \App\Models\Employee::whereNotNull('group_leader')->distinct()->pluck('group_leader');
        $provinces = \App\Models\Province::all();

        $departments = \App\Models\TransportRate::whereNotNull('department')->distinct()->pluck('department');
        $officeLocations = [
            'Estate 1',
            'Estate 2',
            'Estate 3'
        ];

        return view('employees.create', compact(
            'contractors',
            'positions',
            'pics',
            'groupLeaders',
            'provinces',
            'departments',
            'officeLocations'
        ));
    }

    public function store(StoreEmployeeRequest $request)
    {
        $request->validate([
            'province_id' => 'required',
            'regency_id'  => 'required',
            'district_id' => 'required',
        ]);

        $data = $request->all();

        $namaProvinsi  = Province::find($request->province_id)->name ?? null;
        $namaKabupaten = Regency::find($request->regency_id)->name ?? null;
        $namaKecamatan = District::find($request->district_id)->name ?? null;

        $data['province'] = $namaProvinsi;
        $data['regency']  = $namaKabupaten;
        $data['district'] = $namaKecamatan;

        unset($data['province_id']);
        unset($data['regency_id']);
        unset($data['district_id']);

        $data['registration_date'] = now();
        $data['status'] = 'Aktif';

        if ($request->birth_date) {
            $data['age'] = Carbon::parse($request->birth_date)->age;
        }

        if ($request->join_date && empty($request->max_exit_date)) {
            $data['max_exit_date'] = Carbon::parse($request->join_date)->addMonths(6);
        }

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('photos', 'public');
            $data['photo_path'] = $path;
        }
        unset($data['photo']);

        $employee = Employee::create($data);

        // --- TAMBAH HISTORY SAAT PERTAMA KALI DAFTAR ---
        EmployeeHistory::create([
            'employee_id' => $employee->id,
            'changed_field' => 'Pendaftaran',
            'old_value' => '-',
            'new_value' => 'Data Pegawai Didaftarkan'
        ]);

        return redirect()->route('employees.index')
            ->with('success', 'Pegawai berhasil didaftarkan: ' . $employee->name);
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        $provinces = Province::all();
        $contractors = Contractor::all();
        $currentProvince = Province::where('name', $employee->province)->first();
        $currentRegency  = Regency::where('name', $employee->regency)->first();
        $currentDistrict = District::where('name', $employee->district)->first();

        $positions = [
            'Ketua Rombongan',
            'Kontraktor',
            'Mandor',
            'Motoris Klotok',
            'Operator',
            'Pelaksana',
            'Tenaga Borongan',
            'Tenaga Harian',
            'Tenaga Kantin',
            'Tenaga Masak',
            'Tenaga Timbun'
        ];

        $departments = \App\Models\TransportRate::whereNotNull('department')->distinct()->pluck('department');

        return view('employees.edit', compact(
            'employee',
            'provinces',
            'contractors',
            'currentProvince',
            'currentRegency',
            'currentDistrict',
            'positions',
            'departments'
        ));
    }

    public function printIdCard($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->printed_at = now();
        $employee->save();
        return $this->generateFpdf(collect([$employee]), 'ID-Card-' . $employee->nik . '.pdf');
    }

    public function printBatchIdCard(Request $request)
    {
        $request->validate([
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'exists:employees,id',
        ]);

        $employees = Employee::whereIn('id', $request->employee_ids)->get();

        foreach ($employees as $emp) {
            $emp->printed_at = now();
            $emp->save();
        }

        return $this->generateFpdf($employees, 'Batch-ID-Cards.pdf');
    }

    private function generateFpdf($employees, $filename)
    {
        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->SetAutoPageBreak(false);
        $pdf->SetMargins(0, 0, 0);

        $i = 0;
        $cardsPerPage = 10;

        $pdf->AddPage();

        foreach ($employees as $emp) {
            if ($i > 0 && $i % $cardsPerPage == 0) {
                $pdf->AddPage();
            }

            $indexInPage = $i % $cardsPerPage;
            $col = $indexInPage % 2;
            $row = floor($indexInPage / 2);

            $x = $this->startX + ($col * ($this->cardW + $this->gapX));
            $y = $this->startY + ($row * ($this->cardH + $this->gapY));

            $this->drawSingleCard($pdf, $x, $y, $emp);
            $i++;
        }

        return response($pdf->Output('S'), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="' . $filename . '"');
    }

    private function drawSingleCard($pdf, $x, $y, $emp)
    {
        $bgPath = public_path('img/card_bg.png');
        if (file_exists($bgPath)) {
            $pdf->Image($bgPath, $x, $y, $this->cardW, $this->cardH);
        } else {
            $pdf->Rect($x, $y, $this->cardW, $this->cardH);
        }

        $pdf->SetFont('Arial', 'B', 11);
        $pdf->SetXY($x + 15, $y + 4);
        $pdf->Cell($this->cardW, 5, 'ID CARD PEKERJA', 0, 0, 'C');

        $pdf->SetLineWidth(0.5);
        $pdf->Line($x + 39, $y + 9, $x + 39 + 38, $y + 9);

        $photoPath = $emp->photo_path ? storage_path('app/public/' . $emp->photo_path) : null;
        $pdf->Rect($x + 7, $y + 17, 17, 22);

        if ($photoPath && file_exists($photoPath)) {
            $pdf->Image($photoPath, $x + 7, $y + 17, 17, 22);
        } else {
            $pdf->SetFont('Arial', '', 5);
            $pdf->SetXY($x + 7, $y + 25);
            $pdf->MultiCell(17, 3, "No\nPhoto", 0, 'C');
        }

        $validUntil = Carbon::parse($emp->registration_date)->addYears(1)->format('d-M-y');
        $pdf->SetFont('Arial', 'B', 5);
        $pdf->SetXY($x + 5, $y + 40);
        $pdf->MultiCell(21, 2.5, "Berlaku sampai\n" . $validUntil, 0, 'C');

        $labelX = $x + 33;
        $valueX = $x + 33 + 19;
        $currentY = $y + 11.5;
        $lineHeight = 3.2;
        $valueWidth = 31;

        $pdf->SetFont('Arial', 'B', 5.5);

        $dataRows = [
            ['lbl' => 'NAMA', 'val' => strtoupper($emp->name)],
            ['lbl' => 'NIK', 'val' => $emp->nik],
            ['lbl' => 'Tgl. Lahir', 'val' => $emp->birth_date ? Carbon::parse($emp->birth_date)->format('d-M-Y') : '-'],
            ['lbl' => 'Alamat', 'val' => $emp->address ?? '-'],
            ['lbl' => 'Kab/Kota', 'val' => $emp->regency ?? '-'],
            ['lbl' => 'Provinsi', 'val' => $emp->province ?? '-'],
            ['lbl' => 'Kontraktor', 'val' => $emp->contractor ? $emp->contractor->name : '-'],
            ['lbl' => 'Departemen', 'val' => $emp->department ?? '-'],
        ];

        foreach ($dataRows as $row) {
            $yStart = $currentY;
            $pdf->SetXY($labelX, $yStart);
            $pdf->Cell(16, $lineHeight, $row['lbl'], 0, 0, 'L');
            $pdf->Cell(2, $lineHeight, ':', 0, 0, 'L');
            $pdf->SetXY($valueX, $yStart);
            $pdf->MultiCell($valueWidth, $lineHeight, $row['val'], 0, 'L');

            $yAfter = $pdf->GetY();
            if ($yAfter > $yStart + $lineHeight) {
                $currentY = $yAfter;
            } else {
                $currentY = $yStart + $lineHeight;
            }
        }

        $pdf->SetFont('Arial', 'B', 5);
        $pdf->SetXY($x + $this->cardW - 42, $y + $this->cardH - 8);
        $pdf->MultiCell(40, 2.5, "No. Darurat:\n0852-6703-3526 (HRD)\n0813-7327-3309 (Safety)", 0, 'R');
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $request->validate([
            'nik' => 'required|numeric',
            'name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'province_id' => 'required',
            'regency_id' => 'required',
            'district_id' => 'required',
        ]);

        $data = $request->all();

        $provinsi = Province::find($request->province_id);
        $kabupaten = Regency::find($request->regency_id);
        $kecamatan = District::find($request->district_id);

        $data['province'] = $provinsi ? $provinsi->name : $employee->province;
        $data['regency']  = $kabupaten ? $kabupaten->name : $employee->regency;
        $data['district'] = $kecamatan ? $kecamatan->name : $employee->district;

        unset($data['province_id']);
        unset($data['regency_id']);
        unset($data['district_id']);

        if ($request->birth_date) {
            $data['age'] = Carbon::parse($request->birth_date)->age;
        }

        if ($request->hasFile('photo')) {
            if ($employee->photo_path && Storage::disk('public')->exists($employee->photo_path)) {
                Storage::disk('public')->delete($employee->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('photos', 'public');
        }
        unset($data['photo']);

        // --- LOGIKA PENCATATAN HISTORY ---
        $employee->fill($data); // Isi data baru ke model tanpa langsung save

        $monitoredFields = [
            'department' => 'Departemen',
            'office_location' => 'Lokasi Kantor',
            'position' => 'Jabatan',
            'contractor_id' => 'Kontraktor'
        ];

        $changesToRecord = [];

        foreach ($monitoredFields as $field => $label) {
            if ($employee->isDirty($field)) { // Jika data field ini berubah
                $oldVal = $employee->getOriginal($field);
                $newVal = $employee->$field;

                // Khusus Kontraktor, kita ambil namanya biar enak dibaca HRD
                if ($field === 'contractor_id') {
                    $oldName = $oldVal ? Contractor::find($oldVal)->name ?? '-' : '-';
                    $newName = $newVal ? Contractor::find($newVal)->name ?? '-' : '-';
                    $oldVal = $oldName;
                    $newVal = $newName;
                }

                $changesToRecord[] = [
                    'employee_id' => $employee->id,
                    'changed_field' => $label,
                    'old_value' => (string)$oldVal,
                    'new_value' => (string)$newVal,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        $employee->save(); // Save data barunya ke database

        // Simpan semua riwayat perubahannya
        if (!empty($changesToRecord)) {
            EmployeeHistory::insert($changesToRecord);
        }

        return redirect()->route('employees.index')
            ->with('success', 'Data pegawai berhasil diperbarui: ' . $employee->name);
    }

    public function show($id)
    {
        // Menampilkan halaman riwayat (History)
        $employee = Employee::with('contractor')->findOrFail($id);

        // Ambil riwayat diurutkan dari yang terbaru
        $histories = EmployeeHistory::where('employee_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('employees.show', compact('employee', 'histories'));
    }

    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        if ($employee->photo_path && Storage::disk('public')->exists($employee->photo_path)) {
            Storage::disk('public')->delete($employee->photo_path);
        }
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Data berhasil dihapus');
    }
}
