<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Employee;
use App\Models\Contractor;
use App\Models\Province;
use App\Models\Regency;
use App\Models\District;
use App\Http\Requests\StoreEmployeeRequest;
use App\Services\InternalApiService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use FPDF;

class EmployeeController extends Controller
{
    // --- KONFIGURASI UKURAN KARTU & KERTAS ---
    private $cardW = 85.6;  // Lebar Kartu
    private $cardH = 54;    // Tinggi Kartu
    private $gapX = 10;     // Jarak Antar Kolom
    private $gapY = 2;      // Jarak Antar Baris
    private $startX = 10;   // Margin Kiri Kertas A4
    private $startY = 5;   // Margin Atas Kertas A4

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
        // 1. PANGGIL API SERVICE
        $api = new \App\Services\InternalApiService();

        // --- SYNC VENDOR (SIMPLE & RAW) ---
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

        // Ambil data Kontraktor dari DB Lokal
        $contractors = \App\Models\Contractor::orderBy('name')->get();


        // --- AMBIL DATA PIC (SUPERVISOR) ---
        $picsApi = $api->getSupervisors();

        // Format data menjadi Array murni dan urutkan berdasarkan nama
        // Kita gunakan values()->all() agar indeks array di-reset (0, 1, 2...)
        $pics = collect($picsApi)->sortBy('nama')->values()->all();

        // CATATAN PENTING:
        // Baris dd($pics) SUDAH DIHAPUS. 
        // Sekarang program akan lanjut me-load View di bawah ini.

        // Data pendukung lain
        $positions = \App\Models\Employee::whereNotNull('position')->distinct()->pluck('position');
        $groupLeaders = \App\Models\Employee::whereNotNull('group_leader')->distinct()->pluck('group_leader');
        $provinces = \App\Models\Province::all();

        return view('employees.create', compact(
            'contractors',
            'positions',
            'pics',
            'groupLeaders',
            'provinces'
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

        return view('employees.edit', compact(
            'employee',
            'provinces',
            'contractors',
            'currentProvince',
            'currentRegency',
            'currentDistrict'
        ));
    }

    // --- FUNGSI UPDATE: MENGGUNAKAN FPDF ---

    // 1. CETAK SATUAN
    public function printIdCard($id)
    {
        $employee = Employee::findOrFail($id);
        // Bungkus dalam collection biar logic-nya sama dengan batch
        return $this->generateFpdf(collect([$employee]), 'ID-Card-' . $employee->nik . '.pdf');
    }

    // 2. CETAK BANYAK (BATCH)
    public function printBatchIdCard(Request $request)
    {
        $request->validate([
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'exists:employees,id',
        ]);

        $employees = Employee::whereIn('id', $request->employee_ids)->get();

        return $this->generateFpdf($employees, 'Batch-ID-Cards.pdf');
    }

    private function generateFpdf($employees, $filename)
    {
        // Setup Kertas A4 Portrait, Satuan Millimeter
        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->SetAutoPageBreak(false);
        $pdf->SetMargins(0, 0, 0);

        // Counter untuk posisi grid
        $i = 0;
        $cardsPerPage = 10; // 2 Kolom x 5 Baris = 10 Kartu

        // Mulai Halaman Pertama
        $pdf->AddPage();

        foreach ($employees as $emp) {
            // Cek apakah halaman penuh? Jika iya, tambah halaman baru
            if ($i > 0 && $i % $cardsPerPage == 0) {
                $pdf->AddPage();
            }

            // --- HITUNG KOORDINAT KARTU (X, Y) ---
            // $indexInPage adalah urutan kartu di halaman saat ini (0 sampai 9)
            $indexInPage = $i % $cardsPerPage;

            // Kolom: Ganjil/Genap (0 atau 1)
            $col = $indexInPage % 2;

            // Baris: 0, 1, 2, 3, 4
            $row = floor($indexInPage / 2);

            // Rumus Matematika Posisi Absolut
            $x = $this->startX + ($col * ($this->cardW + $this->gapX));
            $y = $this->startY + ($row * ($this->cardH + $this->gapY));

            // --- GAMBAR KARTU ---
            $this->drawSingleCard($pdf, $x, $y, $emp);

            $i++;
        }

        return response($pdf->Output('S'), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="' . $filename . '"');
    }

    //Print Card Function
    private function drawSingleCard($pdf, $x, $y, $emp)
    {
        // 1. BACKGROUND IMAGE
        $bgPath = public_path('img/card_bg.png');
        if (file_exists($bgPath)) {
            // Image(file, x, y, w, h)
            $pdf->Image($bgPath, $x, $y, $this->cardW, $this->cardH);
        } else {
            // Backup jika gambar hilang: Kotak Putih bergaris
            $pdf->Rect($x, $y, $this->cardW, $this->cardH);
        }

        // 2. JUDUL
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->SetXY($x + 15, $y + 4);
        $pdf->Cell($this->cardW, 5, 'ID CARD PEKERJA', 0, 0, 'C');

        // 3. GARIS BAWAH
        $pdf->SetLineWidth(0.5);
        $pdf->Line($x + 39, $y + 9, $x + 39 + 38, $y + 9);

        // 4. FOTO
        $photoPath = $emp->photo_path ? storage_path('app/public/' . $emp->photo_path) : null;

        // Frame FOTO
        $pdf->Rect($x + 7, $y + 17, 17, 22);

        if ($photoPath && file_exists($photoPath)) {
            $pdf->Image($photoPath, $x + 7, $y + 17, 17, 22);
        } else {
            // Placeholder Text kalau tidak ada foto
            $pdf->SetFont('Arial', '', 5);
            $pdf->SetXY($x + 7, $y + 25);
            $pdf->MultiCell(17, 3, "No\nPhoto", 0, 'C');
        }

        // 5. VALIDITY
        $validUntil = Carbon::parse($emp->registration_date)->addYears(1)->format('d-M-y');
        $pdf->SetFont('Arial', 'B', 5);
        $pdf->SetXY($x + 5, $y + 40);
        $pdf->MultiCell(21, 2.5, "Berlaku sampai\n" . $validUntil, 0, 'C');

        // 6. DATA AREA (DENGAN AUTO-WRAP)
        $labelX = $x + 33;
        $valueX = $x + 33 + 16;
        $currentY = $y + 11.5; // Start awal Y
        $lineHeight = 3.2;
        $valueWidth = 34; // Lebar maksimal area tulisan (biar gak nabrak kanan)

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
            // 1. Simpan posisi Y awal baris ini
            $yStart = $currentY;

            // 2. Print Label & Titik Dua (Kiri)
            $pdf->SetXY($labelX, $yStart);
            $pdf->Cell(16, $lineHeight, $row['lbl'], 0, 0, 'L');
            $pdf->Cell(2, $lineHeight, ':', 0, 0, 'L');

            // 3. Print Value (Kanan) menggunakan MultiCell
            $pdf->SetXY($valueX, $yStart);
            // Parameter: (Lebar, Tinggi per baris, Teks, Border, Align)
            $pdf->MultiCell($valueWidth, $lineHeight, $row['val'], 0, 'L');

            // 4. Hitung posisi Y baru
            $yAfter = $pdf->GetY();
            if ($yAfter > $yStart + $lineHeight) {
                $currentY = $yAfter; // Kalau dia jadi 2 baris, ikut posisi terakhir
            } else {
                $currentY = $yStart + $lineHeight; // Kalau cuma 1 baris, paksa turun standar
            }
        }

        // 7. EMERGENCY
        $pdf->SetFont('Arial', 'B', 5);
        // Hitung posisi dari kanan bawah kartu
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

        $employee->update($data);

        return redirect()->route('employees.index')
            ->with('success', 'Data pegawai berhasil diperbarui: ' . $employee->name);
    }

    public function show($id)
    {
        return redirect()->route('employees.edit', $id);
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
