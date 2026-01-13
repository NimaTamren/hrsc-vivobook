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
        // 1. Ambil tanggal masuk
        $joinDate = Carbon::parse($employee->join_date);
        $today = Carbon::now();

        // 2. Hitung selisih bulan
        // diffInMonths menghitung selisih bulan secara penuh
        $monthsWorked = $joinDate->diffInMonths($today);

        // 3. Validasi Aturan 2 Bulan
        if ($monthsWorked < 2) {
            return [
                'eligible' => false,
                'message' => 'Masa kerja belum mencapai 2 bulan. (Masa kerja: ' . $monthsWorked . ' bulan)',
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
        // Asumsi: di tabel employees ada kolom 'department' dan 'origin' (atau kabupaten)
        // Sesuaikan 'origin' dengan nama kolom kabupaten di tabel employee Anda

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
        // Jika Plantation, amount_out sudah 0 dari database (Seeder tadi), jadi aman.
        return [
            'found' => true,
            'origin' => $rate->origin,
            'department' => $rate->department,
            'amount_in' => $rate->amount_in,
            'amount_out' => $rate->amount_out, // Akan 0 jika Plantation
        ];
    }
}
