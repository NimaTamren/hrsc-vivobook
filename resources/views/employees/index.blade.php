<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manage Database Pegawai') }}
            </h2>
            <a href="{{ route('employees.create') }}"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow">
                + Tambah Pegawai
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                {{-- FILTER SECTION --}}
                <form method="GET" action="{{ route('employees.index') }}"
                    class="mb-6 grid grid-cols-1 md:grid-cols-5 gap-4">

                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari Nama / NIK..." class="border-gray-300 rounded-md shadow-sm">

                    <select name="filter_department" class="border-gray-300 rounded-md shadow-sm">
                        <option value="">-- Semua Dept --</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept }}"
                                {{ request('filter_department') == $dept ? 'selected' : '' }}>{{ $dept }}
                            </option>
                        @endforeach
                    </select>

                    <select name="filter_contractor" class="border-gray-300 rounded-md shadow-sm">
                        <option value="">-- Semua Kontraktor --</option>
                        @foreach ($contractors as $contractor)
                            <option value="{{ $contractor->id }}"
                                {{ request('filter_contractor') == $contractor->id ? 'selected' : '' }}>
                                {{ $contractor->name }}</option>
                        @endforeach
                    </select>

                    {{-- Input Filter Tanggal Masuk (Dengan Floating Label) --}}
                    <div class="relative">
                        <label class="absolute -top-2.5 left-2 bg-white px-1 text-[11px] font-semibold text-gray-500">
                            Filter Tgl Masuk
                        </label>
                        <input type="date" name="filter_join_date" value="{{ request('filter_join_date') }}"
                            class="border-gray-300 rounded-md shadow-sm w-full h-full text-sm text-gray-700"
                            title="Filter Berdasarkan Tanggal Masuk">
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                            class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700 flex-1">Filter</button>
                        <a href="{{ route('employees.index') }}"
                            class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 text-center flex items-center justify-center">Reset</a>
                    </div>
                </form>

                {{-- INFO KERANJANG CETAK --}}
                <div class="mb-4 flex justify-between items-center bg-blue-50 p-4 rounded border border-blue-200">
                    <div class="flex items-center gap-2">
                        <span class="text-blue-600 font-bold text-lg" id="count-selected">0</span>
                        <span class="text-sm text-blue-800">Pegawai terpilih untuk dicetak.</span>
                        <button onclick="clearSelection()"
                            class="text-xs text-red-500 underline ml-2 hover:text-red-700 hidden" id="btn-clear">Reset
                            Pilihan</button>
                    </div>

                    <button type="button" onclick="submitBatchPrint()"
                        class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded shadow flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        CETAK TERPILIH
                    </button>
                </div>

                {{-- FORM TERSEMBUNYI UNTUK SUBMIT CETAK --}}
                <form id="batch-print-form" action="{{ route('employees.printBatch') }}" method="POST" target="_blank"
                    class="hidden">
                    @csrf
                </form>

                {{-- TABEL DATA --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 border">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-center w-10">
                                    <input type="checkbox" id="check-all-page" onclick="togglePage(this)"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 w-5 h-5">
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nama & ID</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tgl Masuk</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Jabatan</th>
                                <th
                                    class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status Cetak</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($employees as $emp)
                                {{-- HIGHLIGHT BARIS: Warnai oranye tipis jika belum dicetak --}}
                                <tr
                                    class="transition {{ is_null($emp->printed_at) ? 'bg-orange-50 hover:bg-orange-100' : 'bg-white hover:bg-gray-50' }}">
                                    <td class="px-6 py-4 text-center">
                                        <input type="checkbox" value="{{ $emp->id }}"
                                            class="emp-checkbox rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 w-5 h-5"
                                            onchange="updateSelection(this)">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                @if ($emp->photo_path)
                                                    <img class="h-10 w-10 rounded-full object-cover border shadow-sm"
                                                        src="{{ asset('storage/' . $emp->photo_path) }}">
                                                @else
                                                    <div
                                                        class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-xs border shadow-sm">
                                                        No Pic</div>
                                                @endif
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $emp->name }}
                                                </div>
                                                <div class="text-sm text-gray-500">{{ $emp->nik }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $emp->join_date ? \Carbon\Carbon::parse($emp->join_date)->format('d-M-Y') : '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $emp->position }} <br>
                                        <span
                                            class="text-xs text-gray-400">{{ $emp->contractor ? $emp->contractor->name : '-' }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        {{-- KOLOM STATUS CETAK BARU (Agar Sejajar Rapi) --}}
                                        @if (is_null($emp->printed_at))
                                            <span
                                                class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-100 text-red-700 border border-red-200">
                                                Kartu Belum Dicetak
                                            </span>
                                        @else
                                            <span
                                                class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-100 text-green-700 border border-green-200">
                                                Sudah Dicetak
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex gap-2 items-center">

                                        {{-- TOMBOL HISTORY BARU --}}
                                        <a href="{{ route('employees.show', $emp->id) }}"
                                            class="text-blue-600 hover:text-blue-900 bg-blue-100 px-3 py-1 rounded flex items-center gap-1"
                                            title="Lihat Riwayat Pekerja">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            History
                                        </a>

                                        <a href="{{ route('employees.edit', $emp->id) }}"
                                            class="text-yellow-600 hover:text-yellow-900 bg-yellow-100 px-3 py-1 rounded">Edit</a>

                                        <form action="{{ route('employees.destroy', $emp->id) }}" method="POST"
                                            class="m-0" onsubmit="return confirm('Yakin hapus data ini?');">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="text-red-600 hover:text-red-900 bg-red-100 px-3 py-1 rounded">Hapus</button>
                                        </form>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500 italic">Data tidak
                                        ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-4">
                    {{ $employees->links() }}
                </div>
            </div>
        </div>
    </div>

    <script>
        const STORAGE_KEY = 'selected_employees_print';

        document.addEventListener("DOMContentLoaded", function() {
            renderCheckboxes();
            updateCountDisplay();

            // Script untuk otomatis refresh halaman asal (tabel) setelah PDF terbuka
            document.getElementById('batch-print-form').addEventListener('submit', function() {
                setTimeout(() => {
                    window.location.reload();
                }, 2000); // Refresh tabel 2 detik setelah PDF dibuat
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
    </script>
</x-app-layout>
