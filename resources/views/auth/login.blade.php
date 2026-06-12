<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HR Safety Campus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-gray-900 bg-white">
    <div class="flex min-h-screen">

        <div class="hidden lg:flex lg:w-1/2 bg-green-900 relative items-center justify-center overflow-hidden">
            <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80"
                alt="Background Perkebunan" class="absolute inset-0 w-full h-full object-cover opacity-30">

            <div class="absolute inset-0 bg-gradient-to-b from-green-900/80 to-green-900/95"></div>

            <div class="relative z-10 p-12 text-white flex flex-col items-center text-center">
                <div class="mb-8 p-4 bg-white rounded-2xl inline-block shadow-lg">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo Pratama Nusantara Sakti" class="h-24 w-auto"
                        onerror="this.outerHTML='<span class=\'text-green-800 font-extrabold text-3xl\'>PT. PNS</span>'">
                </div>

                <h1 class="text-4xl font-extrabold tracking-tight mb-4">HR Safety Campus</h1>

            </div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 lg:p-24 bg-gray-50">
            <div class="w-full max-w-md space-y-8 bg-white p-10 rounded-3xl shadow-xl border border-gray-100">

                <div class="text-center">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Selamat Datang 👋</h2>
                    <p class="text-gray-500 text-sm">Silakan masuk menggunakan akun HR Anda.</p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700">Alamat Email</label>
                        <div class="mt-2">
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                autofocus autocomplete="username"
                                class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600 transition duration-200 sm:text-sm">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-sm" />
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700">Kata Sandi</label>
                        <div class="mt-2">
                            <input id="password" type="password" name="password" required
                                autocomplete="current-password"
                                class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600 transition duration-200 sm:text-sm">
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm" />
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <div class="flex items-center">
                            <input id="remember_me" type="checkbox" name="remember"
                                class="h-5 w-5 text-green-600 focus:ring-green-600 border-gray-300 rounded cursor-pointer transition duration-150">
                            <label for="remember_me"
                                class="ml-2 block text-sm text-gray-700 cursor-pointer select-none">
                                Ingat saya
                            </label>
                        </div>

                        @if (Route::has('password.request'))
                            <div class="text-sm">
                                <a href="{{ route('password.request') }}"
                                    class="font-semibold text-green-700 hover:text-green-900 transition duration-150">
                                    Lupa sandi?
                                </a>
                            </div>
                        @endif
                    </div>

                    <div class="pt-4">
                        <button type="submit"
                            class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-md text-sm font-bold text-white bg-green-700 hover:bg-green-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-600 transition-all duration-200 transform hover:-translate-y-1">
                            MASUK SEKARANG
                        </button>
                    </div>
                </form>

            </div>
        </div>

    </div>
</body>

</html>
