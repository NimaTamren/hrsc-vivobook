<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Manage Transport Rates</h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="py-12 pb-32">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">

            {{-- ALERT SUCCESS/ERROR --}}
            @if (session('success'))
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: "{{ session('success') }}",
                        timer: 3000,
                        showConfirmButton: false
                    });
                </script>
            @endif
            @if (session('error'))
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: "{{ session('error') }}"
                    });
                </script>
            @endif

            <div class="bg-white shadow-xl rounded-xl border-t-4 border-blue-600 p-8 relative">

                {{-- HEADER AREA --}}
                <div
                    class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 border-b pb-6 gap-4">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="relative flex h-3 w-3">
                                <span
                                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                            </span>
                            <h3 class="text-2xl font-bold text-gray-800">Harga Transport Aktif</h3>
                        </div>
                        <p class="text-gray-500 text-sm ml-5">Edit langsung di tabel & tekan Simpan.</p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        {{-- Tombol Lihat Surat PDF (Muncul jika ada file) --}}
                        @if ($activePeriod && $activePeriod->document_path)
                            <a href="{{ route('rates.document', $activePeriod->id) }}" target="_blank"
                                class="bg-red-50 text-red-600 border border-red-200 px-4 py-2 rounded-lg font-bold hover:bg-red-100 shadow-sm flex items-center transition">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                                    </path>
                                </svg>
                                LIHAT SURAT AKTIF (PDF)
                            </a>
                        @endif

                        @if ($activePeriod)
                            <button onclick="openModal()"
                                class="bg-indigo-600 text-white px-5 py-2 rounded-lg font-bold hover:bg-indigo-700 shadow flex items-center transition transform hover:scale-105">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                TAMBAH WILAYAH
                            </button>
                        @endif
                    </div>
                </div>

                @if ($activePeriod)
                    {{-- FORM EDIT INLINE (DITAMBAH ENCTYPE UNTUK UPLOAD FILE) --}}
                    <form action="{{ route('rates.update', $activePeriod->id) }}" method="POST" id="updateRatesForm"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        @if ($activePeriod->rates->count() > 0)
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                                {{-- HARVESTING TABLE --}}
                                <div class="border rounded-lg overflow-hidden shadow-sm">
                                    <div class="bg-green-100 px-4 py-3 border-b border-green-200">
                                        <h4 class="font-bold text-green-800 flex items-center"><span
                                                class="text-xl mr-2">🌾</span> HARVESTING</h4>
                                    </div>
                                    <table class="w-full text-sm">
                                        <thead class="bg-gray-50 text-gray-500 border-b">
                                            <tr>
                                                <th class="p-3 text-left">Wilayah</th>
                                                <th class="p-3 text-center w-32">IN (Rp)</th>
                                                <th class="p-3 text-center w-32">OUT (Rp)</th>
                                                <th class="p-3 w-10"></th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y">
                                            @foreach ($activePeriod->rates->where('department', 'Harvesting')->sortBy('origin') as $rate)
                                                <tr class="hover:bg-green-50 transition">
                                                    <td class="p-3 font-bold text-gray-700">{{ $rate->origin }}</td>
                                                    <td class="p-2">
                                                        <input type="number"
                                                            name="rates[{{ $rate->id }}][amount_in]"
                                                            value="{{ $rate->amount_in }}"
                                                            class="w-full text-right border-gray-300 rounded focus:ring-green-500 focus:border-green-500 text-sm font-mono">
                                                    </td>
                                                    <td class="p-2">
                                                        <input type="number"
                                                            name="rates[{{ $rate->id }}][amount_out]"
                                                            value="{{ $rate->amount_out }}"
                                                            class="w-full text-right border-gray-300 rounded focus:ring-green-500 focus:border-green-500 text-sm font-mono">
                                                    </td>
                                                    <td class="p-2 text-center">
                                                        <button type="button"
                                                            class="text-gray-300 hover:text-red-600 btn-delete-row"
                                                            data-id="{{ $rate->id }}"
                                                            data-origin="{{ $rate->origin }}">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                {{-- PLANTATION TABLE --}}
                                <div class="border rounded-lg overflow-hidden shadow-sm">
                                    <div class="bg-yellow-100 px-4 py-3 border-b border-yellow-200">
                                        <h4 class="font-bold text-yellow-800 flex items-center"><span
                                                class="text-xl mr-2">🌱</span> PLANTATION</h4>
                                    </div>
                                    <table class="w-full text-sm">
                                        <thead class="bg-gray-50 text-gray-500 border-b">
                                            <tr>
                                                <th class="p-3 text-left">Wilayah</th>
                                                <th class="p-3 text-center w-32">IN (Rp)</th>
                                                <th class="p-3 text-center w-32">OUT (Rp)</th>
                                                <th class="p-3 w-10"></th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y">
                                            @foreach ($activePeriod->rates->where('department', 'Plantation')->sortBy('origin') as $rate)
                                                <tr class="hover:bg-yellow-50 transition">
                                                    <td class="p-3 font-bold text-gray-700">{{ $rate->origin }}</td>
                                                    <td class="p-2">
                                                        <input type="number"
                                                            name="rates[{{ $rate->id }}][amount_in]"
                                                            value="{{ $rate->amount_in }}"
                                                            class="w-full text-right border-gray-300 rounded focus:ring-yellow-500 focus:border-yellow-500 text-sm font-mono">
                                                    </td>
                                                    <td class="p-2">
                                                        <div class="relative w-full">
                                                            <input type="number"
                                                                name="rates[{{ $rate->id }}][amount_out]"
                                                                value="{{ $rate->amount_out }}"
                                                                class="w-full text-right border-gray-300 rounded focus:ring-yellow-500 focus:border-yellow-500 text-sm font-mono relative z-10 transition-colors duration-200 {{ $rate->amount_out == 0 ? 'text-transparent bg-red-50 focus:text-gray-900 focus:bg-white' : 'text-gray-900 bg-white' }}"
                                                                placeholder="0" oninput="checkZero(this)"
                                                                onfocus="onFocusInput(this)" onblur="checkZero(this)">
                                                            <div
                                                                class="absolute inset-0 flex items-center justify-center pointer-events-none z-0 ghost-label {{ $rate->amount_out == 0 ? '' : 'hidden' }}">
                                                                <span
                                                                    class="text-[10px] font-extrabold text-red-400 uppercase tracking-widest">NON-KLAIM</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="p-2 text-center">
                                                        <button type="button"
                                                            class="text-gray-300 hover:text-red-600 btn-delete-row"
                                                            data-id="{{ $rate->id }}"
                                                            data-origin="{{ $rate->origin }}">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- STICKY FOOTER SAVE BUTTON + UPLOAD SURAT --}}
                            <div
                                class="fixed bottom-0 left-0 right-0 bg-white border-t p-4 shadow-[0_-5px_15px_rgba(0,0,0,0.1)] z-40 flex flex-col md:flex-row justify-between items-center md:px-20 gap-4">

                                {{-- Area Upload PDF --}}
                                <div class="flex items-center gap-3 w-full md:w-auto">
                                    <div class="bg-blue-50 p-2 rounded-lg border border-blue-200 w-full">
                                        <label
                                            class="block text-[10px] font-extrabold text-blue-800 uppercase tracking-wider mb-1">Lampirkan
                                            Surat (PDF)</label>
                                        <input type="file" name="document" accept=".pdf"
                                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer">
                                    </div>
                                </div>

                                {{-- Area Tombol Simpan --}}
                                <div class="flex items-center gap-4 w-full md:w-auto justify-end">
                                    <span class="text-gray-500 text-sm italic hidden md:block">Update harga & surat
                                        otomatis mengarsipkan data lama.</span>
                                    <button type="submit"
                                        class="w-full md:w-auto bg-blue-600 text-white font-bold py-3.5 px-8 rounded-full shadow-lg hover:bg-blue-700 transition transform hover:-translate-y-1 flex items-center justify-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4">
                                            </path>
                                        </svg>
                                        SIMPAN & UPDATE HARGA
                                    </button>
                                </div>
                            </div>
                        @else
                            <div
                                class="text-center py-12 bg-gray-50 rounded-lg border-dashed border-2 border-gray-300">
                                <p class="text-gray-600 font-semibold text-lg mb-1">Belum ada rute wilayah</p>
                                <p class="text-sm text-gray-500">Silakan klik tombol <b>TAMBAH WILAYAH</b> di atas
                                    untuk mulai memasukkan data harga.</p>
                            </div>
                        @endif
                    </form>

                    <form id="deleteForm" method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                @else
                    <div class="text-center py-10 bg-gray-50 rounded border-dashed border-2">Belum ada periode tarif
                        aktif.</div>
                @endif
            </div>

            {{-- HISTORY LIST DENGAN LINK DOKUMEN --}}
            @if ($historyPeriods->count() > 0)
                <div class="pb-10">
                    <h3 class="text-xl font-bold text-gray-700 mb-4 border-l-4 border-gray-500 pl-3">Riwayat Arsip
                        Harga (History)</h3>
                    <div class="bg-white rounded-lg shadow overflow-hidden border border-gray-200">
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm text-gray-600 whitespace-nowrap">
                                <thead class="bg-gray-800 text-white text-xs uppercase tracking-wider">
                                    <tr>
                                        <th class="p-4 text-left">Nama Arsip</th>
                                        <th class="p-4 text-center">Tanggal Arsip</th>
                                        <th class="p-4 text-center">Surat Pengesahan</th>
                                        <th class="p-4 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($historyPeriods as $hist)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="p-4 font-bold text-gray-800 flex items-center">
                                                <span
                                                    class="bg-gray-200 text-gray-600 px-2 py-1 rounded text-[10px] mr-3 font-extrabold">NON-AKTIF</span>
                                                {{ $hist->name }}
                                            </td>
                                            <td class="p-4 text-center">{{ $hist->created_at->format('d M Y - H:i') }}
                                            </td>

                                            {{-- Tombol Dokumen History --}}
                                            <td class="p-4 text-center">
                                                @if ($hist->document_path)
                                                    <a href="{{ route('rates.document', $hist->id) }}"
                                                        target="_blank" target="_blank"
                                                        class="inline-flex items-center text-red-600 hover:text-red-800 font-bold bg-red-50 px-3 py-1.5 rounded border border-red-100 hover:bg-red-100 transition">
                                                        <svg class="w-4 h-4 mr-1.5" fill="none"
                                                            stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                                                            </path>
                                                        </svg>
                                                        PDF
                                                    </a>
                                                @else
                                                    <span class="text-gray-400 italic text-xs">Tidak ada
                                                        lampiran</span>
                                                @endif
                                            </td>

                                            <td class="p-4 text-center">
                                                <a href="{{ route('rates.show', $hist->id) }}"
                                                    class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded hover:bg-gray-100 font-semibold text-[10px] text-gray-700 uppercase tracking-widest transition">
                                                    LIHAT & BANDINGKAN
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- MODAL TAMBAH WILAYAH --}}
    <div id="addRouteModal" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div
                class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form action="{{ route('rates.store_route') }}" method="POST">
                    @csrf
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-bold text-gray-900 mb-4 border-b pb-2">Tambah Wilayah Baru
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700">Departemen</label>
                                <select name="department"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                    <option value="Harvesting">Harvesting</option>
                                    <option value="Plantation">Plantation</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700">Nama Wilayah / Provinsi</label>
                                <input type="text" name="origin"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Contoh: Jawa Tengah" required>
                            </div>
                            <div class="grid grid-cols-2 gap-4 border-t pt-4 mt-2">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700">Tarif Kedatangan (IN)</label>
                                    <div class="mt-1 relative rounded-md shadow-sm">
                                        <div
                                            class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm">Rp</span>
                                        </div>
                                        <input type="number" name="amount_in"
                                            class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md font-mono"
                                            required>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700">Tarif Kepulangan (OUT)</label>
                                    <div class="mt-1 relative rounded-md shadow-sm">
                                        <div
                                            class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm">Rp</span>
                                        </div>
                                        <input type="number" name="amount_out"
                                            class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md font-mono"
                                            placeholder="0" required>
                                    </div>
                                    <p class="text-[10px] text-red-500 mt-1 font-bold">*Isi 0 jika Tidak Ditanggung</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 flex flex-col sm:flex-row-reverse gap-2">
                        <button type="submit"
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-6 py-2 bg-blue-600 text-base font-bold text-white hover:bg-blue-700 focus:outline-none sm:w-auto sm:text-sm transition">Simpan
                            Wilayah</button>
                        <button type="button" onclick="closeModal()"
                            class="w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-6 py-2 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 focus:outline-none sm:w-auto sm:text-sm transition">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // MODAL LOGIC
            window.openModal = function() {
                document.getElementById('addRouteModal').classList.remove('hidden');
            }
            window.closeModal = function() {
                document.getElementById('addRouteModal').classList.add('hidden');
            }

            // VISUAL CHECK FOR ZERO (GHOST TEXT VERSION)
            window.checkZero = function(input) {
                const ghostLabel = input.nextElementSibling;
                if (input.value == 0 || input.value == '') {
                    input.classList.add('text-transparent', 'bg-red-50');
                    input.classList.remove('text-gray-900', 'bg-white');
                    ghostLabel.classList.remove('hidden');
                } else {
                    input.classList.remove('text-transparent', 'bg-red-50');
                    input.classList.add('text-gray-900', 'bg-white');
                    ghostLabel.classList.add('hidden');
                }
            }

            window.onFocusInput = function(input) {
                input.classList.remove('text-transparent', 'bg-red-50');
                input.classList.add('text-gray-900', 'bg-white');
                const ghostLabel = input.nextElementSibling;
                ghostLabel.classList.add('hidden');
                if (input.value == 0) {
                    input.select();
                }
            }

            // DELETE LOGIC
            document.querySelectorAll('.btn-delete-row').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const origin = this.dataset.origin;
                    Swal.fire({
                        title: 'Hapus Wilayah?',
                        html: `Hapus rute <b>${origin}</b> dari database?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const form = document.getElementById('deleteForm');
                            form.action = `/rates/${id}`;
                            form.submit();
                        }
                    });
                });
            });
        </script>
    @endpush
</x-app-layout>
