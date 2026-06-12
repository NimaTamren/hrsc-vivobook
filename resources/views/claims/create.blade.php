<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Transport Claim: Input Rombongan') }}
        </h2>
    </x-slot>

    {{-- CSS Tom Select (Agar bisa di-search dan estetik) --}}
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
    <style>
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

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <div class="py-6 md:py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- ALERT SUCCESS/ERROR --}}
            @if (session('success'))
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: "{{ session('success') }}",
                        timer: 3000,
                        showConfirmButton: false
                    });
                </script>
            @endif
            @if ($errors->any())
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: "{{ $errors->first() }}"
                    });
                </script>
            @endif

            <form action="{{ route('claims.store') }}" method="POST" id="claimForm">
                @csrf
                <input type="hidden" name="participants" id="participants_json">

                {{-- PANEL 1: PENGATURAN KLAIM --}}
                <div class="bg-white p-5 sm:p-6 rounded-xl shadow-sm border-t-4 border-indigo-600 mb-6">
                    <h3 class="text-base sm:text-lg font-bold text-gray-800 mb-6 flex items-center">
                        <span
                            class="bg-indigo-100 text-indigo-700 w-8 h-8 flex items-center justify-center rounded-full mr-3 text-sm">1</span>
                        Pengaturan Pengajuan Klaim
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 sm:gap-6">
                        <div class="md:col-span-2">
                            <label class="block font-bold text-xs text-gray-700 uppercase mb-2">Filter Vendor
                                (Wajib)</label>
                            <select id="main_contractor_id" class="w-full">
                                <option value="">-- Ketik untuk Mencari Vendor --</option>
                                @foreach ($contractors as $c)
                                    <option value="{{ $c->code }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-xs text-gray-700 uppercase mb-2">Jenis Klaim</label>
                            <select name="type" id="claim_type" onchange="renderTable()"
                                class="w-full border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 rounded-lg p-3 font-bold text-indigo-900 bg-yellow-50 transition-colors">
                                <option value="CLAIM_IN">Kedatangan (IN)</option>
                                <option value="CLAIM_OUT">Kepulangan (OUT)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-xs text-gray-700 uppercase mb-2">Tgl Pengajuan</label>
                            <input type="text" name="date_claim" id="date_claim"
                                class="w-full border-gray-300 rounded-lg p-3 font-bold text-gray-800 bg-white cursor-pointer"
                                placeholder="Pilih Tanggal..." required>
                        </div>
                    </div>
                    <div class="mt-4">
                        <label class="block font-bold text-xs text-gray-700 uppercase mb-2">Catatan Klaim
                            (Opsional)</label>
                        <input type="text" name="notes" placeholder="Contoh: Klaim rombongan bulan Maret..."
                            class="w-full border-gray-300 rounded-lg p-3 text-gray-800 bg-gray-50">
                    </div>
                </div>

                {{-- PANEL 2: TABEL KARYAWAN --}}
                <div class="bg-white p-5 sm:p-6 rounded-xl shadow-sm border-t-4 border-green-500">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-4">
                        <h3 class="text-base sm:text-lg font-bold text-gray-800 flex items-center">
                            <span
                                class="bg-green-100 text-green-700 w-8 h-8 flex items-center justify-center rounded-full mr-3 text-sm">2</span>
                            Pilih Karyawan
                        </h3>
                        <div
                            class="text-xs sm:text-sm font-bold text-gray-600 bg-gray-100 px-4 py-2 rounded-lg self-start sm:self-auto">
                            Terpilih: <span id="count-badge" class="text-green-600 text-lg">0</span> Orang
                        </div>
                    </div>

                    {{-- MOBILE SCROLLABLE TABLE --}}
                    <div class="overflow-x-auto border border-gray-200 rounded-lg shadow-inner">
                        <table class="min-w-full divide-y divide-gray-200 text-sm whitespace-nowrap">
                            <thead class="bg-gray-800 text-white">
                                <tr>
                                    <th class="px-4 py-3 text-center w-10">
                                        <input type="checkbox" id="selectAll" onclick="toggleAll(this)"
                                            class="rounded border-gray-400 text-green-500 focus:ring-green-500 bg-gray-700 w-5 h-5 cursor-pointer">
                                    </th>
                                    <th class="px-4 py-3 text-left font-semibold tracking-wider">No ID / NIK</th>
                                    <th class="px-4 py-3 text-left font-semibold tracking-wider">Nama Karyawan</th>
                                    <th class="px-4 py-3 text-left font-semibold tracking-wider">Dept. & Posisi</th>
                                    <th class="px-4 py-3 text-left font-semibold text-yellow-400 tracking-wider">
                                        Provinsi (KTP)</th>
                                    <th class="px-4 py-3 text-right font-semibold text-yellow-400 tracking-wider">Harga
                                        Klaim</th>
                                    <th class="px-4 py-3 text-center font-semibold tracking-wider">Status / Info</th>
                                </tr>
                            </thead>
                            <tbody id="employee_table_body" class="bg-white divide-y divide-gray-200">
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-500 italic">
                                        Silakan pilih Kontraktor di atas terlebih dahulu.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- TOMBOL SUBMIT BAWAH --}}
                    <div
                        class="mt-8 flex flex-col-reverse sm:flex-row justify-between items-center gap-4 border-t border-gray-200 pt-6">
                        <a href="{{ route('claims.record') }}"
                            class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-3.5 border-2 border-blue-500 text-sm font-bold rounded-lg text-blue-700 hover:bg-blue-50 transition">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            LIHAT REKAP DATA
                        </a>

                        <button type="button" onclick="submitBatchClaim()"
                            class="w-full sm:w-auto bg-gray-900 hover:bg-black text-white font-bold py-3.5 px-8 rounded-xl shadow-lg flex items-center justify-center gap-2 text-base sm:text-lg transition transform hover:scale-105 active:scale-95">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            PROSES KLAIM TERPILIH
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

    <script>
        let allEmployees = [];
        let vendorSelectInstance;

        document.addEventListener('DOMContentLoaded', function() {
            // Inisialisasi Kalender
            flatpickr("#date_claim", {
                altInput: true,
                altFormat: "d/m/Y",
                dateFormat: "Y-m-d",
                defaultDate: "today",
                disableMobile: true
            });

            // Inisialisasi Tom Select
            vendorSelectInstance = new TomSelect("#main_contractor_id", {
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc"
                },
                // Trigger AJAX saat vendor dipilih
                onChange: function(value) {
                    fetchEmployees();
                }
            });
        });

        // 1. Ambil data dari server
        async function fetchEmployees() {
            const vendorCode = vendorSelectInstance.getValue(); // Ini sekarang berisi CODE, bukan ID
            const tbody = document.getElementById('employee_table_body');

            if (!vendorCode) {
                tbody.innerHTML =
                    '<tr><td colspan="7" class="px-4 py-8 text-center text-gray-500 italic">Silakan pilih Kontraktor di atas terlebih dahulu.</td></tr>';
                allEmployees = [];
                updateCount();
                return;
            }

            tbody.innerHTML =
                '<tr><td colspan="7" class="px-4 py-8 text-center font-bold text-indigo-600 animate-pulse">Sedang memuat data... Mohon tunggu.</td></tr>';

            try {
                const response = await fetch('{{ route('claims.get_by_contractor') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        contractor_id: vendorCode
                    }) // Mengirim CODE ke Controller
                });

                allEmployees = await response.json();
                document.getElementById('selectAll').checked = false;
                renderTable();
            } catch (error) {
                console.error(error);
                tbody.innerHTML =
                    '<tr><td colspan="7" class="px-4 py-8 text-center text-red-500 font-bold">Gagal memuat data jaringan.</td></tr>';
            }
        }

        // 2. Render Tabel (Mengecek Harga & Kelayakan Masa Kerja yang dikirim dari Backend)
        function renderTable() {
            const tbody = document.getElementById('employee_table_body');
            const claimType = document.getElementById('claim_type').value;

            if (allEmployees.length === 0) {
                tbody.innerHTML =
                    '<tr><td colspan="7" class="px-4 py-8 text-center text-gray-500 italic">Tidak ada data pegawai aktif di Kontraktor ini yang sesuai kriteria.</td></tr>';
                updateCount();
                return;
            }

            tbody.innerHTML = '';

            allEmployees.forEach((emp, index) => {
                let currentAmount = (claimType === 'CLAIM_IN') ? emp.amount_in : emp.amount_out;
                let isBlocked = false;
                let statusDisplay =
                    '<span class="text-lg cursor-help drop-shadow-sm" title="Siap Diklaim">✅</span>';

                if (currentAmount == 0 || currentAmount == null) {
                    isBlocked = true;
                    statusDisplay =
                        '<span class="text-lg cursor-help drop-shadow-sm" title="Tarif Rp 0 / KTP Tidak Terdaftar">❌</span>';
                }

                if (claimType === 'CLAIM_OUT' && emp.is_plantation) {
                    isBlocked = true;
                    statusDisplay =
                        '<span class="text-lg cursor-help drop-shadow-sm" title="Plantation Tidak Bisa OUT">❌</span>';
                }

                // Mengecek kelayakan (masa kerja, dll) yang disuplai backend
                if (claimType === 'CLAIM_IN' && !emp.eligible) {
                    isBlocked = true;
                    statusDisplay =
                        `<span class="px-2 py-1 rounded text-red-600 bg-red-100 text-[10px] font-bold shadow-sm whitespace-normal text-center block leading-tight max-w-[120px] mx-auto">${emp.eligibility_message}</span>`;
                }

                let formattedPrice = new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }).format(currentAmount);

                let tr = document.createElement('tr');
                tr.className = `hover:bg-gray-50 transition-colors ${isBlocked ? 'opacity-50 bg-gray-100' : ''}`;

                tr.innerHTML = `
                    <td class="px-4 py-3 text-center border-r border-gray-100">
                        <input type="checkbox" class="emp-checkbox w-5 h-5 rounded border-gray-400 text-green-600 focus:ring-green-500 cursor-pointer" 
                            value="${index}" ${isBlocked ? 'disabled' : ''} onchange="updateCount()">
                    </td>
                    <td class="px-4 py-3 border-r border-gray-100">
                        <div class="font-mono font-bold text-gray-800">${emp.no_id}</div>
                        <div class="text-xs text-gray-500">${emp.nik}</div>
                    </td>
                    <td class="px-4 py-3 border-r border-gray-100 font-bold text-gray-900 uppercase tracking-wide">${emp.name}</td>
                    <td class="px-4 py-3 border-r border-gray-100 text-xs">
                        <span class="font-bold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded">${emp.department}</span><br>
                        <span class="text-gray-600 mt-1 inline-block">${emp.position} - ${emp.office_location}</span>
                    </td>
                    <td class="px-4 py-3 border-r border-gray-100 font-bold text-gray-800 bg-yellow-50/30">${emp.province}</td>
                    <td class="px-4 py-3 border-r border-gray-100 text-right font-mono font-bold text-green-700 bg-yellow-50/30">${formattedPrice}</td>
                    <td class="px-4 py-3 text-center align-middle">
                        ${statusDisplay}
                    </td>
                `;
                tbody.appendChild(tr);
            });

            document.getElementById('selectAll').checked = false;
            updateCount();
        }

        // 3. Logika Centang Checkbox
        function toggleAll(source) {
            const checkboxes = document.querySelectorAll('.emp-checkbox:not(:disabled)');
            checkboxes.forEach(cb => cb.checked = source.checked);
            updateCount();
        }

        function updateCount() {
            const checked = document.querySelectorAll('.emp-checkbox:checked').length;
            document.getElementById('count-badge').innerText = checked;

            const enabledBoxes = document.querySelectorAll('.emp-checkbox:not(:disabled)').length;
            if (enabledBoxes > 0 && checked === enabledBoxes) {
                document.getElementById('selectAll').checked = true;
            } else {
                document.getElementById('selectAll').checked = false;
            }
        }

        // 4. Submit Data
        function submitBatchClaim() {
            const checkedBoxes = document.querySelectorAll('.emp-checkbox:checked');
            const claimType = document.getElementById('claim_type').value;

            if (checkedBoxes.length === 0) {
                Swal.fire('Data Kosong', 'Silakan centang minimal 1 pegawai untuk diproses!', 'warning');
                return;
            }

            let finalData = [];
            checkedBoxes.forEach(cb => {
                let empIndex = cb.value;
                let emp = allEmployees[empIndex];
                let amt = (claimType === 'CLAIM_IN') ? emp.amount_in : emp.amount_out;

                finalData.push({
                    id: emp.id,
                    amount: amt
                });
            });

            document.getElementById('participants_json').value = JSON.stringify(finalData);

            Swal.fire({
                title: `Proses Klaim ${checkedBoxes.length} Orang?`,
                text: "Pastikan data sudah benar. Klaim yang berhasil akan masuk ke halaman rekap.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#1f2937',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Simpan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('claimForm').submit();
                }
            });
        }
    </script>
</x-app-layout>
