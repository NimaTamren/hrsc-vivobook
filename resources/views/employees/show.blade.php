<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 sm:gap-0">
            <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
                {{ __('Riwayat Data Pegawai') }}
            </h2>
            <a href="{{ route('employees.index') }}"
                class="w-full sm:w-auto bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded shadow flex items-center justify-center gap-2 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- KARTU PROFIL SINGKAT --}}
            <div
                class="bg-white overflow-hidden shadow-sm rounded-xl sm:rounded-lg p-4 sm:p-6 flex flex-col md:flex-row items-center md:items-stretch gap-4 sm:gap-6 border-l-4 border-indigo-500">

                <div class="flex-shrink-0 h-20 w-20 sm:h-24 sm:w-24 mt-2 md:mt-0">
                    @if ($employee->photo_path)
                        <img class="h-20 w-20 sm:h-24 sm:w-24 rounded-full object-cover border-4 border-gray-100 shadow-sm"
                            src="{{ asset($employee->photo_path) }}" alt="Foto Pegawai">
                    @else
                        <div
                            class="h-20 w-20 sm:h-24 sm:w-24 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-xs sm:text-sm border-4 border-gray-100 shadow-sm font-medium">
                            No Pic
                        </div>
                    @endif
                </div>

                <div class="flex-1 text-center md:text-left w-full">
                    <h3 class="text-xl sm:text-2xl font-bold text-gray-900">{{ $employee->name }}</h3>
                    <p class="text-xs sm:text-sm text-gray-500 font-mono mb-3">NIK: {{ $employee->nik }} | ID:
                        {{ $employee->no_id }}</p>

                    <div
                        class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm bg-gray-50 p-3 rounded-lg border md:bg-transparent md:p-0 md:border-0 md:rounded-none">
                        <div class="flex flex-col md:block"><span
                                class="font-semibold text-gray-700 text-xs md:text-sm">Jabatan:</span> <span
                                class="text-gray-800">{{ $employee->position }}</span></div>
                        <div class="flex flex-col md:block"><span
                                class="font-semibold text-gray-700 text-xs md:text-sm">Departemen:</span> <span
                                class="text-gray-800">{{ $employee->department ?? '-' }}</span></div>
                        <div class="flex flex-col md:block"><span
                                class="font-semibold text-gray-700 text-xs md:text-sm">Lokasi:</span> <span
                                class="text-gray-800">{{ $employee->office_location ?? '-' }}</span></div>
                        <div class="flex flex-col md:block"><span
                                class="font-semibold text-gray-700 text-xs md:text-sm">Kontraktor:</span> <span
                                class="text-gray-800">{{ $employee->contractor->name ?? '-' }}</span></div>
                    </div>
                </div>

                <div
                    class="w-full md:w-auto text-center bg-indigo-50 md:bg-gray-50 p-3 sm:p-4 rounded-lg border border-indigo-100 md:border-gray-200 flex flex-col justify-center">
                    <p class="text-[10px] sm:text-xs text-gray-500 uppercase font-bold tracking-wider">Tgl Masuk</p>
                    <p class="text-base sm:text-lg font-extrabold text-indigo-700 mt-0.5">
                        {{ $employee->join_date ? \Carbon\Carbon::parse($employee->join_date)->format('d M Y') : '-' }}
                    </p>
                </div>
            </div>

            {{-- LOGIKA GROUPING --}}
            @php
                $groupedHistories = $histories->groupBy(function ($item) {
                    return \Carbon\Carbon::parse($item->created_at)->format('Y-m-d H:i');
                });
            @endphp

            {{-- KARTU TIMELINE HISTORY --}}
            <div class="bg-white overflow-hidden shadow-sm rounded-xl sm:rounded-lg p-4 sm:p-6">
                <h3 class="text-base sm:text-lg font-bold text-gray-800 mb-6 flex items-center gap-2 border-b pb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6 text-blue-500" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Timeline Perjalanan Karir & Mutasi Data
                </h3>

                @if ($groupedHistories->isEmpty())
                    <div
                        class="text-center py-8 text-gray-500 italic bg-gray-50 rounded-lg border border-dashed text-sm">
                        Belum ada riwayat perubahan data untuk pegawai ini.
                    </div>
                @else
                    <div class="relative border-l-2 border-blue-200 ml-2 sm:ml-4 md:ml-6 space-y-6 sm:space-y-8 mt-2">
                        @foreach ($groupedHistories as $timeKey => $changes)
                            <div class="relative pl-5 sm:pl-6 md:pl-8">

                                {{-- Ikon Lingkaran Timeline --}}
                                @if ($changes->first()->changed_field === 'Pendaftaran')
                                    <div
                                        class="absolute w-3.5 h-3.5 sm:w-4 sm:h-4 bg-green-500 rounded-full -left-[8.5px] sm:-left-[9px] top-1.5 ring-4 ring-green-100">
                                    </div>
                                @else
                                    <div
                                        class="absolute w-3.5 h-3.5 sm:w-4 sm:h-4 bg-blue-500 rounded-full -left-[8.5px] sm:-left-[9px] top-1.5 ring-4 ring-blue-100">
                                    </div>
                                @endif

                                {{-- Waktu Aksi Dilakukan --}}
                                <div
                                    class="text-[11px] sm:text-xs font-bold text-gray-500 mb-2 bg-white inline-block pr-3">
                                    {{ \Carbon\Carbon::parse($timeKey)->format('d F Y - H:i') }} WIB
                                </div>

                                {{-- Kotak Konten Aksi --}}
                                <div class="bg-gray-50 border border-gray-200 p-3 sm:p-4 rounded-lg shadow-sm">
                                    @if ($changes->first()->changed_field === 'Pendaftaran')
                                        <h4 class="font-bold text-gray-800 text-sm mb-1">Registrasi Awal</h4>
                                        <p
                                            class="text-xs sm:text-sm text-green-700 font-medium flex items-center gap-1.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            {{ $changes->first()->new_value }}
                                        </p>
                                    @else
                                        <h4 class="font-bold text-blue-700 text-xs sm:text-sm mb-3 border-b pb-2">
                                            Pembaruan Data</h4>
                                        <div class="flex flex-col gap-2.5">
                                            @foreach ($changes as $history)
                                                <div
                                                    class="flex flex-col lg:flex-row lg:items-center text-xs sm:text-sm bg-white p-2.5 sm:p-3 rounded border border-gray-100 shadow-sm gap-2 lg:gap-0">

                                                    <div
                                                        class="lg:w-1/3 font-semibold text-gray-600 bg-gray-50 p-1 lg:bg-transparent lg:p-0 rounded">
                                                        {{ $history->changed_field }}
                                                    </div>

                                                    <div class="lg:w-2/3 flex items-center gap-2 sm:gap-3 w-full">
                                                        <span class="text-gray-400 line-through truncate flex-1"
                                                            title="{{ $history->old_value ?: '(Kosong)' }}">
                                                            {{ $history->old_value ?: '(Kosong)' }}
                                                        </span>
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                            class="h-3.5 w-3.5 sm:h-4 sm:w-4 text-blue-500 flex-shrink-0"
                                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                                        </svg>
                                                        <span
                                                            class="text-green-600 font-bold truncate flex-1 text-right lg:text-left"
                                                            title="{{ $history->new_value ?: '(Kosong)' }}">
                                                            {{ $history->new_value ?: '(Kosong)' }}
                                                        </span>
                                                    </div>

                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
