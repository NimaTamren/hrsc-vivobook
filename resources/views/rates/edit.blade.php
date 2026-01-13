<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Bulk Edit: {{ $period->name }}</h2>
            <a href="{{ route('rates.index') }}" class="text-gray-500 text-sm hover:underline">Kembali</a>
        </div>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="py-8">
        <form action="{{ route('rates.update', $period->id) }}" method="POST" id="bulkEditForm">
            @csrf @method('PUT')

            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

                <div
                    class="sticky top-0 z-40 bg-gray-100 py-4 flex justify-between items-center shadow-sm px-4 rounded-b-lg border-b border-gray-200">
                    <span class="text-sm text-gray-600 flex items-center">
                        <svg class="w-4 h-4 mr-1 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                clip-rule="evenodd" />
                        </svg>
                        Pastikan harga sudah benar sebelum disimpan.
                    </span>
                    <div class="flex gap-3">
                        <a href="{{ route('rates.index') }}"
                            class="bg-gray-500 text-white px-6 py-2 rounded font-bold hover:bg-gray-600 transition">Batal</a>
                        <button type="button" id="btn-save-confirm"
                            class="bg-blue-600 text-white px-8 py-2 rounded font-bold hover:bg-blue-700 shadow-lg transition transform hover:scale-105">
                            SIMPAN PERUBAHAN
                        </button>
                    </div>
                </div>

                <div class="bg-white shadow rounded-lg overflow-hidden border-t-4 border-green-500">
                    <div class="bg-green-100 p-3 font-bold text-green-800 flex items-center">
                        🌾 HARVESTING (Boleh IN & OUT)
                    </div>
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-500">
                            <tr>
                                <th class="p-3 text-left w-1/3">Wilayah</th>
                                <th class="p-3 text-left w-1/3">Harga IN</th>
                                <th class="p-3 text-left w-1/3">Harga OUT</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($harvestingRates as $rate)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="p-3 font-bold text-gray-700">{{ $rate->origin }}</td>
                                    <td class="p-3">
                                        <div class="flex items-center">
                                            <span class="text-gray-400 mr-2">Rp</span>
                                            <input type="number" name="rates[{{ $rate->id }}][amount_in]"
                                                value="{{ $rate->amount_in }}"
                                                class="border-gray-300 rounded focus:ring-green-500 w-full font-mono text-right transition focus:scale-105">
                                        </div>
                                    </td>
                                    <td class="p-3">
                                        <div class="flex items-center">
                                            <span class="text-gray-400 mr-2">Rp</span>
                                            <input type="number" name="rates[{{ $rate->id }}][amount_out]"
                                                value="{{ $rate->amount_out }}"
                                                class="border-gray-300 rounded focus:ring-green-500 w-full font-mono text-right transition focus:scale-105">
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="bg-white shadow rounded-lg overflow-hidden border-t-4 border-yellow-500">
                    <div class="bg-yellow-100 p-3 font-bold text-yellow-800 flex items-center">
                        🌱 PLANTATION (Hanya IN - OUT Otomatis 0)
                    </div>
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-500">
                            <tr>
                                <th class="p-3 text-left w-1/3">Wilayah</th>
                                <th class="p-3 text-left w-1/3">Harga IN</th>
                                <th class="p-3 text-left w-1/3">Harga OUT</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($plantationRates as $rate)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="p-3 font-bold text-gray-700">{{ $rate->origin }}</td>
                                    <td class="p-3">
                                        <div class="flex items-center">
                                            <span class="text-gray-400 mr-2">Rp</span>
                                            <input type="number" name="rates[{{ $rate->id }}][amount_in]"
                                                value="{{ $rate->amount_in }}"
                                                class="border-gray-300 rounded focus:ring-yellow-500 w-full font-mono text-right transition focus:scale-105">
                                        </div>
                                    </td>
                                    <td class="p-3">
                                        <div class="flex items-center">
                                            <span class="text-gray-400 mr-2">Rp</span>
                                            <input type="number" name="rates[{{ $rate->id }}][amount_out]"
                                                value="0" readonly
                                                class="bg-gray-100 text-gray-400 border-gray-200 rounded w-full font-mono text-right cursor-not-allowed">
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            // LOGIKA SWEETALERT UNTUK UPDATE
            document.getElementById('btn-save-confirm').addEventListener('click', function() {
                Swal.fire({
                    title: 'Simpan Perubahan Harga?',
                    text: "Data lama akan otomatis diarsipkan sebagai backup.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6', // Warna Biru
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Simpan & Update!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Submit Form secara manual jika user klik YA
                        document.getElementById('bulkEditForm').submit();
                    }
                })
            });
        </script>
    @endpush
</x-app-layout>
