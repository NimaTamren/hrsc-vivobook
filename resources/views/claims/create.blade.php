<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Transport Claim Form') }}
        </h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* Style Suggestion List */
        #suggestion-list {
            position: absolute;
            background: white;
            border: 1px solid #d1d5db;
            width: 100%;
            max-height: 200px;
            overflow-y: auto;
            z-index: 50;
            border-radius: 0 0 0.5rem 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            display: none;
        }

        .suggestion-item {
            padding: 8px 12px;
            cursor: pointer;
            border-bottom: 1px solid #f3f4f6;
        }

        .suggestion-item:hover {
            background-color: #eff6ff;
            /* blue-50 */
        }

        /* Print Styles */
        #print-area {
            display: none;
        }

        @media print {
            @page {
                size: landscape;
                margin: 5mm;
            }

            body * {
                visibility: hidden;
                height: 0;
                overflow: hidden;
            }

            #print-area,
            #print-area * {
                visibility: visible;
                height: auto;
                overflow: visible;
            }

            #print-area {
                display: block;
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>

    <div id="print-area" class="p-4">
        <div class="bg-yellow-400 border-b-2 border-yellow-600 p-4 flex justify-between items-center mb-2">
            <div class="w-1/3">
                <h1 class="text-2xl font-bold uppercase" id="rpt_title">Claim Transport In</h1>
                <p class="font-semibold text-gray-800">HR-IR Safety Campus</p>
            </div>
            <div class="w-1/3 text-center">
                <img src="{{ asset('img/logo.png') }}" alt="Logo"
                    style="height: 80px; width: auto; margin: 0 auto; display: block;">
                <p class="text-[10px] font-bold mt-1">PRATAMA NUSANTARA SAKTI</p>
            </div>
            <div class="w-1/3 text-right">
                <p class="text-lg font-bold">Sungai Menang, <span id="rpt_header_date"></span></p>
            </div>
        </div>

        <table class="w-full border-collapse border border-gray-500 text-xs">
            <thead class="bg-gray-100 text-center font-bold">
                <tr>
                    <th class="border border-gray-500 p-1">No</th>
                    <th class="border border-gray-500 p-1">Nomor ID</th>
                    <th class="border border-gray-500 p-1">Nama</th>
                    <th class="border border-gray-500 p-1">Jenis Kelamin</th>
                    <th class="border border-gray-500 p-1">Tgl Lahir</th>
                    <th class="border border-gray-500 p-1">Tgl Masuk</th>
                    <th class="border border-gray-500 p-1">Office</th>
                    <th class="border border-gray-500 p-1">Kontraktor</th>
                    <th class="border border-gray-500 p-1">Area Klaim</th>
                    <th class="border border-gray-500 p-1">Jenis</th>
                    <th class="border border-gray-500 p-1">Biaya</th>
                    <th class="border border-gray-500 p-1">Tgl Pengajuan</th>
                </tr>
            </thead>
            <tbody>
                @php $totalBiaya = 0; @endphp
                @forelse($todaysClaims as $index => $claim)
                    @php $totalBiaya += $claim->amount; @endphp
                    <tr class="text-center bg-white">
                        <td class="border border-gray-500 p-1">{{ $index + 1 }}</td>
                        <td class="border border-gray-500 p-1">{{ $claim->employee->no_id ?? $claim->employee->nik }}
                        </td>
                        <td class="border border-gray-500 p-1 font-bold text-left px-2 uppercase">
                            {{ $claim->employee->name }}</td>
                        <td class="border border-gray-500 p-1 uppercase">{{ $claim->employee->gender }}</td>
                        <td class="border border-gray-500 p-1">
                            {{ $claim->employee->birth_date ?? $claim->employee->date_of_birth }}</td>
                        <td class="border border-gray-500 p-1">{{ $claim->employee->join_date }}</td>
                        <td class="border border-gray-500 p-1">{{ $claim->employee->office_location }}</td>
                        <td class="border border-gray-500 p-1 text-xs uppercase">
                            {{ $claim->employee->contractor->name ?? '-' }}</td>
                        <td class="border border-gray-500 p-1 font-bold">{{ $claim->origin }}</td>
                        <td class="border border-gray-500 p-1 text-[10px]">
                            {{ $claim->type == 'CLAIM_IN' ? 'IN' : 'OUT' }}</td>
                        <td class="border border-gray-500 p-1 font-mono text-right px-2">Rp
                            {{ number_format($claim->amount, 0, ',', '.') }}</td>
                        <td class="border border-gray-500 p-1">
                            {{ \Carbon\Carbon::parse($claim->date_claim)->format('d-M-y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="12" class="border border-gray-500 p-4 text-center text-gray-500 italic">Belum ada
                            data klaim hari ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4 flex justify-between items-start">
            <div class="w-1/3 border-2 border-gray-400 p-3 text-sm text-gray-600 font-medium">Tenaga ini sudah melalui
                verifikasi<br>oleh pihak HR-safety campus</div>
            <div class="w-1/3"></div>
            <div class="w-1/3 flex flex-col">
                <div class="flex justify-between items-center mb-2"><span class="font-bold text-sm">Total Biaya Hari
                        Ini</span><span
                        class="border border-gray-500 px-4 py-1 font-bold bg-white min-w-[120px] text-right">Rp
                        {{ number_format($totalBiaya, 0, ',', '.') }}</span></div>
                <div class="flex justify-between items-center"><span class="font-bold text-sm">Total
                        Pengklaim</span><span
                        class="border border-gray-500 px-4 py-1 text-center bg-white min-w-[120px]">{{ count($todaysClaims) }}
                        Orang</span></div>
                <div class="mt-16 text-center">
                    <div class="border-t border-black w-2/3 ml-auto pt-1 text-sm font-bold">HR-Safety Campus</div>
                </div>
            </div>
        </div>
    </div>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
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
                <input type="hidden" name="employee_id" id="employee_db_id">

                <div class="bg-white shadow-xl rounded-xl overflow-hidden border border-gray-200">
                    <div class="bg-gray-800 px-8 py-5 border-b border-gray-700 flex justify-between items-center">
                        <div class="flex items-center text-white font-bold text-xl tracking-wide">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 mr-3 text-yellow-400" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Form Pengajuan Klaim Transport
                        </div>
                    </div>

                    <div class="p-8 lg:p-10">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-y-12 lg:gap-y-0">
                            <div class="lg:border-r lg:border-gray-200 lg:pr-12">
                                <h4
                                    class="text-gray-800 font-bold border-b-2 border-indigo-500 pb-3 mb-8 uppercase text-sm tracking-widest flex items-center">
                                    1. Data Karyawan</h4>
                                <div class="space-y-5">

                                    <div class="bg-indigo-50 p-4 rounded-lg border border-indigo-100 relative">
                                        <label class="block text-sm font-bold text-gray-700 mb-2">Cari Pegawai (Ketik ID
                                            / Nama)</label>
                                        <div class="flex shadow-sm rounded-md relative">
                                            <input type="text" id="search_no_id" autocomplete="off"
                                                class="flex-1 block w-full px-4 py-3 rounded-l-md border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                                                placeholder="Ketik minimal 2 karakter..." required>
                                            <button type="button" id="btn-search"
                                                class="inline-flex items-center px-6 py-3 border border-transparent text-sm font-bold rounded-r-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none transition tracking-wide">CARI</button>
                                        </div>
                                        <div id="suggestion-list"></div>
                                    </div>

                                    <div class="space-y-3 pt-4">
                                        @foreach (['nik' => 'NIK', 'name' => 'Nama Lengkap', 'gender' => 'Jenis Kelamin', 'dob' => 'Tanggal Lahir', 'join_date' => 'Tanggal Masuk', 'address' => 'Alamat', 'district' => 'Kecamatan', 'status' => 'Status'] as $id => $label)
                                            <div
                                                class="flex flex-col sm:flex-row sm:items-start gap-1 sm:gap-4 border-b border-gray-100 pb-3 last:border-0">
                                                <label
                                                    class="w-full sm:w-1/3 text-xs font-bold text-gray-500 uppercase pt-2">{{ $label }}</label>
                                                @if ($id == 'address')
                                                    <textarea id="{{ $id }}" rows="2"
                                                        class="w-full sm:w-2/3 bg-gray-50 border border-gray-300 text-gray-800 text-sm rounded-md focus:ring-0 cursor-not-allowed shadow-sm"
                                                        readonly></textarea>
                                                @else
                                                    <input type="text" id="{{ $id }}"
                                                        class="w-full sm:w-2/3 h-10 px-3 bg-gray-50 border border-gray-300 text-gray-800 text-sm rounded-md focus:ring-0 cursor-not-allowed font-medium shadow-sm"
                                                        readonly>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="lg:pl-12">
                                <h4
                                    class="text-gray-800 font-bold border-b-2 border-indigo-500 pb-3 mb-8 uppercase text-sm tracking-widest flex items-center">
                                    2. Detail Lokasi & Klaim</h4>
                                <div class="space-y-5">
                                    <div class="space-y-3">
                                        @foreach (['regency' => 'Kabupaten', 'province' => 'Provinsi', 'office' => 'Office Location', 'contractor' => 'Kontraktor'] as $id => $label)
                                            <div
                                                class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4 border-b border-gray-100 pb-3 last:border-0">
                                                <label
                                                    class="w-full sm:w-1/3 text-xs font-bold text-gray-500 uppercase">{{ $label }}</label>
                                                <input type="text" id="{{ $id }}"
                                                    class="w-full sm:w-2/3 h-10 px-3 bg-gray-50 border border-gray-300 text-gray-800 text-sm rounded-md focus:ring-0 cursor-not-allowed font-medium shadow-sm"
                                                    readonly>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="my-8 border-t-2 border-dashed border-gray-200 relative"><span
                                            class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-white px-4 text-xs text-gray-400 font-bold uppercase tracking-wider">Input
                                            Klaim</span></div>

                                    <div
                                        class="bg-yellow-50 p-6 rounded-xl border border-yellow-200 shadow-sm space-y-6">
                                        <div>
                                            <label class="block text-sm font-bold text-gray-800 mb-2">Jenis Klaim <span
                                                    class="text-red-500">*</span></label>
                                            <div class="flex space-x-6">
                                                <label class="inline-flex items-center cursor-pointer"><input
                                                        type="radio" name="type" value="CLAIM_IN"
                                                        class="form-radio h-5 w-5 text-yellow-600" checked
                                                        disabled><span
                                                        class="ml-2 text-gray-700 font-medium">Kedatangan
                                                        (IN)</span></label>
                                                <label class="inline-flex items-center cursor-pointer"><input
                                                        type="radio" name="type" value="CLAIM_OUT"
                                                        id="radio_out" class="form-radio h-5 w-5 text-yellow-600"
                                                        disabled><span
                                                        class="ml-2 text-gray-700 font-medium">Kepulangan
                                                        (OUT)</span></label>
                                            </div>
                                            <p id="out_warning" class="text-xs text-red-600 mt-1 hidden italic">*
                                                Plantation tidak diperbolehkan klaim OUT.</p>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-bold text-gray-800 mb-2">Area Klaim (Asal)
                                                <span class="text-red-500">*</span></label>
                                            <select name="origin" id="origin"
                                                class="block w-full h-12 px-4 border border-gray-300 bg-white rounded-lg shadow-sm focus:ring-yellow-500 sm:text-sm disabled:bg-gray-100 transition font-medium"
                                                required disabled>
                                                <option value="">-- Menunggu Data Pegawai --</option>
                                                @foreach ($areas as $area)
                                                    <option value="{{ $area }}">{{ $area }}</option>
                                                @endforeach
                                            </select>
                                            <p class="text-xs text-red-600 mt-2 hidden font-bold flex items-center"
                                                id="eligibility_alert"></p>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-bold text-gray-800 mb-2">Biaya Transport
                                                (Otomatis)</label>
                                            <div class="relative rounded-lg shadow-sm">
                                                <div
                                                    class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                                    <span class="text-gray-500 sm:text-lg font-bold">Rp</span>
                                                </div>
                                                <input type="text" id="amount_display"
                                                    class="block w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-yellow-500 text-xl font-extrabold text-gray-900 bg-white text-right tracking-wider"
                                                    readonly placeholder="0">
                                                <input type="hidden" name="amount" id="amount" value="0">
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                            <div><label class="block text-sm font-bold text-gray-800 mb-2">Tgl.
                                                    Pengajuan</label><input type="date" name="date_claim"
                                                    id="date_claim" value="{{ date('Y-m-d') }}"
                                                    class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-yellow-500 sm:text-sm font-medium">
                                            </div>
                                            <div><label class="block text-sm font-bold text-gray-800 mb-2">Catatan
                                                    (Opsional)</label><input type="text" name="notes"
                                                    class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-yellow-500 sm:text-sm"
                                                    placeholder="..."></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div
                            class="mt-12 pt-8 border-t border-gray-200 flex flex-col-reverse sm:flex-row justify-end gap-4 sm:gap-x-4">
                            <button type="button" id="btn-reset"
                                class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-3 border-2 border-red-600 text-sm font-bold rounded-lg text-red-700 bg-white hover:bg-red-50 transition tracking-wide">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg> RESET / BATAL
                            </button>

                            <button type="button" id="btn-print"
                                class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-3 border-2 border-yellow-500 text-sm font-bold rounded-lg text-yellow-700 bg-white hover:bg-yellow-50 transition tracking-wide">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                                    </path>
                                </svg> CETAK DATA HARI INI
                            </button>

                            <button type="submit" id="btn-save"
                                class="w-full sm:w-auto inline-flex justify-center items-center px-8 py-3 border border-transparent text-sm font-bold rounded-lg text-white bg-green-600 hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed transition shadow-lg tracking-wide"
                                disabled>
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg> SIMPAN PENGAJUAN
                            </button>
                        </div>
                    </div>
                </div>
            </form>
            <div class="mt-8 text-center text-sm text-gray-500">&copy; {{ date('Y') }} HR Safety Campus System -
                PT. Pratama Nusantara Sakti</div>
        </div>
    </div>

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            $(document).ready(function() {
                const rates = @json($rates);
                let currentDept = null;

                // --- 1. LOGIKA AUTOCOMPLETE / LIVE SUGGESTION ---
                $('#search_no_id').on('keyup', function() {
                    let query = $(this).val();
                    if (query.length >= 2) {
                        $.ajax({
                            url: "{{ route('claims.suggestions') }}", // Route Baru
                            type: "GET",
                            data: {
                                query: query
                            },
                            success: function(data) {
                                $('#suggestion-list').empty().show();
                                if (data.length > 0) {
                                    $.each(data, function(key, emp) {
                                        // Tampilkan ID - Nama
                                        let displayText = (emp.no_id ? emp.no_id : emp
                                            .nik) + ' - ' + emp.name;
                                        let cleanId = emp.no_id ? emp.no_id : emp.nik;

                                        $('#suggestion-list').append(
                                            '<div class="suggestion-item text-sm text-gray-700" data-id="' +
                                            cleanId + '">' + displayText + '</div>'
                                        );
                                    });
                                } else {
                                    $('#suggestion-list').append(
                                        '<div class="p-2 text-sm text-gray-500 italic">Data tidak ditemukan</div>'
                                    );
                                }
                            }
                        });
                    } else {
                        $('#suggestion-list').hide();
                    }
                });

                // Saat Suggestion Diklik
                $(document).on('click', '.suggestion-item', function() {
                    let selectedId = $(this).data('id');
                    $('#search_no_id').val(selectedId); // Isi input
                    $('#suggestion-list').hide(); // Sembunyikan list
                    searchEmployee(); // Otomatis cari detailnya
                });

                // Sembunyikan suggestion kalau klik di luar
                $(document).click(function(e) {
                    if (!$(e.target).closest('#search_no_id, #suggestion-list').length) {
                        $('#suggestion-list').hide();
                    }
                });

                // --- 2. LOGIKA TOMBOL RESET (ANIMASI) ---
                $('#btn-reset').click(function() {
                    Swal.fire({
                        title: 'Batalkan Pengisian?',
                        text: "Formulir akan dikosongkan.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, Reset!',
                        cancelButtonText: 'Kembali'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.reload(); // Refresh halaman
                        }
                    })
                });

                // --- 3. LOGIKA CETAK ---
                $('#btn-print').click(function() {
                    let noId = $('#employee_db_id').val();
                    let area = $('#origin').val();

                    if (!noId || !area) {
                        // Ganti alert biasa dengan SweetAlert
                        Swal.fire({
                            icon: 'warning',
                            title: 'Data Belum Lengkap',
                            text: 'Harap lengkapi data pegawai dan area klaim sebelum mencetak.'
                        });
                        return;
                    }

                    let type = $('input[name="type"]:checked').val();
                    let title = (type === 'CLAIM_OUT') ? 'CLAIM TRANSPORT OUT' : 'CLAIM TRANSPORT IN';
                    $('#rpt_title').text(title);

                    let dateVal = $('#date_claim').val();
                    let dateObj = new Date(dateVal);
                    let options = {
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric'
                    };
                    let headerDate = dateObj.toLocaleDateString('id-ID', options);
                    $('#rpt_header_date').text(headerDate);

                    $('#rpt_id').text($('#search_no_id').val());
                    $('#rpt_name').text($('#name').val());
                    $('#rpt_gender').text($('#gender').val());
                    $('#rpt_dob').text($('#dob').val());
                    $('#rpt_join').text($('#join_date').val());
                    $('#rpt_prov').text($('#province').val());
                    $('#rpt_office').text($('#office').val());
                    $('#rpt_contractor').text($('#contractor').val());
                    $('#rpt_area').text($('#origin').val());
                    $('#rpt_amount').text($('#amount_display').val());
                    $('#rpt_date_claim').text(dateVal);
                    $('#rpt_total').text($('#amount_display').val());

                    window.print();
                });

                // --- 4. LOGIKA PENCARIAN & FORM (Logic Lama) ---
                $('#search_no_id').keypress(function(e) {
                    if (e.which == 13) {
                        e.preventDefault();
                        searchEmployee();
                    }
                });
                $('#btn-search').click(function() {
                    searchEmployee();
                });

                function searchEmployee() {
                    let noId = $('#search_no_id').val();
                    if (!noId) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Oops...',
                            text: 'Harap isi Nomor ID terlebih dahulu!'
                        });
                        return;
                    }

                    let btn = $('#btn-search');
                    let originalText = btn.html();
                    btn.html('...').prop('disabled', true);

                    $.ajax({
                        url: "{{ route('claims.check') }}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            no_id: noId
                        },
                        success: function(res) {
                            if (res.status === 'found') {
                                let emp = res.employee;
                                let elig = res.eligibility;
                                let rules = res.rules;

                                $('#employee_db_id').val(emp.id);
                                $('#nik').val(emp.nik);
                                $('#name').val(emp.name);
                                $('#gender').val(emp.gender);
                                $('#dob').val(emp.date_of_birth);
                                $('#join_date').val(emp.join_date);
                                $('#address').val(emp.address);
                                $('#district').val(emp.district);
                                $('#status').val(emp.status_employee);
                                $('#regency').val(emp.regency);
                                $('#province').val(emp.province);
                                $('#office').val(emp.office_location);
                                $('#contractor').val(emp.contractor);

                                currentDept = emp.department;

                                $('input[name="type"]').prop('disabled', false);
                                $('input[name="type"][value="CLAIM_IN"]').prop('checked', true);
                                $('#out_warning').addClass('hidden');

                                if (rules.can_claim_out === false) {
                                    $('#radio_out').prop('disabled', true);
                                    $('#out_warning').removeClass('hidden');
                                }

                                if (elig.eligible) {
                                    $('#origin').prop('disabled', false).val('').find('option:first').text(
                                        '-- Pilih Area --');
                                    $('#btn-save').prop('disabled', false);
                                    $('#eligibility_alert').addClass('hidden');
                                    if (emp.province && emp.province !== '-') {
                                        $("#origin option").filter(function() {
                                            return $(this).text() === emp.province;
                                        }).prop('selected', true).trigger('change');
                                    }
                                } else {
                                    let errorMsg = elig.message ? elig.message :
                                        'Tidak Eligible: Masa kerja baru ' + parseFloat(elig.tenure_months)
                                        .toFixed(1) + ' Bulan';
                                    $('#eligibility_alert').removeClass('hidden').html(
                                        '<svg class="w-4 h-4 mr-1 inline" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>' +
                                        errorMsg);
                                    $('#btn-save').prop('disabled', true);
                                    $('#origin').prop('disabled', true).val('');
                                    $('#amount_display').val('');
                                    $('input[name="type"]').prop('disabled', true);

                                    // Peringatan via SweetAlert jika tidak eligible
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Tidak Memenuhi Syarat',
                                        text: errorMsg
                                    });
                                }
                            }
                        },
                        error: function(xhr) {
                            let msg = xhr.responseJSON?.message || "Data tidak ditemukan di database.";
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: msg
                            });
                            $('#name').val('');
                        }
                    }).always(function() {
                        btn.html(originalText).prop('disabled', false);
                    });
                }

                $('#origin, input[name="type"]').change(function() {
                    calculatePrice();
                });

                function calculatePrice() {
                    let selectedArea = $('#origin').val();
                    let claimType = $('input[name="type"]:checked').val();
                    if (!selectedArea || !currentDept) {
                        $('#amount_display').val('');
                        $('#amount').val(0);
                        return;
                    }
                    let foundRate = rates.find(r => r.department === currentDept && r.origin === selectedArea);
                    if (foundRate) {
                        let price = (claimType === 'CLAIM_OUT') ? parseFloat(foundRate.amount_out) : parseFloat(
                            foundRate.amount_in);
                        $('#amount').val(price);
                        $('#amount_display').val(new Intl.NumberFormat('id-ID', {
                            style: 'currency',
                            currency: 'IDR',
                            minimumFractionDigits: 0
                        }).format(price));
                    } else {
                        $('#amount_display').val('Tarif Tidak Ada');
                        $('#amount').val(0);
                    }
                }
            });
        </script>
    @endpush
</x-app-layout>
