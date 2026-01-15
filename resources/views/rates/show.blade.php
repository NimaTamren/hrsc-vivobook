<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Detail Arsip Harga</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('rates.index') }}" class="text-blue-600 hover:underline">← Kembali ke Data Aktif</a>
            </div>

            <div class="bg-white shadow-xl rounded-xl p-8 border-t-4 border-gray-600">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $period->name }}</h3>
                        <p class="text-gray-500">Diarsipkan pada: {{ $period->created_at->format('d F Y, H:i') }}</p>
                    </div>
                    <div class="bg-yellow-100 text-yellow-800 px-4 py-2 rounded text-sm font-bold">
                        MODE ARSIP (READ ONLY)
                    </div>
                </div>

                {{-- INFO CARA BACA --}}
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 text-sm text-blue-700">
                    <p><strong>Tips:</strong> Kolom yang berwarna <span
                            class="bg-yellow-100 px-1 border border-yellow-300">kuning</span> menandakan harga tersebut
                        <strong>BERBEDA</strong> dengan periode sebelumnya (Ada kenaikan/penurunan).
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    {{-- FOREACH UNTUK DUA DEPARTEMEN --}}
                    @foreach (['Harvesting' => $harvestingRates, 'Plantation' => $plantationRates] as $deptName => $rates)
                        @php
                            $bgHeader =
                                $deptName == 'Harvesting'
                                    ? 'bg-green-100 text-green-800'
                                    : 'bg-yellow-100 text-yellow-800';
                            $icon = $deptName == 'Harvesting' ? '🌾' : '🌱';
                        @endphp

                        <div class="border rounded-lg overflow-hidden">
                            <div class="{{ $bgHeader }} px-4 py-3 border-b flex items-center">
                                <span class="text-xl mr-2">{{ $icon }}</span>
                                <h4 class="font-bold">{{ $deptName }}</h4>
                            </div>
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50 text-gray-500 border-b">
                                    <tr>
                                        <th class="p-3 text-left">Wilayah</th>
                                        <th class="p-3 text-right">IN</th>
                                        <th class="p-3 text-right">OUT</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    @foreach ($rates as $rate)
                                        @php
                                            // LOGIC KOMPARASI
                                            $prevIn = $comparisonData[$deptName][$rate->origin]['in'] ?? null;
                                            $prevOut = $comparisonData[$deptName][$rate->origin]['out'] ?? null;

                                            // Cek apakah ada perubahan?
                                            $changedIn = $prevIn !== null && $prevIn != $rate->amount_in;
                                            $changedOut = $prevOut !== null && $prevOut != $rate->amount_out;
                                        @endphp

                                        <tr class="hover:bg-gray-50">
                                            <td class="p-3 font-bold">{{ $rate->origin }}</td>

                                            {{-- KOLOM IN --}}
                                            <td
                                                class="p-3 text-right font-mono {{ $changedIn ? 'bg-yellow-100' : '' }}">
                                                <div>Rp {{ number_format($rate->amount_in, 0, ',', '.') }}</div>
                                                @if ($changedIn)
                                                    <div class="text-[10px] text-red-600 line-through">
                                                        was: {{ number_format($prevIn, 0, ',', '.') }}
                                                    </div>
                                                @endif
                                            </td>

                                            {{-- KOLOM OUT --}}
                                            <td
                                                class="p-3 text-right font-mono {{ $changedOut ? 'bg-yellow-100' : '' }}">
                                                @if ($rate->amount_out == 0)
                                                    <span class="text-red-500 italic">Tidak Ditanggung</span>
                                                @else
                                                    <div>Rp {{ number_format($rate->amount_out, 0, ',', '.') }}</div>
                                                @endif

                                                @if ($changedOut)
                                                    <div class="text-[10px] text-red-600 line-through">
                                                        was:
                                                        {{ $prevOut == 0 ? '0' : number_format($prevOut, 0, ',', '.') }}
                                                    </div>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
