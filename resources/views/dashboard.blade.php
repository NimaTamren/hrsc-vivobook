<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Main Menu') }}
            </h2>

            {{-- Tombol Menuju Dashboard Analytics (V2) --}}
            <a href="{{ route('dashboard.v2') }}"
                class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-sm transition-colors flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                Dashboard Analytics
            </a>
        </div>
    </x-slot>

    <div class="py-6 md:py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white overflow-hidden shadow-sm rounded-xl">
                <div class="p-6 text-gray-900 border-l-4 border-indigo-600">
                    <h3 class="text-lg font-bold text-gray-800">Selamat Datang, {{ Auth::user()->name }}!</h3>
                    <p class="text-sm text-gray-500 mt-1">HR Safety Campus System - PT. Pratama Nusantara Sakti</p>
                </div>
            </div>

            {{-- INI ADALAH KERANJANG GRID UTAMA KITA --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 md:gap-6">

                {{-- MENU REGISTRATION --}}
                @can('access-registration')
                    <a href="{{ route('employees.index') }}"
                        class="group bg-white p-6 rounded-xl shadow-sm hover:shadow-xl hover:scale-105 transition-all duration-300 border-t-4 border-green-500 flex flex-col items-center justify-center text-center h-40">
                        <div class="bg-green-50 p-4 rounded-full mb-3 group-hover:bg-green-100 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <span class="font-bold text-gray-800 group-hover:text-green-700">Registration</span>
                        <span class="text-xs text-gray-500 mt-1">Kelola Data Karyawan</span>
                    </a>
                @endcan

                {{-- MENU PERMIT --}}
                @can('access-permit')
                    <a href="{{ route('permits.create') }}"
                        class="group bg-white p-6 rounded-xl shadow-sm hover:shadow-xl hover:scale-105 transition-all duration-300 border-t-4 border-indigo-500 flex flex-col items-center justify-center text-center h-40">
                        <div class="bg-indigo-50 p-4 rounded-full mb-3 group-hover:bg-indigo-100 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <span class="font-bold text-gray-800 group-hover:text-indigo-700">Permission Letter</span>
                        <span class="text-xs text-gray-500 mt-1">Buat Surat Jalan</span>
                    </a>
                @endcan

                {{-- MENU CLAIM --}}
                @can('access-claim')
                    <a href="{{ route('claims.index') }}"
                        class="group bg-white p-6 rounded-xl shadow-sm hover:shadow-xl hover:scale-105 transition-all duration-300 border-t-4 border-yellow-500 flex flex-col items-center justify-center text-center h-40">
                        <div class="bg-yellow-50 p-4 rounded-full mb-3 group-hover:bg-yellow-100 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="w-8 h-8 text-yellow-600">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                            </svg>
                        </div>
                        <span class="font-bold text-gray-800 group-hover:text-yellow-700">Transport Claim</span>
                        <span class="text-xs text-gray-500 mt-1">Input & Hitung Klaim</span>
                    </a>
                @endcan

                {{-- MENU RATES --}}
                @can('access-rates')
                    <a href="{{ route('rates.index') }}"
                        class="group bg-white p-6 rounded-xl shadow-sm hover:shadow-xl hover:scale-105 transition-all duration-300 border-t-4 border-gray-500 flex flex-col items-center justify-center text-center h-40">
                        <div class="bg-gray-50 p-4 rounded-full mb-3 group-hover:bg-gray-200 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span class="font-bold text-gray-800 group-hover:text-gray-900">Manage Rates</span>
                        <span class="text-xs text-gray-500 mt-1">Atur Harga Transport</span>
                    </a>
                @endcan

                {{-- MENU KHUSUS ADMIN (Telah dipindahkan ke DALAM grid) --}}
                @can('admin-only')
                    <a href="{{ route('users.index') }}"
                        class="group bg-white p-6 rounded-xl shadow-sm hover:shadow-xl hover:scale-105 transition-all duration-300 border-t-4 border-purple-500 flex flex-col items-center justify-center text-center h-40">
                        <div class="bg-purple-50 p-4 rounded-full mb-3 group-hover:bg-purple-100 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <span class="font-bold text-gray-800 group-hover:text-purple-700">User Management</span>
                        <span class="text-xs text-gray-500 mt-1">Atur Akses & Akun</span>
                    </a>

                    <a href="{{ route('approvals.index') }}"
                        class="group bg-white p-6 rounded-xl shadow-sm hover:shadow-xl hover:scale-105 transition-all duration-300 border-t-4 border-blue-500 flex flex-col items-center justify-center text-center h-40">
                        <div class="bg-blue-50 p-4 rounded-full mb-3 group-hover:bg-blue-100 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span class="font-bold text-gray-800 group-hover:text-blue-700">Approval Pegawai</span>
                        <span class="text-xs text-gray-500 mt-1">Review & Aktifkan Karyawan</span>
                    </a>
                @endcan

                {{-- LOGOUT --}}
                <form method="POST" action="{{ route('logout') }}" class="h-full w-full">
                    @csrf
                    <button type="submit"
                        class="w-full h-full group bg-white p-6 rounded-xl shadow-sm hover:shadow-xl hover:scale-105 transition-all duration-300 border-t-4 border-red-500 flex flex-col items-center justify-center text-center h-40 cursor-pointer">
                        <div class="bg-red-50 p-4 rounded-full mb-3 group-hover:bg-red-100 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-red-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </div>
                        <span class="font-bold text-gray-800 group-hover:text-red-700">Logout</span>
                        <span class="text-xs text-gray-500 mt-1">Keluar Aplikasi</span>
                    </button>
                </form>

                {{-- KERANJANG GRID DITUTUP DI SINI --}}
            </div>

        </div>

        <div class="py-8 text-center text-xs text-gray-400 font-medium">
            &copy; {{ date('Y') }} PT. Pratama Nusantara Sakti <br>
            HR Safety Campus System
        </div>
    </div>
</x-app-layout>
