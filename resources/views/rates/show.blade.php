<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Detail Arsip: {{ $period->name }}</h2>
            <a href="{{ route('rates.index') }}" class="text-gray-500 hover:text-gray-700 font-bold">← Kembali</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-200 border border-gray-300 rounded-xl p-8 opacity-90">
                <div class="text-center mb-8">
                    <span
                        class="bg-gray-600 text-white px-4 py-1 rounded-full text-sm font-bold uppercase tracking-widest">MODE
                        ARSIP (READ ONLY)</span>
                    <p class="mt-2 text-gray-600">Data ini adalah snapshot harga yang berlaku pada tanggal:
                        <b>{{ $period->created_at->format('d M Y') }}</b></p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div class="bg-white rounded shadow p-4">
                        <h4 class="font-bold text-gray-700 mb-4 border-b pb-2">🌾 HARVESTING</h4>
                        <table class="w-full text-sm text-gray-600">
                            @foreach ($harvestingRates as $rate)
                                <tr class="border-b last:border-0">
                                    <td class="py-2">{{ $rate->origin }}</td>
                                    <td class="py-2 text-right">Rp {{ number_format($rate->amount_in) }}</td>
                                    <td class="py-2 text-right">Rp {{ number_format($rate->amount_out) }}</td>
                                </tr>
                            @endforeach
                        </table>
                    </div>

                    <div class="bg-white rounded shadow p-4">
                        <h4 class="font-bold text-gray-700 mb-4 border-b pb-2">🌱 PLANTATION</h4>
                        <table class="w-full text-sm text-gray-600">
                            @foreach ($plantationRates as $rate)
                                <tr class="border-b last:border-0">
                                    <td class="py-2">{{ $rate->origin }}</td>
                                    <td class="py-2 text-right">Rp {{ number_format($rate->amount_in) }}</td>
                                    <td class="py-2 text-right italic text-gray-400">0</td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
