<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Approval Karyawan Pending') }}
        </h2>
    </x-slot>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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

                {{-- FILTER SAMA SEPERTI INDEX --}}
                <form method="GET" action="{{ route('approvals.index') }}"
                    class="mb-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari Nama / NIK..." class="border-gray-300 rounded-md shadow-sm text-sm w-full">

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
                                {{ $contractor->name }}</option>
                        @endforeach
                    </select>

                    <div class="relative w-full">
                        <label
                            class="absolute -top-2.5 left-2 bg-white px-1 text-[11px] font-semibold text-gray-500">Filter
                            Tgl Masuk</label>
                        <input type="date" name="filter_join_date" value="{{ request('filter_join_date') }}"
                            class="border-gray-300 rounded-md shadow-sm w-full h-full min-h-[42px] text-sm text-gray-700">
                    </div>

                    <div class="flex gap-2 sm:col-span-2 md:col-span-1 lg:col-span-1">
                        <button type="submit"
                            class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700 flex-1 text-sm font-semibold transition-colors">Filter</button>
                        <a href="{{ route('approvals.index') }}"
                            class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 text-center flex items-center justify-center text-sm font-semibold transition-colors">Reset</a>
                    </div>
                </form>

                {{-- PANEL AKSI APPROVAL --}}
                <div
                    class="mb-4 flex flex-col sm:flex-row justify-between items-start sm:items-center bg-blue-50 p-3 sm:p-4 rounded-lg border border-blue-200 gap-3 sm:gap-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-blue-600 font-bold text-lg" id="count-selected">0</span>
                        <span class="text-xs sm:text-sm text-blue-800">Pegawai siap di-Approve.</span>
                    </div>

                    <button type="button" onclick="submitApproval()"
                        class="w-full sm:w-auto bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 sm:px-6 rounded shadow flex justify-center items-center gap-2 text-sm sm:text-base transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        APPROVE TERPILIH
                    </button>
                </div>

                <form id="approval-form" action="{{ route('approvals.process') }}" method="POST" class="hidden">
                    @csrf
                </form>

                {{-- TABEL DATA PENDING --}}
                <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
                    <table class="min-w-max w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-center w-10">Pilih</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama &
                                    Kelengkapan</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jabatan</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi Edit
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($employees as $emp)
                                @php
                                    $isComplete = $emp->isComplete();
                                    $rowClass = $isComplete ? 'bg-white hover:bg-green-50' : 'bg-red-50 opacity-90';
                                @endphp
                                <tr class="transition {{ $rowClass }}">

                                    {{-- CHECKBOX KHUSUS: Terkunci jika data tidak lengkap --}}
                                    <td class="px-4 py-4 text-center">
                                        @if ($isComplete)
                                            <input type="checkbox" value="{{ $emp->id }}"
                                                class="emp-checkbox rounded border-gray-300 text-green-600 focus:ring-green-500 w-5 h-5"
                                                onchange="updateSelection()">
                                        @else
                                            <input type="checkbox" disabled title="Data masih kurang"
                                                class="rounded border-gray-300 bg-gray-200 cursor-not-allowed w-5 h-5">
                                        @endif
                                    </td>

                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="flex items-start sm:items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                @if ($emp->photo_path)
                                                    <img class="h-10 w-10 rounded-full object-cover border"
                                                        src="{{ asset($emp->photo_path) }}">
                                                @else
                                                    <div
                                                        class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-500 text-xs font-medium">
                                                        No Pic</div>
                                                @endif
                                            </div>
                                            <div class="ml-3">
                                                <div class="text-sm font-bold text-gray-900">{{ $emp->name }}</div>
                                                <div class="text-xs text-gray-500 mt-0.5 mb-1.5">{{ $emp->nik ?? '-' }}
                                                </div>
                                                <div>
                                                    @if ($isComplete)
                                                        <span
                                                            class="px-2 py-0.5 text-[9px] font-semibold rounded bg-green-100 text-green-800 border border-green-200">
                                                            Data Lengkap (Siap Approve)
                                                        </span>
                                                    @else
                                                        <span
                                                            class="px-2 py-0.5 text-[9px] font-semibold rounded bg-red-100 text-red-800 border border-red-200">
                                                            Data Belum Lengkap
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $emp->position ?? '-' }}</div>
                                        <div class="text-xs text-gray-500 mt-0.5">
                                            {{ $emp->contractor ? $emp->contractor->name : '-' }}</div>
                                    </td>

                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('employees.edit', $emp->id) }}"
                                            class="text-yellow-600 hover:text-yellow-900 bg-yellow-50 px-3 py-1.5 rounded"
                                            title="Lengkapi Data Pegawai">
                                            Lengkapi Data
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-gray-500 italic bg-gray-50">
                                        Tidak ada pegawai berstatus Pending saat ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">{{ $employees->links() }}</div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        let selectedIds = [];

        $(document).ready(function() {
            $('.select2-filter').select2({
                width: '100%'
            });
        });

        function updateSelection() {
            selectedIds = [];
            let checkboxes = document.querySelectorAll('.emp-checkbox:checked');
            checkboxes.forEach(cb => {
                selectedIds.push(cb.value);
            });
            document.getElementById('count-selected').innerText = selectedIds.length;
        }

        function submitApproval() {
            if (selectedIds.length === 0) {
                Swal.fire('Belum Ada Pilihan!', 'Pilih minimal 1 pegawai yang datanya sudah lengkap untuk di-Approve.',
                    'warning');
                return;
            }

            Swal.fire({
                title: 'Approve Karyawan?',
                text: "Karyawan terpilih akan langsung diaktifkan di sistem.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#16a34a',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Approve!'
            }).then((result) => {
                if (result.isConfirmed) {
                    let form = document.getElementById('approval-form');
                    selectedIds.forEach(id => {
                        let input = document.createElement("input");
                        input.type = "hidden";
                        input.name = "employee_ids[]";
                        input.value = id;
                        form.appendChild(input);
                    });
                    form.submit();
                }
            });
        }
    </script>
</x-app-layout>
