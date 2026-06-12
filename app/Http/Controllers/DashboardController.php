<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Permit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    // INI DASHBOARD UTAMA (JANGAN DIUBAH)
    public function index()
    {
        $totalEmployees = Employee::count();
        $permitsToday = Permit::whereDate('created_at', now())->count();
        return view('dashboard', compact('totalEmployees', 'permitsToday'));
    }

    // --- 1. FUNGSI RAHASIA UNTUK SINKRONISASI API ---
    private function runLocationSync()
    {
        // PERHATIAN: Ganti URL ini dengan URL API JSON yang diberikan oleh atasanmu
        $urlAPI = 'https://api.pns.co.id/main/user_supervisor';

        try {
            // Tarik data API dengan batas waktu 15 detik agar tidak freeze
            $response = Http::timeout(15)->get($urlAPI);

            if ($response->successful()) {
                $dataPIC = $response->json()['data'] ?? [];

                foreach ($dataPIC as $pic) {
                    $namaPIC = $pic['nama'] ?? null;
                    $lokasiPIC = $pic['location'] ?? null; // Contoh: E1, Zona A, dll

                    if (!empty($namaPIC) && !empty($lokasiPIC)) {
                        // Mencari karyawan yang kolom 'pic' nya cocok dengan nama di API, lalu update lokasinya
                        Employee::where('pic', $namaPIC)->update(['office_location' => $lokasiPIC]);
                    }
                }

                // CATAT KE CACHE: Beri tanda bahwa hari ini sudah sync. Cache akan reset otomatis jam 12 malam.
                Cache::put('last_location_sync', true, now()->endOfDay());
                return true;
            }
        } catch (\Exception $e) {
            // Jika API sedang mati atau error, abaikan saja agar dashboard tetap bisa terbuka
            return false;
        }
    }

    // --- 2. FUNGSI UNTUK TOMBOL MANUAL SYNC ---
    public function forceSyncLocation()
    {
        $this->runLocationSync();
        // Kembalikan ke halaman sebelumnya dengan pesan notifikasi sukses
        return redirect()->back()->with('success', 'Data Lokasi & Penanggung Jawab berhasil disinkronisasi secara manual!');
    }

    // INI DASHBOARD RAHASIA KITA (Fase 1, 2, & 3)
    public function sandbox()
    {
        // --- LAZY SYNC CHECK ---
        if (!Cache::has('last_location_sync')) {
            $this->runLocationSync();
        }

        // 1. Hitung Total Seluruh
        $totalTK = Employee::count();
        $totalPlantation = Employee::where('department', 'Plantation')->count();
        $totalHarvesting = Employee::where('department', 'Harvesting')->count();

        // --- REVISI 1: MENGHITUNG DEPARTEMEN LAINNYA (Selain Plantation & Harvesting) ---
        $totalLainnya = $totalTK - ($totalPlantation + $totalHarvesting);

        // 2. DATA GRAFIK DONAT PLANTATION
        $plantSudahFinger = Employee::where('department', 'Plantation')->whereNotNull('fingerprint_id')->where('fingerprint_id', '!=', '')->count();
        $plantBelumFinger = $totalPlantation - $plantSudahFinger;

        // --- TAMBAHAN RINCIAN LOKASI PLANTATION ---
        $plantEstate1 = Employee::where('department', 'Plantation')->where('office_location', 'E1')->count();
        $plantEstate2 = Employee::where('department', 'Plantation')->where('office_location', 'E2')->count();
        $plantEstate3 = Employee::where('department', 'Plantation')->where('office_location', 'E3')->count();

        // --- REVISI 3: TAMBAHAN RINCIAN LOKASI HARVESTING (ZONA DIGANTI ESTATE) ---
        $harvEstate1 = Employee::where('department', 'Harvesting')->where('office_location', 'E1')->count();
        $harvEstate2 = Employee::where('department', 'Harvesting')->where('office_location', 'E2')->count();
        $harvEstate3 = Employee::where('department', 'Harvesting')->where('office_location', 'E3')->count();

        // 3. DATA GRAFIK DONAT HARVESTING
        $harvSudahFinger = Employee::where('department', 'Harvesting')->whereNotNull('fingerprint_id')->where('fingerprint_id', '!=', '')->count();
        $harvBelumFinger = $totalHarvesting - $harvSudahFinger;

        // --- FASE 3: DEMOGRAFI UMUR & PROVINSI TETAP SAMA ---
        $demografiUmur = \App\Models\Employee::selectRaw("
            SUM(CASE WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 18 AND 29 THEN 1 ELSE 0 END) as gen_z,
            SUM(CASE WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 30 AND 45 THEN 1 ELSE 0 END) as milenial,
            SUM(CASE WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 46 AND 61 THEN 1 ELSE 0 END) as gen_x,
            SUM(CASE WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 62 AND 80 THEN 1 ELSE 0 END) as boomer,
            SUM(CASE WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) > 80 THEN 1 ELSE 0 END) as silent,
            SUM(CASE WHEN birth_date IS NULL THEN 1 ELSE 0 END) as tidak_diketahui
        ")->first();

        $demografiProvinsi = \App\Models\Employee::select('province', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->whereNotNull('province')
            ->where('province', '!=', '')
            ->groupBy('province')
            ->orderByDesc('total')
            ->limit(7)
            ->get();

        return view('dashboard_v2', compact(
            'totalTK',
            'totalPlantation',
            'totalHarvesting',
            'totalLainnya', // <-- Variabel Baru
            'plantSudahFinger',
            'plantBelumFinger',
            'harvSudahFinger',
            'harvBelumFinger',
            'plantEstate1',
            'plantEstate2',
            'plantEstate3',
            'harvEstate1',
            'harvEstate2',
            'harvEstate3', // <-- Variabel Baru Pengganti Zona
            'demografiUmur',
            'demografiProvinsi'
        ));
    }
}
