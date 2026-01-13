<?php

namespace App\Http\Controllers;

use App\Models\RatePeriod;
use App\Models\TransportRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransportRateController extends Controller
{
    public function index()
    {
        // 1. Ambil Periode yang Sedang Aktif
        $activePeriod = RatePeriod::with('rates')->where('is_active', true)->first();

        // 2. Ambil List Arsip (History)
        $historyPeriods = RatePeriod::where('is_active', false)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('rates.index', compact('activePeriod', 'historyPeriods'));
    }

    // Logic: Buat Periode Baru + Clone Data Lama
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'start_date' => 'required|date',
        ]);

        DB::transaction(function () use ($request) {
            // 1. Matikan periode lama
            RatePeriod::where('is_active', true)->update(['is_active' => false, 'end_date' => now()]);

            // 2. Buat periode baru
            $newPeriod = RatePeriod::create([
                'name' => $request->name,
                'start_date' => $request->start_date,
                'is_active' => true,
            ]);

            // 3. CLONE (Salin) semua harga dari periode terakhir ke periode baru
            $lastPeriod = RatePeriod::where('id', '!=', $newPeriod->id)->latest()->first();

            if ($lastPeriod) {
                $oldRates = TransportRate::where('period_id', $lastPeriod->id)->get();
                foreach ($oldRates as $rate) {
                    TransportRate::create([
                        'period_id' => $newPeriod->id,
                        'department' => $rate->department,
                        'origin' => $rate->origin,
                        'amount_in' => $rate->amount_in,
                        'amount_out' => $rate->amount_out,
                    ]);
                }
            }
        });

        return redirect()->route('rates.index')->with('success', 'Periode Tarif Baru aktif! Data lama tersalin otomatis.');
    }

    // Halaman Bulk Edit
    public function edit(RatePeriod $rate)
    {
        // $rate di sini adalah Period (binding model route resource)
        $period = $rate->load('rates');

        $harvestingRates = $period->rates->where('department', 'Harvesting')->sortBy('origin');
        $plantationRates = $period->rates->where('department', 'Plantation')->sortBy('origin');

        return view('rates.edit', compact('period', 'harvestingRates', 'plantationRates'));
    }

    // Simpan Bulk Edit (AUTO-ARCHIVE LOGIC)
    public function update(Request $request, RatePeriod $rate)
    {
        $data = $request->validate([
            'rates.*.amount_in' => 'required|numeric|min:0',
            'rates.*.amount_out' => 'required|numeric|min:0',
        ]);

        $activePeriod = $rate;

        DB::transaction(function () use ($data, $activePeriod) {

            // 1. BUAT ARSIP BARU (BACKUP DATA SEBELUM DIEDIT)
            $archivePeriod = RatePeriod::create([
                'name' => 'Arsip per ' . Carbon::now()->format('d M Y H:i'),
                'start_date' => $activePeriod->start_date,
                'end_date' => Carbon::now(),
                'is_active' => false,
            ]);

            // Copy data lama ke arsip
            foreach ($activePeriod->rates as $oldRate) {
                TransportRate::create([
                    'period_id' => $archivePeriod->id,
                    'department' => $oldRate->department,
                    'origin' => $oldRate->origin,
                    'amount_in' => $oldRate->amount_in,
                    'amount_out' => $oldRate->amount_out,
                ]);
            }

            // 2. UPDATE DATA AKTIF
            foreach ($data['rates'] as $id => $values) {
                TransportRate::where('id', $id)->update([
                    'amount_in' => $values['amount_in'],
                    'amount_out' => $values['amount_out'],
                ]);
            }

            $activePeriod->touch();
        });

        return redirect()->route('rates.index')->with('success', 'Harga berhasil diperbarui! Data lama telah otomatis diarsipkan.');
    }

    // Fungsi Melihat Detail Arsip
    public function show(RatePeriod $rate)
    {
        $period = $rate->load('rates');

        if ($period->is_active) {
            return redirect()->route('rates.index');
        }

        $harvestingRates = $period->rates->where('department', 'Harvesting')->sortBy('origin');
        $plantationRates = $period->rates->where('department', 'Plantation')->sortBy('origin');

        return view('rates.show', compact('period', 'harvestingRates', 'plantationRates'));
    }

    // --- FITUR BARU: Tambah Rute/Wilayah ke Periode Aktif ---
    public function storeNewRoute(Request $request)
    {
        $request->validate([
            'department' => 'required|in:Harvesting,Plantation',
            'origin' => 'required|string|max:255',
            'amount_in' => 'required|numeric|min:0',
            'amount_out' => 'required|numeric|min:0',
        ]);

        // 1. Cari Periode Aktif
        $activePeriod = RatePeriod::where('is_active', true)->first();

        if (!$activePeriod) {
            return back()->with('error', 'Tidak ada periode aktif. Silakan buat periode baru terlebih dahulu.');
        }

        // 2. Cek Duplikat di Periode yang Sama
        $exists = TransportRate::where('period_id', $activePeriod->id)
            ->where('department', $request->department)
            ->where('origin', $request->origin)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Gagal: Rute wilayah tersebut sudah ada di periode ini.');
        }

        // 3. Simpan
        TransportRate::create([
            'period_id' => $activePeriod->id,
            'department' => $request->department,
            'origin' => $request->origin,
            'amount_in' => $request->amount_in,
            // Jika Plantation, paksa OUT jadi 0
            'amount_out' => ($request->department == 'Plantation') ? 0 : $request->amount_out,
        ]);

        return back()->with('success', 'Rute Wilayah baru berhasil ditambahkan!');
    }

    // FITUR BARU: Hapus Rute/Wilayah
    public function destroy($id)
    {
        $rate = TransportRate::findOrFail($id);

        // 1. Validasi: Cek apakah data ini milik Periode Aktif?
        $activePeriod = RatePeriod::where('is_active', true)->first();

        if (!$activePeriod || $rate->period_id !== $activePeriod->id) {
            return back()->with('error', 'AKSES DITOLAK: Anda hanya boleh menghapus data pada Periode Aktif. Data arsip tidak boleh dihapus demi audit.');
        }

        // 2. Hapus Data
        $rate->delete();

        return back()->with('success', 'Rute wilayah berhasil dihapus dari periode aktif.');
    }
}
