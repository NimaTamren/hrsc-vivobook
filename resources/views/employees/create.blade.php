<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Registrasi Tenaga Kerja') }}
        </h2>
    </x-slot>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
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
                                    <x-input-error :messages="$errors->get('no_id')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="nik" value="NIK (KTP) *" />
                                    <x-text-input id="nik" class="w-full mt-1" name="nik" :value="old('nik')"
                                        required placeholder="16 Digit Angka" />
                                    <x-input-error :messages="$errors->get('nik')" class="mt-2" />
                                </div>
                            </div>

                            <div>
                                <x-input-label for="name" value="Nama Lengkap *" />
                                <x-text-input id="name" class="w-full mt-1" name="name" :value="old('name')"
                                    required />
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="birth_date" value="Tanggal Lahir *" />
                                    <x-text-input type="date" id="birth_date" class="w-full mt-1" name="birth_date"
                                        :value="old('birth_date')" required />
                                </div>
                                <div>
                                    <x-input-label for="gender" value="Jenis Kelamin *" />
                                    <select name="gender" class="w-full mt-1 border-gray-300 rounded-md shadow-sm">
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <x-input-label for="address" value="Alamat Tinggal" />
                                <textarea name="address" class="w-full mt-1 border-gray-300 rounded-md shadow-sm" rows="2">{{ old('address') }}</textarea>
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
                                        <x-input-label for="department" value="Departemen" />
                                        <x-text-input id="department" name="department" class="w-full mt-1"
                                            :value="old('department')" />
                                    </div>
                                    <div>
                                        <x-input-label for="office_location" value="Lokasi Kantor" />
                                        <x-text-input id="office_location" name="office_location" class="w-full mt-1"
                                            :value="old('office_location')" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- KOLOM KANAN: KEPEGAWAIAN --}}
                        <div class="lg:col-span-1 space-y-5">
                            <h3 class="text-lg font-bold text-gray-700 border-b pb-2">2. Kepegawaian</h3>

                            <div class="bg-gray-100 p-4 rounded-lg text-center border-2 border-dashed border-gray-300">
                                <x-input-label for="photo" value="Foto Wajah" class="mb-2" />
                                <img id="preview-image" src="https://via.placeholder.com/150?text=No+Image"
                                    class="h-32 w-32 object-cover rounded-full mx-auto border shadow-sm mb-3">
                                <input type="file" name="photo" id="photo" class="text-sm w-full"
                                    accept="image/*" onchange="previewImage(event)">
                            </div>

                            <div>
                                <x-input-label for="join_date" value="Tanggal Masuk *" />
                                <x-text-input type="date" id="join_date" class="w-full mt-1" name="join_date"
                                    :value="old('join_date', date('Y-m-d'))" required />
                            </div>

                            <div>
                                <x-input-label for="position" value="Jabatan *" />
                                <select name="position" class="w-full mt-1 border-gray-300 rounded-md shadow-sm">
                                    <option value="" disabled selected hidden>-- Pilih Jabatan --</option>
                                    @foreach ($positions as $pos)
                                        <option value="{{ $pos }}">{{ $pos }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <x-input-label for="contractor_id" value="Nama Rombongan *" />
                                <select name="contractor_id" class="w-full mt-1 border-gray-300 rounded-md shadow-sm">
                                    <option value="" disabled selected hidden>-- Pilih --</option>
                                    @foreach ($contractors as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <x-input-label for="pic" value="PIC / Supervisor" />
                                <select name="pic"
                                    class="w-full mt-1 border-gray-300 rounded-md shadow-sm bg-white focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="" disabled selected hidden>-- Pilih PIC (Sinkronisasi API) --
                                    </option>

                                    @foreach ($pics as $p)
                                        @php
                                            // --- SOLUSI SAKTI: data_get() ---
                                            // Fungsi ini otomatis cek apakah dia Array atau Object.
                                            // Kita juga pasang "Jaring" untuk menangkap berbagai variasi penulisan key.

                                            $picName =
                                                data_get($p, 'nama') ?? // Cek 'nama' (sesuai JSON kamu)
                                                (data_get($p, 'username') ?? // Cek 'username'
                                                    (data_get($p, 'name') ?? // Cek 'name' (Inggris)
                                                        (data_get($p, 'Nama') ?? // Cek 'Nama' (Kapital)
                                                            null)));

                                            $deptName =
                                                data_get($p, 'nama_department') ?? (data_get($p, 'department') ?? '-');

                                            // Handle jika data legacy (cuma string nama doang)
                                            if (is_string($p)) {
                                                $picName = $p;
                                                $deptName = 'Legacy';
                                            }

                                            // Format Tampilan
                                            $displayText =
                                                $deptName && $deptName !== '-' ? "$picName ($deptName)" : $picName;
                                        @endphp

                                        {{-- Render hanya jika Namanya ketemu --}}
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
                                <x-input-label for="group_leader" value="Kepala Rombongan" />
                                <x-text-input id="group_leader" class="w-full mt-1" name="group_leader"
                                    list="group_leaders_list" />
                                <datalist id="group_leaders_list">
                                    @foreach ($groupLeaders as $gl)
                                        <option value="{{ $gl }}">
                                    @endforeach
                                </datalist>
                            </div>

                            <input type="hidden" name="status" value="Aktif">

                            <div class="pt-4">
                                <x-primary-button class="w-full justify-center py-3 text-lg">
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
