<!-- resources/views/welcome.blade.php -->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - PT. Andalan Global Sarana</title>
    <!-- Fonts & Tailwind via Vite -->
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<!-- Background Gradient Vertikal: Biru Tua (Dongker) ke Biru -->
<body class="min-h-screen bg-gradient-to-b from-[#0B192C] to-[#1E3A8A] flex flex-col justify-between text-white selection:bg-blue-500 selection:text-white">

    <!-- Header Navigation -->
    <header class="w-full px-6 lg:px-12 h-20 flex items-center justify-between border-b border-white/10 backdrop-blur-sm bg-black/5">
        <!-- Atas Kiri: Nama Perusahaan (Warna Putih) -->
        <div class="text-lg font-bold tracking-wider text-white">
            PT. ANDALAN GLOBAL SARANA
        </div>
        <!-- Atas Kanan: Nama Aplikasi (Warna Putih) -->
        <div class="text-sm font-semibold tracking-wide text-white/90 bg-white/10 px-4 py-2 rounded-full border border-white/20">
            SISTEM PEMBELIAN
        </div>
    </header>

    <!-- Main Content Guard (Form Login Modern) -->
    <main class="flex-grow flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-md bg-white/10 backdrop-blur-md p-8 rounded-2xl border border-white/20 shadow-2xl transition duration-300 hover:border-white/30">

            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-white tracking-tight">Sistem Pembelian AGS Group</h1>
                <p class="text-sm text-white/70 mt-2">Silakan masuk menggunakan akun terdaftar Anda</p>
            </div>

            <!-- Session Status Pembawa Pesan Error/Sukses -->
            @if (session('status'))
                <div class="mb-4 text-sm font-medium text-green-400 bg-green-500/10 p-3 rounded-lg border border-green-500/20 text-center">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Form Login Terhubung ke Route Laravel Auth -->
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Input Email -->
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-white/80 mb-2">Alamat Email</label>
                    <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                           class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/20 text-white placeholder-white/40 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                           placeholder="nama@company.com">
                    @error('email')
                        <span class="text-xs text-red-400 mt-1 block font-medium">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Input Password -->
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-white/80">Kata Sandi</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs text-blue-300 hover:text-white transition duration-150">Lupa Sandi?</a>
                        @endif
                    </div>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/20 text-white placeholder-white/40 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                           placeholder="••••••••">
                    @error('password')
                        <span class="text-xs text-red-400 mt-1 block font-medium">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Ingat Saya (Remember Me) -->
                <div class="flex items-center">
                    <input id="remember_me" type="checkbox" name="remember"
                           class="w-4 h-4 rounded bg-white/5 border-white/20 text-blue-600 focus:ring-blue-500 focus:ring-offset-[#0B192C] focus:ring-2 transition duration-150">
                    <label for="remember_me" class="ml-2 text-xs text-white/80 cursor-pointer select-none">Ingat perangkat ini</label>
                </div>

                <!-- Tombol Submit Form -->
                <button type="submit"
                        class="w-full py-3 px-4 bg-blue-600 hover:bg-blue-500 active:bg-blue-700 text-white text-sm font-semibold rounded-xl transition duration-150 shadow-lg shadow-blue-900/30 border border-blue-500/30">
                    Masuk ke Sistem
                </button>
            </form>

            <!-- Tautan Navigasi Tambahan -->
            <div class="mt-8 pt-6 border-t border-white/10 text-center">
                <p class="text-xs text-white/60">
                    Belum memiliki akses akun?
                    <a href="{{ route('register') }}" class="text-blue-300 font-semibold hover:text-white transition duration-150">Hubungi Admin / Daftar</a>
                </p>
            </div>

        </div>
    </main>

    <!-- Footer Copyright -->
    <footer class="w-full text-center py-4 text-xs text-white/40 border-t border-white/5 bg-black/10">
        &copy; {{ date('Y') }} PT. Andalan Global Services. All rights reserved.
    </footer>

</body>
</html>
