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
}
