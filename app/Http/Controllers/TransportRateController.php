<?php

namespace App\Http\Controllers;

use App\Models\RatePeriod;
use App\Models\TransportRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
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

    // Logic: Buat Periode Baru (Reset/Init) - Masih diperlukan jika ingin reset total
    public function store(Request $request)
    {
        // ... (Code store lama tetap dibiarkan, tidak diganggu) ...
        // Tapi karena kita pakai inline edit, fungsi ini mungkin jarang dipakai user
        // kecuali untuk "Reset Tahunan".
    }

    // HALAMAN EDIT TIDAK DIPERLUKAN LAGI KARENA SUDAH INLINE DI INDEX
    // public function edit(...) { ... }

    // --- REVISI 1: UPDATE & AUTO-ARCHIVE ---
    // --- REVISI 1: UPDATE, UPLOAD PDF, & AUTO-ARCHIVE ---
    public function update(Request $request, RatePeriod $rate)
    {
        if (!$request->has('rates') || empty($request->rates)) {
            return redirect()->route('rates.index')->with('error', 'Gagal menyimpan: Belum ada rute wilayah.');
        }

        // Tambahkan validasi dokumen PDF (Maks 5MB)
        $data = $request->validate([
            'rates.*.amount_in' => 'required|numeric|min:0',
            'rates.*.amount_out' => 'required|numeric|min:0',
            'document' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $activePeriod = $rate;

        // Proses Upload File PDF Baru
        $newDocumentPath = $activePeriod->document_path; // Bawaan pakai yang lama dulu
        if ($request->hasFile('document')) {
            $newDocumentPath = $request->file('document')->store('rate_documents', 'public');
        }

        DB::transaction(function () use ($data, $activePeriod, $newDocumentPath) {

            // A. BUAT ARSIP (Copy Dokumen Lama ke Arsip)
            $archivePeriod = RatePeriod::create([
                'name' => 'Arsip per ' . Carbon::now()->format('d M Y H:i'),
                'start_date' => $activePeriod->start_date,
                'end_date' => Carbon::now(),
                'is_active' => false,
                'document_path' => $activePeriod->document_path, // Kunci PDF periode lama di sini
            ]);

            // Copy data LAMA ke periode arsip baru
            foreach ($activePeriod->rates as $oldRate) {
                TransportRate::create([
                    'period_id' => $archivePeriod->id,
                    'department' => $oldRate->department,
                    'origin' => $oldRate->origin,
                    'amount_in' => $oldRate->amount_in,
                    'amount_out' => $oldRate->amount_out,
                ]);
            }

            // B. UPDATE DATA AKTIF DENGAN INPUT BARU
            foreach ($data['rates'] as $id => $values) {
                TransportRate::where('id', $id)->update([
                    'amount_in' => $values['amount_in'],
                    'amount_out' => $values['amount_out'],
                ]);
            }

            // Update timestamp & Surat PDF Baru di periode aktif
            $activePeriod->document_path = $newDocumentPath;
            $activePeriod->save();
        });

        return redirect()->route('rates.index')->with('success', 'Harga dan Surat Pengesahan berhasil diupdate!');
    }

    // --- REVISI 4: COMPARE HISTORY ---
    public function show(RatePeriod $rate)
    {
        $period = $rate->load('rates');

        // Jika user mencoba buka periode aktif via link show, lempar ke index
        if ($period->is_active) {
            return redirect()->route('rates.index');
        }

        // AMBIL PERIODE SEBELUMNYA (PREVIOUS) UNTUK KOMPARASI
        // Logic: Cari periode yang ID-nya lebih kecil dari periode ini, ambil yang paling terakhir dibuat
        $prevPeriod = RatePeriod::with('rates')
            ->where('id', '<', $period->id)
            ->orderBy('id', 'desc')
            ->first();

        // Siapkan Array Komparasi supaya mudah dicek di View
        // Format: ['Harvesting' => ['Aceh' => ['in' => 500, 'out' => 500]]]
        $comparisonData = [];
        if ($prevPeriod) {
            foreach ($prevPeriod->rates as $r) {
                $comparisonData[$r->department][$r->origin] = [
                    'in' => $r->amount_in,
                    'out' => $r->amount_out
                ];
            }
        }

        $harvestingRates = $period->rates->where('department', 'Harvesting')->sortBy('origin');
        $plantationRates = $period->rates->where('department', 'Plantation')->sortBy('origin');

        return view('rates.show', compact('period', 'harvestingRates', 'plantationRates', 'comparisonData'));
    }

    // --- FITUR BARU: BACA PDF (Bypass Split Directory) ---
    public function viewDocument($id)
    {
        $period = RatePeriod::findOrFail($id);

        if (!$period->document_path) {
            return abort(404, 'Dokumen PDF tidak ditemukan di database.');
        }

        $path = storage_path('app/public/' . $period->document_path);

        if (!file_exists($path)) {
            return abort(404, 'File fisik PDF tidak ditemukan di server.');
        }

        // Tampilkan file PDF langsung di browser
        return response()->file($path);
    }

    // --- REVISI 2 & 3: TAMBAH WILAYAH FLEXIBLE ---
    public function storeNewRoute(Request $request)
    {
        $request->validate([
            'department' => 'required|in:Harvesting,Plantation',
            'origin' => 'required|string|max:255',
            'amount_in' => 'required|numeric|min:0',
            'amount_out' => 'required|numeric|min:0',
        ]);

        $activePeriod = RatePeriod::where('is_active', true)->first();

        if (!$activePeriod) {
            return back()->with('error', 'Tidak ada periode aktif.');
        }

        // Cek Duplikat
        $exists = TransportRate::where('period_id', $activePeriod->id)
            ->where('department', $request->department)
            ->where('origin', $request->origin)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Gagal: Rute wilayah tersebut sudah ada.');
        }

        // REVISI 3: Hapus ternary operator yang memaksa 0.
        // Biarkan user input angka berapapun.
        TransportRate::create([
            'period_id' => $activePeriod->id,
            'department' => $request->department,
            'origin' => $request->origin,
            'amount_in' => $request->amount_in,
            'amount_out' => $request->amount_out, // Flexible (User input 0 atau nominal)
        ]);

        return back()->with('success', 'Rute Wilayah baru berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $rate = TransportRate::findOrFail($id);
        $activePeriod = RatePeriod::where('is_active', true)->first();

        if (!$activePeriod || $rate->period_id !== $activePeriod->id) {
            return back()->with('error', 'Hanya data aktif yang boleh dihapus.');
        }

        $rate->delete();
        return back()->with('success', 'Rute wilayah dihapus.');
    }
}
