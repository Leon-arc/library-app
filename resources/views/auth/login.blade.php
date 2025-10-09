<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Perpus Digital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#050b23] text-slate-100">
    <div class="relative min-h-screen lg:grid lg:grid-cols-[1.05fr_1fr]">
        <aside class="relative hidden overflow-hidden bg-[#071132] lg:flex">
            <div class="absolute inset-0 bg-[url('/images/login-illustration.svg')] bg-cover bg-center"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-[#071132]/95 via-[#071132]/90 to-[#050b23]/70"></div>
            <div class="relative flex flex-1 flex-col px-14 py-16">
                <div class="flex items-center justify-center gap-3 text-sm font-semibold">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-white/10">
                        <x-icon name="book-open" class="h-6 w-6 text-sky-200" />
                    </span>
                    <span class="text-slate-100">Perpus Digital</span>
                </div>

                <div class="mt-16 flex flex-1 flex-col items-center justify-center">
                    <div class="max-w-xl space-y-8 text-center">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-4 py-1 text-xs uppercase tracking-[0.28em] text-sky-200">
                            Terintegrasi
                        </span>
                        <h1 class="text-4xl font-bold leading-tight text-white">Perpustakaan digital dengan dashboard yang intuitif untuk tiap peran.</h1>
                        <p class="text-sm text-slate-200/80">
                            Kelola peminjaman, kurasi rekomendasi, dan monitor aktivitas literasi dalam satu platform yang terhubung dengan sistem sekolah Anda.
                        </p>

                        <div class="grid gap-6 text-sm text-slate-200 sm:grid-cols-3 text-center">
                            <div>
                                <p class="text-xs uppercase tracking-widest text-sky-200">Sekolah aktif</p>
                                <p class="mt-2 text-2xl font-semibold text-white">120+</p>
                            </div>
                            <div>
                                <p class="text-xs uppercase tracking-widest text-sky-200">Judul digital</p>
                                <p class="mt-2 text-2xl font-semibold text-white">48k</p>
                            </div>
                            <div>
                                <p class="text-xs uppercase tracking-widest text-sky-200">Sesi harian</p>
                                <p class="mt-2 text-2xl font-semibold text-white">6.2k</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <main class="relative flex min-h-screen flex-col justify-center px-6 py-12 sm:px-10">
            <div class="absolute inset-0 -z-10 bg-gradient-to-b from-transparent via-[#061534]/60 to-[#050b23]"></div>
            <div class="absolute right-0 top-20 -z-10 h-24 w-24 rounded-full bg-sky-500/20 blur-3xl"></div>
            <div class="absolute bottom-12 left-8 -z-10 h-40 w-40 rounded-full bg-indigo-500/20 blur-3xl"></div>

            <div class="mx-auto w-full max-w-md">
                <a href="{{ route('home') }}" class="flex items-center gap-3 text-sm text-slate-300 transition hover:text-white lg:hidden">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-white/10">
                        <x-icon name="book-open" class="h-5 w-5 text-sky-200" />
                    </span>
                    <span class="font-semibold">Perpus Digital</span>
                </a>

                <div class="mt-12 rounded-3xl border border-white/10 bg-white/5 p-10 shadow-[0_30px_80px_-40px_rgba(56,189,248,0.6)] backdrop-blur">
                    <div class="flex items-start justify-between">
                        <div>
                            <h2 class="text-3xl font-semibold text-white">Masuk</h2>
                            <p class="mt-2 text-sm text-slate-300">Nikmati pengalaman dashboard yang dipersonalisasi.</p>
                        </div>
                        <span class="inline-flex items-center gap-1 rounded-full bg-sky-500/10 px-3 py-1 text-[11px] font-semibold text-sky-200">
                            <span class="h-2 w-2 rounded-full bg-sky-300"></span>
                            Mode aman
                        </span>
                    </div>

                    <form method="POST" action="{{ route('login.store') }}" class="mt-10 space-y-6">
                        @csrf

                        <div class="space-y-2">
                            <label for="email" class="text-sm font-medium text-slate-100">Email</label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-sky-300">
                                    <x-icon name="mail" class="h-5 w-5" />
                                </div>
                                <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                                    class="w-full rounded-2xl border border-white/10 bg-slate-950/80 pl-12 pr-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40" />
                            </div>
                            @error('email')
                            <p class="text-xs text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="password" class="text-sm font-medium text-slate-100">Kata sandi</label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-sky-300">
                                    <x-icon name="lock-closed" class="h-5 w-5" />
                                </div>
                                <input id="password" name="password" type="password" autocomplete="current-password" required
                                    class="w-full rounded-2xl border border-white/10 bg-slate-950/80 pl-12 pr-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40" />
                            </div>
                            @error('password')
                            <p class="text-xs text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 text-xs text-slate-300">
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-white/20 bg-slate-900 text-sky-400 focus:ring-sky-500" />
                                Ingat saya
                            </label>
                            <span class="font-mono text-slate-400">admin@perpus.local · password</span>
                        </div>

                        <button type="submit"
                            class="w-full rounded-2xl bg-sky-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-sky-500/30 transition hover:bg-sky-400">
                            Masuk sekarang
                        </button>
                    </form>

                    <div class="mt-10 space-y-3 text-xs text-slate-400">
                        <p>Butuh bantuan? Hubungi admin sekolah Anda atau lihat panduan implementasi.</p>
                        <div class="flex gap-2">
                            <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[11px] uppercase tracking-[0.25em] text-sky-200">
                                Keamanan ISO 27001
                            </span>
                            <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[11px] uppercase tracking-[0.25em] text-sky-200">
                                Enkripsi TLS
                            </span>
                        </div>
                    </div>

                    <p class="mt-10 text-center text-xs text-slate-400">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="font-semibold text-sky-300 transition hover:text-sky-200">Daftar sekarang</a>
                    </p>
                </div>
            </div>
        </main>
    </div>
</body>

</html>