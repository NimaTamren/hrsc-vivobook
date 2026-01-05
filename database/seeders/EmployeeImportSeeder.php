<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\Contractor;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EmployeeImportSeeder extends Seeder
{
    public function run(): void
    {
        $csvFile = base_path('database/data/data_employees.csv');

        if (!file_exists($csvFile)) {
            $this->command->error("File CSV tidak ditemukan di: $csvFile");
            return;
        }

        $file = fopen($csvFile, 'r');
        fgetcsv($file); // Lewati Header

        $this->command->info('Sedang memproses import data... Mohon tunggu.');

        // TRANSACTION KITA HAPUS SEMENTARA
        // Supaya jika ada error di baris 1000, data 1-999 TETAP TERSIMPAN.
        // Ini strategi terbaik untuk data kotor dalam jumlah besar.

        $rowIndex = 1;
        $successCount = 0;
        $skipCount = 0;

        try {
            while (($data = fgetcsv($file, 2000, ",")) !== FALSE) {
                
                // 1. SIAPKAN DATA KUNCI (NO ID & NIK)
                $noIdRaw = trim($data[1]);
                $nikRaw  = trim($data[2]);

                // Handle jika kosong (kasih kode sementara biar tidak error)
                $noId = empty($noIdRaw) ? 'TEMP-ID-' . $rowIndex . '-' . rand(100,99) : $noIdRaw;
                $nik  = empty($nikRaw)  ? 'TEMP-NIK-' . $rowIndex . '-' . rand(100,99) : $nikRaw;

                // 2. CEK DUPLIKAT (LOGIKA BARU ANTI-GAGAL)
                // Cek apakah NIK atau No ID ini SUDAH ADA di database?
                $exists = Employee::where('nik', $nik)
                            ->orWhere('no_id', $noId)
                            ->exists();

                if ($exists) {
                    // Jika sudah ada, SKIP baris ini. Jangan paksa masuk.
                    // $this->command->warn("Baris $rowIndex: Duplikat NIK/ID ($nik) - SKIP");
                    $skipCount++;
                    $rowIndex++;
                    continue; // Lanjut ke loop berikutnya (baris bawah)
                }

                // 3. PROSES KONTRAKTOR
                $contractorName = $data[18] ?? 'Tanpa Nama'; 
                $contractor = Contractor::firstOrCreate(
                    ['name' => $contractorName], 
                    ['owner' => '-'] 
                );

                // 4. INSERT DATA BARU
                try {
                    Employee::create([
                        'no_id'         => $noId,
                        'nik'           => $nik, 
                        'name'          => $data[3] ?? 'Tanpa Nama',
                        'gender'        => $this->normalizeGender($data[4]),
                        'position'      => $data[5] ?? '-',
                        'birth_date'    => $this->formatDate($data[6]), 
                        'join_date'     => $this->formatDate($data[7]), 
                        'address'       => $data[8] ?? null,
                        'district'      => $data[9] ?? null,
                        'regency'       => $data[10] ?? null,
                        'province'      => $data[11] ?? null,
                        'department'    => $data[12] ?? 'Umum', 
                        'pic'           => $data[13] ?? null,
                        'max_exit_date' => $this->formatDate($data[14]),
                        'status'        => $this->normalizeStatus($data[15] ?? 'Aktif'),
                        'office_location' => $data[16] ?? null,
                        'age'           => is_numeric($data[17]) ? $data[17] : 0,
                        'contractor_id' => $contractor->id,
                        'group_leader'  => $data[19] ?? null,
                        'registration_date' => $this->formatDate($data[20]),
                    ]);
                    $successCount++;
                } catch (\Exception $e) {
                    // Jika masih error di baris ini, catat errornya tapi LANJUT ke baris selanjutnya
                    $this->command->error("Gagal insert baris $rowIndex: " . $e->getMessage());
                }

                $rowIndex++;
            }

            fclose($file);
            
            // Laporan Akhir
            $this->command->info("SELESAI!");
            $this->command->info("Berhasil Import: $successCount data");
            $this->command->warn("Duplikat di-Skip: $skipCount data");

        } catch (\Exception $e) {
            $this->command->error('FATAL ERROR: ' . $e->getMessage());
        }
    }

    private function formatDate($dateString)
    {
        if (empty($dateString) || $dateString == '-' || $dateString == '0000-00-00') return null;
        try {
            $dateString = trim($dateString);
            $date = Carbon::parse($dateString);
            if ($date->year > now()->year) {
                $date->subYears(100);
            }
            return $date->format('Y-m-d');
        } catch (\Exception $e) {
            return null; 
        }
    }

    private function normalizeGender($value)
    {
        if (empty($value)) return 'L'; 
        $firstChar = strtoupper(substr($value, 0, 1));
        if ($firstChar === 'L' || $firstChar === 'M') return 'L';
        if ($firstChar === 'P' || $firstChar === 'F') return 'P';
        return 'L'; 
    }

    private function normalizeStatus($value)
    {
        if (empty($value)) return 'Aktif';
        $value = strtoupper(trim($value));
        if (str_contains($value, 'NON')) {
            return 'Non-Aktif';
        }
        return 'Aktif';
    }
}