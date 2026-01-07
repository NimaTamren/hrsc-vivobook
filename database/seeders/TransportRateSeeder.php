<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TransportRate;

class TransportRateSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Rute Harvesting (Panen biasanya ke Pabrik)
            [
                'department' => 'Harvesting',
                'origin' => 'Estate 1',
                'destination' => 'PKS (Pabrik)',
                'amount' => 50000
            ],
            [
                'department' => 'Harvesting',
                'origin' => 'Estate 2',
                'destination' => 'PKS (Pabrik)',
                'amount' => 55000
            ],
            // Rute Plantation (Perawatan/Rawat)
            [
                'department' => 'Plantation',
                'origin' => 'Mess Karyawan',
                'destination' => 'Blok A (Pembibitan)',
                'amount' => 25000
            ],
            [
                'department' => 'Plantation',
                'origin' => 'Mess Karyawan',
                'destination' => 'Gudang Pupuk',
                'amount' => 20000
            ],
            // Rute Umum
            [
                'department' => 'Umum',
                'origin' => 'Kantor Besar',
                'destination' => 'Bank Kota',
                'amount' => 100000
            ],
        ];

        foreach ($data as $item) {
            TransportRate::create($item);
        }
    }
}
