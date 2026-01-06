<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Registrasi Tenaga Kerja (Borongan)') }}
        </h2>
    </x-slot>

    {{-- Meta CSRF Token untuk AJAX --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
                    @csrf

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        
                        {{-- KOLOM KIRI: DATA PRIBADI --}}
                        <div class="lg:col-span-2 space-y-5">
                            <h3 class="text-lg font-bold text-gray-700 border-b pb-2">1. Data Pribadi (Diisi Manual HR)</h3>
                            
                            {{-- No ID & NIK --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="no_id" value="No. ID / Badge *" />
                                    <x-text-input id="no_id" class="w-full mt-1 bg-gray-50" name="no_id" :value="old('no_id')" required placeholder="Input Manual" />
                                    <x-input-error :messages="$errors->get('no_id')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="nik" value="NIK (KTP) *" />
                                    <x-text-input id="nik" class="w-full mt-1" name="nik" :value="old('nik')" required placeholder="16 Digit Angka" />
                                    <x-input-error :messages="$errors->get('nik')" class="mt-2" />
                                </div>
                            </div>

                            {{-- Nama & Tgl Lahir --}}
                            <div>
                                <x-input-label for="name" value="Nama Lengkap *" />
                                <x-text-input id="name" class="w-full mt-1" name="name" :value="old('name')" required />
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="birth_date" value="Tanggal Lahir *" />
                                    <x-text-input type="date" id="birth_date" class="w-full mt-1" name="birth_date" :value="old('birth_date')" required />
                                </div>
                                <div>
                                    <x-input-label for="gender" value="Jenis Kelamin *" />
                                    <select name="gender" class="w-full mt-1 border-gray-300 rounded-md shadow-sm">
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                            </div>

                            {{-- Alamat --}}
                            <div>
                                <x-input-label for="address" value="Alamat Tinggal (Jalan/RT/RW)" />
                                <textarea name="address" class="w-full mt-1 border-gray-300 rounded-md shadow-sm" rows="2">{{ old('address') }}</textarea>
                            </div>

                            {{-- LOGIKA WILAYAH OTOMATIS (INDOREGION) --}}
                            <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
                                <h4 class="text-sm font-bold text-blue-800 mb-3">Wilayah & Penempatan</h4>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    {{-- 1. PROVINSI --}}
                                    <div>
                                        <x-input-label for="province" value="Provinsi *" />
                                        <select id="province" name="province_id" class="w-full mt-1 border-gray-300 rounded-md shadow-sm" required>
                                            <option value="">-- Pilih Provinsi --</option>
                                            @foreach($provinces as $prov)
                                                <option value="{{ $prov->id }}">{{ $prov->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- 2. KABUPATEN --}}
                                    <div>
                                        <x-input-label for="regency" value="Kabupaten/Kota *" />
                                        <select id="regency" name="regency_id" class="w-full mt-1 border-gray-300 rounded-md shadow-sm bg-gray-50" required>
                                            <option value="">-- Pilih Provinsi Dulu --</option>
                                        </select>
                                    </div>

                                    {{-- 3. KECAMATAN --}}
                                    <div class="md:col-span-2">
                                        <x-input-label for="district" value="Kecamatan *" />
                                        <select id="district" name="district_id" class="w-full mt-1 border-gray-300 rounded-md shadow-sm bg-gray-50" required>
                                            <option value="">-- Pilih Kabupaten Dulu --</option>
                                        </select>
                                    </div>
                                    
                                    {{-- 4. Departemen (Input Manual) --}}
                                    <div>
                                        <x-input-label for="department" value="Departemen" />
                                        <x-text-input id="department" name="department" class="w-full mt-1" :value="old('department')" placeholder="Contoh: Plantation" />
                                    </div>

                                    {{-- 5. Office Location (Input Manual) --}}
                                    <div>
                                        <x-input-label for="office_location" value="Lokasi Kantor (Estate)" />
                                        <x-text-input id="office_location" name="office_location" class="w-full mt-1" :value="old('office_location')" placeholder="Contoh: Estate 1" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- KOLOM KANAN: KEPEGAWAIAN --}}
                        <div class="lg:col-span-1 space-y-5">
                            <h3 class="text-lg font-bold text-gray-700 border-b pb-2">2. Kepegawaian</h3>

                            {{-- Foto Upload --}}
                            <div class="bg-gray-100 p-4 rounded-lg text-center border-2 border-dashed border-gray-300">
                                <x-input-label for="photo" value="Foto Wajah" class="mb-2" />
                                <div class="mb-3">
                                    <img id="preview-image" src="https://via.placeholder.com/150?text=No+Image" class="h-32 w-32 object-cover rounded-full mx-auto border shadow-sm">
                                </div>
                                <input type="file" name="photo" id="photo" class="text-sm w-full" accept="image/*" onchange="previewImage(event)">
                                <x-input-error :messages="$errors->get('photo')" class="mt-2" />
                            </div>

                            {{-- Tgl Masuk --}}
                            <div>
                                <x-input-label for="join_date" value="Tanggal Masuk *" />
                                <x-text-input type="date" id="join_date" class="w-full mt-1" name="join_date" :value="old('join_date', date('Y-m-d'))" required />
                            </div>

                            {{-- Jabatan --}}
                            <div>
                                <x-input-label for="position" value="Jabatan *" />
                                <select name="position" class="w-full mt-1 border-gray-300 rounded-md shadow-sm">
                                    <option value="" disabled selected hidden>-- Pilih Jabatan --</option>
                                    @foreach($positions as $pos)
                                        <option value="{{ $pos }}">{{ $pos }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Kontraktor (Nama Rombongan) --}}
                            <div>
                                <x-input-label for="contractor_id" value="Nama Rombongan (Kontraktor) *" />
                                <select name="contractor_id" class="w-full mt-1 border-gray-300 rounded-md shadow-sm">
                                    <option value="" disabled selected hidden>-- Pilih Nama Rombongan --</option>
                                    @foreach($contractors as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                             {{-- PIC --}}
                             <div>
                                <x-input-label for="pic" value="Penanggung Jawab (PIC)" />
                                <select name="pic" class="w-full mt-1 border-gray-300 rounded-md shadow-sm">
                                    <option value=""disabled selected hidden>-- Pilih PIC --</option>
                                    @foreach($pics as $pic)
                                        @if(!empty($pic))
                                            <option value="{{ $pic }}">{{ $pic }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            {{-- Kepala Rombongan --}}
                            <div>
                                <x-input-label for="group_leader" value="Kepala Rombongan" />
                                <x-text-input id="group_leader" class="w-full mt-1" name="group_leader" list="group_leaders_list" placeholder="Ketik Nama KR" />
                                <datalist id="group_leaders_list">
                                    @foreach($groupLeaders as $gl)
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

    {{-- SCRIPT JAVASCRIPT (JQUERY + PREVIEW FOTO) --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // 1. Preview Foto
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function(){
                const output = document.getElementById('preview-image');
                output.src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }

        // 2. Logic AJAX Wilayah (IndoRegion)
        $(document).ready(function() {
            $.ajaxSetup({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
            });

            // Saat Provinsi Berubah
            $('#province').on('change', function() {
                let id_provinsi = $(this).val();
                $('#regency').html('<option value="">Loading...</option>');
                $('#district').html('<option value="">-- Pilih Kabupaten Dulu --</option>');

                if(id_provinsi) {
                    $.ajax({
                        url: "{{ route('get.kabupaten') }}",
                        type: 'POST',
                        data: { id_provinsi: id_provinsi },
                        success: function(response) {
                            $('#regency').html('<option value="">-- Pilih Kabupaten/Kota --</option>');
                            $.each(response, function(key, value) {
                                $('#regency').append('<option value="' + value.id + '">' + value.name + '</option>');
                            });
                        }
                    });
                }
            });

            // Saat Kabupaten Berubah
            $('#regency').on('change', function() {
                let id_kabupaten = $(this).val();
                $('#district').html('<option value="">Loading...</option>');

                if(id_kabupaten) {
                    $.ajax({
                        url: "{{ route('get.kecamatan') }}",
                        type: 'POST',
                        data: { id_kabupaten: id_kabupaten },
                        success: function(response) {
                            $('#district').html('<option value="">-- Pilih Kecamatan --</option>');
                            $.each(response, function(key, value) {
                                $('#district').append('<option value="' + value.id + '">' + value.name + '</option>');
                            });
                        }
                    });
                }
            });
        });
    </script>
</x-app-layout>