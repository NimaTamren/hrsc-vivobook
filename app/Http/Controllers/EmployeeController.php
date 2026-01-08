<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Employee;
use App\Models\Contractor;
use App\Models\Province;
use App\Models\Regency;
use App\Models\District;
use App\Http\Requests\StoreEmployeeRequest;
use Spatie\Browsershot\Browsershot;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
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
        $contractors = Contractor::select('id', 'name')->orderBy('name')->get();
        $positions = Employee::whereNotNull('position')->distinct()->pluck('position');
        $pics = Employee::whereNotNull('pic')->distinct()->pluck('pic');
        $groupLeaders = Employee::whereNotNull('group_leader')->distinct()->pluck('group_leader');
        $provinces = Province::all();
        $latestEmployees = Employee::with('contractor')->latest()->take(50)->get();

        return view('employees.create', compact(
            'contractors', 'positions', 'pics', 'groupLeaders', 'provinces'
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
            'employee', 'provinces', 'contractors', 'currentProvince', 'currentRegency', 'currentDistrict'
        ));
    }

    // --- FUNGSI CETAK (UPDATE: PAKAI BROWSERSHOT) ---

    // 1. CETAK SATUAN
    public function printIdCard($id)
    {
        $employee = Employee::findOrFail($id);
        $employees = collect([$employee]);

        // Render HTML
        $html = view('employees.id_card_pdf', compact('employees'))->render();

        // Generate PDF via Browsershot
        $pdfContent = Browsershot::html($html)
            ->setNodeBinary('C:\Program Files\nodejs\node.exe') // Path Node yang kamu temukan
            ->npmRunPath('C:\Program Files\nodejs')
            ->format('A4')
            ->margins(5, 10, 5, 10)
            ->showBackground()
            ->waitUntilNetworkIdle() // Tunggu gambar loading selesai
            ->pdf();

        return response($pdfContent)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="ID-Card-' . $employee->nik . '.pdf"');
    }

    // 2. CETAK BANYAK
    public function printBatchIdCard(Request $request)
    {
        $request->validate([
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'exists:employees,id',
        ]);

        $employees = Employee::whereIn('id', $request->employee_ids)->get();

        $html = view('employees.id_card_pdf', compact('employees'))->render();

        $pdfContent = Browsershot::html($html)
            ->setNodeBinary('C:\Program Files\nodejs\node.exe')
            ->npmRunPath('C:\Program Files\nodejs')
            ->format('A4')
            ->margins(5, 10, 5, 10)
            ->showBackground()
            ->waitUntilNetworkIdle() // Tunggu gambar loading selesai
            ->pdf();

        return response($pdfContent)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="Batch-ID-Cards.pdf"');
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