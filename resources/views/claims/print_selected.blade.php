<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Klaim Transport</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @page {
            size: landscape;
            margin: 5mm;
        }

        body {
            background-color: #fff;
            color: #000;
            font-family: Arial, Helvetica, sans-serif;
        }

        /* Memastikan warna background tabel ikut ter-print */
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body class="p-4 sm:p-8 text-sm" onload="window.print()">

    {{-- Tombol Kembali (Hanya tampil di layar, hilang saat diprint) --}}
    <div class="no-print mb-6 pb-4 border-b border-gray-300 flex flex-wrap gap-3">
        <button onclick="window.close()"
            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2.5 px-5 rounded-lg shadow transition">
            &larr; Tutup Tab Ini
        </button>
        <button onclick="window.print()"
            class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-2.5 px-5 rounded-lg shadow transition flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd"
                    d="M5 4v3H4a2 2 0 00-2 2v3a2 2 0 002 2h1v2a2 2 0 002 2h6a2 2 0 002-2v-2h1a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zm0 8H7v4h6v-4z"
                    clip-rule="evenodd" />
            </svg>
            Cetak Ulang
        </button>
    </div>

    {{-- KOP SURAT (Responsive: Stack di HP, Sejajar di Desktop & Kertas Print) --}}
    <div
        class="bg-yellow-400 border-b-2 border-yellow-600 p-4 flex flex-col md:flex-row print:flex-row justify-between items-center mb-4 rounded-t-md gap-4 md:gap-0 print:gap-0">
        <div class="w-full md:w-1/3 print:w-1/3 text-center md:text-left print:text-left">
            <h1 class="text-xl sm:text-2xl font-bold uppercase tracking-wide">REKAP KLAIM</h1>
            <p class="font-semibold text-gray-800">HR-IR Safety Campus</p>
        </div>
        <div class="w-full md:w-1/3 print:w-1/3 text-center">
            <img src="{{ asset('img/logo.png') }}" alt="Logo"
                style="height: 60px; width: auto; margin: 0 auto; display: block;">
            <p class="text-[10px] font-bold mt-1 tracking-widest">PRATAMA NUSANTARA SAKTI</p>
        </div>
        <div class="w-full md:w-1/3 print:w-1/3 text-center md:text-right print:text-right">
            <p class="text-base sm:text-lg font-bold">Sungai Menang, <br class="md:hidden print:hidden">
                {{ \Carbon\Carbon::now()->format('d F Y') }}</p>
        </div>
    </div>

    {{-- TABEL DATA (Responsive: Scroll horizontal di HP, Full di Kertas Print) --}}
    <div class="overflow-x-auto print:overflow-visible w-full mb-6 pb-2">
        <table class="w-full min-w-[900px] print:min-w-full border-collapse border border-gray-500 text-xs">
            <thead class="bg-gray-200 text-center font-bold">
                <tr>
                    <th class="border border-gray-500 p-2 w-10">No</th>
                    <th class="border border-gray-500 p-2">Nomor ID</th>
                    <th class="border border-gray-500 p-2 text-left">Nama</th>
                    <th class="border border-gray-500 p-2 w-12">L/P</th>
                    <th class="border border-gray-500 p-2">Tgl Masuk</th>
                    <th class="border border-gray-500 p-2 text-left">Office</th>
                    <th class="border border-gray-500 p-2 text-left">Kontraktor</th>
                    <th class="border border-gray-500 p-2">Area Klaim</th>
                    <th class="border border-gray-500 p-2 w-12">Jenis</th>
                    <th class="border border-gray-500 p-2 text-right">Biaya</th>
                    <th class="border border-gray-500 p-2">Tgl Pengajuan</th>
                </tr>
            </thead>
            <tbody>
                @php $totalBiaya = 0; @endphp
                @foreach ($claims as $index => $claim)
                    @php $totalBiaya += $claim->amount; @endphp
                    <tr class="text-center bg-white hover:bg-gray-50 print:hover:bg-white transition-colors">
                        <td class="border border-gray-500 p-1.5">{{ $index + 1 }}</td>
                        <td class="border border-gray-500 p-1.5 font-mono">
                            {{ $claim->employee->no_id ?? $claim->employee->nik }}</td>
                        <td class="border border-gray-500 p-1.5 font-bold text-left px-2 uppercase">
                            {{ $claim->employee->name }}</td>
                        <td class="border border-gray-500 p-1.5 uppercase">{{ substr($claim->employee->gender, 0, 1) }}
                        </td>
                        <td class="border border-gray-500 p-1.5">
                            {{ $claim->employee->join_date ? \Carbon\Carbon::parse($claim->employee->join_date)->format('d-M-y') : '-' }}
                        </td>
                        <td class="border border-gray-500 p-1.5 text-left px-2">{{ $claim->employee->office_location }}
                        </td>
                        <td class="border border-gray-500 p-1.5 text-[10px] uppercase text-left px-2">
                            {{ $claim->employee->contractor->name ?? '-' }}</td>
                        <td class="border border-gray-500 p-1.5 font-bold">{{ $claim->origin }}</td>
                        <td
                            class="border border-gray-500 p-1.5 text-[10px] font-bold {{ $claim->type == 'CLAIM_IN' ? 'text-blue-600' : 'text-red-600' }}">
                            {{ $claim->type == 'CLAIM_IN' ? 'IN' : 'OUT' }}
                        </td>
                        <td class="border border-gray-500 p-1.5 font-mono text-right px-2">Rp
                            {{ number_format($claim->amount, 0, ',', '.') }}</td>
                        <td class="border border-gray-500 p-1.5">
                            {{ \Carbon\Carbon::parse($claim->date_claim)->format('d-M-y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- BAGIAN TANDA TANGAN & TOTAL (Responsive: Stack di HP, Sejajar di Desktop & Kertas Print) --}}
    <div
        class="flex flex-col md:flex-row print:flex-row justify-between items-center md:items-start print:items-start mt-6 gap-8 md:gap-4 print:gap-4">

        {{-- Box Catatan --}}
        <div
            class="w-full md:w-1/3 print:w-1/3 border border-gray-500 p-4 text-sm text-gray-700 font-medium bg-gray-50 text-center md:text-left print:text-left shadow-sm">
            Tenaga ini sudah melalui verifikasi<br class="hidden md:block print:block">oleh pihak HR-Safety Campus.
        </div>

        {{-- Kolom Tanda Tangan --}}
        <div class="w-full md:w-1/3 print:w-1/3 text-center pt-2 order-first md:order-none print:order-none">
            <p class="mb-16 font-bold text-xs">Diverifikasi Oleh,</p>
            <div class="border-t border-black w-2/3 mx-auto pt-2 text-sm font-bold tracking-wide">HR-Safety Campus</div>
        </div>

        {{-- Kolom Total Biaya --}}
        <div class="w-full md:w-1/3 print:w-1/3 flex flex-col text-sm gap-3">
            <div class="flex justify-between items-center bg-gray-100 p-2 rounded border border-gray-300">
                <span class="font-bold text-gray-700 ml-2">Total Biaya Rekap</span>
                <span
                    class="border-2 border-gray-600 px-4 py-1.5 font-mono font-bold bg-white min-w-[140px] text-right text-base shadow-sm">
                    Rp {{ number_format($totalBiaya, 0, ',', '.') }}
                </span>
            </div>
            <div class="flex justify-between items-center px-2">
                <span class="font-bold text-gray-600">Total Pengklaim</span>
                <span class="px-4 font-bold text-base">
                    {{ count($claims) }} Orang
                </span>
            </div>
        </div>

    </div>

</body>

</html>
