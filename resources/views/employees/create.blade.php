<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Registrasi Tenaga Kerja') }}
        </h2>
    </x-slot>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form id="form-employee" action="{{ route('employees.store') }}" method="POST"
                    enctype="multipart/form-data" class="p-6" novalidate>
                    @csrf

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                        {{-- KOLOM KIRI: DATA PRIBADI --}}
                        <div class="lg:col-span-2 space-y-5">
                            <h3 class="text-lg font-bold text-gray-700 border-b pb-2">1. Data Pribadi</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="no_id" value="No. ID / Badge *" />
                                    <x-text-input id="no_id" class="w-full mt-1 bg-gray-50" name="no_id"
                                        :value="old('no_id')" required placeholder="Input Manual" />
                                </div>
                                <div>
                                    <x-input-label for="nik" value="NIK (KTP) *" />
                                    <x-text-input id="nik" class="w-full mt-1" name="nik" :value="old('nik')"
                                        required placeholder="16 Digit Angka" />
                                </div>
                            </div>

                            <div>
                                <x-input-label for="name" value="Nama Lengkap *" />
                                <x-text-input id="name" class="w-full mt-1" name="name" :value="old('name')"
                                    required />
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="birth_date" value="Tanggal Lahir (Min. 18 Tahun) *" />
                                    <x-text-input type="date" id="birth_date" class="w-full mt-1" name="birth_date"
                                        :value="old('birth_date')" required
                                        max="{{ \Carbon\Carbon::now()->subYears(18)->format('Y-m-d') }}" />
                                </div>
                                <div>
                                    <x-input-label for="gender" value="Jenis Kelamin *" />
                                    <select id="gender" name="gender"
                                        class="w-full mt-1 border-gray-300 rounded-md shadow-sm" required>
                                        <option value="" disabled selected hidden>-- Pilih --</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <x-input-label for="address" value="Alamat Tinggal *" />
                                <textarea id="address" name="address" class="w-full mt-1 border-gray-300 rounded-md shadow-sm" rows="2"
                                    required>{{ old('address') }}</textarea>
                            </div>

                            {{-- WILAYAH --}}
                            <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
                                <h4 class="text-sm font-bold text-blue-800 mb-3">Wilayah & Penempatan</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <x-input-label for="province" value="Provinsi *" />
                                        <select id="province" name="province_id"
                                            class="w-full mt-1 border-gray-300 rounded-md shadow-sm" required>
                                            <option value="">-- Pilih Provinsi --</option>
                                            @foreach ($provinces as $prov)
                                                <option value="{{ $prov->id }}">{{ $prov->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <x-input-label for="regency" value="Kabupaten/Kota *" />
                                        <select id="regency" name="regency_id"
                                            class="w-full mt-1 border-gray-300 rounded-md shadow-sm bg-gray-50"
                                            required>
                                            <option value="">-- Pilih Provinsi Dulu --</option>
                                        </select>
                                    </div>
                                    <div class="md:col-span-2">
                                        <x-input-label for="district" value="Kecamatan *" />
                                        <select id="district" name="district_id"
                                            class="w-full mt-1 border-gray-300 rounded-md shadow-sm bg-gray-50"
                                            required>
                                            <option value="">-- Pilih Kabupaten Dulu --</option>
                                        </select>
                                    </div>
                                    <div>
                                        <x-input-label for="department" value="Departemen *" />
                                        <select id="department" name="department"
                                            class="w-full mt-1 border-gray-300 rounded-md shadow-sm bg-white focus:border-indigo-500 focus:ring-indigo-500"
                                            required>
                                            <option value="">-- Pilih Departemen --</option>
                                            @foreach ($departments as $dept)
                                                <option value="{{ $dept }}"
                                                    {{ old('department') == $dept ? 'selected' : '' }}>
                                                    {{ $dept }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <x-input-label for="office_location" value="Lokasi Kantor *" />
                                        <select id="office_location" name="office_location"
                                            class="w-full mt-1 border-gray-300 rounded-md shadow-sm bg-white focus:border-indigo-500 focus:ring-indigo-500"
                                            required>
                                            <option value="">-- Pilih Lokasi --</option>
                                            @foreach ($officeLocations as $loc)
                                                <option value="{{ $loc }}"
                                                    {{ old('office_location') == $loc ? 'selected' : '' }}>
                                                    {{ $loc }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- KOLOM KANAN: KEPEGAWAIAN --}}
                        <div class="lg:col-span-1 space-y-5">
                            <h3 class="text-lg font-bold text-gray-700 border-b pb-2">2. Kepegawaian</h3>

                            <div class="bg-gray-100 p-4 rounded-lg text-center border-2 border-dashed border-gray-300">
                                <x-input-label for="photo" value="Foto Wajah *" class="mb-2" />
                                <img id="preview-image" src="https://via.placeholder.com/150?text=No+Image"
                                    class="h-32 w-32 object-cover rounded-full mx-auto border shadow-sm mb-3">
                                <input type="file" name="photo" id="photo" class="text-sm w-full"
                                    accept="image/*" onchange="previewImage(event)" required>
                            </div>

                            <div>
                                <x-input-label for="join_date" value="Tanggal Masuk *" />
                                <x-text-input type="date" id="join_date" class="w-full mt-1" name="join_date"
                                    :value="old('join_date', date('Y-m-d'))" required />
                            </div>

                            <div>
                                <x-input-label for="position" value="Jabatan *" />
                                <select id="position" name="position"
                                    class="w-full mt-1 border-gray-300 rounded-md shadow-sm" required>
                                    <option value="" disabled selected hidden>-- Pilih Jabatan --</option>
                                    @foreach ($positions as $pos)
                                        <option value="{{ $pos }}">{{ $pos }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <x-input-label for="contractor_id" value="Nama Rombongan *" />
                                <select id="contractor_id" name="contractor_id"
                                    class="w-full mt-1 border-gray-300 rounded-md shadow-sm" required>
                                    <option value="" disabled selected hidden>-- Pilih --</option>
                                    @foreach ($contractors as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <x-input-label for="pic" value="Supervisor *" />
                                <select id="pic" name="pic"
                                    class="w-full mt-1 border-gray-300 rounded-md shadow-sm bg-white focus:border-indigo-500 focus:ring-indigo-500"
                                    required>
                                    <option value="" disabled selected hidden>-- Pilih Supervisor --
                                    </option>

                                    @foreach ($pics as $p)
                                        @php
                                            $picName =
                                                data_get($p, 'nama') ??
                                                (data_get($p, 'username') ??
                                                    (data_get($p, 'name') ?? (data_get($p, 'Nama') ?? null)));

                                            $deptName =
                                                data_get($p, 'nama_department') ?? (data_get($p, 'department') ?? '-');

                                            if (is_string($p)) {
                                                $picName = $p;
                                                $deptName = 'Legacy';
                                            }

                                            $displayText =
                                                $deptName && $deptName !== '-' ? "$picName ($deptName)" : $picName;
                                        @endphp

                                        @if (!empty($picName))
                                            <option value="{{ $picName }}"
                                                {{ old('pic') == $picName ? 'selected' : '' }}>
                                                {{ $displayText }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <x-input-label for="group_leader" value="Kepala Rombongan *" />
                                <x-text-input id="group_leader" class="w-full mt-1" name="group_leader"
                                    list="group_leaders_list" required autocomplete="off" />
                                <datalist id="group_leaders_list">
                                    @foreach ($groupLeaders as $gl)
                                        <option value="{{ $gl }}">
                                    @endforeach
                                </datalist>
                            </div>

                            <input type="hidden" name="status" value="Aktif">

                            <div class="pt-4">
                                <x-primary-button
                                    class="w-full justify-center py-3 text-lg bg-gray-800 hover:bg-gray-700">
                                    {{ __('SIMPAN DATA') }}
                                </x-primary-button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- SCRIPT --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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

            // Handle Error dari Backend (Jika NIK duplikat dll)
            @if ($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal!',
                    html: `
                        <div class="text-left text-sm text-red-600">
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    `,
                    confirmButtonColor: '#1f2937' // Warna abu gelap menyesuaikan tema form
                });
            @endif

            // Intercept Form Submit (Validasi Frontend)
            $('#form-employee').on('submit', function(e) {
                let isValid = true;

                // Cek semua input, select, textarea yang memiliki atribut required
                $(this).find('input[required], select[required], textarea[required]').each(function() {
                    if ($(this).val() === '' || $(this).val() === null) {
                        isValid = false;
                        // Tambahkan border merah ke kolom yang kosong
                        $(this).addClass('border-red-500 ring-1 ring-red-500');
                    } else {
                        // Hapus border merah jika sudah diisi
                        $(this).removeClass('border-red-500 ring-1 ring-red-500');
                    }
                });

                if (!isValid) {
                    e.preventDefault(); // Hentikan proses simpan

                    Swal.fire({
                        icon: 'warning',
                        title: 'Data Belum Lengkap!',
                        text: 'Mohon periksa kembali form Anda. Pastikan semua kolom yang wajib (bertanda bintang) dan foto sudah diisi.',
                        confirmButtonColor: '#1f2937',
                        confirmButtonText: 'Baik, Saya Cek Kembali'
                    });
                }
            });

            // Hilangkan warna merah secara otomatis saat user mulai mengetik/memilih
            $('input[required], select[required], textarea[required]').on('change input', function() {
                if ($(this).val() !== '' && $(this).val() !== null) {
                    $(this).removeClass('border-red-500 ring-1 ring-red-500');
                }
            });

            // AJAX Wilayah
            $('#province').on('change', function() {
                let id_provinsi = $(this).val();
                $('#regency').html('<option value="">Loading...</option>');
                $.ajax({
                    url: "{{ route('get.kabupaten') }}",
                    type: 'POST',
                    data: {
                        id_provinsi: id_provinsi
                    },
                    success: function(response) {
                        $('#regency').html(
                            '<option value="">-- Pilih Kabupaten/Kota --</option>');
                        $.each(response, function(key, value) {
                            $('#regency').append('<option value="' + value.id + '">' +
                                value.name + '</option>');
                        });
                        $('#district').html(
                            '<option value="">-- Pilih Kabupaten Dulu --</option>');
                    }
                });
            });

            $('#regency').on('change', function() {
                let id_kabupaten = $(this).val();
                $('#district').html('<option value="">Loading...</option>');
                $.ajax({
                    url: "{{ route('get.kecamatan') }}",
                    type: 'POST',
                    data: {
                        id_kabupaten: id_kabupaten
                    },
                    success: function(response) {
                        $('#district').html('<option value="">-- Pilih Kecamatan --</option>');
                        $.each(response, function(key, value) {
                            $('#district').append('<option value="' + value.id + '">' +
                                value.name + '</option>');
                        });
                    }
                });
            });
        });
    </script>
</x-app-layout>
