<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Manage Transport Rates</h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="py-12 pb-24"> {{-- Tambah padding bawah biar tombol sticky gak nutup konten --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">

            {{-- ALERT SUCCESS/ERROR (Sama seperti sebelumnya) --}}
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
                <div class="flex flex-col md:flex-row justify-between items-center mb-8 border-b pb-6">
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

                @if ($activePeriod)
                    {{-- FORM EDIT INLINE --}}
                    <form action="{{ route('rates.update', $activePeriod->id) }}" method="POST" id="updateRatesForm">
                        @csrf
                        @method('PUT')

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
                                                    <input type="number" name="rates[{{ $rate->id }}][amount_in]"
                                                        value="{{ $rate->amount_in }}"
                                                        class="w-full text-right border-gray-300 rounded focus:ring-green-500 focus:border-green-500 text-sm font-mono">
                                                </td>
                                                <td class="p-2">
                                                    <input type="number" name="rates[{{ $rate->id }}][amount_out]"
                                                        value="{{ $rate->amount_out }}"
                                                        class="w-full text-right border-gray-300 rounded focus:ring-green-500 focus:border-green-500 text-sm font-mono">
                                                </td>
                                                <td class="p-2 text-center">
                                                    {{-- Tombol Hapus (Logic JS terpisah di luar form utama) --}}
                                                    <button type="button"
                                                        class="text-gray-300 hover:text-red-600 btn-delete-row"
                                                        data-id="{{ $rate->id }}" data-origin="{{ $rate->origin }}">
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
                                                    <input type="number" name="rates[{{ $rate->id }}][amount_in]"
                                                        value="{{ $rate->amount_in }}"
                                                        class="w-full text-right border-gray-300 rounded focus:ring-yellow-500 focus:border-yellow-500 text-sm font-mono">
                                                </td>
                                                <td class="p-2">
                                                    <div class="relative w-full">
                                                        {{-- INPUT UTAMA --}}
                                                        {{-- class 'z-10' supaya input tetap di atas dan bisa diklik --}}
                                                        {{-- 'bg-transparent' supaya teks di belakangnya bisa terlihat --}}
                                                        <input type="number"
                                                            name="rates[{{ $rate->id }}][amount_out]"
                                                            value="{{ $rate->amount_out }}"
                                                            class="w-full text-right border-gray-300 rounded focus:ring-yellow-500 focus:border-yellow-500 text-sm font-mono relative z-10 transition-colors duration-200 {{ $rate->amount_out == 0 ? 'text-transparent bg-red-50 focus:text-gray-900 focus:bg-white' : 'text-gray-900 bg-white' }}"
                                                            placeholder="0" oninput="checkZero(this)"
                                                            onfocus="onFocusInput(this)" onblur="checkZero(this)">
                                                        {{-- Cek lagi saat lepas klik --}}

                                                        {{-- GHOST TEXT (TEKS BAYANGAN) --}}
                                                        {{-- Ini posisinya absolute di belakang input --}}
                                                        <div
                                                            class="absolute inset-0 flex items-center justify-end pr-8 pointer-events-none z-0 ghost-label {{ $rate->amount_out == 0 ? '' : 'hidden' }}">
                                                            <span
                                                                class="text-xs font-bold text-red-400 uppercase tracking-wider">
                                                                Tidak Ditanggung
                                                            </span>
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

                        {{-- STICKY FOOTER SAVE BUTTON --}}
                        <div
                            class="fixed bottom-0 left-0 right-0 bg-white border-t p-4 shadow-[0_-5px_15px_rgba(0,0,0,0.1)] z-40 flex justify-end md:pr-20">
                            <div class="flex items-center gap-4">
                                <span class="text-gray-500 text-sm italic hidden md:block">Perubahan harga akan
                                    otomatis
                                    mengarsipkan data lama.</span>
                                <button type="submit"
                                    class="bg-blue-600 text-white font-bold py-3 px-8 rounded-full shadow-lg hover:bg-blue-700 transition transform hover:-translate-y-1 flex items-center">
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
                    </form>

                    {{-- FORM DELETE TERSEMBUNYI (Untuk handle tombol hapus) --}}
                    <form id="deleteForm" method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                @else
                    <div class="text-center py-10 bg-gray-50 rounded border-dashed border-2">Belum ada periode tarif
                        aktif.</div>
                @endif
            </div>

            {{-- HISTORY LIST --}}
            @if ($historyPeriods->count() > 0)
                <div class="pb-10">
                    <h3 class="text-xl font-bold text-gray-700 mb-4">Riwayat Arsip Harga (History)</h3>
                    <div class="bg-white rounded-lg shadow overflow-hidden border border-gray-200">
                        <table class="min-w-full text-sm text-gray-600">
                            <thead class="bg-gray-800 text-white text-xs uppercase">
                                <tr>
                                    <th class="p-4 text-left">Nama Arsip</th>
                                    <th class="p-4 text-center">Tanggal Arsip</th>
                                    <th class="p-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($historyPeriods as $hist)
                                    <tr class="hover:bg-gray-50">
                                        <td class="p-4 font-bold text-gray-800 flex items-center">
                                            <span
                                                class="bg-gray-200 text-gray-600 px-2 py-1 rounded text-xs mr-3">NON-AKTIF</span>
                                            {{ $hist->name }}
                                        </td>
                                        <td class="p-4 text-center">{{ $hist->created_at->format('d M Y - H:i') }}
                                        </td>
                                        <td class="p-4 text-center">
                                            <a href="{{ route('rates.show', $hist->id) }}"
                                                class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded hover:bg-gray-100 font-semibold text-xs text-gray-700 uppercase">
                                                LIHAT & BANDINGKAN
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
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
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Tambah Wilayah Baru</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700">Departemen</label>
                                <select name="department"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="Harvesting">Harvesting</option>
                                    <option value="Plantation">Plantation</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700">Nama Wilayah</label>
                                <input type="text" name="origin"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                    placeholder="Contoh: Blok A" required>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700">Harga IN</label>
                                    <input type="number" name="amount_in"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700">Harga OUT</label>
                                    <input type="number" name="amount_out"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                        placeholder="0 jika tidak ditanggung" required>
                                    <p class="text-xs text-gray-500 mt-1">*Isi 0 jika Tidak Ditanggung</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit"
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 sm:ml-3 sm:w-auto sm:text-sm">Simpan</button>
                        <button type="button" onclick="closeModal()"
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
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
                // Ambil elemen Ghost Label (div saudara input)
                const ghostLabel = input.nextElementSibling;

                if (input.value == 0 || input.value == '') {
                    // Jika 0: Input jadi transparan (biar angka 0 gak numpuk sama tulisan), background merah
                    input.classList.add('text-transparent', 'bg-red-50');
                    input.classList.remove('text-gray-900', 'bg-white');

                    // Munculkan tulisan "Tidak Ditanggung"
                    ghostLabel.classList.remove('hidden');
                } else {
                    // Jika ada harga: Input normal putih
                    input.classList.remove('text-transparent', 'bg-red-50');
                    input.classList.add('text-gray-900', 'bg-white');

                    // Sembunyikan tulisan
                    ghostLabel.classList.add('hidden');
                }
            }

            window.onFocusInput = function(input) {
                // Langsung bikin normal biar user enak ngetik
                input.classList.remove('text-transparent', 'bg-red-50');
                input.classList.add('text-gray-900', 'bg-white');

                // Sembunyikan label sementara user ngetik
                const ghostLabel = input.nextElementSibling;
                ghostLabel.classList.add('hidden');

                // Trik: Jika nilainya 0, select semua biar user langsung timpa angka baru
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
                        html: `Hapus <b>${origin}</b>?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        confirmButtonText: 'Hapus'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const form = document.getElementById('deleteForm');
                            form.action = `/rates/${id}`; // Sesuaikan route Laravel Resource kamu
                            form.submit();
                        }
                    });
                });
            });
        </script>
    @endpush
</x-app-layout>
