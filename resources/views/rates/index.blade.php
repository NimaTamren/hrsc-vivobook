<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Manage Transport Rates</h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">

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

            <div class="bg-white shadow-xl rounded-xl border-t-4 border-blue-600 p-8">
                <div class="flex flex-col md:flex-row justify-between items-center mb-8 border-b pb-6">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="relative flex h-3 w-3">
                                <span
                                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                            </span>
                            <h3 class="text-2xl font-bold text-gray-800">Harga Transport Aktif (Latest)</h3>
                        </div>
                        <p class="text-gray-500 text-sm ml-5">Update Terakhir:
                            {{ $activePeriod ? $activePeriod->updated_at->format('d F Y, H:i') : '-' }}</p>
                    </div>

                    @if ($activePeriod)
                        <div class="flex gap-3 mt-4 md:mt-0">
                            <button onclick="openModal()"
                                class="bg-green-600 text-white px-5 py-3 rounded-lg font-bold hover:bg-green-700 shadow-lg flex items-center transition transform hover:scale-105">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                TAMBAH WILAYAH
                            </button>
                            <a href="{{ route('rates.edit', $activePeriod->id) }}"
                                class="bg-blue-600 text-white px-5 py-3 rounded-lg font-bold hover:bg-blue-700 shadow-lg flex items-center transition transform hover:scale-105">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                    </path>
                                </svg>
                                EDIT HARGA
                            </a>
                        </div>
                    @endif
                </div>

                @if ($activePeriod)
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <div class="border rounded-lg overflow-hidden">
                            <div
                                class="bg-green-100 px-4 py-3 border-b border-green-200 flex items-center justify-between">
                                <div class="flex items-center"><span class="text-2xl mr-2">🌾</span>
                                    <h4 class="font-bold text-green-800">HARVESTING</h4>
                                </div>
                            </div>
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50 text-gray-500 border-b">
                                    <tr>
                                        <th class="p-3 text-left">Wilayah</th>
                                        <th class="p-3 text-right">IN</th>
                                        <th class="p-3 text-right">OUT</th>
                                        <th class="p-3 w-10"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    @foreach ($activePeriod->rates->where('department', 'Harvesting')->sortBy('origin') as $rate)
                                        <tr class="hover:bg-green-50 transition group">
                                            <td class="p-3 font-bold text-gray-700">{{ $rate->origin }}</td>
                                            <td class="p-3 text-right font-mono">Rp
                                                {{ number_format($rate->amount_in, 0, ',', '.') }}</td>
                                            <td class="p-3 text-right font-mono">Rp
                                                {{ number_format($rate->amount_out, 0, ',', '.') }}</td>
                                            <td class="p-3 text-center">
                                                <form action="{{ route('rates.delete_route', $rate->id) }}"
                                                    method="POST" class="delete-form">
                                                    @csrf @method('DELETE')
                                                    <button type="button"
                                                        class="text-gray-300 hover:text-red-600 transition btn-delete"
                                                        data-origin="{{ $rate->origin }}">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                            </path>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="border rounded-lg overflow-hidden">
                            <div
                                class="bg-yellow-100 px-4 py-3 border-b border-yellow-200 flex items-center justify-between">
                                <div class="flex items-center"><span class="text-2xl mr-2">🌱</span>
                                    <h4 class="font-bold text-yellow-800">PLANTATION</h4>
                                </div>
                            </div>
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50 text-gray-500 border-b">
                                    <tr>
                                        <th class="p-3 text-left">Wilayah</th>
                                        <th class="p-3 text-right">IN</th>
                                        <th class="p-3 text-right">OUT</th>
                                        <th class="p-3 w-10"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    @foreach ($activePeriod->rates->where('department', 'Plantation')->sortBy('origin') as $rate)
                                        <tr class="hover:bg-yellow-50 transition group">
                                            <td class="p-3 font-bold text-gray-700">{{ $rate->origin }}</td>
                                            <td class="p-3 text-right font-mono">Rp
                                                {{ number_format($rate->amount_in, 0, ',', '.') }}</td>
                                            <td class="p-3 text-right text-gray-400 bg-gray-50 italic">Tidak Ditanggung
                                            </td>
                                            <td class="p-3 text-center">
                                                <form action="{{ route('rates.delete_route', $rate->id) }}"
                                                    method="POST" class="delete-form">
                                                    @csrf @method('DELETE')
                                                    <button type="button"
                                                        class="text-gray-300 hover:text-red-600 transition btn-delete"
                                                        data-origin="{{ $rate->origin }}">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                            </path>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    <div class="text-center py-10 bg-gray-50 rounded border-dashed border-2">Belum ada data aktif.</div>
                @endif
            </div>

            @if ($historyPeriods->count() > 0)
                <div>
                    <h3 class="text-xl font-bold text-gray-700 mb-4 flex items-center"><svg
                            class="w-6 h-6 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4">
                            </path>
                        </svg>Riwayat Arsip Harga (History)</h3>
                    <div class="bg-white rounded-lg shadow overflow-hidden border border-gray-200">
                        <table class="min-w-full text-sm text-gray-600">
                            <thead class="bg-gray-800 text-white uppercase text-xs tracking-wider">
                                <tr>
                                    <th class="p-4 text-left font-bold">Nama Arsip / Periode</th>
                                    <th class="p-4 text-center">Tanggal Diarsipkan</th>
                                    <th class="p-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($historyPeriods as $hist)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="p-4 font-bold text-gray-800 flex items-center"><span
                                                class="bg-gray-200 text-gray-600 px-2 py-1 rounded text-xs mr-3">NON-AKTIF</span>{{ $hist->name }}
                                        </td>
                                        <td class="p-4 text-center">{{ $hist->created_at->format('d M Y - H:i') }}
                                        </td>
                                        <td class="p-4 text-center"><a href="{{ route('rates.show', $hist->id) }}"
                                                class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50">OPEN</a>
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

    <div id="addRouteModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title"
        role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"
                onclick="closeModal()"></div><span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                aria-hidden="true">&#8203;</span>
            <div
                class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form action="{{ route('rates.store_route') }}" method="POST">@csrf<div
                        class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Tambah
                                    Wilayah/Rute Baru</h3>
                                <div class="mt-4 space-y-4">
                                    <div><label class="block text-sm font-bold text-gray-700">Departemen</label><select
                                            name="department" id="modalDept"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                            <option value="Harvesting">Harvesting</option>
                                            <option value="Plantation">Plantation</option>
                                        </select></div>
                                    <div><label class="block text-sm font-bold text-gray-700">Nama Wilayah
                                            (Origin)</label><input type="text" name="origin"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                            placeholder="Contoh: Papua Barat" required></div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div><label class="block text-sm font-bold text-gray-700">Harga IN
                                                (Rp)</label><input type="number" name="amount_in"
                                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                                required></div>
                                        <div><label class="block text-sm font-bold text-gray-700">Harga OUT
                                                (Rp)</label><input type="number" name="amount_out" id="modalOut"
                                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                                required></div>
                                    </div>
                                    <p id="modalWarning" class="text-xs text-red-500 hidden">* Plantation tidak
                                        memiliki harga OUT (Otomatis 0).</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse"><button type="submit"
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 sm:ml-3 sm:w-auto sm:text-sm">Simpan</button><button
                            type="button" onclick="closeModal()"
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {

                // --- 1. SCRIPT UNTUK MODAL TAMBAH WILAYAH ---
                // Kita definisikan function di window agar bisa dipanggil onclick HTML
                window.openModal = function() {
                    document.getElementById('addRouteModal').classList.remove('hidden');
                }

                window.closeModal = function() {
                    document.getElementById('addRouteModal').classList.add('hidden');
                }

                // Logic disable OUT jika Plantation dipilih di Modal
                const modalDept = document.getElementById('modalDept');
                const modalOut = document.getElementById('modalOut');
                const modalWarning = document.getElementById('modalWarning');

                if (modalDept) {
                    modalDept.addEventListener('change', function() {
                        if (this.value === 'Plantation') {
                            modalOut.value = 0;
                            modalOut.readOnly = true;
                            modalOut.classList.add('bg-gray-100');
                            modalWarning.classList.remove('hidden');
                        } else {
                            modalOut.readOnly = false;
                            modalOut.classList.remove('bg-gray-100');
                            modalWarning.classList.add('hidden');
                        }
                    });
                }

                // --- 2. SCRIPT SWEETALERT UNTUK DELETE (REVISI UTAMA) ---
                // Ambil semua tombol yang punya class 'btn-delete'
                const deleteButtons = document.querySelectorAll('.btn-delete');

                deleteButtons.forEach(button => {
                    button.addEventListener('click', function(e) {
                        e.preventDefault(); // Cegah form submit langsung

                        // Ambil form pembungkus tombol ini
                        const form = this.closest('form');

                        // Ambil nama wilayah dari atribut data-origin
                        const originName = this.getAttribute('data-origin');

                        // Tampilkan SweetAlert
                        Swal.fire({
                            title: 'Hapus Wilayah?',
                            html: "Anda akan menghapus wilayah: <b>" + originName +
                                "</b>.<br>Data ini tidak bisa dikembalikan.",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#d33', // Merah
                            cancelButtonColor: '#3085d6', // Biru
                            confirmButtonText: 'Ya, Hapus!',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.submit(); // Submit form manual via JS
                            }
                        });
                    });
                });

            });
        </script>
    @endpush
</x-app-layout>
