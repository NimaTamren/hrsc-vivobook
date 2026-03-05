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
<body class="p-4 text-sm" onload="window.print()">
    
    {{-- Tombol Kembali (Hanya tampil di layar, hilang saat diprint) --}}
    <div class="no-print mb-4 pb-4 border-b border-gray-300">
        <button onclick="window.close()" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            &larr; Tutup Tab Ini
        </button>
        <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded ml-2">
            Cetak Ulang
        </button>
    </div>

    {{-- KOP SURAT --}}
    <div class="bg-yellow-400 border-b-2 border-yellow-600 p-4 flex justify-between items-center mb-4 rounded-t-md">
        <div class="w-1/3">
            <h1 class="text-2xl font-bold uppercase">REKAP KLAIM TRANSPORT</h1>
            <p class="font-semibold text-gray-800">HR-IR Safety Campus</p>
        </div>
        <div class="w-1/3 text-center">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" style="height: 60px; width: auto; margin: 0 auto; display: block;">
            <p class="text-[10px] font-bold mt-1">PRATAMA NUSANTARA SAKTI</p>
        </div>
        <div class="w-1/3 text-right">
            <p class="text-lg font-bold">Sungai Menang, {{ \Carbon\Carbon::now()->format('d F Y') }}</p>
        </div>
    </div>

    {{-- TABEL DATA --}}
    <table class="w-full border-collapse border border-gray-500 text-xs mb-6">
        <thead class="bg-gray-200 text-center font-bold">
            <tr>
                <th class="border border-gray-500 p-2">No</th>
                <th class="border border-gray-500 p-2">Nomor ID</th>
                <th class="border border-gray-500 p-2">Nama</th>
                <th class="border border-gray-500 p-2">L/P</th>
                <th class="border border-gray-500 p-2">Tgl Masuk</th>
                <th class="border border-gray-500 p-2">Office</th>
                <th class="border border-gray-500 p-2">Kontraktor</th>
                <th class="border border-gray-500 p-2">Area Klaim</th>
                <th class="border border-gray-500 p-2">Jenis</th>
                <th class="border border-gray-500 p-2">Biaya</th>
                <th class="border border-gray-500 p-2">Tgl Pengajuan</th>
            </tr>
        </thead>
        <tbody>
            @php $totalBiaya = 0; @endphp
            @foreach($claims as $index => $claim)
                @php $totalBiaya += $claim->amount; @endphp
                <tr class="text-center bg-white">
                    <td class="border border-gray-500 p-1">{{ $index + 1 }}</td>
                    <td class="border border-gray-500 p-1">{{ $claim->employee->no_id ?? $claim->employee->nik }}</td>
                    <td class="border border-gray-500 p-1 font-bold text-left px-2 uppercase">{{ $claim->employee->name }}</td>
                    <td class="border border-gray-500 p-1 uppercase">{{ substr($claim->employee->gender, 0, 1) }}</td>
                    <td class="border border-gray-500 p-1">{{ $claim->employee->join_date ? \Carbon\Carbon::parse($claim->employee->join_date)->format('d-M-y') : '-' }}</td>
                    <td class="border border-gray-500 p-1">{{ $claim->employee->office_location }}</td>
                    <td class="border border-gray-500 p-1 text-[10px] uppercase">{{ $claim->employee->contractor->name ?? '-' }}</td>
                    <td class="border border-gray-500 p-1 font-bold">{{ $claim->origin }}</td>
                    <td class="border border-gray-500 p-1 text-[10px] font-bold {{ $claim->type == 'CLAIM_IN' ? 'text-blue-600' : 'text-red-600' }}">
                        {{ $claim->type == 'CLAIM_IN' ? 'IN' : 'OUT' }}
                    </td>
                    <td class="border border-gray-500 p-1 font-mono text-right px-2">Rp {{ number_format($claim->amount, 0, ',', '.') }}</td>
                    <td class="border border-gray-500 p-1">{{ \Carbon\Carbon::parse($claim->date_claim)->format('d-M-y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- BAGIAN TANDA TANGAN & TOTAL --}}
    <div class="flex justify-between items-start mt-4">
        <div class="w-1/3 border border-gray-500 p-3 text-sm text-gray-700 font-medium bg-gray-50">
            Tenaga ini sudah melalui verifikasi<br>oleh pihak HR-Safety Campus.
        </div>
        <div class="w-1/3 text-center pt-2">
            <p class="mb-12 font-bold text-xs">Diverifikasi Oleh,</p>
            <div class="border-t border-black w-2/3 mx-auto pt-1 text-sm font-bold">HR-Safety Campus</div>
        </div>
        <div class="w-1/3 flex flex-col text-sm">
            <div class="flex justify-between items-center mb-2">
                <span class="font-bold">Total Biaya Rekap</span>
                <span class="border border-gray-500 px-4 py-1 font-bold bg-white min-w-[120px] text-right text-base">
                    Rp {{ number_format($totalBiaya, 0, ',', '.') }}
                </span>
            </div>
            <div class="flex justify-between items-center">
                <span class="font-bold">Total Pengklaim</span>
                <span class="border border-gray-500 px-4 py-1 text-center bg-white min-w-[120px] font-bold">
                    {{ count($claims) }} Orang
                </span>
            </div>
        </div>
    </div>

</body>
</html>