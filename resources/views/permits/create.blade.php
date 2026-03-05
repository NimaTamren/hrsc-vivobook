<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Permit: Input Tenaga Kerja') }}
        </h2>
    </x-slot>

    {{-- MODAL BROWSING (Hanya Tampil Jika Kontraktor Sudah Dipilih) --}}
    <div id="modal-contractor" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title"
        role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"
                onclick="closeModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div
                class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">
                        List Pegawai: <span id="modal_vendor_name" class="font-bold text-indigo-600">...</span>
                    </h3>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tujuan (Untuk Batch Ini)</label>
                        <select id="modal_destination_select" class="w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">-- Pilih Tujuan --</option>
                            @foreach ($regencies as $regency)
                                <option value="{{ $regency->name }}">{{ $regency->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="max-h-60 overflow-y-auto border rounded-md">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 py-2 text-left w-10"><input type="checkbox"
                                            onclick="toggleModalCheck(this)"></th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama
                                    </th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">NIK/ID
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="modal_employee_list" class="bg-white divide-y divide-gray-200 text-sm">
                                <tr>
                                    <td colspan="3" class="px-3 py-2 text-center text-gray-400">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" onclick="addFromModal()"
                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 sm:ml-3 sm:w-auto sm:text-sm">
                        Masukkan Terpilih
                    </button>
                    <button type="button" onclick="closeModal()"
                        class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="py-6 md:py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 px-4 space-y-6">

            <form action="{{ route('permits.store') }}" method="POST" id="permitForm">
                @csrf
                <input type="hidden" name="participants" id="participants_json">

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    {{-- PANEL KIRI: INPUT --}}
                    <div class="lg:col-span-1 space-y-6">

                        <div class="bg-white p-5 rounded-xl shadow-lg border-t-4 border-indigo-600">
                            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                <span
                                    class="bg-indigo-100 text-indigo-700 w-8 h-8 flex items-center justify-center rounded-full mr-2 text-sm">1</span>
                                Identitas Tenaga Kerja
                            </h3>

                            <div class="mb-4">
                                <label class="block font-bold text-xs text-gray-700 uppercase mb-1">Pilih Vendor
                                    (Wajib)</label>
                                <select id="main_contractor_id" onchange="onVendorChange()"
                                    class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg p-2 font-bold text-gray-800">
                                    <option value="">-- Pilih Vendor Dulu --</option>
                                    @foreach ($contractors as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="flex bg-gray-100 p-1 rounded-lg mb-4">
                                <button type="button" onclick="switchMode('registered')" id="btn-reg"
                                    class="flex-1 py-2 rounded-md bg-white shadow text-indigo-700 font-bold text-sm transition-all">Scan
                                    / Cari</button>
                                <button type="button" onclick="switchMode('guest')" id="btn-guest"
                                    class="flex-1 py-2 rounded-md text-gray-500 font-bold text-sm transition-all">Input
                                    Manual</button>
                            </div>

                            <div id="input-registered" class="relative">
                                <label class="block font-medium text-xs text-gray-500 uppercase mb-1">Cari Nama / NIK /
                                    ID</label>
                                <div class="flex gap-2">
                                    <div class="relative w-full">
                                        <input type="text" id="nik_input" disabled
                                            class="w-full bg-gray-100 border-gray-300 rounded-lg p-3 text-lg font-bold cursor-not-allowed"
                                            placeholder="Pilih Vendor dulu..." autocomplete="off">
                                        <ul id="suggestion-list"
                                            class="absolute z-10 w-full bg-white border border-gray-200 rounded-lg shadow-lg mt-1 max-h-48 overflow-y-auto hidden">
                                        </ul>
                                    </div>
                                    <button type="button" onclick="openModal()" id="btn-browse" disabled
                                        class="bg-gray-100 text-gray-400 px-3 rounded-lg border border-gray-300 cursor-not-allowed"
                                        title="Lihat List Pegawai Vendor Ini">📂</button>
                                </div>
                            </div>

                            <div id="input-guest" class="hidden">
                                <label class="block font-medium text-xs text-gray-500 uppercase mb-1">Nama Lengkap
                                    Tamu</label>
                                <input type="text" id="guest_input" disabled
                                    class="w-full bg-gray-100 border-gray-300 rounded-lg p-3 cursor-not-allowed"
                                    placeholder="Pilih Vendor dulu...">
                            </div>

                            <div id="scan-preview"
                                class="hidden mt-4 bg-indigo-50 border border-indigo-100 rounded-lg p-4 flex items-center gap-4">
                                <img id="prev_photo" src=""
                                    class="w-16 h-16 rounded-full object-cover border-2 border-white shadow-sm bg-gray-200">
                                <div>
                                    <h4 id="prev_name" class="font-bold text-gray-900 text-lg">Nama Pegawai</h4>
                                    <p id="prev_id" class="text-sm text-gray-600">ID: -</p>
                                    <input type="hidden" id="temp_emp_id">
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-5 rounded-xl shadow-md border-b-4 border-green-500">
                            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                <span
                                    class="bg-green-100 text-green-700 w-8 h-8 flex items-center justify-center rounded-full mr-2 text-sm">2</span>
                                Detail Izin
                            </h3>

                            <div class="space-y-3">
                                <div>
                                    <label class="block font-medium text-xs text-gray-500 uppercase">Kategori</label>
                                    {{-- REVISI: TAMBAHKAN ONCHANGE --}}
                                    <select id="input_category" onchange="autoUpdateType()"
                                        class="w-full border-gray-300 rounded-lg mt-1">
                                        <option value="Izin">Izin Pribadi</option>
                                        <option value="Sakit">Sakit</option>
                                        <option value="Dinas">Dinas Kantor</option>
                                        <option value="Cuti">Cuti</option>
                                        <option value="Resign">Resign</option>
                                        <option value="Mangkir">Mangkir / Kabur</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-medium text-xs text-gray-500 uppercase">Tujuan
                                        (Kabupaten)</label>
                                    <select id="input_destination"
                                        class="w-full border-gray-300 rounded-lg mt-1 bg-yellow-50 focus:ring-yellow-500">
                                        <option value="">-- Pilih Tujuan --</option>
                                        @foreach ($regencies as $regency)
                                            <option value="{{ $regency->name }}">{{ $regency->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-medium text-xs text-gray-500 uppercase">Keterangan
                                        (Opsional)</label>
                                    <input type="text" id="input_notes"
                                        class="w-full border-gray-300 rounded-lg mt-1"
                                        placeholder="Contoh: Berobat ke klinik">
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="button" id="btn-add-list" onclick="addToCart()"
                                    class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg shadow-lg flex items-center justify-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                    MASUKKAN KE DAFTAR
                                </button>
                                <div id="btn-update-group" class="hidden flex gap-2">
                                    <button type="button" onclick="cancelEdit()"
                                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 font-bold py-3 rounded-lg">Batal</button>
                                    <button type="button" onclick="updateCartItem()"
                                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg">UPDATE
                                        DATA</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- PANEL KANAN: TABEL SURAT JALAN --}}
                    <div class="lg:col-span-2">
                        <div class="bg-white p-5 rounded-xl shadow-lg border border-gray-200">

                            <div
                                class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200">
                                <div class="md:col-span-2">
                                    <h4 class="font-bold text-gray-700 mb-2 border-b pb-1">Setting Surat Jalan
                                    </h4>
                                </div>
                                <div>
                                    <label class="block font-medium text-xs text-gray-500 uppercase">Kontraktor
                                    </label>
                                    <input type="text" name="contractor_name" id="header_contractor" readonly
                                        class="w-full bg-gray-100 border-gray-300 rounded-lg mt-1 cursor-not-allowed">
                                </div>
                                <div>
                                    <label class="block font-medium text-xs text-gray-500 uppercase">Departemen
                                    </label>
                                    <input type="text" name="department" id="header_dept"
                                        class="w-full bg-white border-gray-300 rounded-lg mt-1">
                                </div>
                                <div>
                                    <label class="block font-medium text-xs text-gray-500 uppercase">Lokasi
                                    </label>
                                    <input type="text" name="office_location" id="header_office"
                                        class="w-full bg-white border-gray-300 rounded-lg mt-1">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block font-medium text-xs text-gray-500 uppercase">Tipe Surat
                                    </label>
                                    {{-- REVISI: TAMBAHKAN ID "header_type" --}}
                                    <select name="type" id="header_type" required
                                        class="w-full border-gray-300 rounded-lg mt-1 bg-yellow-50 font-bold text-indigo-900 transition-colors duration-500">
                                        <option value="Keluar Kembali">Keluar Kembali (Sementara)</option>
                                        <option value="Keluar Selamanya">Keluar Selamanya (Resign/PHK)</option>
                                    </select>
                                </div>
                            </div>

                            <h3 class="font-bold text-gray-800 mb-2 flex justify-between items-center">
                                <span>Preview Daftar Rombongan</span>
                                <span id="count-badge" class="bg-red-500 text-white text-xs px-2 py-1 rounded">0
                                    Orang</span>
                            </h3>

                            <div class="overflow-x-auto border rounded-lg">
                                <table class="min-w-full divide-y divide-gray-200 text-xs">
                                    <thead class="bg-gray-800 text-white">
                                        <tr>
                                            <th class="px-3 py-2 text-left">No ID / NIK</th>
                                            <th class="px-3 py-2 text-left">Nama</th>
                                            <th class="px-3 py-2 text-left">Dept.</th>
                                            <th class="px-3 py-2 text-left">Kontraktor</th>
                                            <th class="px-3 py-2 text-left bg-yellow-600 text-white">Tujuan</th>
                                            <th class="px-3 py-2 text-left">Ket.</th>
                                            <th class="px-2 py-2 text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="cart-table-body" class="bg-white divide-y divide-gray-200">
                                        <tr>
                                            <td colspan="7" class="px-3 py-4 text-center text-gray-400 italic">
                                                Belum ada data masuk.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-6">
                                <button type="submit" onclick="return validateSubmission()"
                                    class="w-full bg-gray-900 hover:bg-black text-white font-bold py-4 rounded-xl shadow-xl flex items-center justify-center gap-2 text-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                    </svg>
                                    CETAK SURAT JALAN
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            {{-- TABEL RIWAYAT LENGKAP DENGAN PAGINATION --}}
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6 mt-8">
                <div class="flex justify-between items-center mb-4">
                    {{-- Ubah Judul --}}
                    <h3 class="text-lg font-bold text-gray-800">📋 Riwayat Surat Jalan</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-bold text-gray-500">Jam & Tanggal</th>
                                <th class="px-4 py-3 text-left font-bold text-gray-500">Kontraktor</th>
                                <th class="px-4 py-3 text-left font-bold text-gray-500">Jml</th>
                                <th class="px-4 py-3 text-left font-bold text-gray-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            {{-- Ganti variable jadi $permitHistory --}}
                            @forelse($permitHistory as $permit)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="font-bold text-gray-800">{{ $permit->created_at->format('H:i') }}
                                        </div>
                                        <div class="text-xs text-gray-500">{{ $permit->created_at->format('d M Y') }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="font-bold text-gray-900">{{ $permit->contractor_name }}</div>
                                        <div class="text-xs text-gray-500">{{ $permit->letter_reference }}</div>
                                    </td>
                                    <td class="px-4 py-3"><span
                                            class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full font-bold">{{ $permit->total_people }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        {{-- Update link cetak ke route baru --}}
                                        <a href="{{ route('permits.print', ['ref' => $permit->letter_reference]) }}"
                                            target="_blank"
                                            class="text-indigo-600 font-bold hover:underline bg-indigo-50 px-3 py-1 rounded">Cetak</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-3 text-center text-gray-400">Belum ada riwayat
                                        surat jalan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- TOMBOL PAGINATION (Page 1, 2, 3...) --}}
                <div class="mt-4 px-4">
                    {{ $permitHistory->links() }}
                </div>
            </div>
        </div>
    </div>

    <script>
        let participants = [];
        let currentMode = 'registered';
        let editingIndex = null;

        // --- NEW FUNCTION: AUTO UPDATE TIPE SURAT ---
        function autoUpdateType() {
            const category = document.getElementById('input_category').value;
            const typeSelect = document.getElementById('header_type');

            // Logika: Jika Resign/Mangkir -> Keluar Selamanya
            // Jika lainnya -> Keluar Kembali
            if (category === 'Resign' || category === 'Mangkir') {
                typeSelect.value = 'Keluar Selamanya';
                // Visual Feedback (Opsional: Ubah warna background sebentar)
                typeSelect.classList.add('bg-red-100', 'text-red-900');
                typeSelect.classList.remove('bg-yellow-50', 'text-indigo-900');
            } else {
                typeSelect.value = 'Keluar Kembali';
                // Reset warna
                typeSelect.classList.remove('bg-red-100', 'text-red-900');
                typeSelect.classList.add('bg-yellow-50', 'text-indigo-900');
            }
        }

        // 1. VENDOR CHANGE LISTENER
        function onVendorChange() {
            const vendorSelect = document.getElementById('main_contractor_id');
            const vendorName = vendorSelect.options[vendorSelect.selectedIndex].text;
            const vendorId = vendorSelect.value;

            const nikInput = document.getElementById('nik_input');
            const guestInput = document.getElementById('guest_input');
            const btnBrowse = document.getElementById('btn-browse');
            const headerContractor = document.getElementById('header_contractor');

            if (vendorId) {
                nikInput.disabled = false;
                nikInput.classList.remove('bg-gray-100', 'cursor-not-allowed');
                nikInput.placeholder = "Ketik nama/NIK...";

                guestInput.disabled = false;
                guestInput.classList.remove('bg-gray-100', 'cursor-not-allowed');
                guestInput.placeholder = "Masukkan nama...";

                btnBrowse.disabled = false;
                btnBrowse.classList.remove('bg-gray-100', 'text-gray-400', 'cursor-not-allowed');
                btnBrowse.classList.add('bg-gray-200', 'text-gray-600', 'hover:bg-gray-300');

                headerContractor.value = vendorName;

                if (participants.length > 0) {
                    Swal.fire({
                        title: 'Ganti Vendor?',
                        text: "Mengganti vendor akan menghapus daftar peserta saat ini.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Reset',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            participants = [];
                            refreshTableUI();
                        }
                    });
                }
            } else {
                nikInput.disabled = true;
                nikInput.value = '';
                nikInput.classList.add('bg-gray-100', 'cursor-not-allowed');

                guestInput.disabled = true;
                guestInput.value = '';
                guestInput.classList.add('bg-gray-100', 'cursor-not-allowed');

                btnBrowse.disabled = true;
                btnBrowse.classList.add('bg-gray-100', 'text-gray-400', 'cursor-not-allowed');

                headerContractor.value = '';
            }
        }

        // 2. SWITCH MODE
        function switchMode(mode) {
            currentMode = mode;
            const btnReg = document.getElementById('btn-reg');
            const btnGuest = document.getElementById('btn-guest');
            const divReg = document.getElementById('input-registered');
            const divGuest = document.getElementById('input-guest');

            document.getElementById('nik_input').value = '';
            document.getElementById('scan-preview').classList.add('hidden');
            document.getElementById('guest_input').value = '';

            if (mode === 'registered') {
                btnReg.classList.add('bg-white', 'shadow', 'text-indigo-700');
                btnReg.classList.remove('text-gray-500');
                btnGuest.classList.remove('bg-white', 'shadow', 'text-indigo-700');
                btnGuest.classList.add('text-gray-500');
                divReg.classList.remove('hidden');
                divGuest.classList.add('hidden');
                if (!document.getElementById('nik_input').disabled)
                    setTimeout(() => document.getElementById('nik_input').focus(), 100);
            } else {
                btnGuest.classList.add('bg-white', 'shadow', 'text-indigo-700');
                btnGuest.classList.remove('text-gray-500');
                btnReg.classList.remove('bg-white', 'shadow', 'text-indigo-700');
                btnReg.classList.add('text-gray-500');
                divReg.classList.add('hidden');
                divGuest.classList.remove('hidden');
                if (!document.getElementById('guest_input').disabled)
                    setTimeout(() => document.getElementById('guest_input').focus(), 100);
            }
            if (editingIndex === null) cancelEdit();
        }

        // 3. AUTOCOMPLETE SEARCH
        const nikInput = document.getElementById('nik_input');
        const suggestionList = document.getElementById('suggestion-list');
        let debounceTimer;

        // A. EVENT SAAT NGETIK (INPUT)
        nikInput.addEventListener('input', function() {
            const query = this.value;
            // Hapus batasan length < 2 agar 1 huruf pun bisa search
            performSearch(query);
        });

        // B. EVENT SAAT KLIK KOLOM (FOCUS) -> Munculkan list walau belum ngetik
        nikInput.addEventListener('focus', function() {
            const query = this.value;
            // Jika kosong, cari semua (berdasarkan vendor). Jika ada isi, cari sesuai isi.
            performSearch(query);
        });

        // C. FUNGSI PENCARIAN TERPUSAT
        function performSearch(query) {
            clearTimeout(debounceTimer);
            const vendorId = document.getElementById('main_contractor_id').value;

            // Jangan cari kalau vendor belum dipilih
            if (!vendorId) return;

            debounceTimer = setTimeout(() => {
                // Query string bisa kosong, controller sudah kita update untuk handle ini
                fetch(`{{ route('permits.search') }}?query=${query}&contractor_id=${vendorId}`)
                    .then(res => res.json())
                    .then(data => {
                        suggestionList.innerHTML = '';
                        if (data.length > 0) {
                            suggestionList.classList.remove('hidden');
                            data.forEach(emp => {
                                let li = document.createElement('li');
                                li.className =
                                    "px-4 py-2 hover:bg-gray-100 cursor-pointer border-b last:border-0 text-sm";
                                // Highlight text yang cocok (Opsional, biar keren)
                                li.innerHTML = `
                                    <div class="font-bold text-gray-800">${emp.name}</div>
                                    <div class="text-xs text-gray-500">${emp.no_id || emp.nik}</div>
                                `;
                                li.onclick = () => selectSuggestion(emp.nik);
                                suggestionList.appendChild(li);
                            });
                        } else {
                            // Opsional: Tampilkan pesan jika tidak ada hasil
                            suggestionList.innerHTML =
                                '<li class="px-4 py-2 text-sm text-gray-400 italic">Tidak ditemukan...</li>';
                            suggestionList.classList.remove('hidden');
                        }
                    });
            }, 300);
        }

        // Sembunyikan dropdown kalau klik di luar
        document.addEventListener('click', function(e) {
            if (!nikInput.contains(e.target) && !suggestionList.contains(e.target)) {
                suggestionList.classList.add('hidden');
            }
        });

        function selectSuggestion(nik) {
            nikInput.value = nik;
            suggestionList.classList.add('hidden');
            fetchEmployeeData(nik);
        }

        async function fetchEmployeeData(nik) {
            const vendorId = document.getElementById('main_contractor_id').value;
            try {
                const response = await fetch('{{ route('permits.check') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        nik: nik,
                        contractor_id: vendorId
                    })
                });
                const result = await response.json();

                if (response.ok) {
                    document.getElementById('prev_name').innerText = result.data.name;
                    document.getElementById('prev_id').innerText = "ID: " + (result.data.no_id || result.data.nik);
                    document.getElementById('temp_emp_id').value = JSON.stringify(result.data);

                    const photoEl = document.getElementById('prev_photo');
                    photoEl.src = result.data.photo_url ? result.data.photo_url : "https://ui-avatars.com/api/?name=" +
                        result.data.name;

                    document.getElementById('scan-preview').classList.remove('hidden');

                    document.getElementById('header_dept').value = result.data.department || '';
                    document.getElementById('header_office').value = result.data.office_location || '';

                    // --- TAMBAHAN LOGIKA UPDATE DROPDOWN KABUPATEN ---
                    const destSelect = document.getElementById('input_destination');
                    if (result.regencies && result.regencies.length > 0) {
                        destSelect.innerHTML = '<option value="">-- Pilih Tujuan --</option>'; // Kosongkan dulu
                        result.regencies.forEach(reg => {
                            destSelect.innerHTML += `<option value="${reg.name}">${reg.name}</option>`;
                        });
                    }
                    // ------------------------------------------------

                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000
                    });
                    Toast.fire({
                        icon: 'success',
                        title: 'Data ditemukan: ' + result.data.name
                    });

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: result.message || 'Data tidak ditemukan.',
                        timer: 2500,
                        showConfirmButton: false
                    });
                }
            } catch (error) {
                console.error(error);
            }
        }

        nikInput.addEventListener("keypress", function(event) {
            if (event.key === "Enter") {
                event.preventDefault();
                fetchEmployeeData(this.value);
            }
        });

        // 4. CART MANAGEMENT
        function addToCart() {
            let personData = {};
            const dest = document.getElementById('input_destination').value;
            if (!dest) {
                Swal.fire('Pilih Tujuan', 'Harap pilih kota tujuan terlebih dahulu.', 'warning');
                return;
            }

            const vendorSelect = document.getElementById('main_contractor_id');
            const vendorName = vendorSelect.options[vendorSelect.selectedIndex].text;

            if (currentMode === 'registered') {
                const dataString = document.getElementById('temp_emp_id').value;
                if (!dataString) {
                    Swal.fire('Data Kosong', 'Silakan scan ID atau cari nama pegawai.', 'warning');
                    return;
                }
                const data = JSON.parse(dataString);

                if (participants.find(p => p.employee_id === data.id)) {
                    Swal.fire('Duplikat', 'Pegawai ini sudah ada di daftar rombongan.', 'error');
                    return;
                }

                personData = {
                    employee_id: data.id,
                    name: data.name,
                    identifier: data.no_id || data.nik,
                    type: 'registered',
                    dept_snap: data.department || '-',
                    loc_snap: data.office_location || '-',
                    cont_snap: vendorName
                };
            } else {
                const name = document.getElementById('guest_input').value;
                if (!name) {
                    Swal.fire('Nama Kosong', 'Silakan isi nama tamu.', 'warning');
                    return;
                }

                personData = {
                    employee_id: null,
                    guest_name: name,
                    name: name,
                    identifier: 'TAMU',
                    type: 'guest',
                    dept_snap: '-',
                    loc_snap: '-',
                    cont_snap: vendorName
                };
            }

            personData.permission_category = document.getElementById('input_category').value;
            personData.notes = document.getElementById('input_notes').value;
            personData.destination = dest;

            participants.push(personData);
            refreshTableUI();

            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 1500
            });
            Toast.fire({
                icon: 'success',
                title: 'Berhasil ditambahkan'
            });

            resetFormInputs();
        }

        function updateCartItem() {
            if (editingIndex === null) return;
            let p = participants[editingIndex];
            p.permission_category = document.getElementById('input_category').value;
            p.notes = document.getElementById('input_notes').value;
            p.destination = document.getElementById('input_destination').value;

            if (currentMode === 'guest') {
                let newName = document.getElementById('guest_input').value;
                if (!newName) {
                    Swal.fire('Error', 'Nama tidak boleh kosong!', 'error');
                    return;
                }
                p.name = newName;
                p.guest_name = newName;
            }

            participants[editingIndex] = p;
            refreshTableUI();
            Swal.fire({
                icon: 'success',
                title: 'Terupdate!',
                text: 'Data berhasil diperbarui.',
                timer: 1500,
                showConfirmButton: false
            });
            cancelEdit();
        }

        function editItem(index) {
            editingIndex = index;
            let p = participants[index];
            document.getElementById('input_category').value = p.permission_category;
            document.getElementById('input_notes').value = p.notes;
            document.getElementById('input_destination').value = p.destination;

            // Trigger manual auto update type saat edit
            autoUpdateType();

            if (p.type === 'registered') {
                switchMode('registered');
                document.getElementById('prev_name').innerText = p.name;
                document.getElementById('prev_id').innerText = "ID: " + p.identifier;
                document.getElementById('scan-preview').classList.remove('hidden');
            } else {
                switchMode('guest');
                document.getElementById('guest_input').value = p.name;
            }
            document.getElementById('btn-add-list').classList.add('hidden');
            document.getElementById('btn-update-group').classList.remove('hidden');
            refreshTableUI();
            document.getElementById('permitForm').scrollIntoView({
                behavior: 'smooth'
            });
        }

        function cancelEdit() {
            editingIndex = null;
            resetFormInputs();
            document.getElementById('btn-add-list').classList.remove('hidden');
            document.getElementById('btn-update-group').classList.add('hidden');
            refreshTableUI();
        }

        function removeFromCart(index) {
            Swal.fire({
                title: 'Hapus data ini?',
                text: "Data akan dihapus dari daftar rombongan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    participants.splice(index, 1);
                    refreshTableUI();
                    if (editingIndex === index) {
                        cancelEdit();
                    } else {
                        resetFormInputs();
                    }
                    Swal.fire('Terhapus!', 'Data berhasil dihapus.', 'success')
                }
            })
        }

        function resetFormInputs() {
            document.getElementById('nik_input').value = '';
            document.getElementById('guest_input').value = '';
            document.getElementById('temp_emp_id').value = '';
            document.getElementById('scan-preview').classList.add('hidden');
            document.getElementById('input_notes').value = '';
            document.getElementById('input_destination').value = '';
            document.getElementById('input_category').value = 'Izin';

            // Kembalikan tipe surat ke default jika reset form (Opsional, tapi bagus untuk UX)
            autoUpdateType();

            if (currentMode === 'registered' && !document.getElementById('nik_input').disabled)
                document.getElementById('nik_input').focus();
        }

        function refreshTableUI() {
            const tbody = document.getElementById('cart-table-body');
            const countBadge = document.getElementById('count-badge');
            const hiddenInput = document.getElementById('participants_json');

            const headDept = document.getElementById('header_dept').value || '-';
            const headLoc = document.getElementById('header_office').value || '-';

            const tableHead = document.querySelector('#cart-table-body').closest('table').querySelector('thead');
            tableHead.innerHTML = `
                <tr class="bg-gray-800 text-white">
                    <th class="px-2 py-2 text-left">No ID / NIK</th>
                    <th class="px-2 py-2 text-left">Nama</th>
                    <th class="px-2 py-2 text-left">Dept.</th>
                    <th class="px-2 py-2 text-left">Kontraktor</th>
                    <th class="px-2 py-2 text-left">Tujuan</th> 
                    <th class="px-2 py-2 text-left">Ket.</th>
                    <th class="px-2 py-2 text-center">Aksi</th>
                </tr>`;

            tbody.innerHTML = '';

            if (participants.length === 0) {
                tbody.innerHTML =
                    `<tr><td colspan="7" class="px-3 py-4 text-center text-gray-400 italic">Belum ada data masuk.</td></tr>`;
            } else {
                participants.forEach((p, index) => {
                    let rowClass = (index === editingIndex) ? "bg-yellow-50 border-l-4 border-yellow-400" :
                        "hover:bg-gray-50";
                    let dDept = (p.type === 'registered') ? p.dept_snap : headDept;
                    let dLoc = (p.type === 'registered') ? p.loc_snap : headLoc;

                    let tr = document.createElement('tr');
                    tr.className = `transition-colors ${rowClass} text-xs`;
                    tr.innerHTML = `
                        <td class="px-2 py-2 border-b font-mono">${p.identifier}</td>
                        <td class="px-2 py-2 border-b font-bold text-gray-800">${p.name}</td>
                        <td class="px-2 py-2 border-b text-gray-600">${dDept}</td>
                        <td class="px-2 py-2 border-b text-gray-600 truncate max-w-[100px]" title="${p.cont_snap}">${p.cont_snap}</td>
                        <td class="px-2 py-2 border-b text-gray-600">${p.destination}</td>
                        <td class="px-2 py-2 border-b">
                            <span class="font-bold text-indigo-700">${p.permission_category}</span>
                            <br><span class="text-[10px] text-gray-500">${p.notes}</span>
                        </td>
                        <td class="px-2 py-2 border-b text-center space-x-1">
                            <button type="button" onclick="editItem(${index})" class="text-blue-600 hover:text-blue-800 p-1 rounded hover:bg-blue-100" title="Edit">✏️</button>
                            <button type="button" onclick="removeFromCart(${index})" class="text-red-600 hover:text-red-800 p-1 rounded hover:bg-red-100" title="Hapus">🗑️</button>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            }
            countBadge.innerText = participants.length + " Orang";
            hiddenInput.value = JSON.stringify(participants);
        }

        function validateSubmission() {
            if (participants.length === 0) {
                Swal.fire('Data Kosong', 'Daftar rombongan masih kosong.', 'error');
                return false;
            }
            if (!document.getElementById('main_contractor_id').value) {
                Swal.fire('Vendor Kosong', 'Pilih Vendor terlebih dahulu.', 'error');
                return false;
            }

            event.preventDefault();
            Swal.fire({
                title: 'Cetak Surat Jalan?',
                text: "Pastikan semua data sudah benar.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#1f2937',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Cetak!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('permitForm').submit();
                }
            });
            return false;
        }

        // 5. MODAL LOGIC (Browse Vendor List)
        function openModal() {
            const vendorSelect = document.getElementById('main_contractor_id');
            const vendorId = vendorSelect.value;
            const vendorName = vendorSelect.options[vendorSelect.selectedIndex].text;

            if (!vendorId) {
                Swal.fire('Pilih Vendor', 'Silakan pilih vendor di dropdown utama dulu.', 'warning');
                return;
            }

            document.getElementById('modal_vendor_name').innerText = vendorName;
            loadContractorEmployees(vendorId);
            document.getElementById('modal-contractor').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('modal-contractor').classList.add('hidden');
        }

        async function loadContractorEmployees(contractorId) {
            const tbody = document.getElementById('modal_employee_list');
            tbody.innerHTML = '<tr><td colspan="3" class="text-center py-2">Loading...</td></tr>';

            const response = await fetch('{{ route('permits.get_by_contractor') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    contractor_id: contractorId
                })
            });
            const data = await response.json();

            tbody.innerHTML = '';
            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center py-2">Tidak ada pegawai aktif.</td></tr>';
            } else {
                data.forEach(emp => {
                    let tr = `<tr>
                            <td class="px-3 py-2"><input type="checkbox" class="modal-emp-check" value='${JSON.stringify(emp)}'></td>
                            <td class="px-3 py-2 font-medium">${emp.name}</td>
                            <td class="px-3 py-2 text-gray-500">${emp.no_id || emp.nik}</td>
                        </tr>`;
                    tbody.innerHTML += tr;
                });
            }
        }

        function toggleModalCheck(source) {
            document.querySelectorAll('.modal-emp-check').forEach(cb => cb.checked = source.checked);
        }

        function addFromModal() {
            const checkboxes = document.querySelectorAll('.modal-emp-check:checked');
            const modalDest = document.getElementById('modal_destination_select').value;
            const vendorSelect = document.getElementById('main_contractor_id');
            const vendorName = vendorSelect.options[vendorSelect.selectedIndex].text;

            if (!modalDest) {
                Swal.fire('Error', 'Harap pilih Tujuan untuk batch ini!', 'warning');
                return;
            }
            if (checkboxes.length === 0) {
                Swal.fire('Error', 'Pilih minimal 1 pegawai!', 'warning');
                return;
            }

            switchMode('registered');

            let addedCount = 0;
            checkboxes.forEach(cb => {
                const data = JSON.parse(cb.value);
                if (!participants.find(p => p.employee_id === data.id)) {
                    participants.push({
                        employee_id: data.id,
                        name: data.name,
                        identifier: data.no_id || data.nik,
                        type: 'registered',
                        dept_snap: '-',
                        loc_snap: '-',
                        cont_snap: vendorName,
                        permission_category: 'Izin',
                        notes: '-',
                        destination: modalDest
                    });
                    addedCount++;
                }
            });

            refreshTableUI();
            closeModal();
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000
            });
            Toast.fire({
                icon: 'success',
                title: `Berhasil menambahkan ${addedCount} pegawai.`
            });
        }

        refreshTableUI();
        onVendorChange(); // Init
    </script>
</x-app-layout>
