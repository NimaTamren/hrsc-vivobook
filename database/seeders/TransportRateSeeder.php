<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TransportRate;
use Illuminate\Support\Facades\DB;

class TransportRateSeeder extends Seeder
{
    public function run(): void
    {
        // 0. Pastikan ada Rate Period yang aktif untuk menampung rate-rate ini.
        //    Kalau belum ada (mis. database baru/fresh migrate), buatkan satu period default.
        $activePeriodId = DB::table('rate_periods')->where('is_active', true)->value('id');

        if (!$activePeriodId) {
            $activePeriodId = DB::table('rate_periods')->insertGetId([
                'name' => 'Tarif Awal (Default)',
                'start_date' => now(),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 1. Matikan pengecekan relasi (foreign key) sementara
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();

        // 2. Bersihkan data lama agar tidak duplikat
        DB::table('transport_rates')->truncate();

        // 3. Nyalakan kembali pengecekan relasi
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $rates = [];
        $now = now();

        // ==========================================
        // DATA 1: HARVESTING (Full Cover In & Out)
        // ==========================================
        $harvestingData = [
            ['Lampung', 150000, 150000],
            ['Sumatera Selatan', 200000, 200000],
            ['Jambi', 450000, 450000],
            ['Bengkulu', 450000, 450000],
            ['Jawa Barat', 600000, 600000],
            ['Jawa Tengah', 600000, 600000],
            ['Jawa Timur', 600000, 600000],
            ['Riau', 1000000, 1000000],
            ['Sumatera Utara', 1500000, 1500000],
            ['Sumatera Barat', 1500000, 1500000],
            ['Kalimantan Barat', 1500000, 1500000],
            ['Kalimantan Selatan', 1500000, 1500000],
            ['Kalimantan Tengah', 1500000, 1500000],
            ['Kalimantan Timur', 1500000, 1500000],
            ['Kalimantan Utara', 1500000, 1500000],
            ['Nusa Tenggara Barat', 1500000, 1500000],
            ['Nusa Tenggara Timur', 1500000, 1500000],
        ];

        foreach ($harvestingData as $data) {
            $rates[] = [
                'period_id' => $activePeriodId,
                'department' => 'Harvesting',
                'origin' => $data[0],
                'amount_in' => $data[1],
                'amount_out' => $data[2],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // ==========================================
        // DATA 2: PLANTATION (Cover In Only, Out = 0)
        // ==========================================
        $plantationData = [
            ['Lampung', 140000], // Lebih murah 10rb dari Harvesting
            ['Sumatera Selatan', 190000],
            ['Jambi', 260000],
            ['Bengkulu', 190000],
            ['Jawa Barat', 400000],
            ['Jawa Tengah', 400000],
            ['Jawa Timur', 400000],
            ['Riau', 600000],
            ['Sumatera Utara', 1000000],
            ['Sumatera Barat', 800000],
            ['Kalimantan Barat', 1500000],
            ['Kalimantan Selatan', 1000000],
            ['Kalimantan Tengah', 1000000],
            ['Kalimantan Timur', 1000000],
            ['Kalimantan Utara', 1000000],
            ['Nusa Tenggara Barat', 1000000],
            ['Nusa Tenggara Timur', 1000000],
        ];

        foreach ($plantationData as $data) {
            $rates[] = [
                'period_id' => $activePeriodId,
                'department' => 'Plantation',
                'origin' => $data[0],
                'amount_in' => $data[1],
                'amount_out' => 0, // Sesuai aturan: Biaya Keluar "-" atau Hangus
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        TransportRate::insert($rates);
    }
}
