<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Pegawai') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-4 flex justify-end">
                <a href="{{ route('employees.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
                    + Registrasi Pegawai Baru
                </a>
            </div>

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            
            <div class="mb-4 bg-white p-4 rounded-lg shadow-sm border border-gray-200">
                <form action="{{ route('employees.index') }}" method="GET">
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        
                        <div class="md:col-span-2">
                            <input type="text" name="search" value="{{ request('search') }}" 
                                class="w-full border-gray-300 rounded-md shadow-sm" 
                                placeholder="Cari Nama atau NIK...">
                        </div>

                        <div>
                            <select name="filter_department" class="w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">-- Semua Departemen --</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept }}" {{ request('filter_department') == $dept ? 'selected' : '' }}>
                                        {{ $dept }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <select name="filter_contractor" class="w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">-- Semua Kontraktor --</option>
                                @foreach($contractors as $c)
                                    <option value="{{ $c->id }}" {{ request('filter_contractor') == $c->id ? 'selected' : '' }}>
                                        {{ $c->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex space-x-2">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-semibold w-full">
                                Cari
                            </button>
                            <a href="{{ route('employees.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md font-semibold text-center w-full">
                                Reset
                            </a>
                        </div>

                    </div>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-sm font-light">
                            <thead class="border-b bg-gray-100 font-medium dark:border-neutral-500">
                                <tr>
                                    <th scope="col" class="px-6 py-4">#</th>
                                    <th scope="col" class="px-6 py-4">Foto</th>
                                    <th scope="col" class="px-6 py-4">Nama / NIK</th>
                                    <th scope="col" class="px-6 py-4">Jabatan</th>
                                    <th scope="col" class="px-6 py-4">Kontraktor</th>
                                    <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($employees as $index => $employee)
                                <tr class="border-b dark:border-neutral-500 hover:bg-gray-50">
                                    <td class="whitespace-nowrap px-6 py-4 font-medium">{{ $index + 1 }}</td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if($employee->photo_path)
                                            <img src="{{ asset('storage/' . $employee->photo_path) }}" class="h-10 w-10 rounded-full object-cover border">
                                        @else
                                            <span class="text-gray-400">No Pic</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="font-bold text-gray-800">{{ $employee->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $employee->nik }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">{{ $employee->position }}</td>
                                    <td class="whitespace-nowrap px-6 py-4">{{ $employee->contractor->name ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="flex justify-center items-center space-x-2">
                                            
                                            <a href="{{ route('employees.printIdCard', $employee->id) }}" target="_blank" 
                                            class="group relative inline-flex items-center justify-center p-2 bg-green-500 hover:bg-green-600 text-white rounded-lg shadow-md transition-all duration-200 ease-in-out transform hover:scale-110 focus:outline-none focus:ring-2 focus:ring-green-400 focus:ring-offset-2" 
                                            title="Cetak ID Card">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                                                </svg>
                                                <span class="absolute bottom-full mb-2 hidden group-hover:block bg-gray-800 text-white text-xs rounded py-1 px-2 whitespace-nowrap">
                                                    Cetak PDF
                                                </span>
                                            </a>

                                            <a href="{{ route('employees.edit', $employee->id) }}" 
                                                class="inline-flex items-center justify-center rounded-lg transition-transform transform hover:scale-110 shadow-md"
                                                style="background-color: #eab308; color: white; padding: 8px; width: 35px; height: 35px;"
                                                title="Edit Data">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                                </svg>
                                            </a>

                                            <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                                @csrf
                                                @method('DELETE')
                                                
                                                <button type="submit" 
                                                    class="inline-flex items-center justify-center rounded-lg transition-transform transform hover:scale-110 shadow-md bg-red-600 hover:bg-red-700 text-white"
                                                    style="width: 35px; height: 35px;"
                                                    title="Hapus Data">
                                                    
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-gray-500">Belum ada data pegawai.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                        
                        <div class="mt-4">
                            {{ $employees->links() }}
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>