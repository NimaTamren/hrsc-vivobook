<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\TransportRate;
use Carbon\Carbon;

class ClaimService
{
    /**
     * Cek apakah pegawai berhak mengajukan klaim
     * Aturan: Minimal masa kerja 2 Bulan.
     */
    public function checkEligibility(Employee $employee)
    {
        // 1. Ambil tanggal masuk dan samakan jamnya (startOfDay) agar presisi
        $joinDate = Carbon::parse($employee->join_date)->startOfDay();
        $today = Carbon::now()->startOfDay();

        // 2. Validasi Aturan 2 Bulan (Baku)
        $monthsWorked = $joinDate->diffInMonths($today);

        if ($monthsWorked < 2) {
            // --- LOGIKA BARU: TAMPILAN MASA KERJA MANUSIAWI (Tanpa Desimal) ---
            $diff = $joinDate->diff($today);
            $tenureParts = [];

            // Cek Bulan
            if ($diff->m > 0) {
                $tenureParts[] = $diff->m . ' bulan';
            }

            // Jika kurang dari 1 bulan tapi lebih dari 1 minggu, kita convert ke Minggu & Hari
            if ($diff->m == 0 && $diff->d >= 7) {
                $weeks = floor($diff->d / 7);
                $days = $diff->d % 7;

                $tenureParts[] = $weeks . ' minggu';
                if ($days > 0) {
                    $tenureParts[] = $days . ' hari';
                }
            }
            // Jika ada sisa hari (entah < seminggu, atau sisa dari bulan)
            elseif ($diff->d > 0) {
                $tenureParts[] = $diff->d . ' hari';
            }

            // Gabungkan teksnya
            $tenureStr = count($tenureParts) > 0 ? implode(' ', $tenureParts) : 'Baru bergabung hari ini';

            return [
                'eligible' => false,
                'message' => 'Belum 2 bulan (Masa kerja: ' . $tenureStr . ')',
                'tenure_months' => $monthsWorked
            ];
        }

        return [
            'eligible' => true,
            'message' => 'Eligible',
            'tenure_months' => $monthsWorked
        ];
    }

    /**
     * Hitung nominal klaim berdasarkan Departemen & Asal TERBARU.
     * Mengatasi isu "Pindah Divisi" (Logic Hangus).
     */
    public function calculateRate(Employee $employee)
    {
        // Cari rate di database berdasarkan Departemen & Kota Asal Pegawai saat ini
        $rate = TransportRate::where('department', $employee->department)
            ->where('origin', $employee->kabupaten) // Pastikan ini match dengan kolom di tabel employees
            ->first();

        if (!$rate) {
            return [
                'found' => false,
                'amount_in' => 0,
                'amount_out' => 0,
                'note' => 'Tarif tidak ditemukan untuk wilayah/departemen ini.'
            ];
        }

        // Logic Tarif
        return [
            'found' => true,
            'origin' => $rate->origin,
            'department' => $rate->department,
            'amount_in' => $rate->amount_in,
            'amount_out' => $rate->amount_out,
        ];
    }
}
