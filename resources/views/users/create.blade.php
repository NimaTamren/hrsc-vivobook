<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah User Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    {{-- KOLOM 1: DATA PRIBADI --}}
                    <div class="bg-white p-6 shadow sm:rounded-lg h-fit">
                        <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">1. Data Pribadi</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                                <input type="text" name="name"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Username (Login)</label>
                                <input type="text" name="username"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email</label>
                                <input type="email" name="email"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required>
                            </div>
                            <div class="pt-4 border-t">
                                <label class="block text-sm font-medium text-gray-700">Status Akun</label>
                                <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="active" selected>Active (Langsung Bisa Login)</option>
                                    <option value="pending">Pending</option>
                                    <option value="inactive">Non-Aktif</option>
                                </select>
                            </div>

                            <div class="flex items-center gap-2 bg-purple-50 p-3 rounded-md border border-purple-100">
                                <input type="checkbox" name="is_admin" id="is_admin" value="1"
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                <label for="is_admin" class="text-sm font-bold text-purple-900">Jadikan
                                    Administrator?</label>
                            </div>
                        </div>
                    </div>

                    {{-- KOLOM 2: PASSWORD (WAJIB) --}}
                    <div class="bg-white p-6 shadow sm:rounded-lg h-fit">
                        <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">2. Password Awal</h3>
                        <div class="space-y-4">
                            <div class="bg-blue-50 p-3 rounded text-xs text-blue-800 mb-2">
                                Buatkan password awal untuk user ini. User bisa menggantinya nanti.
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Password</label>
                                <input type="password" name="password"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required>
                            </div>
                        </div>
                    </div>

                    {{-- KOLOM 3: CUSTOM AKSES --}}
                    <div class="bg-white p-6 shadow sm:rounded-lg h-fit">
                        <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">3. Akses Menu</h3>

                        <p class="text-sm text-gray-500 mb-4">Centang menu yang boleh diakses user ini:</p>

                        <div class="space-y-3">
                            <label class="flex items-center space-x-3 p-2 hover:bg-gray-50 rounded border">
                                <input type="checkbox" name="permissions[registration]" value="full"
                                    class="h-5 w-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                <span class="text-gray-900 font-medium">Menu Registration</span>
                            </label>

                            <label class="flex items-center space-x-3 p-2 hover:bg-gray-50 rounded border">
                                <input type="checkbox" name="permissions[permit]" value="full"
                                    class="h-5 w-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                <span class="text-gray-900 font-medium">Menu Permit Letter</span>
                            </label>

                            <label class="flex items-center space-x-3 p-2 hover:bg-gray-50 rounded border">
                                <input type="checkbox" name="permissions[claim]" value="full"
                                    class="h-5 w-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                <span class="text-gray-900 font-medium">Menu Transport Claim</span>
                            </label>

                            <label class="flex items-center space-x-3 p-2 hover:bg-gray-50 rounded border">
                                <input type="checkbox" name="permissions[rates]" value="full"
                                    class="h-5 w-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                <span class="text-gray-900 font-medium">Menu Manage Rates</span>
                            </label>
                        </div>
                    </div>

                </div>

                <div class="mt-6 flex justify-end gap-4">
                    <a href="{{ route('users.index') }}"
                        class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 font-bold">Batal</a>
                    <button type="submit"
                        class="px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 font-bold shadow-lg">
                        + BUAT USER BARU
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const adminCheckbox = document.getElementById('is_admin');
            const permissionCheckboxes = document.querySelectorAll('input[name^="permissions"]');

            function togglePermissions() {
                if (adminCheckbox.checked) {
                    permissionCheckboxes.forEach(cb => {
                        cb.checked = true;
                        cb.disabled = true;
                        cb.closest('label').classList.add('opacity-50', 'bg-gray-100',
                            'cursor-not-allowed');
                    });
                } else {
                    permissionCheckboxes.forEach(cb => {
                        cb.checked = false; // Kosongkan kembali jika batal jadi admin
                        cb.disabled = false;
                        cb.closest('label').classList.remove('opacity-50', 'bg-gray-100',
                            'cursor-not-allowed');
                    });
                }
            }

            adminCheckbox.addEventListener('change', togglePermissions);
            togglePermissions();
        });
    </script>
</x-app-layout>
