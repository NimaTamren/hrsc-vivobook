<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Riwayat Data Pegawai') }}
            </h2>
            <a href="{{ route('employees.index') }}"
                class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded shadow flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- KARTU PROFIL SINGKAT --}}
            <div
                class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col md:flex-row items-center gap-6 border-l-4 border-indigo-500">
                <div class="flex-shrink-0 h-24 w-24">
                    @if ($employee->photo_path)
                        <img class="h-24 w-24 rounded-full object-cover border-4 border-gray-100 shadow"
                            src="{{ asset('storage/' . $employee->photo_path) }}" alt="Foto Pegawai">
                    @else
                        <div
                            class="h-24 w-24 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-sm border-4 border-gray-100 shadow">
                            No Pic
                        </div>
                    @endif
                </div>

                <div class="flex-1 text-center md:text-left">
                    <h3 class="text-2xl font-bold text-gray-900">{{ $employee->name }}</h3>
                    <p class="text-sm text-gray-500 font-mono mb-2">NIK: {{ $employee->nik }} | ID:
                        {{ $employee->no_id }}</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm mt-4">
                        <div><span class="font-semibold text-gray-700">Jabatan:</span> {{ $employee->position }}</div>
                        <div><span class="font-semibold text-gray-700">Departemen:</span>
                            {{ $employee->department ?? '-' }}</div>
                        <div><span class="font-semibold text-gray-700">Lokasi:</span>
                            {{ $employee->office_location ?? '-' }}</div>
                        <div><span class="font-semibold text-gray-700">Kontraktor:</span>
                            {{ $employee->contractor->name ?? '-' }}</div>
                    </div>
                </div>

                <div class="text-center bg-gray-50 p-4 rounded-lg border">
                    <p class="text-xs text-gray-500 uppercase font-semibold">Tgl Masuk</p>
                    <p class="text-lg font-bold text-indigo-600">
                        {{ $employee->join_date ? \Carbon\Carbon::parse($employee->join_date)->format('d M Y') : '-' }}
                    </p>
                </div>
            </div>

            {{-- KARTU TIMELINE HISTORY --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Timeline Perjalanan Karir & Perubahan Data
                </h3>

                @if ($histories->isEmpty())
                    <div class="text-center py-8 text-gray-500 italic bg-gray-50 rounded-lg border border-dashed">
                        Belum ada riwayat perubahan data untuk pegawai ini.
                    </div>
                @else
                    <div class="relative border-l-2 border-blue-200 ml-3 md:ml-6 space-y-8 mt-4">
                        @foreach ($histories as $index => $history)
                            <div class="relative pl-6 md:pl-8">
                                {{-- Ikon Lingkaran Timeline --}}
                                @if ($history->changed_field === 'Pendaftaran')
                                    <div
                                        class="absolute w-4 h-4 bg-green-500 rounded-full -left-[9px] top-1.5 ring-4 ring-green-100">
                                    </div>
                                @else
                                    <div
                                        class="absolute w-4 h-4 bg-blue-500 rounded-full -left-[9px] top-1.5 ring-4 ring-blue-100">
                                    </div>
                                @endif

                                {{-- Waktu Perubahan --}}
                                <div class="text-xs font-semibold text-gray-500 mb-1">
                                    {{ \Carbon\Carbon::parse($history->created_at)->format('d M Y - H:i') }} WIB
                                </div>

                                {{-- Kotak Konten Perubahan --}}
                                <div
                                    class="bg-gray-50 border border-gray-100 p-4 rounded-lg shadow-sm hover:shadow transition duration-200">
                                    <h4 class="font-bold text-gray-800 text-sm mb-2">
                                        Perubahan {{ $history->changed_field }}
                                    </h4>

                                    @if ($history->changed_field === 'Pendaftaran')
                                        <p class="text-sm text-green-700 font-medium flex items-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            {{ $history->new_value }}
                                        </p>
                                    @else
                                        <div class="flex flex-col md:flex-row md:items-center gap-2 text-sm">
                                            <div
                                                class="bg-red-50 text-red-700 px-3 py-1.5 rounded-md border border-red-100 line-through decoration-red-400">
                                                {{ $history->old_value ?: '(Kosong)' }}
                                            </div>

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="h-5 w-5 text-gray-400 hidden md:block" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                            </svg>

                                            <div
                                                class="bg-green-50 text-green-700 px-3 py-1.5 rounded-md border border-green-100 font-semibold">
                                                {{ $history->new_value ?: '(Kosong)' }}
                                            </div>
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
