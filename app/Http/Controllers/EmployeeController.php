<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Employee;
use App\Models\Contractor;
use App\Models\Province;
use App\Models\Regency;
use App\Models\District;
use App\Models\EmployeeHistory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Services\InternalApiService;
use Illuminate\Support\Facades\Storage;
use FPDF;

class EmployeeController extends Controller
{
    private $cardW = 85.6;
    private $cardH = 54;
    private $gapX = 10;
    private $gapY = 2;
    private $startX = 10;
    private $startY = 5;

    public function index(Request $request)
    {
        $query = Employee::query();

        // 1. FILTER STATUS BARU (Termasuk deteksi data Soft Delete)
        if ($request->filled('filter_status')) {
            if ($request->filter_status === 'Terhapus') {
                $query->onlyTrashed(); // Buka brankas data yang terhapus
            } else {
                $query->where('status', $request->filter_status);
            }
        }

        // 2. FILTER PENCARIAN NAMA & NIK
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                    ->orWhere('nik', 'LIKE', '%' . $search . '%');
            });
        }

        // 3. FILTER DEPARTEMEN
        if ($request->filled('filter_department')) {
            $query->where('department', $request->filter_department);
        }

        // 4. FILTER KONTRAKTOR
        if ($request->filled('filter_contractor')) {
            $query->where('contractor_id', $request->filter_contractor);
        }

        // 5. FILTER TANGGAL MASUK
        if ($request->filled('filter_join_date')) {
            $query->whereDate('join_date', $request->filter_join_date);
        }

        $employees = $query->latest()->paginate(10)->appends($request->request->all());

        $departments = Employee::whereNotNull('department')
            ->where('department', '!=', '')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        $contractors = \App\Models\Contractor::orderBy('name')->get();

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
                    ['name' => $v['nama_vendor'], 'address' => $v['alamat'], 'owner' => '-']
                );
            }
        }

        $contractors = \App\Models\Contractor::orderBy('name')->get();
        $picsApi = $api->getSupervisors();
        $pics = collect($picsApi)->sortBy('nama')->values()->all();

        // REVISI JABATAN (Ada Driver dan Other)
        $positions = [
            'Driver',
            'Ketua Rombongan',
            'Kontraktor',
            'Mandor',
            'Motoris Klotok',
            'Operator',
            'Other',
            'Pelaksana',
            'Tenaga Borongan',
            'Tenaga Harian',
            'Tenaga Kantin',
            'Tenaga Masak',
            'Tenaga Timbun'
        ];

        $groupLeaders = \App\Models\Employee::whereNotNull('group_leader')->distinct()->pluck('group_leader');
        $provinces = \App\Models\Province::all();

        // REVISI DEPARTEMEN (Memaksa HRGA-Kantin masuk ke list)
        $dbDepartments = \App\Models\TransportRate::whereNotNull('department')->distinct()->pluck('department')->toArray();
        $requiredDepartments = ['Harvesting', 'Plantation', 'HRGA-Kantin'];
        $departments = collect($dbDepartments)->merge($requiredDepartments)->unique()->sort()->values()->toArray();

        // REVISI LOKASI KANTOR (Ada CENTRAL)
        $officeLocations = ['Estate 1', 'Estate 2', 'Estate 3', 'CENTRAL'];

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

    public function store(Request $request)
    {
        $rules = [
            'fingerprint_id'  => 'nullable|string|max:11|unique:employees,fingerprint_id',
            'name'            => 'required|string|max:255',
            'nik'             => ['required', 'numeric', Rule::unique('employees')->whereNull('deleted_at')],
            'birth_date'      => 'required|date',
            'gender'          => 'required|in:L,P',
            'address'         => 'required|string',
            'province_id'     => 'required',
            'regency_id'      => 'required',
            'district_id'     => 'required',
            'pic'             => 'required|string',
            'department'      => 'required|string',
            'office_location' => 'required|string',
            'join_date'       => 'required|date',
            'position'        => 'required|string',
            'contractor_id'   => 'required',
            'group_leader'    => 'required|string',
            'photo'           => 'required|image|max:10240'
        ];

        $request->validate($rules);
        $data = $request->all();

        // ---------------------------------------------------------
        // LOGIKA AUTO INCREMENT NO. ID KARYAWAN (Format: YYYYXXXX)
        // ---------------------------------------------------------
        $currentYear = date('Y');

        $lastEmployee = Employee::where('no_id', 'like', $currentYear . '%')
            ->orderBy('no_id', 'desc')
            ->first();

        if ($lastEmployee) {
            $lastSequence = (int) substr($lastEmployee->no_id, 4);
            $newSequence = $lastSequence + 1;
        } else {
            $newSequence = 1;
        }

        $data['no_id'] = $currentYear . str_pad($newSequence, 4, '0', STR_PAD_LEFT);
        // ---------------------------------------------------------

        if (empty($data['fingerprint_id'])) $data['fingerprint_id'] = null;

        $data['province'] = Province::find($request->province_id)->name ?? null;
        $data['regency']  = Regency::find($request->regency_id)->name ?? null;
        $data['district'] = District::find($request->district_id)->name ?? null;

        unset($data['province_id']);
        unset($data['regency_id']);
        unset($data['district_id']);

        $data['registration_date'] = now();
        $data['age'] = Carbon::parse($request->birth_date)->age;

        if (empty($request->max_exit_date)) {
            $data['max_exit_date'] = Carbon::parse($request->join_date)->addMonths(6);
        }

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $file->hashName();
            $file->move(rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/photos', $filename);
            $data['photo_path'] = 'photos/' . $filename;
        }
        unset($data['photo']);

        // Pendaftaran baru SELALU mulai dari Pending, meskipun datanya sudah lengkap.
        // Status "Aktif" hanya bisa didapat lewat approval manual admin (halaman Approval).
        $employee = new Employee($data);
        $isComplete = $employee->isComplete();
        $employee->status = 'Pending';
        $employee->save();

        $detailStatus = $isComplete
            ? 'Pending (Data Lengkap, Menunggu Approval Admin)'
            : 'Pending (Data/Fingerprint Belum Lengkap)';

        EmployeeHistory::create([
            'employee_id' => $employee->id,
            'changed_field' => 'Pendaftaran',
            'old_value' => '-',
            'new_value' => 'Data Didaftarkan sebagai ' . $detailStatus
        ]);

        return redirect()->route('employees.index')->with('success', "Pegawai berhasil didaftarkan dengan status: $detailStatus");
    }

    public function checkTrashed(Request $request)
    {
        // Cari pegawai yang terhapus (Soft Deleted) berdasarkan NIK
        $employee = Employee::onlyTrashed()->where('nik', $request->nik)->first();

        if ($employee) {
            return response()->json(['found' => true, 'id' => $employee->id, 'name' => $employee->name]);
        }
        return response()->json(['found' => false]);
    }

    public function restoreTrashed($id)
    {
        // Cari dan hidupkan kembali
        $employee = Employee::onlyTrashed()->findOrFail($id);
        $employee->restore();

        // Opsional: Catat histori bahwa dia di-restore
        EmployeeHistory::create([
            'employee_id' => $employee->id,
            'changed_field' => 'Status',
            'old_value' => 'Terhapus',
            'new_value' => 'Data Dipulihkan (Re-Hire) oleh Admin'
        ]);

        return redirect()->route('employees.index')->with('success', "Sistem Berhasil Memulihkan Data Pekerja a.n {$employee->name}!");
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        $provinces = Province::all();
        $contractors = Contractor::all();
        $currentProvince = Province::where('name', $employee->province)->first();
        $currentRegency  = Regency::where('name', $employee->regency)->first();
        $currentDistrict = District::where('name', $employee->district)->first();

        // REVISI JABATAN (Ada Driver dan Other)
        $positions = [
            'Driver',
            'Ketua Rombongan',
            'Kontraktor',
            'Mandor',
            'Motoris Klotok',
            'Operator',
            'Other',
            'Pelaksana',
            'Tenaga Borongan',
            'Tenaga Harian',
            'Tenaga Kantin',
            'Tenaga Masak',
            'Tenaga Timbun'
        ];

        // REVISI DEPARTEMEN (Memaksa HRGA-Kantin masuk ke list)
        $dbDepartments = \App\Models\TransportRate::whereNotNull('department')->distinct()->pluck('department')->toArray();
        $requiredDepartments = ['Harvesting', 'Plantation', 'HRGA-Kantin'];
        $departments = collect($dbDepartments)->merge($requiredDepartments)->unique()->sort()->values()->toArray();

        $api = new \App\Services\InternalApiService();
        $picsApi = $api->getSupervisors();
        $pics = collect($picsApi)->sortBy('nama')->values()->all();

        // REVISI LOKASI KANTOR (Ada CENTRAL)
        $officeLocations = ['Estate 1', 'Estate 2', 'Estate 3', 'CENTRAL'];

        return view('employees.edit', compact(
            'employee',
            'provinces',
            'contractors',
            'currentProvince',
            'currentRegency',
            'currentDistrict',
            'positions',
            'departments',
            'pics',
            'officeLocations'
        ));
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $rules = [
            'fingerprint_id'  => 'nullable|string|max:11|unique:employees,fingerprint_id,' . $id,
            'name'            => 'required|string|max:255',
            'nik'             => 'required|numeric',
            'birth_date'      => 'required|date',
            'gender'          => 'required|in:L,P',
            'address'         => 'required|string',
            'province_id'     => 'required',
            'regency_id'      => 'required',
            'district_id'     => 'required',
            'pic'             => 'required|string',
            'department'      => 'required|string',
            'office_location' => 'required|string',
            'join_date'       => 'required|date',
            'position'        => 'required|string',
            'contractor_id'   => 'required',
            'group_leader'    => 'required|string',
            'photo'           => 'nullable|image|max:10240'
        ];

        $request->validate($rules);
        $data = $request->all();

        if (empty($data['fingerprint_id'])) $data['fingerprint_id'] = null;

        $data['province'] = Province::find($request->province_id)->name ?? $employee->province;
        $data['regency']  = Regency::find($request->regency_id)->name ?? $employee->regency;
        $data['district'] = District::find($request->district_id)->name ?? $employee->district;

        unset($data['province_id']);
        unset($data['regency_id']);
        unset($data['district_id']);

        $data['age'] = Carbon::parse($request->birth_date)->age;

        if ($request->hasFile('photo')) {
            $targetPath = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/';
            if ($employee->photo_path && file_exists($targetPath . $employee->photo_path)) {
                unlink($targetPath . $employee->photo_path);
            }
            $file = $request->file('photo');
            $filename = time() . '_' . $file->hashName();
            $file->move($targetPath . 'photos', $filename);
            $data['photo_path'] = 'photos/' . $filename;
        }
        unset($data['photo']);

        $employee->fill($data);
        $isComplete = $employee->isComplete();

        // Status "Aktif" hanya boleh didapat lewat approval manual admin (halaman Approval),
        // BUKAN otomatis saat data jadi lengkap. Kalau data jadi tidak lengkap lagi,
        // tetap diturunkan ke Pending sebagai pengaman.
        if (!$isComplete) {
            $employee->status = 'Pending';
        } elseif ($employee->status !== 'Aktif') {
            $employee->status = 'Pending'; // lengkap, tapi belum pernah di-approve admin
        }
        // Kalau sudah Aktif dan datanya tetap lengkap, status Aktif dipertahankan apa adanya.

        $monitoredFields = [
            'department' => 'Departemen',
            'office_location' => 'Lokasi Kantor',
            'position' => 'Jabatan',
            'contractor_id' => 'Kontraktor',
            'join_date' => 'Tanggal Masuk',
            'status' => 'Status Pegawai'
        ];

        $changesToRecord = [];

        foreach ($monitoredFields as $field => $label) {
            if ($employee->isDirty($field)) {
                $oldVal = $employee->getOriginal($field);
                $newVal = $employee->$field;

                if ($field === 'contractor_id') {
                    $oldVal = $oldVal ? Contractor::where('code', $oldVal)->first()->name ?? '-' : '-';
                    $newVal = $newVal ? Contractor::where('code', $newVal)->first()->name ?? '-' : '-';
                }

                if ($field === 'join_date') {
                    $oldVal = $oldVal ? Carbon::parse($oldVal)->format('d-M-Y') : '-';
                    $newVal = $newVal ? Carbon::parse($newVal)->format('d-M-Y') : '-';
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

        $employee->save();

        if (!empty($changesToRecord)) {
            EmployeeHistory::insert($changesToRecord);
        }

        return redirect()->route('employees.index')->with('success', 'Data pegawai diperbarui. Status saat ini: ' . $employee->status);
    }

    public function show($id)
    {
        $employee = Employee::with('contractor')->findOrFail($id);
        $histories = EmployeeHistory::where('employee_id', $id)->orderBy('created_at', 'desc')->get();
        return view('employees.show', compact('employee', 'histories'));
    }

    public function destroy(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        // 1. Tangkap alasan dari SweetAlert (berikan default jika kosong)
        $reason = $request->input('delete_reason');
        $reasonText = !empty($reason) ? $reason : 'Dihapus oleh Admin tanpa keterangan.';

        // 2. Catat ke Histori sebelum data dikarantina
        EmployeeHistory::create([
            'employee_id' => $employee->id,
            'changed_field' => 'Status',
            'old_value' => $employee->status,
            'new_value' => 'Terhapus (Alasan: ' . $reasonText . ')'
        ]);

        // 3. Eksekusi Soft Delete
        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Data pegawai berhasil dihapus dan riwayat pencatatan telah diamankan.');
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

        return response($pdf->Output('S'), 200)->header('Content-Type', 'application/pdf')->header('Content-Disposition', 'inline; filename="' . $filename . '"');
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

        // ==============================================================
        // KODE BARU: Mencetak No. ID Karyawan persis di atas foto
        // ==============================================================
        $pdf->SetFont('Arial', 'B', 8); // Ukuran font, bisa dikecilkan jika kepanjangan
        $pdf->SetXY($x + 4, $y + 12);   // Posisi Y diatur ke 12 (karena foto mulai di Y 17)
        $pdf->Cell(23, 4, $emp->no_id ?? '-', 0, 0, 'C'); // Teks diposisikan Center (Tengah)
        // ==============================================================

        $targetFile = $emp->photo_path ? rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/' . $emp->photo_path : null;
        $photoPath = ($targetFile && file_exists($targetFile)) ? $targetFile : null;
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

        // SPASI DIRAPATKAN MENJADI 3.0 AGAR MUAT 10 BARIS
        $lineHeight = 3.0;
        $valueWidth = 31;
        $pdf->SetFont('Arial', 'B', 5.5);

        // PENAMBAHAN LOKASI KERJA DAN KECAMATAN
        $dataRows = [
            ['lbl' => 'NAMA', 'val' => strtoupper($emp->name)],
            ['lbl' => 'NIK', 'val' => $emp->nik],
            ['lbl' => 'Tgl. Lahir', 'val' => $emp->birth_date ? Carbon::parse($emp->birth_date)->format('d-M-Y') : '-'],
            ['lbl' => 'Alamat', 'val' => $emp->address ?? '-'],
            ['lbl' => 'Kecamatan', 'val' => $emp->district ?? '-'],
            ['lbl' => 'Kab/Kota', 'val' => $emp->regency ?? '-'],
            ['lbl' => 'Provinsi', 'val' => $emp->province ?? '-'],
            ['lbl' => 'Kontraktor', 'val' => $emp->contractor ? $emp->contractor->name : '-'],
            ['lbl' => 'Departemen', 'val' => $emp->department ?? '-'],
            ['lbl' => 'Lokasi Kerja', 'val' => $emp->office_location ?? '-'],
        ];

        foreach ($dataRows as $row) {
            $yStart = $currentY;
            $pdf->SetXY($labelX, $yStart);
            $pdf->Cell(16, $lineHeight, $row['lbl'], 0, 0, 'L');
            $pdf->Cell(2, $lineHeight, ':', 0, 0, 'L');
            $pdf->SetXY($valueX, $yStart);
            $pdf->MultiCell($valueWidth, $lineHeight, $row['val'], 0, 'L');
            $currentY = ($pdf->GetY() > $yStart + $lineHeight) ? $pdf->GetY() : $yStart + $lineHeight;
        }

        $pdf->SetFont('Arial', 'B', 5);
        $pdf->SetXY($x + $this->cardW - 42, $y + $this->cardH - 8);
        $pdf->MultiCell(40, 2.5, "No. Darurat:\n0852-6703-3526 (HRD)\n0813-7327-3309 (Safety)", 0, 'R');
    }
}
