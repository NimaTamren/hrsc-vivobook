<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Employee;
use App\Models\Contractor;
use App\Models\Province;
use App\Models\Regency;
use App\Models\District;
use App\Http\Requests\StoreEmployeeRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::query();

        //Logika Pencarian (Search Box: Nama atau NIK)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                    ->orWhere('nik', 'LIKE', '%' . $search . '%');
            });
        }

        //Logika Filter Departemen (Dropdown)
        if ($request->filled('filter_department')) {
            $query->where('department', $request->filter_department);
        }

        //Filter Kontraktor (TAMBAHAN BARU)
        if ($request->filled('filter_contractor')) {
            $query->where('contractor_id', $request->filter_contractor);
        }

        //Eksekusi Pagination (PENTING: appends agar filter tidak hilang saat pindah hal)
        $employees = $query->latest()->paginate(10)->appends($request->all());

        //Ambil Data Departemen (Untuk isi Dropdown Filter)
        $departments = Employee::whereNotNull('department')
            ->where('department', '!=', '')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        //Ambil Data Kontraktor
        $contractors = Contractor::orderBy('name')->get();

        return view('employees.index', compact('employees', 'departments', 'contractors'));
    }

    public function create()
    {
        // 1. Ambil Kontraktor
        $contractors = Contractor::select('id', 'name')->orderBy('name')->get();

        // 2. Ambil Jabatan Unik
        $positions = Employee::whereNotNull('position')->distinct()->pluck('position');

        // 3. Ambil PIC
        $pics = Employee::whereNotNull('pic')->distinct()->pluck('pic');

        // 4. Ambil Kepala Rombongan
        $groupLeaders = Employee::whereNotNull('group_leader')->distinct()->pluck('group_leader');

        // 5. AMBIL PROVINSI (Untuk IndoRegion)
        $provinces = Province::all();

        $latestEmployees = Employee::with('contractor')->latest()->take(50)->get();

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
        // 1. Validasi Tambahan untuk Wilayah (Manual Validate karena StoreEmployeeRequest mungkin belum cover ini)
        $request->validate([
            'province_id' => 'required',
            'regency_id'  => 'required',
            'district_id' => 'required',
        ]);

        // 2. Ambil semua inputan
        $data = $request->all();

        // --- LOGIKA INDOREGION: Konversi ID ke Nama ---
        $namaProvinsi  = Province::find($request->province_id)->name ?? null;
        $namaKabupaten = Regency::find($request->regency_id)->name ?? null;
        $namaKecamatan = District::find($request->district_id)->name ?? null;

        // Timpa inputan dengan Nama Asli (Teks)
        $data['province'] = $namaProvinsi;
        $data['regency']  = $namaKabupaten;
        $data['district'] = $namaKecamatan;

        // Hapus ID agar tidak error
        unset($data['province_id']);
        unset($data['regency_id']);
        unset($data['district_id']);

        // 3. Set Data Default
        $data['registration_date'] = now();
        $data['status'] = 'Aktif';

        // Hitung Umur Otomatis
        if ($request->birth_date) {
            $data['age'] = Carbon::parse($request->birth_date)->age;
        }

        // Hitung Tanggal Keluar Otomatis
        if ($request->join_date && empty($request->max_exit_date)) {
            $data['max_exit_date'] = Carbon::parse($request->join_date)->addMonths(6);
        }

        // 4. Handle Upload Foto
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('photos', 'public');
            $data['photo_path'] = $path;
        }
        unset($data['photo']);

        // 5. Simpan ke Database
        $employee = Employee::create($data);

        return redirect()->route('employees.index')
            ->with('success', 'Pegawai berhasil didaftarkan: ' . $employee->name);
    }

    // MENAMPILKAN FORM EDIT DATA
    public function edit($id)
    {
        $employee = Employee::findOrFail($id);

        // Data Master
        $provinces = Province::all();
        $contractors = Contractor::all();

        // Cari Data Wilayah Saat Ini (Untuk Pre-selected Dropdown)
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

    // 1. FUNGSI CETAK SATUAN (Dari Tombol Aksi di Tabel)
    public function printIdCard($id)
    {
        $employee = Employee::findOrFail($id);

        // Generate QR Code & Masukkan ke dalam object employee
        $employee->qr_code = base64_encode(QrCode::format('svg')->size(100)->generate($employee->nik));

        // Trik: Bungkus 1 data ini ke dalam Collection (List) agar formatnya sama dengan Batch
        $employees = collect([$employee]);

        // Panggil View yang SAMA
        $pdf = Pdf::loadView('employees.id_card_pdf', compact('employees'));
        $pdf->setPaper([0, 0, 242.65, 153.07], 'portrait');

        return $pdf->stream('ID-Card-' . $employee->nik . '.pdf');
    }

    //FUNGSI CETAK BANYAK (Dari Checkbox)
    public function printBatchIdCard(Request $request)
    {
        $request->validate([
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'exists:employees,id',
        ]);

        // Gunakan whereIn untuk mengambil HANYA ID yang dicentang
        $employees = Employee::whereIn('id', $request->employee_ids)->get();

        foreach ($employees as $emp) {
            $emp->qr_code = base64_encode(QrCode::format('svg')->size(100)->generate($emp->nik));
        }

        // Panggil view yang baru kita revisi di atas
        $pdf = Pdf::loadView('employees.id_card_pdf', compact('employees'));

        // Ukuran Kertas CR-80 (Harus sama persis dengan CSS @page)
        $pdf->setPaper([0, 0, 242.65, 153.07], 'portrait');

        return $pdf->stream('Batch-ID-Cards.pdf');
    }

    //FUNGSI MEMPROSES UPDATE DATA
    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        // Validasi Input
        $request->validate([
            'nik' => 'required|numeric',
            'name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'province_id' => 'required',
            'regency_id' => 'required',
            'district_id' => 'required',
        ]);

        $data = $request->all();

        // Konversi ID ke Nama Wilayah
        $provinsi = Province::find($request->province_id);
        $kabupaten = Regency::find($request->regency_id);
        $kecamatan = District::find($request->district_id);

        $data['province'] = $provinsi ? $provinsi->name : $employee->province;
        $data['regency']  = $kabupaten ? $kabupaten->name : $employee->regency;
        $data['district'] = $kecamatan ? $kecamatan->name : $employee->district;

        unset($data['province_id']);
        unset($data['regency_id']);
        unset($data['district_id']);

        // Hitung Ulang Umur
        if ($request->birth_date) {
            $data['age'] = Carbon::parse($request->birth_date)->age;
        }

        // Proses Upload Foto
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

        // Hapus foto jika ada
        if ($employee->photo_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($employee->photo_path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($employee->photo_path);
        }

        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Data berhasil dihapus');
    }
}
