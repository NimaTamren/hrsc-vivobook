<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Permit: Input Rombongan') }}
        </h2>
    </x-slot>

    {{-- TAMBAHAN: CSS Tom Select untuk Fitur Pencarian Dropdown --}}
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
    <style>
        /* Menyesuaikan desain Tom Select agar mirip dengan Tailwind */
        .ts-control {
            border-radius: 0.5rem !important;
            padding: 0.75rem !important;
            border-color: #d1d5db !important;
            font-size: 0.875rem !important;
            font-weight: 700 !important;
            color: #1f2937 !important;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05) !important;
        }

        .ts-control.focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 1px #6366f1 !important;
        }

        .ts-wrapper.single .ts-control:after {
            border-color: #4b5563 transparent transparent transparent !important;
        }
    </style>

    <div class="py-4 md:py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 px-4 space-y-4 md:space-y-6">

            <form action="{{ route('permits.store') }}" method="POST" id="permitForm">
                @csrf
                <input type="hidden" name="participants" id="participants_json">
                <input type="hidden" name="contractor_name" id="contractor_name_input">

                {{-- 1. KOTAK SETTING UTAMA --}}
                <div class="bg-white p-4 md:p-6 rounded-xl shadow-lg border-t-4 border-indigo-600 mb-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <span
                            class="bg-indigo-100 text-indigo-700 w-8 h-8 flex items-center justify-center rounded-full mr-2 text-sm shrink-0">1</span>
                        Pengaturan Surat Jalan
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                        <div>
                            <label class="block font-bold text-sm text-gray-700 uppercase mb-2">Filter Vendor</label>
                            <select id="main_contractor_id" class="w-full">
                                <option value="">-- Ketik untuk Mencari Vendor --</option>
                                @foreach ($contractors as $c)
                                    <option value="{{ $c->code }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-sm text-gray-700 uppercase mb-2">Tipe Surat Jalan</label>
                            <select name="type" id="header_type" required
                                class="w-full border-gray-300 rounded-lg p-3 bg-yellow-50 font-bold text-indigo-900 focus:ring-indigo-500 shadow-sm">
                                <option value="Keluar Kembali">Keluar Kembali</option>
                                <option value="Keluar Selamanya">Keluar Selamanya</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- 2. KOTAK DAFTAR PEGAWAI --}}
                <div id="employee_list_section"
                    class="bg-white p-4 md:p-6 rounded-xl shadow-lg border-t-4 border-green-500 relative">
                    <h3
                        class="text-lg font-bold text-gray-800 mb-4 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex items-center">
                            <span
                                class="bg-green-100 text-green-700 w-8 h-8 flex items-center justify-center rounded-full mr-2 text-sm shrink-0">2</span>
                            Pilih Karyawan & Isi Tujuan
                        </div>
                        <div
                            class="text-sm bg-gray-100 px-3 py-1 rounded-full font-bold text-gray-700 self-start md:self-auto">
                            Terpilih: <span id="selected_count" class="text-indigo-600">0</span> Orang
                        </div>
                    </h3>

                    <div class="flex flex-col md:flex-row justify-between items-center mb-4 gap-3">
                        <input type="text" id="search_input" onkeyup="applySearch()"
                            placeholder="🔍 Cari Nama / NIK / ID..."
                            class="w-full md:w-1/3 border-gray-300 rounded-lg p-2 text-sm focus:ring-green-500 shadow-sm">
                    </div>

                    <div class="overflow-x-auto border rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-800 text-white">
                                <tr class="whitespace-nowrap">
                                    <th class="px-4 py-3 text-center w-12">
                                        <input type="checkbox" id="check_all" onclick="toggleSelectAll(this)"
                                            class="w-5 h-5 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500 cursor-pointer">
                                    </th>
                                    <th class="px-4 py-3 text-left">No ID</th>
                                    <th class="px-4 py-3 text-left">Nama Karyawan</th>
                                    <th class="px-4 py-3 text-left">Departemen</th>
                                    <th class="px-4 py-3 text-left">Tujuan</th>
                                    <th class="px-4 py-3 text-left">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody id="table_body" class="bg-white divide-y divide-gray-200">
                                <tr>
                                    <td colspan="6" class="text-center py-6 font-bold text-gray-500 italic">Silakan
                                        pilih Vendor di atas terlebih dahulu.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- PAGINATION --}}
                    <div class="flex flex-col md:flex-row justify-between items-center mt-4 gap-4">
                        <div class="text-sm text-gray-600">
                            Halaman <span id="page_info" class="font-bold">0 / 0</span>
                        </div>
                        <div class="flex gap-2 w-full md:w-auto">
                            <button type="button" onclick="prevPage()"
                                class="flex-1 md:flex-none px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg font-bold text-sm text-gray-700 transition">Sebelumnya</button>
                            <button type="button" onclick="nextPage()"
                                class="flex-1 md:flex-none px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg font-bold text-sm text-gray-700 transition">Selanjutnya</button>
                        </div>
                    </div>

                    {{-- TOMBOL SUBMIT --}}
                    <div class="mt-8 border-t pt-6">
                        <button type="button" onclick="validateSubmission()"
                            class="w-full bg-indigo-900 hover:bg-black text-white font-bold py-3 md:py-4 rounded-xl shadow-xl flex items-center justify-center gap-2 text-base md:text-lg transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            <span>CETAK SURAT JALAN UNTUK <span id="btn_count">0</span> ORANG</span>
                        </button>
                    </div>
                </div>
            </form>

            {{-- 3. TABEL RIWAYAT LENGKAP --}}
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4 md:p-6 mt-8">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-800">📋 Riwayat Surat Jalan</h3>
                </div>
                <div class="overflow-x-auto border rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr class="whitespace-nowrap">
                                <th class="px-4 py-3 text-left font-bold text-gray-500">Jam & Tanggal</th>
                                <th class="px-4 py-3 text-left font-bold text-gray-500">Kontraktor / Referensi</th>
                                <th class="px-4 py-3 text-left font-bold text-gray-500">Jml Orang</th>
                                <th class="px-4 py-3 text-left font-bold text-gray-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($permitHistory as $permit)
                                <tr class="hover:bg-gray-50 whitespace-nowrap">
                                    <td class="px-4 py-3">
                                        <div class="font-bold text-gray-800">{{ $permit->created_at->format('H:i') }}
                                        </div>
                                        <div class="text-xs text-gray-500">{{ $permit->created_at->format('d M Y') }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="font-bold text-gray-900">{{ $permit->contractor_name }}</div>
                                        <div class="text-xs text-gray-500 font-mono">{{ $permit->letter_reference }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded-full font-bold">{{ $permit->total_people }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('permits.print', ['ref' => $permit->letter_reference]) }}"
                                            target="_blank"
                                            class="text-indigo-600 font-bold hover:underline bg-indigo-50 px-3 py-1 rounded border border-indigo-200 inline-block">Cetak
                                            Ulang</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-gray-400 italic">Belum ada
                                        riwayat surat jalan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 overflow-x-auto">{{ $permitHistory->links() }}</div>
            </div>
        </div>
    </div>

    {{-- TAMBAHAN: Script JS untuk Tom Select --}}
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        const regenciesList = @json($regencies);

        let allEmployees = [];
        let filteredData = [];
        let selectedMap = new Map();
        let currentPage = 1;
        const itemsPerPage = 30;
        let vendorSelectInstance;

        // 1. INISIALISASI TOM SELECT (Dengan Error Handling)
        document.addEventListener('DOMContentLoaded', function() {
            try {
                vendorSelectInstance = new TomSelect("#main_contractor_id", {
                    create: false,
                    sortField: {
                        field: "text",
                        direction: "asc"
                    },
                    onChange: function(value) {
                        console.log("🔔 Vendor dipilih, ID:", value);
                        fetchEmployees(value); // Panggil fungsi fetch
                    }
                });
                console.log("✅ Tom Select berhasil dimuat!");
            } catch (error) {
                console.error("❌ Tom Select gagal dimuat:", error);
            }
        });

        // 2. FUNGSI UTAMA AMBIL DATA
        async function fetchEmployees(selectedValue = null) {
            const vendorSelect = document.getElementById('main_contractor_id');
            // Gunakan parameter dari Tom Select, atau fallback ke value dropdown asli
            const vendorId = selectedValue || vendorSelect.value;

            // CARA PALING AMAN: Ambil nama vendor dari elemen select HTML asli
            let vendorName = '';
            if (vendorId && vendorSelect.selectedIndex >= 0) {
                vendorName = vendorSelect.options[vendorSelect.selectedIndex].text;
            }

            document.getElementById('contractor_name_input').value = vendorName;

            selectedMap.clear();
            document.getElementById('search_input').value = '';
            updateCounterUI();

            const tbody = document.getElementById('table_body');

            if (!vendorId) {
                tbody.innerHTML =
                    '<tr><td colspan="6" class="text-center py-6 font-bold text-gray-500 italic">Silakan pilih Vendor di atas terlebih dahulu.</td></tr>';
                document.getElementById('page_info').innerText = '0 / 0';
                return;
            }

            tbody.innerHTML =
                '<tr><td colspan="6" class="text-center py-6 font-bold text-indigo-500">Memuat data karyawan... ⏳</td></tr>';

            console.log("🚀 Mengirim request ke server untuk Vendor ID:", vendorId);

            try {
                const response = await fetch('{{ route('permits.get_by_contractor') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        contractor_id: vendorId
                    })
                });

                if (!response.ok) throw new Error("Server mengembalikan status " + response.status);

                const data = await response.json();
                console.log("📦 Data diterima dari server:", data.length, "karyawan");

                allEmployees = data.map(emp => ({
                    ...emp,
                    destination: '',
                    notes: ''
                }));

                applySearch();
            } catch (error) {
                console.error("❌ Gagal Fetch:", error);
                Swal.fire('Error', 'Gagal memuat data karyawan. Cek koneksi atau Console (F12).', 'error');
                tbody.innerHTML =
                    '<tr><td colspan="6" class="text-center py-6 font-bold text-red-500">Terjadi kesalahan sistem.</td></tr>';
            }
        }

        // 3. FUNGSI PENCARIAN & TABEL
        function applySearch() {
            const keyword = document.getElementById('search_input').value.toLowerCase();
            filteredData = allEmployees.filter(emp => {
                return (emp.name && emp.name.toLowerCase().includes(keyword)) ||
                    (emp.nik && emp.nik.toLowerCase().includes(keyword)) ||
                    (emp.no_id && emp.no_id.toLowerCase().includes(keyword));
            });
            currentPage = 1;
            renderTable();
        }

        function renderTable() {
            const tbody = document.getElementById('table_body');
            tbody.innerHTML = '';

            if (filteredData.length === 0) {
                tbody.innerHTML =
                    '<tr><td colspan="6" class="text-center py-6 font-bold text-gray-500 italic">Tidak ada data karyawan ditemukan.</td></tr>';
                document.getElementById('page_info').innerText = '0 / 0';
                return;
            }

            const totalPages = Math.ceil(filteredData.length / itemsPerPage);
            const start = (currentPage - 1) * itemsPerPage;
            const end = start + itemsPerPage;
            const pageData = filteredData.slice(start, end);

            document.getElementById('page_info').innerText = `${currentPage} / ${totalPages}`;
            let allCheckedOnThisPage = true;

            pageData.forEach(emp => {
                const isChecked = selectedMap.has(emp.id);
                if (!isChecked) allCheckedOnThisPage = false;

                const tr = document.createElement('tr');
                tr.className = isChecked ? "bg-indigo-50 hover:bg-indigo-100 transition-colors whitespace-nowrap" :
                    "hover:bg-gray-50 transition-colors whitespace-nowrap";

                let optionsHtml = '<option value="">-- Pilih Tujuan --</option>';
                regenciesList.forEach(reg => {
                    let selected = (emp.destination === reg.name) ? 'selected' : '';
                    optionsHtml += `<option value="${reg.name}" ${selected}>${reg.name}</option>`;
                });

                tr.innerHTML = `
                    <td class="px-4 py-3 border-b text-center cursor-pointer" onclick="toggleRowSelect(${emp.id})">
                        <input type="checkbox" id="chk_${emp.id}" class="w-5 h-5 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500 cursor-pointer pointer-events-none" ${isChecked ? 'checked' : ''}>
                    </td>
                    <td class="px-4 py-3 border-b font-mono text-gray-700 text-xs cursor-pointer" onclick="toggleRowSelect(${emp.id})">${emp.no_id || '-'}</td>
                    <td class="px-4 py-3 border-b font-bold text-gray-900 cursor-pointer" onclick="toggleRowSelect(${emp.id})">${emp.name}</td>
                    <td class="px-4 py-3 border-b text-gray-600 text-xs cursor-pointer" onclick="toggleRowSelect(${emp.id})">${emp.department || '-'}</td>
                    
                    <td class="px-2 py-2 border-b">
                        <select data-empid="${emp.id}" onclick="event.stopPropagation()" class="w-full min-w-[130px] text-xs border-gray-300 rounded bg-yellow-50 focus:ring-indigo-500">
                            ${optionsHtml}
                        </select>
                    </td>
                    <td class="px-2 py-2 border-b">
                        <input type="text" onclick="event.stopPropagation()" oninput="updateEmpField(${emp.id}, 'notes', this.value)" value="${emp.notes || ''}" placeholder="Ket. Tambahan..." class="w-full min-w-[140px] text-xs border-gray-300 rounded focus:ring-indigo-500">
                    </td>
                `;
                tbody.appendChild(tr);
            });

            // Inisialisasi Tom Select pada semua dropdown Tujuan yang baru dirender
            // supaya user bisa ketik untuk filter (search-as-you-type)
            tbody.querySelectorAll('select').forEach(selectEl => {
                // Hindari inisialisasi ganda jika sudah ada instance Tom Select
                if (selectEl.tomselect) return;
                new TomSelect(selectEl, {
                    maxOptions: 500,
                    placeholder: '-- Pilih Tujuan --',
                    onChange: function(value) {
                        // Sinkronisasi nilai ke data internal (updateEmpField) karena
                        // Tom Select meng-hide elemen <select> asli & pakai elemen baru
                        const empId = parseInt(selectEl.getAttribute('data-empid'));
                        if (empId) updateEmpField(empId, 'destination', value);
                    }
                });
            });

            document.getElementById('check_all').checked = allCheckedOnThisPage && pageData.length > 0;
        }

        // 4. LOGIKA UPDATE, PAGINASI, & SUBMIT
        function updateEmpField(empId, field, value) {
            const emp = allEmployees.find(e => e.id === empId);
            if (emp) {
                emp[field] = value;
                if (selectedMap.has(empId)) {
                    selectedMap.set(empId, emp);
                }
            }
        }

        function nextPage() {
            const totalPages = Math.ceil(filteredData.length / itemsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                renderTable();
            }
        }

        function prevPage() {
            if (currentPage > 1) {
                currentPage--;
                renderTable();
            }
        }

        function toggleRowSelect(empId) {
            const emp = allEmployees.find(e => e.id === empId);
            if (selectedMap.has(empId)) {
                selectedMap.delete(empId);
            } else {
                selectedMap.set(empId, emp);
            }
            renderTable();
            updateCounterUI();
        }

        function toggleSelectAll(source) {
            const isChecked = source.checked;
            const start = (currentPage - 1) * itemsPerPage;
            const end = start + itemsPerPage;
            const pageData = filteredData.slice(start, end);

            pageData.forEach(emp => {
                if (isChecked) {
                    selectedMap.set(emp.id, emp);
                } else {
                    selectedMap.delete(emp.id);
                }
            });

            renderTable();
            updateCounterUI();
        }

        function updateCounterUI() {
            const count = selectedMap.size;
            document.getElementById('selected_count').innerText = count;
            document.getElementById('btn_count').innerText = count;
        }

        function validateSubmission() {
            if (selectedMap.size === 0) {
                Swal.fire('Data Kosong', 'Silakan centang minimal 1 karyawan terlebih dahulu!', 'warning');
                return;
            }

            const participantsArray = Array.from(selectedMap.values());

            let adaTujuanKosong = false;
            for (let p of participantsArray) {
                if (!p.destination || p.destination === '') {
                    adaTujuanKosong = true;
                    break;
                }
            }

            if (adaTujuanKosong) {
                Swal.fire('Tujuan Kosong!', 'Harap pilih "Tujuan" dari dropdown untuk semua karyawan yang dicentang.',
                    'error');
                return;
            }

            document.getElementById('participants_json').value = JSON.stringify(participantsArray);
            const jenisSurat = document.getElementById('header_type').options[document.getElementById('header_type')
                .selectedIndex].text;

            Swal.fire({
                title: 'Konfirmasi Cetak?',
                html: `Anda akan mencetak surat jalan untuk <b>${selectedMap.size} Orang</b>.<br><br>Tipe: <b class="text-red-600">${jenisSurat}</b>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#312E81',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Cetak & Simpan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses Data...',
                        html: 'Mohon tunggu, sedang membuat surat jalan.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    document.getElementById('permitForm').submit();
                }
            });
        }
    </script>
</x-app-layout>