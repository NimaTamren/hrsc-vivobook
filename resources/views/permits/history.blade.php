<x-app-layout>
    <x-slot name="header">
        {{-- REVISI MOBILE: flex-col di HP (tumpuk atas bawah), sm:flex-row (sejajar) di layar lebih besar --}}
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Riwayat Surat Jalan') }}
            </h2>
            {{-- REVISI MOBILE: Tombol lebar penuh di HP (w-full), menyesuaikan isi di layar besar (sm:w-auto) --}}
            <a href="{{ route('permits.create') }}"
                class="w-full sm:w-auto text-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow text-sm transition">
                + Buat Surat Baru
            </a>
        </div>
    </x-slot>

    {{-- REVISI MOBILE: Kurangi padding atas-bawah (py-4) di HP --}}
    <div class="py-4 md:py-12">
        {{-- REVISI MOBILE: Tambahkan px-4 agar konten tidak terlalu mepet tepi layar HP --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 px-4 sm:px-0">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 md:p-6">

                {{-- Search Box --}}
                {{-- REVISI MOBILE: Input dan tombol numpuk di HP, sejajar di tablet --}}
                <form method="GET" action="{{ route('permits.history') }}"
                    class="mb-4 md:mb-6 flex flex-col sm:flex-row gap-3">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari Nomor Surat / Kontraktor..."
                        class="border-gray-300 rounded-md shadow-sm w-full md:w-1/3">
                    <button type="submit"
                        class="w-full sm:w-auto bg-gray-800 text-white px-6 py-2 rounded-md hover:bg-gray-700 transition">Cari</button>
                </form>

                {{-- Tabel --}}
                {{-- REVISI MOBILE: Tambahkan border dan rounded-lg agar tabel yang bisa di-scroll terlihat rapi batasnya --}}
                <div class="overflow-x-auto border border-gray-200 rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            {{-- REVISI MOBILE: whitespace-nowrap agar judul kolom tidak turun ke bawah/penyok --}}
                            <tr class="whitespace-nowrap">
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tanggal & Waktu</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nomor Surat</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Kontraktor</th>
                                <th
                                    class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Jumlah Orang</th>
                                <th
                                    class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($histories as $history)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ $history->created_at->format('d M Y') }}<br>
                                        <span
                                            class="text-xs text-gray-400">{{ $history->created_at->format('H:i') }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                        {{ $history->letter_reference }}
                                        <div class="text-xs font-normal text-gray-500 mt-1">{{ $history->type }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        {{ $history->contractor_name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span
                                            class="bg-indigo-100 text-indigo-800 text-xs px-3 py-1 rounded-full font-bold">
                                            {{ $history->total_people }} Orang
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <a href="{{ route('permits.print', ['ref' => $history->letter_reference]) }}"
                                            target="_blank"
                                            class="inline-block text-indigo-600 hover:text-indigo-900 bg-indigo-50 px-3 py-2 rounded-lg hover:bg-indigo-100 transition border border-indigo-200">
                                            📄 Cetak Ulang
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-gray-400 italic">
                                        Belum ada riwayat surat jalan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Links --}}
                {{-- REVISI MOBILE: Bungkus dengan overflow-x-auto agar navigasi page yang panjang tidak merusak layar --}}
                <div class="mt-4 overflow-x-auto">
                    {{ $histories->withQueryString()->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
