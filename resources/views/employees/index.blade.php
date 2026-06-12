<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 sm:gap-0">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manage Database Pegawai') }}
            </h2>
            <a href="{{ route('employees.create') }}"
                class="w-full sm:w-auto text-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow transition-colors">
                + Tambah Pegawai
            </a>
        </div>
    </x-slot>

    {{-- TAMBAHAN LIBRARY SELECT2 UNTUK PENCARIAN DROPDOWN --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .select2-container .select2-selection--single {
            height: 42px;
            border-color: #d1d5db;
            border-radius: 0.375rem;
            display: flex;
            align-items: center;
            font-size: 0.875rem;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            top: 7px;
            right: 8px;
        }

        .select2-dropdown {
            font-size: 0.875rem;
            border-color: #d1d5db;
            border-radius: 0.375rem;
        }

        .select2-container .select2-selection--single .select2-selection__rendered {
            padding-left: 0.75rem;
            padding-right: 20px;
        }
    </style>

    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div
                    class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 shadow-sm text-sm sm:text-base">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm rounded-xl sm:rounded-lg p-4 sm:p-6">

                {{-- FILTER SECTION --}}
                <form method="GET" action="{{ route('employees.index') }}"
                    class="mb-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">

                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari Nama / NIK..." class="border-gray-300 rounded-md shadow-sm text-sm w-full">

                    {{-- FILTER STATUS BARU --}}
                    <select name="filter_status"
                        class="border-gray-300 rounded-md shadow-sm text-sm w-full select2-filter">
                        <option value="">-- Semua Status --</option>
                        <option value="Aktif" {{ request('filter_status') == 'Aktif' ? 'selected' : '' }}>Aktif
                        </option>
                        <option value="Pending" {{ request('filter_status') == 'Pending' ? 'selected' : '' }}>Pending
                        </option>
                        <option value="Non-Aktif" {{ request('filter_status') == 'Non-Aktif' ? 'selected' : '' }}>
                            Non-Aktif</option>
                        <option value="Terhapus" {{ request('filter_status') == 'Terhapus' ? 'selected' : '' }}>Terhapus
                            (Arsip)</option>
                    </select>

                    <select name="filter_department"
                        class="border-gray-300 rounded-md shadow-sm text-sm w-full select2-filter">
                        <option value="">-- Semua Dept --</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept }}"
                                {{ request('filter_department') == $dept ? 'selected' : '' }}>{{ $dept }}
                            </option>
                        @endforeach
                    </select>

                    <select name="filter_contractor"
                        class="border-gray-300 rounded-md shadow-sm text-sm w-full select2-filter">
                        <option value="">-- Semua Kontraktor --</option>
                        @foreach ($contractors as $contractor)
                            <option value="{{ $contractor->code }}"
                                {{ request('filter_contractor') == $contractor->code ? 'selected' : '' }}>
                                {{ $contractor->name }}
                            </option>
                        @endforeach
                    </select>

                    <div class="relative w-full">
                        <label
                            class="absolute -top-2.5 left-2 bg-white px-1 text-[11px] font-semibold text-gray-500">Filter
                            Tgl Masuk</label>
                        <input type="date" name="filter_join_date" value="{{ request('filter_join_date') }}"
                            class="border-gray-300 rounded-md shadow-sm w-full h-full min-h-[42px] text-sm text-gray-700">
                    </div>

                    <div class="flex gap-2 sm:col-span-2 md:col-span-3 lg:col-span-1">
                        <button type="submit"
                            class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700 flex-1 text-sm font-semibold transition-colors">Filter</button>
                        <a href="{{ route('employees.index') }}"
                            class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 text-center flex items-center justify-center text-sm font-semibold transition-colors">Reset</a>
                    </div>
                </form>

                {{-- INFO KERANJANG CETAK --}}
                <div
                    class="mb-4 flex flex-col sm:flex-row justify-between items-start sm:items-center bg-blue-50 p-3 sm:p-4 rounded-lg border border-blue-200 gap-3 sm:gap-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-blue-600 font-bold text-lg" id="count-selected">0</span>
                        <span class="text-xs sm:text-sm text-blue-800">Pegawai terpilih.</span>
                        <button onclick="clearSelection()"
                            class="text-xs text-red-500 underline ml-0 sm:ml-2 hover:text-red-700 hidden"
                            id="btn-clear">Reset Pilihan</button>
                    </div>

                    <button type="button" onclick="submitBatchPrint()"
                        class="w-full sm:w-auto bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 sm:px-6 rounded shadow flex justify-center items-center gap-2 text-sm sm:text-base transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        CETAK TERPILIH
                    </button>
                </div>

                <form id="batch-print-form" action="{{ route('employees.printBatch') }}" method="POST" target="_blank"
                    class="hidden">
                    @csrf
                </form>

                {{-- TABEL DATA --}}
                <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
                    <table class="min-w-max w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-center w-10">
                                    <input type="checkbox" id="check-all-page" onclick="togglePage(this)"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 w-4 h-4 sm:w-5 sm:h-5">
                                </th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nama & ID</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tgl Masuk</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Jabatan</th>
                                <th
                                    class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status Cetak</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($employees as $emp)
                                @php
                                    $statusText = strtolower($emp->status);
                                    $isNonActive = $statusText == 'non-aktif' || $statusText == 'non aktif';
                                    $isPending = $statusText == 'pending';

                                    // Penentuan Warna Latar Belakang Baris (Background Row)
                                    $rowClass = is_null($emp->printed_at)
                                        ? 'bg-orange-50 hover:bg-orange-100'
                                        : 'bg-white hover:bg-gray-50';
                                    if ($isNonActive) {
                                        $rowClass = 'bg-gray-100 hover:bg-gray-200 opacity-80';
                                    } elseif ($isPending) {
                                        $rowClass = 'bg-yellow-50 hover:bg-yellow-100'; // Warna kuning tipis untuk baris Pending
                                    }
                                @endphp

                                <tr class="transition {{ $rowClass }}">
                                    <td class="px-4 py-4 text-center">
                                        <input type="checkbox" value="{{ $emp->id }}"
                                            class="emp-checkbox rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 w-4 h-4 sm:w-5 sm:h-5"
                                            onchange="updateSelection(this)">
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="flex items-start sm:items-center">
                                            <div class="flex-shrink-0 h-10 w-10 mt-1 sm:mt-0">
                                                @if ($emp->photo_path)
                                                    <img class="h-10 w-10 rounded-full object-cover border shadow-sm {{ $isNonActive ? 'grayscale' : '' }}"
                                                        src="{{ asset($emp->photo_path) }}">
                                                @else
                                                    <div
                                                        class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-[10px] sm:text-xs border shadow-sm font-medium">
                                                        No Pic</div>
                                                @endif
                                            </div>
                                            <div class="ml-3">
                                                <div class="text-sm font-bold text-gray-900">{{ $emp->name }}</div>
                                                <div class="text-xs text-gray-500 mt-0.5 mb-1.5">{{ $emp->nik ?? '-' }}
                                                </div>

                                                {{-- BADGE STATUS PEGAWAI (DENGAN DETEKSI TERHAPUS) --}}
                                                <div>
                                                    @if ($emp->trashed())
                                                        <span
                                                            class="px-2 py-0.5 inline-flex text-[9px] leading-4 font-semibold rounded bg-gray-200 text-gray-800 border border-gray-300">
                                                            Terhapus (Arsip)
                                                        </span>
                                                    @elseif ($isNonActive)
                                                        <span
                                                            class="px-2 py-0.5 inline-flex text-[9px] leading-4 font-semibold rounded bg-red-100 text-red-800 border border-red-200">
                                                            Non-Aktif
                                                        </span>
                                                    @elseif ($isPending)
                                                        <span
                                                            class="px-2 py-0.5 inline-flex text-[9px] leading-4 font-semibold rounded bg-yellow-200 text-yellow-800 border border-yellow-300">
                                                            Pending
                                                        </span>
                                                    @else
                                                        <span
                                                            class="px-2 py-0.5 inline-flex text-[9px] leading-4 font-semibold rounded bg-green-100 text-green-800 border border-green-200">
                                                            Aktif
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ $emp->join_date ? \Carbon\Carbon::parse($emp->join_date)->format('d-M-Y') : '-' }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $emp->position ?? '-' }}</div>
                                        <div class="text-xs text-gray-500 mt-0.5 truncate max-w-[150px] sm:max-w-[200px]"
                                            title="{{ $emp->contractor ? $emp->contractor->name : '-' }}">
                                            {{ $emp->contractor ? $emp->contractor->name : '-' }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-center">
                                        @if (is_null($emp->printed_at))
                                            <span
                                                class="px-2 sm:px-3 py-1 inline-flex text-[10px] sm:text-xs leading-5 font-bold rounded-full bg-orange-100 text-orange-800 border border-orange-200">
                                                Belum Cetak
                                            </span>
                                        @else
                                            <span
                                                class="px-2 sm:px-3 py-1 inline-flex text-[10px] sm:text-xs leading-5 font-bold rounded-full bg-blue-100 text-blue-800 border border-blue-200">
                                                Sudah Cetak
                                            </span>
                                        @endif
                                    </td>

                                    {{-- KOLOM AKSI TERBARU (DENGAN TOMBOL CETAK SATUAN) --}}
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex flex-col sm:flex-row gap-2">

                                            {{-- TOMBOL CETAK SATUAN --}}
                                            <a href="{{ route('employees.printIdCard', $emp->id) }}" target="_blank"
                                                class="text-green-600 hover:text-green-900 bg-green-50 hover:bg-green-100 px-3 py-1.5 rounded flex items-center justify-center gap-1 transition-colors"
                                                title="Cetak ID Card">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                                </svg>
                                                <span class="sm:hidden lg:inline">Cetak</span>
                                            </a>

                                            <a href="{{ route('employees.show', $emp->id) }}"
                                                class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded flex items-center justify-center gap-1 transition-colors"
                                                title="Lihat Riwayat Pekerja">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span class="sm:hidden lg:inline">History</span>
                                            </a>
                                            <a href="{{ route('employees.edit', $emp->id) }}"
                                                class="text-yellow-600 hover:text-yellow-900 bg-yellow-50 hover:bg-yellow-100 px-3 py-1.5 rounded text-center transition-colors">Edit</a>
                                            <form action="{{ route('employees.destroy', $emp->id) }}" method="POST"
                                                class="m-0 form-delete">
                                                @csrf @method('DELETE')
                                                <button type="button"
                                                    class="btn-delete w-full text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded text-center transition-colors">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-gray-500 italic bg-gray-50">
                                        Data pegawai tidak ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-6">
                    {{ $employees->links() }}
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        const STORAGE_KEY = 'selected_employees_print';

        document.addEventListener("DOMContentLoaded", function() {
            renderCheckboxes();
            updateCountDisplay();

            document.getElementById('batch-print-form').addEventListener('submit', function() {
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
            });
        });

        $(document).ready(function() {
            $('.select2-filter').select2({
                width: '100%'
            });
        });

        function renderCheckboxes() {
            let selectedIds = getSelectedIds();
            let checkboxes = document.querySelectorAll('.emp-checkbox');
            checkboxes.forEach(cb => {
                if (selectedIds.includes(cb.value)) {
                    cb.checked = true;
                }
            });
        }

        function updateSelection(checkbox) {
            let selectedIds = getSelectedIds();
            let val = checkbox.value;
            if (checkbox.checked) {
                if (!selectedIds.includes(val)) selectedIds.push(val);
            } else {
                selectedIds = selectedIds.filter(id => id !== val);
            }
            saveSelectedIds(selectedIds);
            updateCountDisplay();
        }

        function togglePage(source) {
            let checkboxes = document.querySelectorAll('.emp-checkbox');
            let selectedIds = getSelectedIds();
            checkboxes.forEach(cb => {
                cb.checked = source.checked;
                let val = cb.value;
                if (source.checked) {
                    if (!selectedIds.includes(val)) selectedIds.push(val);
                } else {
                    selectedIds = selectedIds.filter(id => id !== val);
                }
            });
            saveSelectedIds(selectedIds);
            updateCountDisplay();
        }

        function submitBatchPrint() {
            let selectedIds = getSelectedIds();
            if (selectedIds.length === 0) {
                alert("Belum ada pegawai yang dipilih untuk dicetak!");
                return;
            }
            let form = document.getElementById('batch-print-form');
            form.innerHTML = '@csrf';
            selectedIds.forEach((id) => {
                let input = document.createElement("input");
                input.type = "hidden";
                input.name = "employee_ids[]";
                input.value = id;
                form.appendChild(input);
            });
            form.submit();
            clearSelection();
        }

        function getSelectedIds() {
            let stored = sessionStorage.getItem(STORAGE_KEY);
            return stored ? JSON.parse(stored) : [];
        }

        function saveSelectedIds(ids) {
            sessionStorage.setItem(STORAGE_KEY, JSON.stringify(ids));
        }

        function updateCountDisplay() {
            let count = getSelectedIds().length;
            document.getElementById('count-selected').innerText = count;
            let btnClear = document.getElementById('btn-clear');
            if (count > 0) {
                btnClear.classList.remove('hidden');
            } else {
                btnClear.classList.add('hidden');
            }
        }

        function clearSelection() {
            sessionStorage.removeItem(STORAGE_KEY);
            document.querySelectorAll('.emp-checkbox').forEach(cb => cb.checked = false);
            document.getElementById('check-all-page').checked = false;
            updateCountDisplay();
        }

        $(document).ready(function() {
            // ... script select2 yang sudah ada biarkan saja ...

            // LOGIKA SWEETALERT UNTUK TOMBOL HAPUS DENGAN ALASAN
            $('.btn-delete').on('click', function(e) {
                e.preventDefault();
                let form = $(this).closest('.form-delete');

                Swal.fire({
                    title: 'Yakin hapus data ini?',
                    text: 'Silakan masukkan alasan penghapusan (Opsional):',
                    input: 'textarea',
                    inputPlaceholder: 'Contoh: Karyawan sudah tidak aktif / Salah input data...',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus Data!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Tangkap isi teks alasan (jika ada)
                        let reason = result.value || '';

                        // Buat input tersembunyi (hidden) untuk mengirim alasan ke controller
                        $('<input>').attr({
                            type: 'hidden',
                            name: 'delete_reason',
                            value: reason
                        }).appendTo(form);

                        // Submit form
                        form.submit();
                    }
                });
            });
        });
    </script>
</x-app-layout>
