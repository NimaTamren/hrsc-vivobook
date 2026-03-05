<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Pegawai') }}
        </h2>
    </x-slot>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('employees.update', $employee->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                        <div class="md:col-span-2 space-y-4">
                            <h3 class="text-lg font-medium text-gray-900 border-b pb-2 mb-4">Data Pribadi</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">No. ID / Badge</label>
                                    <input type="text" name="no_id" value="{{ old('no_id', $employee->no_id) }}"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">NIK (KTP) *</label>
                                    <input type="number" name="nik" value="{{ old('nik', $employee->nik) }}"
                                        required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Lengkap *</label>
                                <input type="text" name="name" value="{{ old('name', $employee->name) }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
                                    <input type="date" name="birth_date"
                                        value="{{ old('birth_date', $employee->birth_date) }}"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
                                    <select name="gender"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="" disabled>Pilih Gender</option>
                                        <option value="L"
                                            {{ old('gender', $employee->gender ?? '') == 'L' ? 'selected' : '' }}>
                                            Laki-laki</option>
                                        <option value="P"
                                            {{ old('gender', $employee->gender ?? '') == 'P' ? 'selected' : '' }}>
                                            Perempuan</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Alamat Tinggal</label>
                                <textarea name="address" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('address', $employee->address) }}</textarea>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Provinsi</label>
                                    <select name="province_id" id="province"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                        required>
                                        <option value="">-- Pilih Provinsi --</option>
                                        @foreach ($provinces as $prov)
                                            <option value="{{ $prov->id }}"
                                                {{ optional($currentProvince)->id == $prov->id ? 'selected' : '' }}>
                                                {{ $prov->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Kabupaten/Kota</label>
                                    <select name="regency_id" id="regency"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                        required>
                                        @if ($currentRegency)
                                            <option value="{{ $currentRegency->id }}" selected>
                                                {{ $currentRegency->name }}</option>
                                        @else
                                            <option value="">-- Pilih Provinsi Dulu --</option>
                                        @endif
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Kecamatan</label>
                                    <select name="district_id" id="district"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                        required>
                                        @if ($currentDistrict)
                                            <option value="{{ $currentDistrict->id }}" selected>
                                                {{ $currentDistrict->name }}</option>
                                        @else
                                            <option value="">-- Pilih Kabupaten Dulu --</option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <h3 class="text-lg font-medium text-gray-900 border-b pb-2 mb-4">Kepegawaian</h3>

                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Foto Wajah</label>
                                @if ($employee->photo_path)
                                    <img src="{{ asset('storage/' . $employee->photo_path) }}"
                                        class="mx-auto h-32 w-32 object-cover rounded-full mb-2 border">
                                    <p class="text-xs text-gray-500 mb-2">Foto saat ini</p>
                                @else
                                    <div
                                        class="mx-auto h-32 w-32 bg-gray-200 rounded-full flex items-center justify-center text-gray-400 mb-2">
                                        No Foto</div>
                                @endif

                                <input type="file" name="photo"
                                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                <p class="text-xs text-red-500 mt-1">*Upload baru jika ingin mengganti</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kontraktor *</label>
                                <select name="contractor_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    @foreach ($contractors as $c)
                                        <option value="{{ $c->id }}"
                                            {{ $employee->contractor_id == $c->id ? 'selected' : '' }}>
                                            {{ $c->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="position" class="block font-medium text-sm text-gray-700">Jabatan *</label>
                                <select id="position" name="position"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1"
                                    required>
                                    <option value="">-- Pilih Jabatan --</option>
                                    @foreach ($positions as $pos)
                                        <option value="{{ $pos }}"
                                            {{ old('position', $employee->position) == $pos ? 'selected' : '' }}>
                                            {{ $pos }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="department" class="block font-medium text-sm text-gray-700">Departemen
                                    *</label>
                                <select id="department" name="department"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1"
                                    required>
                                    <option value="">-- Pilih Departemen --</option>
                                    @foreach ($departments as $dept)
                                        <option value="{{ $dept }}"
                                            {{ old('department', $employee->department) == $dept ? 'selected' : '' }}>
                                            {{ $dept }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end space-x-3 border-t pt-4">
                        <a href="{{ route('employees.index') }}"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">Batal</a>
                        <button type="submit"
                            class="px-6 py-2 bg-blue-600 text-white font-bold rounded-md hover:bg-blue-700 shadow-lg transform transition hover:scale-105">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // 1. KETIKA PROVINSI DIPILIH
            $('#province').on('change', function() {
                let id_provinsi = $(this).val();
                $('#regency').html('<option value="">Loading...</option>');
                $('#district').html('<option value="">-- Pilih Kabupaten Dulu --</option>');

                if (id_provinsi) {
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
                                $('#regency').append('<option value="' + value.id +
                                    '">' + value.name + '</option>');
                            });
                        }
                    });
                }
            });

            // 2. KETIKA KABUPATEN DIPILIH
            $('#regency').on('change', function() {
                let id_kabupaten = $(this).val();
                $('#district').html('<option value="">Loading...</option>');

                if (id_kabupaten) {
                    $.ajax({
                        url: "{{ route('get.kecamatan') }}",
                        type: 'POST',
                        data: {
                            id_kabupaten: id_kabupaten
                        },
                        success: function(response) {
                            $('#district').html(
                                '<option value="">-- Pilih Kecamatan --</option>');
                            $.each(response, function(key, value) {
                                $('#district').append('<option value="' + value.id +
                                    '">' + value.name + '</option>');
                            });
                        }
                    });
                }
            });
        });
    </script>

</x-app-layout>
