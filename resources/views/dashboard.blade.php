<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Main Menu') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold">Selamat Datang, {{ Auth::user()->name }}!</h3>
                    <p class="text-sm text-gray-500">HR Safety Campus System - PT. Pratama Nusantara Sakti</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 md:gap-6">

                <a href="{{ route('employees.index') }}" class="group bg-white p-6 rounded-xl shadow-md hover:shadow-xl hover:scale-105 transition-all duration-300 border-t-4 border-green-500 flex flex-col items-center justify-center text-center h-40">
                    <div class="bg-green-100 p-3 rounded-full mb-3 group-hover:bg-green-200 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <span class="font-bold text-gray-800 group-hover:text-green-700">Registration</span>
                    <span class="text-xs text-gray-500">Kelola Data Karyawan</span>
                </a>

                <a href="{{ route('permits.create') }}" class="group bg-white p-6 rounded-xl shadow-md hover:shadow-xl hover:scale-105 transition-all duration-300 border-t-4 border-indigo-500 flex flex-col items-center justify-center text-center h-40">
                    <div class="bg-indigo-100 p-3 rounded-full mb-3 group-hover:bg-indigo-200 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </div>
                    <span class="font-bold text-gray-800 group-hover:text-indigo-700">Permission Letter</span>
                    <span class="text-xs text-gray-500">Buat Surat Jalan</span>
                </a>

                <a href="#" onclick="alert('Fitur Transport Claim akan dikerjakan di Week 4!'); return false;" class="group bg-white p-6 rounded-xl shadow-md hover:shadow-xl hover:scale-105 transition-all duration-300 border-t-4 border-orange-500 flex flex-col items-center justify-center text-center h-40 grayscale opacity-80 hover:grayscale-0 hover:opacity-100">
                    <div class="bg-orange-100 p-3 rounded-full mb-3 group-hover:bg-orange-200 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-orange-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <span class="font-bold text-gray-800 group-hover:text-orange-700">Transport Claim</span>
                    <span class="text-xs text-gray-500">Coming Soon (Week 4)</span>
                </a>

                <form method="POST" action="{{ route('logout') }}" class="h-full w-full">
                    @csrf
                    <button type="submit" class="w-full h-full group bg-white p-6 rounded-xl shadow-md hover:shadow-xl hover:scale-105 transition-all duration-300 border-t-4 border-red-500 flex flex-col items-center justify-center text-center h-40 cursor-pointer">
                        <div class="bg-red-100 p-3 rounded-full mb-3 group-hover:bg-red-200 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-red-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </div>
                        <span class="font-bold text-gray-800 group-hover:text-red-700">Logout</span>
                        <span class="text-xs text-gray-500">Keluar Aplikasi</span>
                    </button>
                </form>

            </div>
        </div>
    </div>
    <div class="py-6 text-center text-xs text-gray-400">
        &copy; {{ date('Y') }} PT. Pratama Nusantara Sakti <br>
        HR Safety Campus System
    </div>
</x-app-layout>