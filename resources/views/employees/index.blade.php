<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manage Database Pegawai') }}
            </h2>
            <a href="{{ route('employees.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow">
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
                <form method="GET" action="{{ route('employees.index') }}" class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Nama / NIK..." class="border-gray-300 rounded-md shadow-sm">
                    
                    <select name="filter_department" class="border-gray-300 rounded-md shadow-sm">
                        <option value="">-- Semua Dept --</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept }}" {{ request('filter_department') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                        @endforeach
                    </select>

                    <select name="filter_contractor" class="border-gray-300 rounded-md shadow-sm">
                        <option value="">-- Semua Kontraktor --</option>
                        @foreach($contractors as $contractor)
                            <option value="{{ $contractor->id }}" {{ request('filter_contractor') == $contractor->id ? 'selected' : '' }}>{{ $contractor->name }}</option>
                        @endforeach
                    </select>

                    <div class="flex gap-2">
                        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700 flex-1">Filter</button>
                        <a href="{{ route('employees.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">Reset</a>
                    </div>
                </form>

                {{-- TOMBOL AKSI MASSAL (CETAK) --}}
                <div class="mb-4 flex justify-between items-center bg-gray-50 p-3 rounded border">
                    <span class="text-sm text-gray-500">Pilih pegawai di tabel bawah untuk mencetak ID Card.</span>
                    <button type="button" onclick="submitBatchPrint()" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded shadow flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                        CETAK ID CARD (TERPILIH)
                    </button>
                </div>

                {{-- FORM TERSEMBUNYI UNTUK SUBMIT CETAK --}}
                <form id="batch-print-form" action="{{ route('employees.printBatch') }}" method="POST" target="_blank" class="hidden">
                    @csrf
                    </form>

                {{-- TABEL DATA --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-center w-10">
                                    <input type="checkbox" onclick="toggleAll(this)" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 w-5 h-5">
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama & ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jabatan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontraktor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($employees as $emp)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-center">
                                    <input type="checkbox" value="{{ $emp->id }}" class="emp-checkbox rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 w-5 h-5">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            @if($emp->photo_path)
                                                <img class="h-10 w-10 rounded-full object-cover" src="{{ asset('storage/' . $emp->photo_path) }}">
                                            @else
                                                <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-xs">No Pic</div>
                                            @endif
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $emp->name }}</div>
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
                                    <a href="{{ route('employees.edit', $emp->id) }}" class="text-yellow-600 hover:text-yellow-900 bg-yellow-100 px-3 py-1 rounded">Edit</a>
                                    
                                    <form action="{{ route('employees.destroy', $emp->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 bg-red-100 px-3 py-1 rounded">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500 italic">Data tidak ditemukan.</td>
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
        // 1. Pilih Semua Checkbox
        function toggleAll(source) {
            checkboxes = document.querySelectorAll('.emp-checkbox');
            for(var i=0, n=checkboxes.length;i<n;i++) {
                checkboxes[i].checked = source.checked;
            }
        }

        // 2. Logika Submit Cetak Massal
        function submitBatchPrint() {
            // Ambil semua checkbox yang dicentang
            let checkboxes = document.querySelectorAll('.emp-checkbox:checked');
            
            if (checkboxes.length === 0) {
                alert("Pilih minimal satu pegawai untuk dicetak!");
                return;
            }

            let form = document.getElementById('batch-print-form');
            
            let existingInputs = form.querySelectorAll('input[name="employee_ids[]"]');
            existingInputs.forEach(input => input.remove());

            checkboxes.forEach((checkbox) => {
                let input = document.createElement("input");
                input.type = "hidden";
                input.name = "employee_ids[]";
                input.value = checkbox.value;
                form.appendChild(input);
            });

            // Submit form
            form.submit();
        }
    </script>
</x-app-layout>