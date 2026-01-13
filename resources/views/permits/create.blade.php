<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Permit: Input Tenaga Kerja') }}
        </h2>
    </x-slot>

    {{-- MODAL FILTER KONTRAKTOR --}}
    <div id="modal-contractor" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title"
        role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"
                onclick="closeModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div
                class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">Pilih Dari Database
                        Kontraktor</h3>

                    <div class="grid grid-cols-1 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Kontraktor</label>
                            <select id="modal_contractor_select" onchange="loadContractorEmployees()"
                                class="w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">-- Pilih --</option>
                                @foreach ($contractors as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        {{-- REVISI: TUJUAN UNTUK BATCH INI --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tujuan (Untuk Batch Ini)</label>
                            <select id="modal_destination_select" class="w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">-- Pilih Tujuan --</option>
                                @foreach ($regencies as $regency)
                                    <option value="{{ $regency->name }}">{{ $regency->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="max-h-60 overflow-y-auto border rounded-md">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase"><input
                                            type="checkbox" onclick="toggleModalCheck(this)"></th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama
                                    </th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">NIK/ID
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="modal_employee_list" class="bg-white divide-y divide-gray-200 text-sm">
                                <tr>
                                    <td colspan="3" class="px-3 py-2 text-center text-gray-400">Pilih kontraktor
                                        dulu...</td>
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

            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm">
                    <p class="font-bold">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm">
                    <p class="font-bold">Error!</p>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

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
                                        <input type="text" id="nik_input"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg p-3 text-lg font-bold"
                                            placeholder="Ketik..." autocomplete="off">
                                        <ul id="suggestion-list"
                                            class="absolute z-10 w-full bg-white border border-gray-200 rounded-lg shadow-lg mt-1 max-h-48 overflow-y-auto hidden">
                                        </ul>
                                    </div>
                                    <button type="button" onclick="openModal()"
                                        class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-3 rounded-lg border border-gray-300"
                                        title="Cari per Kontraktor">📂</button>
                                </div>
                            </div>

                            <div id="input-guest" class="hidden">
                                <label class="block font-medium text-xs text-gray-500 uppercase mb-1">Nama Lengkap
                                    Tamu</label>
                                <input type="text" id="guest_input" class="w-full border-gray-300 rounded-lg p-3"
                                    placeholder="Masukkan nama...">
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
                                Detail Izin (Perorangan)
                            </h3>

                            <div class="space-y-3">
                                <div>
                                    <label class="block font-medium text-xs text-gray-500 uppercase">Kategori</label>
                                    <select id="input_category" class="w-full border-gray-300 rounded-lg mt-1">
                                        <option value="Izin">Izin Pribadi</option>
                                        <option value="Sakit">Sakit</option>
                                        <option value="Dinas">Dinas Kantor</option>
                                        <option value="Cuti">Cuti</option>
                                        <option value="Resign">Resign</option>
                                        <option value="Mangkir">Mangkir / Kabur</option>
                                    </select>
                                </div>

                                {{-- REVISI: TUJUAN PINDAH KE SINI --}}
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

                            {{-- HEADER SURAT (GLOBAL) --}}
                            <div
                                class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200">
                                <div class="md:col-span-2">
                                    <h4 class="font-bold text-gray-700 mb-2 border-b pb-1">Setting Surat Jalan (Global)
                                    </h4>
                                </div>
                                <div>
                                    <label class="block font-medium text-xs text-gray-500 uppercase">Kontraktor
                                        (Auto)</label>
                                    <input type="text" name="contractor_name" id="header_contractor" required
                                        class="w-full bg-white border-gray-300 rounded-lg mt-1"
                                        placeholder="Isi otomatis...">
                                </div>
                                <div>
                                    <label class="block font-medium text-xs text-gray-500 uppercase">Departemen
                                        (Auto)</label>
                                    <input type="text" name="department" id="header_dept"
                                        class="w-full bg-white border-gray-300 rounded-lg mt-1">
                                </div>
                                <div>
                                    <label class="block font-medium text-xs text-gray-500 uppercase">Lokasi
                                        (Auto)</label>
                                    <input type="text" name="office_location" id="header_office"
                                        class="w-full bg-white border-gray-300 rounded-lg mt-1">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block font-medium text-xs text-gray-500 uppercase">Tipe Surat</label>
                                    <select name="type" required
                                        class="w-full border-gray-300 rounded-lg mt-1 bg-yellow-50">
                                        <option value="Keluar Kembali">Keluar Kembali (Sementara)</option>
                                        <option value="Keluar Selamanya">Keluar Selamanya (Resign/PHK)</option>
                                    </select>
                                </div>
                            </div>

                            {{-- TABEL LIVE PREVIEW --}}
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
                                            <th class="px-3 py-2 text-left">Tujuan</th>
                                            <th class="px-3 py-2 text-left">Ket.</th>
                                            <th class="px-3 py-2 text-center">Aksi</th>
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
                                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                    </svg>
                                    CETAK SURAT JALAN
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </form>

            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6 mt-8">
                <h3 class="text-lg font-bold text-gray-800 mb-4">📋 Riwayat Hari Ini</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-bold text-gray-500">Jam</th>
                                <th class="px-4 py-3 text-left font-bold text-gray-500">Kontraktor</th>
                                <th class="px-4 py-3 text-left font-bold text-gray-500">Jml</th>
                                <th class="px-4 py-3 text-left font-bold text-gray-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($todayPermits as $permit)
                                <tr>
                                    <td class="px-4 py-3">{{ $permit->created_at->format('H:i') }}</td>
                                    <td class="px-4 py-3">
                                        <div class="font-bold text-gray-900">{{ $permit->contractor_name }}</div>
                                        <div class="text-xs text-gray-500">{{ $permit->letter_reference }}</div>
                                    </td>
                                    <td class="px-4 py-3"><span
                                            class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full font-bold">{{ $permit->total_people }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('permits.print', $permit->letter_reference) }}"
                                            target="_blank"
                                            class="text-indigo-600 font-bold hover:underline">Cetak</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-3 text-center text-gray-400">Belum ada data hari
                                        ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT JAVASCRIPT FINAL (DENGAN SWEETALERT) --}}
    {{-- SCRIPT JAVASCRIPT REVISI (RESET FORM FULL) --}}
    <script>
        let participants = [];
        let currentMode = 'registered';
        let editingIndex = null;

        // 1. SWITCH MODE
        function switchMode(mode) {
            currentMode = mode;
            const btnReg = document.getElementById('btn-reg');
            const btnGuest = document.getElementById('btn-guest');
            const divReg = document.getElementById('input-registered');
            const divGuest = document.getElementById('input-guest');

            // Saat switch mode, kita bersihkan inputan ID/Nama saja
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
                setTimeout(() => document.getElementById('nik_input').focus(), 100);
            } else {
                btnGuest.classList.add('bg-white', 'shadow', 'text-indigo-700');
                btnGuest.classList.remove('text-gray-500');
                btnReg.classList.remove('bg-white', 'shadow', 'text-indigo-700');
                btnReg.classList.add('text-gray-500');
                divReg.classList.add('hidden');
                divGuest.classList.remove('hidden');
                setTimeout(() => document.getElementById('guest_input').focus(), 100);
            }

            // Jika sedang tidak edit, kita reset tombol aksi
            if (editingIndex === null) cancelEdit();
        }

        // 2. AUTOCOMPLETE SEARCH
        const nikInput = document.getElementById('nik_input');
        const suggestionList = document.getElementById('suggestion-list');
        let debounceTimer;

        nikInput.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            const query = this.value;

            if (query.length < 2) {
                suggestionList.classList.add('hidden');
                return;
            }

            debounceTimer = setTimeout(() => {
                fetch(`{{ route('permits.search') }}?query=${query}`)
                    .then(res => res.json())
                    .then(data => {
                        suggestionList.innerHTML = '';
                        if (data.length > 0) {
                            suggestionList.classList.remove('hidden');
                            data.forEach(emp => {
                                let li = document.createElement('li');
                                li.className =
                                    "px-4 py-2 hover:bg-gray-100 cursor-pointer border-b last:border-0";
                                li.innerHTML =
                                    `<strong>${emp.name}</strong> <span class="text-xs text-gray-500">(${emp.no_id || emp.nik})</span>`;
                                li.onclick = () => selectSuggestion(emp.nik);
                                suggestionList.appendChild(li);
                            });
                        } else {
                            suggestionList.classList.add('hidden');
                        }
                    });
            }, 300);
        });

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
            try {
                const response = await fetch('{{ route('permits.check') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        nik: nik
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

                    const headerContractor = document.getElementById('header_contractor');
                    if (headerContractor.value === '') {
                        headerContractor.value = result.data.contractor || '';
                        document.getElementById('header_dept').value = result.data.department || '';
                        document.getElementById('header_office').value = result.data.office_location || '';
                    }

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
                        title: 'Tidak Ditemukan',
                        text: 'Data Pegawai tidak ada di database.',
                        timer: 2000,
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


        // 3. CART MANAGEMENT
        function addToCart() {
            let personData = {};

            const dest = document.getElementById('input_destination').value;
            if (!dest) {
                Swal.fire('Pilih Tujuan', 'Harap pilih kota tujuan terlebih dahulu.', 'warning');
                return;
            }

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
                    cont_snap: data.contractor || '-'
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
                    cont_snap: '-'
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

            // SETELAH ADD, RESET SEMUA INPUT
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

            // SETELAH UPDATE, KEMBALI KE MODE AWAL (RESET FORM)
            cancelEdit();
        }

        function editItem(index) {
            editingIndex = index;
            let p = participants[index];

            document.getElementById('input_category').value = p.permission_category;
            document.getElementById('input_notes').value = p.notes;
            document.getElementById('input_destination').value = p.destination;

            if (p.type === 'registered') {
                switchMode('registered');
                document.getElementById('prev_name').innerText = p.name;
                document.getElementById('prev_id').innerText = "ID: " + p.identifier;
                document.getElementById('scan-preview').classList.remove('hidden');
                // Isi hidden input agar validasi addToCart tidak error kalau user salah klik
                // Tapi logika Add/Update dipisah indexnya, jadi aman.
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

        // --- FUNGSI RESET FORM (DIPERBAIKI) ---
        function resetFormInputs() {
            // 1. Reset Identitas
            document.getElementById('nik_input').value = '';
            document.getElementById('guest_input').value = '';
            document.getElementById('temp_emp_id').value = '';
            document.getElementById('scan-preview').classList.add('hidden');

            // 2. Reset Detail Izin (INI YANG KAMU MINTA)
            document.getElementById('input_notes').value = '';
            document.getElementById('input_destination').value = ''; // Reset Tujuan
            document.getElementById('input_category').value = 'Izin'; // Reset ke Default

            // 3. Fokus balik
            if (currentMode === 'registered') document.getElementById('nik_input').focus();
        }

        // --- FUNGSI CANCEL EDIT ---
        function cancelEdit() {
            editingIndex = null;
            resetFormInputs(); // Bersihkan form
            document.getElementById('btn-add-list').classList.remove('hidden');
            document.getElementById('btn-update-group').classList.add('hidden');
            refreshTableUI(); // Hilangkan highlight kuning
        }

        // --- FUNGSI HAPUS (MODIFIED) ---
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

                    // JIKA SEDANG MENGEDIT ITEM YANG DIHAPUS, RESET FORM!
                    if (editingIndex === index) {
                        cancelEdit();
                    } else {
                        // Kalau hapus item lain pun, sebaiknya form di-reset 
                        // supaya search box kosong dan siap scan lagi (sesuai request kamu)
                        resetFormInputs();
                    }

                    Swal.fire(
                        'Terhapus!',
                        'Data berhasil dihapus.',
                        'success'
                    )
                }
            })
        }

        function refreshTableUI() {
            const tbody = document.getElementById('cart-table-body');
            const countBadge = document.getElementById('count-badge');
            const hiddenInput = document.getElementById('participants_json');

            const headCont = document.getElementById('header_contractor').value || '-';
            const headDept = document.getElementById('header_dept').value || '-';
            const headLoc = document.getElementById('header_office').value || '-';

            const tableHead = document.querySelector('#cart-table-body').closest('table').querySelector('thead');

            // REVISI 1: Hapus class 'bg-yellow-600' di Header Tujuan
            tableHead.innerHTML = `
                <tr class="bg-gray-800 text-white">
                    <th class="px-2 py-2 text-left">No ID / NIK</th>
                    <th class="px-2 py-2 text-left">Nama</th>
                    <th class="px-2 py-2 text-left">Dept.</th>
                    <th class="px-2 py-2 text-left">Kontraktor</th>
                    <th class="px-2 py-2 text-left">Tujuan</th> 
                    <th class="px-2 py-2 text-left">Ket.</th>
                    <th class="px-2 py-2 text-center">Aksi</th>
                </tr>
            `;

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
                    let dCont = (p.type === 'registered') ? p.cont_snap : headCont;

                    let tr = document.createElement('tr');
                    tr.className = `transition-colors ${rowClass} text-xs`;

                    // REVISI 2: Hapus class 'bg-yellow-50 text-yellow-700' di Body Tujuan
                    // Ubah jadi text-gray-600 biasa
                    tr.innerHTML = `
                        <td class="px-2 py-2 border-b font-mono">${p.identifier}</td>
                        <td class="px-2 py-2 border-b font-bold text-gray-800">${p.name}</td>
                        <td class="px-2 py-2 border-b text-gray-600">${dDept}</td>
                        <td class="px-2 py-2 border-b text-gray-600 truncate max-w-[100px]" title="${dCont}">${dCont}</td>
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
                Swal.fire('Data Kosong', 'Daftar rombongan masih kosong. Masukkan minimal 1 orang.', 'error');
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

        // 4. MODAL LOGIC
        function openModal() {
            document.getElementById('modal-contractor').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('modal-contractor').classList.add('hidden');
        }

        async function loadContractorEmployees() {
            const contractorId = document.getElementById('modal_contractor_select').value;
            const tbody = document.getElementById('modal_employee_list');
            if (!contractorId) {
                tbody.innerHTML = '';
                return;
            }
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
                        cont_snap: '-',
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
    </script>
</x-app-layout>
