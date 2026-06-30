<x-app-layout>
    {{-- CSS KHUSUS UNTUK PRINT PDF --}}
    <style>
        @media print {

            /* Memaksa browser mencetak semua warna background dan grafik */
            body,
            .bg-blue-900,
            .bg-green-700,
            .bg-blue-800,
            .bg-white {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            /* Menyembunyikan elemen yang tidak perlu dicetak (tombol, sidebar, dll) */
            .no-print {
                display: none !important;
            }

            /* Menghilangkan bayangan dan menyesuaikan margin agar pas di kertas A4 */
            .shadow-md,
            .shadow-sm {
                box-shadow: none !important;
            }

            @page {
                size: landscape;
                /* Otomatis mengatur posisi kertas jadi memanjang */
                margin: 8mm;
            }

            /* Paksa grid tetap multi-kolom saat print (sebelumnya jatuh ke 1 kolom
               karena breakpoint responsive tidak selalu kebaca benar oleh print engine,
               itu yang bikin halamannya jadi panjang/3 halaman) */
            .print-grid-4 {
                display: grid !important;
                grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
                gap: 8px !important;
            }

            .print-grid-2 {
                display: grid !important;
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
                gap: 8px !important;
            }

            /* Perkecil keseluruhan halaman supaya konten yang biasanya 2-3 halaman
               bisa muat dalam 1 halaman cetak (zoom didukung baik di Chrome). */
            body {
                zoom: 65%;
            }

            .py-6,
            .sm\:py-12 {
                padding-top: 0 !important;
                padding-bottom: 0 !important;
            }

            .space-y-6>*+* {
                margin-top: 10px !important;
            }

            .p-6 {
                padding: 10px !important;
            }

            .mt-6 {
                margin-top: 10px !important;
            }
        }
    </style>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('DASHBOARD INFORMASI TENAGA KERJA') }}
            </h2>

            <div class="flex items-center gap-3 no-print">
                <span class="bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full shadow-sm">
                    Update TGL: {{ date('d-m-Y') }}
                </span>

                {{-- TOMBOL PRINT PDF --}}
                <button onclick="window.print()"
                    class="bg-gray-600 hover:bg-gray-700 text-white text-xs font-bold px-4 py-1.5 rounded-full shadow-md flex items-center gap-2 transition cursor-pointer border-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Print PDF
                </button>

                {{-- TOMBOL MANUAL SYNC --}}
                <form action="{{ route('dashboard.v2.sync') }}" method="POST" class="m-0 p-0">
                    @csrf
                    <button type="submit"
                        onclick="return confirm('Proses sinkronisasi lokasi dengan API akan memakan waktu beberapa detik. Lanjutkan?')"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-1.5 rounded-full shadow-md flex items-center gap-2 transition cursor-pointer border-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Sync Data Lokasi
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-6 sm:py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- NOTIFIKASI BERHASIL SYNC --}}
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm flex items-center justify-between"
                    role="alert">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        <p class="font-bold">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            {{-- ==========================================
                 FASE 1: ROW KARTU RINGKASAN ATAS
                 ========================================== --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 print-grid-4">

                {{-- KARTU 1: TOTAL TK --}}
                <div
                    class="bg-blue-900 rounded-xl shadow-md p-6 flex items-center justify-between border-b-4 border-blue-950 transform transition hover:scale-105">
                    <div class="text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 opacity-80" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path
                                d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z" />
                        </svg>
                    </div>
                    <div class="text-right">
                        <p class="text-blue-200 text-xs font-bold uppercase tracking-wider">Total Tenaga Kerja</p>
                        <h3 class="text-white text-3xl font-extrabold mt-1">{{ number_format($totalTK, 0, ',', '.') }}
                        </h3>
                    </div>
                </div>

                {{-- KARTU 2: PLANTATION (Logo Matahari/Alam) --}}
                <div
                    class="bg-white rounded-xl shadow-md p-6 flex items-center justify-between border-b-4 border-green-600 transform transition hover:scale-105">
                    <div class="bg-green-100 p-3 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div class="text-right">
                        <p class="text-green-700 text-xs font-bold uppercase tracking-wider">Plantation</p>
                        <h3 class="text-green-600 text-3xl font-extrabold mt-1">
                            {{ number_format($totalPlantation, 0, ',', '.') }}</h3>
                    </div>
                </div>

                {{-- KARTU 3: HARVESTING (Logo Karung/Hasil Panen) --}}
                <div
                    class="bg-white rounded-xl shadow-md p-6 flex items-center justify-between border-b-4 border-blue-600 transform transition hover:scale-105">
                    <div class="bg-blue-100 p-3 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                    <div class="text-right">
                        <p class="text-blue-700 text-xs font-bold uppercase tracking-wider">Harvesting</p>
                        <h3 class="text-blue-600 text-3xl font-extrabold mt-1">
                            {{ number_format($totalHarvesting, 0, ',', '.') }}</h3>
                    </div>
                </div>

                {{-- KARTU 4: LAINNYA (Logo Gedung/Office - Teks Ungu) --}}
                <div
                    class="bg-white rounded-xl shadow-md p-6 flex items-center justify-between border-b-4 border-purple-500 transform transition hover:scale-105">
                    <div class="bg-purple-100 p-3 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-500" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div class="text-right">
                        <p class="text-purple-600 text-xs font-bold uppercase tracking-wider">Dept. Lainnya</p>
                        <h3 class="text-purple-500 text-3xl font-extrabold mt-1">
                            {{ number_format($totalLainnya, 0, ',', '.') }}</h3>
                    </div>
                </div>

            </div>


            {{-- ==========================================
                 FASE 2: GRAFIK DONAT DEPARTEMEN
                 ========================================== --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6 print-grid-2">

                {{-- GRAFIK PLANTATION (TETAP SAMA) --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden lg:col-span-1">
                    <div class="bg-green-700 text-white px-4 py-3 font-bold text-sm flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        TK PLANTATION
                    </div>

                    <div
                        class="p-6 grid grid-cols-1 sm:grid-cols-3 items-center gap-6 divide-y sm:divide-y-0 sm:divide-x divide-gray-100">
                        {{-- Kiri: List Estate --}}
                        <div class="space-y-4 sm:pr-4">
                            <div class="flex justify-between items-center text-sm font-semibold border-b pb-2">
                                <span class="text-gray-600">ESTATE 1</span>
                                <span class="text-green-600">{{ $plantEstate1 }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm font-semibold border-b pb-2">
                                <span class="text-gray-600">ESTATE 2</span>
                                <span class="text-green-600">{{ $plantEstate2 }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm font-semibold border-b pb-2">
                                <span class="text-gray-600">ESTATE 3</span>
                                <span class="text-green-600">{{ $plantEstate3 }}</span>
                            </div>
                        </div>

                        {{-- Tengah: Chart Donat (Tetap) --}}
                        <div class="flex justify-center sm:px-4 py-4 sm:py-0">
                            <div class="w-36 h-36 relative">
                                <canvas id="chartPlantation"></canvas>
                                <div
                                    class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                    <span class="text-[10px] text-gray-500 font-bold leading-tight">TOTAL</span>
                                    <span
                                        class="text-lg font-extrabold text-gray-800 leading-tight">{{ number_format($totalPlantation, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Kanan: Status Finger (Tetap) --}}
                        <div class="space-y-3 sm:pl-4">
                            <div class="flex justify-between items-center text-sm border-b pb-1">
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 rounded-full bg-blue-600"></div><span
                                        class="font-semibold text-gray-700">Registrasi</span>
                                </div>
                                <span class="font-bold">{{ number_format($totalPlantation, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm border-b pb-1">
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 rounded-full bg-green-500"></div><span
                                        class="font-semibold text-gray-700">Sudah Finger</span>
                                </div>
                                <span class="font-bold">{{ number_format($plantSudahFinger, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 rounded-full bg-red-500"></div><span
                                        class="font-semibold text-gray-700">Belum Finger</span>
                                </div>
                                <span
                                    class="font-bold text-red-600">{{ number_format($plantBelumFinger, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- GRAFIK HARVESTING (REVISI ZONA -> ESTATE) --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden lg:col-span-1">
                    <div class="bg-blue-800 text-white px-4 py-3 font-bold text-sm flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        TK HARVESTING
                    </div>

                    <div
                        class="p-6 grid grid-cols-1 sm:grid-cols-3 items-center gap-6 divide-y sm:divide-y-0 sm:divide-x divide-gray-100">
                        {{-- Kiri: List Estate Harvesting --}}
                        <div class="space-y-4 sm:pr-4">
                            <div class="flex justify-between items-center text-sm font-semibold border-b pb-2">
                                <span class="text-gray-600">ESTATE 1</span>
                                <span class="text-blue-600">{{ $harvEstate1 }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm font-semibold border-b pb-2">
                                <span class="text-gray-600">ESTATE 2</span>
                                <span class="text-blue-600">{{ $harvEstate2 }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm font-semibold border-b pb-2">
                                <span class="text-gray-600">ESTATE 3</span>
                                <span class="text-blue-600">{{ $harvEstate3 }}</span>
                            </div>
                        </div>

                        {{-- Tengah: Chart Donat (Tetap) --}}
                        <div class="flex justify-center sm:px-4 py-4 sm:py-0">
                            <div class="w-36 h-36 relative">
                                <canvas id="chartHarvesting"></canvas>
                                <div
                                    class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                    <span class="text-[10px] text-gray-500 font-bold leading-tight">TOTAL</span>
                                    <span
                                        class="text-lg font-extrabold text-gray-800 leading-tight">{{ number_format($totalHarvesting, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Kanan: Status Finger (Tetap) --}}
                        <div class="space-y-3 sm:pl-4">
                            <div class="flex justify-between items-center text-sm border-b pb-1">
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 rounded-full bg-blue-600"></div><span
                                        class="font-semibold text-gray-700">Registrasi</span>
                                </div>
                                <span class="font-bold">{{ number_format($totalHarvesting, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm border-b pb-1">
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 rounded-full bg-green-500"></div><span
                                        class="font-semibold text-gray-700">Sudah Finger</span>
                                </div>
                                <span class="font-bold">{{ number_format($harvSudahFinger, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 rounded-full bg-red-500"></div><span
                                        class="font-semibold text-gray-700">Belum Finger</span>
                                </div>
                                <span
                                    class="font-bold text-red-600">{{ number_format($harvBelumFinger, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ==========================================
                 FASE 3: KOTAK DEMOGRAFI 
                 ========================================== --}}
            <div class="mt-6 shadow-sm rounded-xl overflow-hidden border border-gray-100">
                <div class="bg-blue-900 text-white px-6 py-4 font-bold text-base flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                        <path
                            d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z" />
                    </svg>
                    DEMOGRAFI TENAGA KERJA
                </div>

                <div
                    class="bg-white p-6 grid grid-cols-1 lg:grid-cols-2 gap-8 divide-y lg:divide-y-0 lg:divide-x divide-gray-200">

                    {{-- AREA UMUR --}}
                    <div class="pt-4 lg:pt-0 lg:pr-8 flex flex-col justify-between">
                        <div>
                            <h4
                                class="text-sm font-bold text-gray-700 mb-6 flex items-center gap-2 uppercase tracking-wide">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400"
                                    viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                                        clip-rule="evenodd" />
                                </svg>
                                Klasifikasi Usia Pekerja
                            </h4>

                            <div class="space-y-4">
                                @php
                                    // Hitung persentase umur
                                    $genZ = $demografiUmur->gen_z ?? 0;
                                    $pctGenZ = $totalTK > 0 ? round(($genZ / $totalTK) * 100, 1) : 0;

                                    $milenial = $demografiUmur->milenial ?? 0;
                                    $pctMilenial = $totalTK > 0 ? round(($milenial / $totalTK) * 100, 1) : 0;

                                    $genX = $demografiUmur->gen_x ?? 0;
                                    $pctGenX = $totalTK > 0 ? round(($genX / $totalTK) * 100, 1) : 0;

                                    $boomer = $demografiUmur->boomer ?? 0;
                                    $pctBoomer = $totalTK > 0 ? round(($boomer / $totalTK) * 100, 1) : 0;
                                @endphp

                                {{-- Bar 1: Gen Z --}}
                                <div class="flex items-center text-sm">
                                    <div class="w-1/3 flex items-center gap-2 text-gray-600">
                                        <div class="w-3 h-3 bg-green-600 rounded"></div> 18-29th (Gen Z)
                                    </div>
                                    <div class="w-1/2 px-2">
                                        <div class="w-full bg-gray-100 rounded-sm h-4">
                                            <div class="bg-green-600 h-4 rounded-sm"
                                                style="width: {{ $pctGenZ }}%"></div>
                                        </div>
                                    </div>
                                    <div class="w-1/6 text-right font-bold text-green-700">
                                        {{ number_format($genZ, 0, ',', '.') }} <span
                                            class="text-xs text-gray-400 font-normal">({{ $pctGenZ }}%)</span>
                                    </div>
                                </div>

                                {{-- Bar 2: Milenial --}}
                                <div class="flex items-center text-sm">
                                    <div class="w-1/3 flex items-center gap-2 text-gray-600">
                                        <div class="w-3 h-3 bg-blue-600 rounded"></div> 30-45th (Milenial)
                                    </div>
                                    <div class="w-1/2 px-2">
                                        <div class="w-full bg-gray-100 rounded-sm h-4">
                                            <div class="bg-blue-600 h-4 rounded-sm"
                                                style="width: {{ $pctMilenial }}%"></div>
                                        </div>
                                    </div>
                                    <div class="w-1/6 text-right font-bold text-blue-700">
                                        {{ number_format($milenial, 0, ',', '.') }} <span
                                            class="text-xs text-gray-400 font-normal">({{ $pctMilenial }}%)</span>
                                    </div>
                                </div>

                                {{-- Bar 3: Gen X --}}
                                <div class="flex items-center text-sm">
                                    <div class="w-1/3 flex items-center gap-2 text-gray-600">
                                        <div class="w-3 h-3 bg-yellow-500 rounded"></div> 46-61th (Gen X)
                                    </div>
                                    <div class="w-1/2 px-2">
                                        <div class="w-full bg-gray-100 rounded-sm h-4">
                                            <div class="bg-yellow-500 h-4 rounded-sm"
                                                style="width: {{ $pctGenX }}%"></div>
                                        </div>
                                    </div>
                                    <div class="w-1/6 text-right font-bold text-yellow-600">
                                        {{ number_format($genX, 0, ',', '.') }} <span
                                            class="text-xs text-gray-400 font-normal">({{ $pctGenX }}%)</span>
                                    </div>
                                </div>

                                {{-- Bar 4: Boomer --}}
                                <div class="flex items-center text-sm">
                                    <div class="w-1/3 flex items-center gap-2 text-gray-600">
                                        <div class="w-3 h-3 bg-purple-600 rounded"></div> 62-80th (Boomer)
                                    </div>
                                    <div class="w-1/2 px-2">
                                        <div class="w-full bg-gray-100 rounded-sm h-4">
                                            <div class="bg-purple-600 h-4 rounded-sm"
                                                style="width: {{ $pctBoomer }}%"></div>
                                        </div>
                                    </div>
                                    <div class="w-1/6 text-right font-bold text-purple-700">
                                        {{ number_format($boomer, 0, ',', '.') }} <span
                                            class="text-xs text-gray-400 font-normal">({{ $pctBoomer }}%)</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Total Bar Bawah UMUR --}}
                        <div
                            class="mt-8 bg-blue-50 py-2 px-4 flex justify-between font-bold text-blue-900 text-sm rounded border border-blue-100">
                            <span>TOTAL</span>
                            <span>{{ number_format($totalTK, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    {{-- AREA PROVINSI --}}
                    <div class="pt-4 lg:pt-0 lg:pl-8 flex flex-col justify-between">
                        <div>
                            <h4
                                class="text-sm font-bold text-gray-700 mb-6 flex items-center gap-2 uppercase tracking-wide">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400"
                                    viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                                        clip-rule="evenodd" />
                                </svg>
                                Top 7 Provinsi Pekerja
                            </h4>

                            <div class="space-y-4">
                                @forelse($demografiProvinsi as $prov)
                                    @php
                                        $pctProv = $totalTK > 0 ? round(($prov->total / $totalTK) * 100, 1) : 0;
                                    @endphp
                                    <div class="flex items-center text-sm">
                                        <div class="w-1/3 text-gray-600 truncate pr-2" title="{{ $prov->province }}">
                                            {{ $prov->province }}</div>
                                        <div class="w-1/2 px-2">
                                            <div class="w-full bg-gray-100 rounded-sm h-4">
                                                <div class="bg-blue-900 h-4 rounded-sm"
                                                    style="width: {{ $pctProv }}%"></div>
                                            </div>
                                        </div>
                                        <div class="w-1/6 text-right font-bold text-blue-900">
                                            {{ number_format($prov->total, 0, ',', '.') }} <span
                                                class="text-xs text-gray-400 font-normal">({{ $pctProv }}%)</span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center text-sm text-gray-400 py-4">Belum ada data provinsi.</div>
                                @endforelse
                            </div>
                        </div>

                        {{-- Total Bar Bawah PROVINSI --}}
                        <div
                            class="mt-8 bg-blue-50 py-2 px-4 flex justify-between font-bold text-blue-900 text-sm rounded border border-blue-100">
                            <span>TOTAL</span>
                            <span>{{ number_format($totalTK, 0, ',', '.') }}</span>
                        </div>
                    </div>

                </div>
            </div>
            {{-- Akhir Fase 3 --}}


            {{-- ==========================================
                 SCRIPT CHART.JS (HANYA UNTUK DONAT FASE 2)
                 ========================================== --}}
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const donutOptions = {
                        cutout: '70%',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return ' ' + context.label + ': ' + context.raw + ' Orang';
                                    }
                                }
                            }
                        }
                    };

                    new Chart(document.getElementById('chartPlantation'), {
                        type: 'doughnut',
                        data: {
                            labels: ['Sudah Finger', 'Belum Finger'],
                            datasets: [{
                                data: [{{ $plantSudahFinger }}, {{ $plantBelumFinger }}],
                                backgroundColor: ['#22c55e', '#ef4444'], // Green, Red
                                borderWidth: 0,
                                hoverOffset: 4
                            }]
                        },
                        options: donutOptions
                    });

                    new Chart(document.getElementById('chartHarvesting'), {
                        type: 'doughnut',
                        data: {
                            labels: ['Sudah Finger', 'Belum Finger'],
                            datasets: [{
                                data: [{{ $harvSudahFinger }}, {{ $harvBelumFinger }}],
                                backgroundColor: ['#22c55e', '#ef4444'], // Green, Red
                                borderWidth: 0,
                                hoverOffset: 4
                            }]
                        },
                        options: donutOptions
                    });
                });
            </script>

        </div>
    </div>
</x-app-layout>
