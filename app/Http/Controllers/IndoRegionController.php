<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Regency;
use App\Models\District;

class IndoRegionController extends Controller
{
    // Ambil Kabupaten berdasarkan ID Provinsi
    public function getRegencies(Request $request)
    {
        // Kita ambil data, tapi yang dikirim ke view hanya ID dan Nama
        $regencies = Regency::where('province_id', $request->id_provinsi)->get();
        return response()->json($regencies);
    }

    // Ambil Kecamatan berdasarkan ID Kabupaten
    public function getDistricts(Request $request)
    {
        $districts = District::where('regency_id', $request->id_kabupaten)->get();
        return response()->json($districts);
    }

    // FITUR BARU: Pencarian Kecamatan Bottom-Up (Select2)
    public function searchDistricts(Request $request)
    {
        $search = $request->q;
        if (!$search) return response()->json([]);

        $districts = \Illuminate\Support\Facades\DB::table('districts')
            ->join('regencies', 'districts.regency_id', '=', 'regencies.id')
            ->join('provinces', 'regencies.province_id', '=', 'provinces.id')
            ->where('districts.name', 'LIKE', "%{$search}%")
            ->select(
                'districts.id',
                'districts.name as text', // Langsung menggunakan nama kecamatan aslinya saja
                'regencies.id as regency_id',
                'regencies.name as regency_name',
                'provinces.id as province_id',
                'provinces.name as province_name'
            )
            ->limit(50)
            ->get();

        return response()->json($districts);
    }
}
