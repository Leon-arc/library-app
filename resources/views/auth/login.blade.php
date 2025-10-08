<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Perpus Digital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="relative isolate flex min-h-screen flex-col justify-center overflow-hidden px-6 py-12 sm:px-12">
        <svg class="absolute inset-0 -z-10 h-full w-full opacity-40" aria-hidden="true">
            <defs>
                <radialGradient id="login-gradient" cx="50%" cy="50%" r="70%">
                    <stop offset="0%" stop-color="#f472b6" />
                    <stop offset="45%" stop-color="#60a5fa" />
                    <stop offset="100%" stop-color="#020617" />
                </radialGradient>
            </defs>
            <rect width="100%" height="100%" fill="url(#login-gradient)" />
        </svg>

        <div class="mx-auto w-full max-w-md">
            <a href="{{ route('home') }}" class="flex items-center gap-3 text-sm text-slate-300 transition hover:text-white">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-white/10 text-xl">📚</span>
                <span class="font-semibold">Perpus Digital</span>
            </a>

            <div class="mt-10 rounded-3xl border border-white/10 bg-white/5 p-10 shadow-2xl shadow-sky-500/10 backdrop-blur">
                <h1 class="text-2xl font-semibold text-white">Masuk ke akun Anda</h1>
                <p class="mt-2 text-sm text-slate-300">Gunakan email dan kata sandi yang telah terdaftar.</p>

                <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-6">
                    @csrf

                    <div>
                        <label for="email" class="text-sm font-medium text-slate-200">Email</label>
                        <div class="mt-2">
                            <input id="email" name="email" type="email" autocomplete="email" required
                                value="{{ old('email') }}"
                                class="w-full rounded-xl border border-white/10 bg-slate-900/70 px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40" />
                        </div>
                        @error('email')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="text-sm font-medium text-slate-200">Kata sandi</label>
                        <div class="mt-2">
                            <input id="password" name="password" type="password" autocomplete="current-password" required
                                class="w-full rounded-xl border border-white/10 bg-slate-900/70 px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40" />
                        </div>
                        @error('password')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 text-xs text-slate-300">
                            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-white/20 bg-slate-900 text-sky-400 focus:ring-sky-500" />
                            Ingat saya
                        </label>
                        <span class="text-xs text-slate-400">Admin: admin@perpus.local / password</span>
                    </div>

                    <button type="submit"
                        class="w-full rounded-xl bg-sky-500 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-sky-500/30 transition hover:bg-sky-400">
                        Masuk sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>