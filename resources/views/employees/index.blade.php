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
                    class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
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

                    {{-- FILTER KONTRAKTOR (SUDAH ADA) --}}
                    <select name="filter_contractor" class="border-gray-300 rounded-md shadow-sm">
                        <option value="">-- Semua Kontraktor --</option>
                        @foreach ($contractors as $contractor)
                            <option value="{{ $contractor->id }}"
                                {{ request('filter_contractor') == $contractor->id ? 'selected' : '' }}>
                                {{ $contractor->name }}</option>
                        @endforeach
                    </select>

                    <div class="flex gap-2">
                        <button type="submit"
                            class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700 flex-1">Filter</button>
                        <a href="{{ route('employees.index') }}"
                            class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">Reset</a>
                    </div>
                </form>

                {{-- INFO KERANJANG CETAK (BARU) --}}
                <div class="mb-4 flex justify-between items-center bg-blue-50 p-4 rounded border border-blue-200">
                    <div class="flex items-center gap-2">
                        <span class="text-blue-600 font-bold text-lg" id="count-selected">0</span>
                        <span class="text-sm text-blue-800">Pegawai terpilih untuk dicetak.</span>
                        {{-- Tombol Reset Pilihan --}}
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
                    {{-- Input hidden akan diisi otomatis oleh JS --}}
                </form>

                {{-- TABEL DATA --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-center w-10">
                                    {{-- Checkbox All di Halaman Ini --}}
                                    <input type="checkbox" id="check-all-page" onclick="togglePage(this)"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 w-5 h-5">
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nama & ID</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Jabatan</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Kontraktor</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($employees as $emp)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 text-center">
                                        {{-- Tambahkan onchange untuk update session storage --}}
                                        <input type="checkbox" value="{{ $emp->id }}"
                                            class="emp-checkbox rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 w-5 h-5"
                                            onchange="updateSelection(this)">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                @if ($emp->photo_path)
                                                    <img class="h-10 w-10 rounded-full object-cover"
                                                        src="{{ asset('storage/' . $emp->photo_path) }}">
                                                @else
                                                    <div
                                                        class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-xs">
                                                        No Pic</div>
                                                @endif
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $emp->name }}
                                                </div>
                                                <div class="text-sm text-gray-500">{{ $emp->nik }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $emp->position }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $emp->contractor ? $emp->contractor->name : '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex gap-2">
                                        <a href="{{ route('employees.edit', $emp->id) }}"
                                            class="text-yellow-600 hover:text-yellow-900 bg-yellow-100 px-3 py-1 rounded">Edit</a>

                                        <form action="{{ route('employees.destroy', $emp->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin hapus?');">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="text-red-600 hover:text-red-900 bg-red-100 px-3 py-1 rounded">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500 italic">Data tidak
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

    {{-- LOGIKA JAVASCRIPT "KERANJANG CETAK" --}}
    <script>
        // Gunakan Session Storage agar data hilang saat tab ditutup (Lebih aman dari localStorage)
        const STORAGE_KEY = 'selected_employees_print';

        document.addEventListener("DOMContentLoaded", function() {
            renderCheckboxes();
            updateCountDisplay();
        });

        // 1. Fungsi Render Checkbox saat Halaman Loading
        function renderCheckboxes() {
            let selectedIds = getSelectedIds();
            let checkboxes = document.querySelectorAll('.emp-checkbox');

            checkboxes.forEach(cb => {
                if (selectedIds.includes(cb.value)) {
                    cb.checked = true;
                }
            });
        }

        // 2. Fungsi Update saat Checkbox diklik satu per satu
        function updateSelection(checkbox) {
            let selectedIds = getSelectedIds();
            let val = checkbox.value;

            if (checkbox.checked) {
                // Tambah ke array jika belum ada
                if (!selectedIds.includes(val)) selectedIds.push(val);
            } else {
                // Hapus dari array
                selectedIds = selectedIds.filter(id => id !== val);
            }

            saveSelectedIds(selectedIds);
            updateCountDisplay();
        }

        // 3. Fungsi "Pilih Semua di Halaman Ini"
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

        // 4. Submit Cetak (Kirim SEMUA ID dari Storage)
        function submitBatchPrint() {
            let selectedIds = getSelectedIds();

            if (selectedIds.length === 0) {
                alert("Belum ada pegawai yang dipilih untuk dicetak!");
                return;
            }

            let form = document.getElementById('batch-print-form');
            form.innerHTML = '@csrf'; // Reset isi form

            selectedIds.forEach((id) => {
                let input = document.createElement("input");
                input.type = "hidden";
                input.name = "employee_ids[]";
                input.value = id;
                form.appendChild(input);
            });

            form.submit();

            // Opsional: Tanya user apakah mau clear seleksi setelah cetak?
            // if(confirm("Bersihkan pilihan setelah mencetak?")) clearSelection();
        }

        // --- HELPER FUNCTIONS ---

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
            // Uncheck semua di halaman ini
            document.querySelectorAll('.emp-checkbox').forEach(cb => cb.checked = false);
            document.getElementById('check-all-page').checked = false;
            updateCountDisplay();
        }
    </script>
</x-app-layout>
