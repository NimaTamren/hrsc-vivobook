<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
            {{ __('Registrasi Tenaga Kerja') }}
        </h2>
    </x-slot>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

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

            {{-- PENDETEKSI ERROR LARAVEL --}}
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg shadow-sm">
                    <div class="flex items-center mb-3">
                        <svg class="w-6 h-6 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                            </path>
                        </svg>
                        <h3 class="text-base font-bold text-red-800">Sistem Menolak Penyimpanan!</h3>
                    </div>
                    <ul class="list-disc list-inside text-sm font-medium text-red-700 ml-2 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm rounded-xl sm:rounded-lg">
                <form id="form-employee" action="{{ route('employees.store') }}" method="POST"
                    enctype="multipart/form-data" class="p-4 sm:p-6 md:p-8" novalidate>
                    @csrf

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">

                        <div class="lg:col-span-2 space-y-5 lg:space-y-6">
                            <h3 class="text-base sm:text-lg font-bold text-gray-700 border-b pb-2">1. Data Pribadi</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700">No. Fingerprint *</label>
                                    <input type="text" id="fingerprint_id" name="fingerprint_id"
                                        value="{{ old('fingerprint_id') }}" maxlength="11"
                                        class="w-full mt-1 rounded-md border-gray-300 bg-yellow-50 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm sm:text-base"
                                        placeholder="Huruf/Angka/Simbol">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Nama Lengkap *</label>
                                    <input type="text" name="name" value="{{ old('name') }}" required
                                        class="w-full mt-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm sm:text-base">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">NIK (KTP) *</label>
                                    <input type="number" name="nik" value="{{ old('nik') }}" required
                                        class="w-full mt-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm sm:text-base"
                                        placeholder="16 Digit Angka">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Tanggal Lahir *</label>
                                    <input type="text" name="birth_date" value="{{ old('birth_date') }}" required
                                        class="w-full mt-1 rounded-md border-gray-300 shadow-sm date-picker-birth text-sm sm:text-base"
                                        placeholder="dd/mm/yyyy">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Jenis Kelamin *</label>
                                    <select name="gender"
                                        class="w-full mt-1 rounded-md border-gray-300 shadow-sm select2-simple"
                                        required>
                                        <option value="" disabled selected hidden>-- Pilih --</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Alamat Tinggal *</label>
                                <textarea name="address" rows="2" required
                                    class="w-full mt-1 rounded-md border-gray-300 shadow-sm text-sm sm:text-base">{{ old('address') }}</textarea>
                            </div>

                            <div class="bg-blue-50 p-4 sm:p-5 rounded-lg border border-blue-100 mt-6">
                                <h4 class="text-sm font-bold text-blue-800 mb-4">Wilayah & Penempatan</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700">Kecamatan *</label>
                                        <select id="district" name="district_id" class="w-full mt-1" required>
                                            <option value="">-- Ketik Nama Kecamatan --</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Kabupaten/Kota *</label>
                                        <select id="regency" name="regency_id" class="w-full mt-1 select2-simple"
                                            required>
                                            <option value="">-- Pilih Provinsi Dulu --</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Provinsi *</label>
                                        <select id="province" name="province_id" class="w-full mt-1 select2-simple"
                                            required>
                                            <option value="">-- Ketik / Pilih Provinsi --</option>
                                            @foreach ($provinces as $prov)
                                                <option value="{{ $prov->id }}">{{ $prov->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="md:col-span-2 border-t border-blue-200 mt-2 pt-3"></div>

                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700">Penanggung Jawab
                                            *</label>
                                        <select id="pic" name="pic" class="w-full mt-1 select2-simple"
                                            required>
                                            <option value="">-- Pilih Penanggung Jawab --</option>
                                            @foreach ($pics as $p)
                                                @php
                                                    $picName = data_get($p, 'nama');
                                                    $rawDeptName = data_get($p, 'nama_department');
                                                    $locCode = data_get($p, 'location');

                                                    // 1. MAPPING DEPARTEMEN
                                                    $deptName = $rawDeptName;
                                                    if (
                                                        stripos($rawDeptName, 'HUMAN RESOURCE') !== false ||
                                                        stripos($rawDeptName, 'HRGA') !== false
                                                    ) {
                                                        $deptName = 'HRGA-Kantin';
                                                    } elseif (stripos($rawDeptName, 'HARVESTING') !== false) {
                                                        $deptName = 'Harvesting';
                                                    } elseif (stripos($rawDeptName, 'PLANTATION') !== false) {
                                                        $deptName = 'Plantation';
                                                    }

                                                    // 2. MAPPING LOKASI KANTOR
                                                    if ($locCode == 'E1') {
                                                        $locName = 'Estate 1';
                                                    } elseif ($locCode == 'E2') {
                                                        $locName = 'Estate 2';
                                                    } elseif ($locCode == 'E3') {
                                                        $locName = 'Estate 3';
                                                    } elseif ($locCode == 'CO') {
                                                        $locName = 'CENTRAL';
                                                    } else {
                                                        $locName = $locCode;
                                                    }

                                                    $displayText = $rawDeptName ? "$picName ($rawDeptName)" : $picName;
                                                @endphp

                                                @if (!empty($picName))
                                                    <option value="{{ $picName }}"
                                                        data-department="{{ $deptName }}"
                                                        data-location="{{ $locName }}"
                                                        {{ old('pic') == $picName ? 'selected' : '' }}>
                                                        {{ $displayText }}
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Departemen *</label>
                                        <select id="department" name="department" class="w-full mt-1 select2-simple"
                                            required>
                                            <option value="">-- Pilih Departemen --</option>
                                            @foreach ($departments as $dept)
                                                <option value="{{ $dept }}"
                                                    {{ old('department') == $dept ? 'selected' : '' }}>
                                                    {{ $dept }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Lokasi Kantor *</label>
                                        <select id="office_location" name="office_location"
                                            class="w-full mt-1 select2-simple" required>
                                            <option value="">-- Pilih Lokasi --</option>
                                            @foreach ($officeLocations as $loc)
                                                <option value="{{ $loc }}"
                                                    {{ old('office_location') == $loc ? 'selected' : '' }}>
                                                    {{ $loc }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- KOLOM KANAN --}}
                        <div class="lg:col-span-1 space-y-5 lg:space-y-6">
                            <h3 class="text-base sm:text-lg font-bold text-gray-700 border-b pb-2">2. Kepegawaian</h3>

                            <div
                                class="bg-gray-100 p-4 sm:p-5 rounded-lg text-center border-2 border-dashed border-gray-300">
                                <label class="block text-sm font-medium text-gray-700 mb-3">Foto Wajah *</label>
                                <img id="preview-image" src="https://via.placeholder.com/150?text=No+Image"
                                    class="h-28 w-28 sm:h-32 sm:w-32 object-cover rounded-full mx-auto border shadow-sm mb-4">
                                <input type="file" name="photo" id="photo" required
                                    class="text-xs sm:text-sm w-full file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                    accept="image/*" onchange="previewImage(event)">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal Masuk *</label>
                                {{-- Class diganti menjadi date-picker-join --}}
                                <input type="text" name="join_date" value="{{ old('join_date', date('Y-m-d')) }}"
                                    required
                                    class="w-full mt-1 rounded-md border-gray-300 shadow-sm date-picker-join text-sm sm:text-base"
                                    placeholder="dd/mm/yyyy">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Jabatan *</label>
                                <select name="position" class="w-full mt-1 select2-simple" required>
                                    <option value="">-- Pilih Jabatan --</option>
                                    @foreach ($positions as $pos)
                                        <option value="{{ $pos }}">{{ $pos }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kontraktor *</label>
                                <select name="contractor_id" class="w-full mt-1 select2-simple" required>
                                    <option value="">-- Pilih Kontraktor --</option>
                                    @foreach ($contractors as $c)
                                        <option value="{{ $c->code }}">{{ $c->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kepala Rombongan *</label>
                                <input type="text" name="group_leader" list="group_leaders_list"
                                    autocomplete="off" required
                                    class="w-full mt-1 rounded-md border-gray-300 shadow-sm text-sm sm:text-base">
                                <datalist id="group_leaders_list">
                                    @foreach ($groupLeaders as $gl)
                                        <option value="{{ $gl }}">
                                    @endforeach
                                </datalist>
                            </div>

                            <div class="pt-4 sm:pt-6 text-xs text-red-500 font-bold text-center">
                                * Semua Karyawan baru akan diset PENDING untuk diproses Admin. Kosongkan "Fingerprint"
                                jika data absen menyusul.
                            </div>

                            <div class="pt-2">
                                <button type="button" id="btn-submit"
                                    class="w-full justify-center py-3 sm:py-4 text-base sm:text-lg bg-gray-800 text-white font-bold rounded-md hover:bg-gray-700 shadow-md hover:shadow-lg transition-all">
                                    SIMPAN DATA
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- SCRIPT --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                document.getElementById('preview-image').src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }

        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // LOGIKA PEMBATASAN USIA 18 TAHUN
            let maxBirthDate = new Date();
            maxBirthDate.setFullYear(maxBirthDate.getFullYear() - 18);

            flatpickr(".date-picker-birth", {
                dateFormat: "Y-m-d",
                altInput: true,
                altFormat: "d/m/Y",
                allowInput: true,
                disableMobile: "true",
                maxDate: maxBirthDate
            });

            flatpickr(".date-picker-join", {
                dateFormat: "Y-m-d",
                altInput: true,
                altFormat: "d/m/Y",
                allowInput: true,
                disableMobile: "true"
            });

            $('.select2-simple').select2({
                width: '100%'
            });

            // ==========================================
            // INIT SELECT2 KECAMATAN (AJAX SEARCH)
            // ==========================================
            $('#district').select2({
                width: '100%',
                placeholder: "-- Ketik Nama Kecamatan --",
                minimumInputLength: 3,
                ajax: {
                    url: "{{ route('search.districts') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    }
                }
            });

            // ==========================================
            // AUTOFILL KABUPATEN & PROVINSI DARI KECAMATAN
            // ==========================================
            $('#district').on('select2:select', function(e) {
                var data = e.params.data;
                if ($('#province').find("option[value='" + data.province_id + "']").length) {
                    $('#province').val(data.province_id).trigger('change.select2');
                } else {
                    var newProv = new Option(data.province_name, data.province_id, true, true);
                    $('#province').append(newProv).trigger('change.select2');
                }
                if ($('#regency').find("option[value='" + data.regency_id + "']").length) {
                    $('#regency').val(data.regency_id).trigger('change.select2');
                } else {
                    var newKab = new Option(data.regency_name, data.regency_id, true, true);
                    $('#regency').append(newKab).trigger('change.select2');
                }
            });

            $('#province').on('change', function() {
                let id_provinsi = $(this).val();
                if (id_provinsi) {
                    $('#regency').html('<option value="">Loading...</option>');
                    $.ajax({
                        url: "{{ route('get.kabupaten') }}",
                        type: 'POST',
                        data: {
                            id_provinsi: id_provinsi
                        },
                        success: function(response) {
                            $('#regency').html(
                                '<option value="">-- Ketik / Pilih Kabupaten --</option>');
                            $.each(response, function(key, value) {
                                $('#regency').append('<option value="' + value.id +
                                    '">' + value.name + '</option>');
                            });
                        }
                    });
                }
            });

            $('#regency').on('change', function() {
                let id_kabupaten = $(this).val();
                if (id_kabupaten) {
                    $('#district').html('<option value="">Loading...</option>');
                    $.ajax({
                        url: "{{ route('get.kecamatan') }}",
                        type: 'POST',
                        data: {
                            id_kabupaten: id_kabupaten
                        },
                        success: function(response) {
                            $('#district').html(
                                '<option value="">-- Ketik / Pilih Kecamatan --</option>');
                            $.each(response, function(key, value) {
                                $('#district').append('<option value="' + value.id +
                                    '">' + value.name + '</option>');
                            });
                        }
                    });
                }
            });

            $('#pic').on('select2:select', function(e) {
                var selectedOption = $(e.params.data.element);
                var dept = selectedOption.data('department');
                var loc = selectedOption.data('location');
                if (dept && dept !== '-') {
                    var deptVal = $('#department option').filter(function() {
                        return $(this).val().toLowerCase() === dept.toLowerCase() || $(this).text()
                            .toLowerCase() === dept.toLowerCase();
                    }).val();
                    if (deptVal) {
                        $('#department').val(deptVal).trigger('change.select2');
                    }
                }
                if (loc && loc !== '-') {
                    var locVal = $('#office_location option').filter(function() {
                        return $(this).val().toLowerCase() === loc.toLowerCase() || $(this).text()
                            .toLowerCase() === loc.toLowerCase();
                    }).val();
                    if (locVal) {
                        $('#office_location').val(locVal).trigger('change.select2');
                    }
                }
            });

            // ==========================================
            // LOGIKA SUBMIT & RESTORE (RE-HIRE)
            // ==========================================
            $('#btn-submit').on('click', function(e) {
                e.preventDefault();
                let form = document.getElementById('form-employee');

                // 1. AMBIL NILAI NIK TERLEBIH DAHULU
                let nikVal = $('input[name="nik"]').val();

                // Jika NIK kosong, langsung jalankan validasi agar muncul pesan error form
                if (!nikVal || nikVal.trim() === '') {
                    runFrontendValidation();
                    return false;
                }

                // 2. AJAX CEK NIK KE SERVER DULUAN (Abaikan form lain kosong atau tidak)
                $.ajax({
                    url: "{{ route('employees.checkTrashed') }}",
                    type: 'POST',
                    data: {
                        nik: nikVal
                    },
                    success: function(response) {
                        if (response.found) {
                            // JIKA KETEMU DI TONG SAMPAH, MUNCULKAN POP-UP RESTORE
                            Swal.fire({
                                icon: 'info',
                                title: 'Data Pernah Dihapus!',
                                text: 'Pekerja dengan NIK ini (a.n ' + response.name +
                                    ') pernah didaftarkan dan telah dihapus. Apakah Anda ingin MEMULIHKAN (Restore) data ini secara langsung?',
                                showCancelButton: true,
                                confirmButtonText: 'Ya, Pulihkan Data',
                                cancelButtonText: 'Batal',
                                confirmButtonColor: '#3b82f6',
                                cancelButtonColor: '#d33'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Tembak ke route restore secara dinamis
                                    let restoreUrl =
                                        "{{ route('employees.restoreTrashed', ':id') }}";
                                    restoreUrl = restoreUrl.replace(':id', response.id);

                                    let restoreForm = $('<form>', {
                                        'action': restoreUrl,
                                        'method': 'POST'
                                    }).append($('<input>', {
                                        'name': '_token',
                                        'value': $(
                                                'meta[name="csrf-token"]')
                                            .attr('content'),
                                        'type': 'hidden'
                                    }));
                                    $('body').append(restoreForm);
                                    restoreForm.submit();
                                }
                            });
                        } else {
                            // 3. JIKA NIK AMAN (ORANG BARU), BARU KITA RAZIA FORM YANG KOSONG
                            if (runFrontendValidation()) {
                                processRegularSubmit(form);
                            }
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Gagal mengecek NIK ke server.', 'error');
                    }
                });

                // --- FUNGSI RAZIA FORM KOSONG (Dipisah agar rapi) ---
                function runFrontendValidation() {
                    let isValid = true;
                    $('#form-employee').find('input[required], select[required], textarea[required]').each(
                        function() {
                            if (!$(this).val() || $(this).val() === '') {
                                isValid = false;
                                $(this).addClass('border-red-500 ring-1 ring-red-500');
                            } else {
                                $(this).removeClass('border-red-500 ring-1 ring-red-500');
                            }
                        });

                    if (!isValid) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Data Belum Lengkap!',
                            text: 'Semua kolom yang bertanda bintang (*) WAJIB diisi. Tolong lengkapi formulir.',
                            confirmButtonColor: '#1f2937'
                        });
                        return false; // Menghentikan proses
                    }
                    return true; // Lanjut proses
                }
            });

            function processRegularSubmit(form) {
                let fingerVal = $('#fingerprint_id').val();

                if (!fingerVal || fingerVal.trim() === '') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Fingerprint Kosong',
                        text: 'Kolom Fingerprint masih kosong. Data akan diset dengan status PENDING. Lanjutkan?',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Lanjutkan',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#f59e0b'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                } else {
                    form.submit();
                }
            }
        });
    </script>
</x-app-layout>
