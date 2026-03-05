<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Record Data Klaim Transport') }}
        </h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="py-12">
        <div class="max-w-[100rem] mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-4">
                <a href="{{ route('claims.index') }}" class="text-blue-600 hover:underline font-bold flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali ke Form Input
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg border-t-4 border-blue-500">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    {{-- Form Filter --}}
                    <form method="GET" action="{{ route('claims.record') }}" class="mb-6 flex gap-4 items-end bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Mulai Tanggal</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}" class="border-gray-300 focus:ring-blue-500 rounded-md shadow-sm text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Sampai Tanggal</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}" class="border-gray-300 focus:ring-blue-500 rounded-md shadow-sm text-sm">
                        </div>
                        <div>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm transition">
                                Filter Data
                            </button>
                            @if(request()->has('start_date'))
                                <a href="{{ route('claims.record') }}" class="ml-2 text-red-600 hover:underline text-sm font-bold">Reset</a>
                            @endif
                        </div>
                    </form>

                    {{-- FORM UNTUK CETAK CHECKBOX (TARGET BLANK = TAB BARU) --}}
                    <form action="{{ route('claims.print_selected') }}" method="POST" target="_blank" id="form-print-batch">
                        @csrf

                        <div class="flex justify-between items-center mb-4">
                            <h3 class="font-bold text-gray-700">Daftar Klaim</h3>
                            <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-yellow-900 font-bold py-2 px-6 rounded-lg shadow flex items-center transition">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                CETAK DATA TERPILIH
                            </button>
                        </div>

                        {{-- Tabel Data ala Excel --}}
                        <div class="overflow-x-auto rounded-lg border border-gray-200">
                            <table class="min-w-full divide-y divide-gray-200 text-sm whitespace-nowrap">
                                <thead class="bg-gray-800 text-white">
                                    <tr>
                                        <th class="px-4 py-3 text-center border-r border-gray-700 w-10">
                                            <input type="checkbox" id="selectAll" class="rounded border-gray-400 text-blue-600 focus:ring-blue-500">
                                        </th>
                                        <th class="px-4 py-3 text-left font-semibold uppercase tracking-wider border-r border-gray-700">Nomor ID</th>
                                        <th class="px-4 py-3 text-left font-semibold uppercase tracking-wider border-r border-gray-700">NIK</th>
                                        <th class="px-4 py-3 text-left font-semibold uppercase tracking-wider border-r border-gray-700">Nama</th>
                                        <th class="px-4 py-3 text-left font-semibold uppercase tracking-wider border-r border-gray-700">Jenis Kelamin</th>
                                        <th class="px-4 py-3 text-left font-semibold uppercase tracking-wider border-r border-gray-700">Tgl Lahir</th>
                                        <th class="px-4 py-3 text-center font-semibold uppercase tracking-wider border-r border-gray-700">Usia</th>
                                        <th class="px-4 py-3 text-left font-semibold uppercase tracking-wider border-r border-gray-700">Tgl Masuk</th>
                                        <th class="px-4 py-3 text-left font-semibold uppercase tracking-wider border-r border-gray-700">Provinsi</th>
                                        <th class="px-4 py-3 text-left font-semibold uppercase tracking-wider border-r border-gray-700">Office Location</th>
                                        <th class="px-4 py-3 text-left font-semibold uppercase tracking-wider border-r border-gray-700">Kontraktor</th>
                                        <th class="px-4 py-3 text-left font-semibold uppercase tracking-wider border-r border-gray-700 bg-yellow-600">Area Klaim</th>
                                        <th class="px-4 py-3 text-right font-semibold uppercase tracking-wider border-r border-gray-700 bg-yellow-600">Biaya</th>
                                        <th class="px-4 py-3 text-center font-semibold uppercase tracking-wider border-r border-gray-700 bg-yellow-600">Tgl Pengajuan</th>
                                        <th class="px-4 py-3 text-center font-semibold uppercase tracking-wider bg-yellow-600">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse ($claims as $claim)
                                        @php
                                            $dob = $claim->employee->birth_date ?? $claim->employee->date_of_birth;
                                            $age = $dob ? \Carbon\Carbon::parse($dob)->age : '-';
                                        @endphp
                                        <tr class="hover:bg-blue-50 transition cursor-pointer row-clickable">
                                            <td class="px-4 py-2 border-r border-gray-200 text-center">
                                                <input type="checkbox" name="claim_ids[]" value="{{ $claim->id }}" class="claim-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                            </td>
                                            <td class="px-4 py-2 border-r border-gray-200">{{ $claim->employee->no_id ?? '-' }}</td>
                                            <td class="px-4 py-2 border-r border-gray-200">{{ $claim->employee->nik }}</td>
                                            <td class="px-4 py-2 border-r border-gray-200 font-bold text-gray-800">{{ $claim->employee->name }}</td>
                                            <td class="px-4 py-2 border-r border-gray-200">{{ $claim->employee->gender }}</td>
                                            <td class="px-4 py-2 border-r border-gray-200">{{ $dob ? \Carbon\Carbon::parse($dob)->format('d-M-y') : '-' }}</td>
                                            <td class="px-4 py-2 border-r border-gray-200 text-center">{{ $age }}</td>
                                            <td class="px-4 py-2 border-r border-gray-200">{{ $claim->employee->join_date ? \Carbon\Carbon::parse($claim->employee->join_date)->format('d-M-y') : '-' }}</td>
                                            <td class="px-4 py-2 border-r border-gray-200">{{ $claim->employee->province ?? '-' }}</td>
                                            <td class="px-4 py-2 border-r border-gray-200">{{ $claim->employee->office_location ?? '-' }}</td>
                                            <td class="px-4 py-2 border-r border-gray-200 text-xs">{{ $claim->employee->contractor->name ?? '-' }}</td>
                                            <td class="px-4 py-2 border-r border-gray-200 font-bold bg-yellow-50">{{ $claim->origin }}</td>
                                            <td class="px-4 py-2 border-r border-gray-200 text-right font-mono font-bold text-green-700 bg-yellow-50">Rp {{ number_format($claim->amount, 0, ',', '.') }}</td>
                                            <td class="px-4 py-2 border-r border-gray-200 text-center bg-yellow-50">{{ \Carbon\Carbon::parse($claim->date_claim)->format('d-M-y') }}</td>
                                            <td class="px-4 py-2 text-center bg-yellow-50 font-bold {{ $claim->type == 'CLAIM_IN' ? 'text-blue-600' : 'text-red-600' }}">
                                                {{ str_replace('_', ' ', $claim->type) }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="15" class="px-4 py-8 text-center text-gray-500 italic bg-gray-50">Belum ada data rekap klaim.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </form>
                    
                    {{-- Pagination --}}
                    <div class="mt-4">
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
                            text: 'Silakan centang minimal satu data pegawai untuk dicetak.'
                        });
                    }
                });
            });
        </script>
    @endpush
</x-app-layout>