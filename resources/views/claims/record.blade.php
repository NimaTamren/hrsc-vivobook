<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Record Data Klaim Transport') }}
        </h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="py-6 md:py-12 bg-gray-50 min-h-screen">
        <div class="max-w-[100rem] mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <div class="mb-4">
                <a href="{{ route('claims.index') }}"
                    class="text-blue-600 hover:text-blue-800 hover:underline font-bold flex items-center w-fit px-2 py-1 rounded transition-colors">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Form Input
                </a>
            </div>

            <div class="bg-white shadow-md sm:rounded-xl border-t-4 border-blue-600 overflow-hidden">
                <div class="p-4 sm:p-6 bg-white">

                    {{-- Form Filter (Responsive: Stack vertikal di HP, sejajar di Desktop) --}}
                    <form method="GET" action="{{ route('claims.record') }}"
                        class="mb-6 flex flex-col sm:flex-row gap-4 sm:items-end bg-blue-50/50 p-4 sm:p-5 rounded-xl border border-blue-100 shadow-sm">
                        <div class="w-full sm:w-auto">
                            <label
                                class="block text-[11px] font-extrabold text-gray-500 uppercase mb-1.5 tracking-wider">Mulai
                                Tanggal</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}"
                                class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg shadow-sm text-sm font-medium">
                        </div>
                        <div class="w-full sm:w-auto">
                            <label
                                class="block text-[11px] font-extrabold text-gray-500 uppercase mb-1.5 tracking-wider">Sampai
                                Tanggal</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}"
                                class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg shadow-sm text-sm font-medium">
                        </div>
                        <div class="w-full sm:w-auto flex flex-col sm:flex-row gap-2 mt-2 sm:mt-0">
                            <button type="submit"
                                class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-lg text-sm shadow transition-colors flex justify-center items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
                                    </path>
                                </svg>
                                Filter Data
                            </button>
                            @if (request()->has('start_date'))
                                <a href="{{ route('claims.record') }}"
                                    class="w-full sm:w-auto bg-gray-100 hover:bg-red-50 text-red-600 hover:text-red-700 border border-gray-200 hover:border-red-200 py-2.5 px-4 rounded-lg text-sm font-bold text-center transition-colors">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>

                    {{-- FORM UNTUK CETAK CHECKBOX --}}
                    <form action="{{ route('claims.print_selected') }}" method="POST" target="_blank"
                        id="form-print-batch">
                        @csrf

                        {{-- Header Tabel & Tombol Cetak (Responsive: Stack vertikal di HP) --}}
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
                            <h3
                                class="font-bold text-gray-800 text-lg flex items-center border-l-4 border-yellow-500 pl-3">
                                Daftar Rekap Klaim
                            </h3>
                            <button type="submit"
                                class="w-full sm:w-auto bg-yellow-500 hover:bg-yellow-600 text-yellow-900 font-extrabold py-2.5 px-6 rounded-lg shadow-md flex items-center justify-center transition-transform active:scale-95">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                                    </path>
                                </svg>
                                CETAK DATA TERPILIH
                            </button>
                        </div>

                        {{-- Tabel Data (Scrollable horizontal) --}}
                        <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
                            <table class="min-w-full divide-y divide-gray-200 text-sm whitespace-nowrap">
                                <thead class="bg-gray-800 text-white">
                                    <tr>
                                        <th class="px-4 py-3 text-center border-r border-gray-700 w-10">
                                            <input type="checkbox" id="selectAll"
                                                class="rounded border-gray-400 text-blue-600 focus:ring-blue-500 w-4 h-4 cursor-pointer">
                                        </th>
                                        <th
                                            class="px-4 py-3 text-left font-semibold uppercase tracking-wider border-r border-gray-700 text-[11px]">
                                            Nomor ID</th>
                                        <th
                                            class="px-4 py-3 text-left font-semibold uppercase tracking-wider border-r border-gray-700 text-[11px]">
                                            NIK</th>
                                        <th
                                            class="px-4 py-3 text-left font-semibold uppercase tracking-wider border-r border-gray-700 text-[11px]">
                                            Nama</th>
                                        <th
                                            class="px-4 py-3 text-left font-semibold uppercase tracking-wider border-r border-gray-700 text-[11px]">
                                            L/P</th>
                                        <th
                                            class="px-4 py-3 text-left font-semibold uppercase tracking-wider border-r border-gray-700 text-[11px]">
                                            Tgl Lahir</th>
                                        <th
                                            class="px-4 py-3 text-center font-semibold uppercase tracking-wider border-r border-gray-700 text-[11px]">
                                            Usia</th>
                                        <th
                                            class="px-4 py-3 text-left font-semibold uppercase tracking-wider border-r border-gray-700 text-[11px]">
                                            Tgl Masuk</th>
                                        <th
                                            class="px-4 py-3 text-left font-semibold uppercase tracking-wider border-r border-gray-700 text-[11px]">
                                            Provinsi</th>
                                        <th
                                            class="px-4 py-3 text-left font-semibold uppercase tracking-wider border-r border-gray-700 text-[11px]">
                                            Office</th>
                                        <th
                                            class="px-4 py-3 text-left font-semibold uppercase tracking-wider border-r border-gray-700 text-[11px]">
                                            Kontraktor</th>
                                        <th
                                            class="px-4 py-3 text-left font-semibold uppercase tracking-wider border-r border-gray-700 bg-yellow-600 text-[11px]">
                                            Area Klaim</th>
                                        <th
                                            class="px-4 py-3 text-right font-semibold uppercase tracking-wider border-r border-gray-700 bg-yellow-600 text-[11px]">
                                            Biaya</th>
                                        <th
                                            class="px-4 py-3 text-center font-semibold uppercase tracking-wider border-r border-gray-700 bg-yellow-600 text-[11px]">
                                            Tgl Pengajuan</th>
                                        <th
                                            class="px-4 py-3 text-center font-semibold uppercase tracking-wider bg-yellow-600 text-[11px]">
                                            Jenis</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse ($claims as $claim)
                                        @php
                                            $dob = $claim->employee->birth_date ?? $claim->employee->date_of_birth;
                                            $age = $dob ? \Carbon\Carbon::parse($dob)->age : '-';
                                        @endphp
                                        <tr class="hover:bg-blue-50 transition cursor-pointer row-clickable group">
                                            <td class="px-4 py-3 border-r border-gray-100 text-center">
                                                <input type="checkbox" name="claim_ids[]" value="{{ $claim->id }}"
                                                    class="claim-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-4 h-4 cursor-pointer">
                                            </td>
                                            <td class="px-4 py-3 border-r border-gray-100 font-mono text-gray-600">
                                                {{ $claim->employee->no_id ?? '-' }}</td>
                                            <td
                                                class="px-4 py-3 border-r border-gray-100 font-mono text-gray-500 text-xs">
                                                {{ $claim->employee->nik }}</td>
                                            <td
                                                class="px-4 py-3 border-r border-gray-100 font-bold text-gray-800 uppercase">
                                                {{ $claim->employee->name }}</td>
                                            <td
                                                class="px-4 py-3 border-r border-gray-100 text-center font-bold text-gray-600">
                                                {{ substr($claim->employee->gender ?? '-', 0, 1) }}</td>
                                            <td class="px-4 py-3 border-r border-gray-100 text-gray-600">
                                                {{ $dob ? \Carbon\Carbon::parse($dob)->format('d-M-y') : '-' }}</td>
                                            <td class="px-4 py-3 border-r border-gray-100 text-center font-medium">
                                                {{ $age }}</td>
                                            <td class="px-4 py-3 border-r border-gray-100 text-gray-600">
                                                {{ $claim->employee->join_date ? \Carbon\Carbon::parse($claim->employee->join_date)->format('d-M-y') : '-' }}
                                            </td>
                                            <td class="px-4 py-3 border-r border-gray-100 font-medium">
                                                {{ $claim->employee->province ?? '-' }}</td>
                                            <td class="px-4 py-3 border-r border-gray-100 text-gray-700">
                                                {{ $claim->employee->office_location ?? '-' }}</td>
                                            <td class="px-4 py-3 border-r border-gray-100 text-xs text-gray-600 max-w-[150px] truncate"
                                                title="{{ $claim->employee->contractor->name ?? '-' }}">
                                                {{ $claim->employee->contractor->name ?? '-' }}</td>
                                            <td
                                                class="px-4 py-3 border-r border-gray-100 font-bold bg-yellow-50/50 text-gray-800">
                                                {{ $claim->origin }}</td>
                                            <td
                                                class="px-4 py-3 border-r border-gray-100 text-right font-mono font-bold text-green-700 bg-yellow-50/50">
                                                Rp {{ number_format($claim->amount, 0, ',', '.') }}</td>
                                            <td
                                                class="px-4 py-3 border-r border-gray-100 text-center bg-yellow-50/50 text-gray-700">
                                                {{ \Carbon\Carbon::parse($claim->date_claim)->format('d-M-y') }}</td>
                                            <td
                                                class="px-4 py-3 text-center bg-yellow-50/50 font-bold {{ $claim->type == 'CLAIM_IN' ? 'text-blue-600' : 'text-red-600' }}">
                                                {{ $claim->type == 'CLAIM_IN' ? 'IN' : 'OUT' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="15"
                                                class="px-4 py-12 text-center text-gray-500 italic bg-gray-50">
                                                <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                    </path>
                                                </svg>
                                                Belum ada data rekap klaim yang sesuai.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </form>

                    {{-- Pagination --}}
                    <div class="mt-6">
                        {{ $claims->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            $(document).ready(function() {
                // Logika Pilih Semua (Select All)
                $('#selectAll').change(function() {
                    $('.claim-checkbox').prop('checked', $(this).prop('checked'));
                });

                // Jika user mencentang baris tabel (klik di mana saja di baris tsb)
                $('.row-clickable').click(function(event) {
                    if (event.target.type !== 'checkbox') {
                        let checkbox = $(this).find(':checkbox');
                        checkbox.prop('checked', !checkbox.prop('checked'));

                        // Periksa apakah semua checkbox dicentang untuk update SelectAll
                        if ($('.claim-checkbox:checked').length == $('.claim-checkbox').length) {
                            $('#selectAll').prop('checked', true);
                        } else {
                            $('#selectAll').prop('checked', false);
                        }
                    }
                });

                // Validasi sebelum submit form
                $('#form-print-batch').on('submit', function(e) {
                    if ($('.claim-checkbox:checked').length === 0) {
                        e.preventDefault(); // Hentikan proses
                        Swal.fire({
                            icon: 'warning',
                            title: 'Pilih Data Dulu',
                            text: 'Silakan centang minimal satu baris data pegawai untuk dicetak.',
                            confirmButtonColor: '#3b82f6',
                        });
                    }
                });
            });
        </script>
    @endpush
</x-app-layout>
