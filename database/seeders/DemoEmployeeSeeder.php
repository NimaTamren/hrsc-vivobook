<?php

namespace Database\Seeders;

use App\Models\Contractor;
use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DemoEmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $contractors = Contractor::all();

        if ($contractors->isEmpty()) {
            $this->command->warn('Tabel contractors kosong. Jalankan ContractorDemoSeeder dulu sebelum ini.');
            return;
        }

        $firstNames = ['Agus', 'Budi', 'Cahyo', 'Dedi', 'Eko', 'Fajar', 'Gunawan', 'Hadi', 'Irwan', 'Joko', 'Kurnia', 'Lukman', 'Made', 'Nanang', 'Oki', 'Putra', 'Rudi', 'Slamet', 'Tono', 'Udin', 'Wawan', 'Yusuf', 'Zainal', 'Ahmad', 'Bambang'];
        $lastNames  = ['Saputra', 'Pratama', 'Wijaya', 'Santoso', 'Setiawan', 'Permana', 'Hidayat', 'Kurniawan', 'Susanto', 'Gunawan', 'Hartono', 'Wibowo', 'Firmansyah', 'Nugraha', 'Rahman'];

        $femaleFirstNames = ['Ani', 'Bunga', 'Citra', 'Dewi', 'Eka', 'Fitri', 'Gita', 'Heni', 'Indah', 'Juwita', 'Kartika', 'Lestari', 'Maya', 'Nita', 'Putri', 'Ratna', 'Sari', 'Tia', 'Umi', 'Wati'];

        $positions   = ['Mandor Lapangan', 'Operator Mesin', 'Driver', 'Buruh Harian Lepas', 'Checker', 'Helper', 'Admin Lapangan', 'Security'];
        $departments = ['Harvesting', 'Plantation', 'HRGA-Kantin'];
        $officeLocs  = ['Estate 1', 'Estate 2', 'Estate 3', 'CENTRAL'];
        $pics        = ['Al Widyasworo', 'Angga Wibowo', 'Cahyono', 'Catur Handayani', 'Dodi Susilo', 'Imam Wijaya', 'Sri Wardani'];
        $regions     = [
            ['province' => 'Lampung', 'regency' => 'Lampung Tengah', 'district' => 'Terbanggi Besar'],
            ['province' => 'Lampung', 'regency' => 'Tulang Bawang', 'district' => 'Banjar Margo'],
            ['province' => 'Lampung', 'regency' => 'Mesuji', 'district' => 'Mesuji Timur'],
            ['province' => 'Sumatera Selatan', 'regency' => 'Ogan Komering Ilir', 'district' => 'Sungai Menang'],
            ['province' => 'Riau', 'regency' => 'Pelalawan', 'district' => 'Pangkalan Kerinci'],
        ];

        $currentYear = date('Y');
        $sequence = 1;
        $totalCreated = 0;

        foreach ($contractors as $contractor) {
            $jumlahKaryawan = rand(8, 10);

            for ($i = 0; $i < $jumlahKaryawan; $i++) {
                $isFemale = rand(0, 4) === 0; // ~20% perempuan, sisanya laki-laki (representatif buruh lapangan)
                $name = $isFemale
                    ? $femaleFirstNames[array_rand($femaleFirstNames)] . ' ' . $lastNames[array_rand($lastNames)]
                    : $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)];

                $region = $regions[array_rand($regions)];
                $birthDate = Carbon::now()->subYears(rand(20, 50))->subDays(rand(0, 365));
                $joinDate = Carbon::now()->subMonths(rand(1, 36));

                $hasFingerprint = rand(0, 9) > 1; // ~80% lengkap (Aktif), 20% sengaja kosong (Pending) untuk demo Approval
                $isComplete = $hasFingerprint;

                $noId = $currentYear . str_pad($sequence, 4, '0', STR_PAD_LEFT);
                $sequence++;

                Employee::create([
                    'no_id'              => $noId,
                    'nik'                => '99' . str_pad((string) rand(0, 9999999999), 14, '0', STR_PAD_LEFT),
                    'fingerprint_id'     => $hasFingerprint ? str_pad((string) rand(0, 99999999999), 11, '0', STR_PAD_LEFT) : null,
                    'name'               => $name,
                    'gender'             => $isFemale ? 'P' : 'L',
                    'position'           => $positions[array_rand($positions)],
                    'birth_date'         => $birthDate->toDateString(),
                    'join_date'          => $joinDate->toDateString(),
                    'address'            => 'Dusun Contoh RT.00' . rand(1, 9) . '/RW.00' . rand(1, 9) . ' (Data Dummy Demo)',
                    'district'           => $region['district'],
                    'regency'            => $region['regency'],
                    'province'           => $region['province'],
                    'department'         => $departments[array_rand($departments)],
                    'pic'                => $pics[array_rand($pics)],
                    'max_exit_date'      => $joinDate->copy()->addMonths(6)->toDateString(),
                    'status'             => $isComplete ? 'Aktif' : 'Pending',
                    'office_location'    => $officeLocs[array_rand($officeLocs)],
                    'age'                => $birthDate->age,
                    'contractor_id'      => $contractor->code, // WAJIB pakai code, bukan id (lihat fix bug contractor_id)
                    'group_leader'       => $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)],
                    'registration_date'  => $joinDate->toDateString(),
                    'photo_path'         => null,
                ]);

                $totalCreated++;
            }
        }

        $this->command->info("$totalCreated karyawan demo (fiktif, NIK diawali '99') berhasil dibuat untuk {$contractors->count()} kontraktor.");
    }
}
