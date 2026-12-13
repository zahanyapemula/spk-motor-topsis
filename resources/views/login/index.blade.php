<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — SPK Motor TOPSIS</title>
    <script>
        (function () {
            try {
                if (localStorage.getItem('spk_theme') === 'dark') {
                    document.documentElement.classList.add('dark-mode');
                }
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .field {
            width: 100%;
            border-radius: 0.375rem;
            border: 1px solid #d1d5db;
            background-color: #ffffff;
            padding: 0.55rem 0.75rem;
            font-size: 0.875rem;
            color: #111827;
        }
        .field:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgb(37 99 235 / 0.15);
        }

        html.dark-mode body {
            background-color: #020617 !important;
            color: #f1f5f9 !important;
        }
        html.dark-mode .login-card {
            background-color: #0f172a !important;
            border-color: rgb(255 255 255 / 0.1) !important;
        }
        html.dark-mode .login-muted {
            background-color: #1e293b !important;
            border-color: rgb(255 255 255 / 0.1) !important;
        }
        html.dark-mode .text-gray-900,
        html.dark-mode .text-gray-800 {
            color: #f8fafc !important;
        }
        html.dark-mode .text-gray-700 {
            color: #cbd5e1 !important;
        }
        html.dark-mode .text-gray-600,
        html.dark-mode .text-gray-500 {
            color: #94a3b8 !important;
        }
        html.dark-mode .border-gray-200,
        html.dark-mode .border-gray-300 {
            border-color: rgb(255 255 255 / 0.1) !important;
        }
        html.dark-mode .field {
            background-color: #1e293b !important;
            border-color: rgb(255 255 255 / 0.12) !important;
            color: #f8fafc !important;
        }
        html.dark-mode .field:focus {
            border-color: #22d3ee !important;
            box-shadow: 0 0 0 2px rgb(34 211 238 / 0.18) !important;
        }
        html.dark-mode .btn-primary {
            background-color: #06b6d4 !important;
            color: #020617 !important;
        }
        html.dark-mode .btn-primary:hover {
            background-color: #22d3ee !important;
        }
    </style>
</head>
<body class="flex min-h-screen flex-col justify-center bg-gray-100 px-4 py-8 text-gray-900 antialiased">

    <div class="mx-auto w-full max-w-md">
        {{-- Top Brand & Theme Toggle --}}
        <div class="mb-5 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="btn-primary flex h-9 w-9 items-center justify-center rounded-lg bg-blue-600 text-sm font-bold text-white">
                    SPK
                </div>
                <div>
                    <h1 class="text-base font-bold text-gray-900">SPK Pemilihan Motor</h1>
                    <p class="text-xs text-gray-500">Metode TOPSIS</p>
                </div>
            </div>

            <button type="button" onclick="toggleTheme()"
                class="login-muted inline-flex items-center gap-1.5 rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">
                <span id="theme-toggle-label">Mode Gelap</span>
            </button>
        </div>

        {{-- Login Card --}}
        <div class="login-card rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-5 border-b border-gray-200 pb-3">
                <h2 class="text-lg font-bold text-gray-900">Masuk ke Sistem</h2>
                <p class="mt-0.5 text-xs text-gray-500">Gunakan akun Admin atau Mahasiswa untuk mengakses dashboard.</p>
            </div>

            @if(session('status'))
                <div class="mb-4 rounded-md border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-red-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="mb-1 block text-xs font-medium text-gray-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@spk.test" required autofocus class="field">
                </div>

                <div>
                    <div class="mb-1 flex items-center justify-between">
                        <label for="password" class="block text-xs font-medium text-gray-700">Kata Sandi</label>
                        <button type="button" onclick="togglePassword()" id="toggle-pw-btn" class="text-[11px] font-medium text-blue-600 hover:underline">
                            Tampilkan
                        </button>
                    </div>
                    <input id="password" name="password" type="password" placeholder="Masukkan kata sandi" required class="field">
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="inline-flex items-center gap-2 text-gray-600">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="btn-primary w-full rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    Masuk
                </button>
            </form>

            <p class="mt-4 text-center text-xs text-gray-600">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:underline">Daftar sebagai Mahasiswa</a>
            </p>

            {{-- Quick Demo Account Helper --}}
            <div class="login-muted mt-5 rounded-md border border-gray-200 bg-gray-50 p-3.5">
                <p class="mb-2 text-[11px] font-semibold uppercase tracking-wide text-gray-500">Akun Demo (Klik untuk isi otomatis)</p>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" onclick="fillAccount('admin@spk.test', 'password')"
                        class="login-card rounded border border-gray-300 bg-white px-2.5 py-2 text-left text-xs hover:bg-gray-50">
                        <div class="font-semibold text-gray-900">Admin</div>
                        <div class="truncate text-[11px] text-gray-500">admin@spk.test</div>
                    </button>
                    <button type="button" onclick="fillAccount('mahasiswa@spk.test', 'password')"
                        class="login-card rounded border border-gray-300 bg-white px-2.5 py-2 text-left text-xs hover:bg-gray-50">
                        <div class="font-semibold text-gray-900">Mahasiswa</div>
                        <div class="truncate text-[11px] text-gray-500">mahasiswa@spk.test</div>
                    </button>
                </div>
            </div>
        </div>

        <p class="mt-5 text-center text-xs text-gray-500">
            Sistem Pendukung Keputusan Pemilihan Sepeda Motor — Metode TOPSIS
        </p>
    </div>

    <script>
        function fillAccount(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }

        function togglePassword() {
            const input = document.getElementById('password');
            const btn = document.getElementById('toggle-pw-btn');
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.textContent = isHidden ? 'Sembunyikan' : 'Tampilkan';
        }

        function syncThemeButton() {
            const isDark = document.documentElement.classList.contains('dark-mode');
            const label = document.getElementById('theme-toggle-label');
            if (label) label.textContent = isDark ? 'Mode Terang' : 'Mode Gelap';
        }

        function toggleTheme() {
            const willBeDark = !document.documentElement.classList.contains('dark-mode');
            document.documentElement.classList.toggle('dark-mode', willBeDark);
            try {
                localStorage.setItem('spk_theme', willBeDark ? 'dark' : 'light');
            } catch (e) {}
            syncThemeButton();
        }

        syncThemeButton();
    </script>
</body>
</html>
