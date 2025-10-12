<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Dashboard Perpustakaan' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-full bg-slate-950 text-slate-100">
    <div class="relative isolate">
        <svg class="absolute inset-0 -z-10 h-full w-full opacity-20" aria-hidden="true">
            <defs>
                <radialGradient id="gradient" cx="50%" cy="50%" r="75%">
                    <stop offset="0%" stop-color="#38bdf8" />
                    <stop offset="50%" stop-color="#818cf8" />
                    <stop offset="100%" stop-color="#0f172a" />
                </radialGradient>
            </defs>
            <rect width="100%" height="100%" fill="url(#gradient)" />
        </svg>

        <header class="border-b border-white/10 backdrop-blur">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-8 px-6 py-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-semibold transition hover:text-sky-300">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-sky-500/20">
                        <x-icon name="book-open" class="h-6 w-6 text-sky-300" />
                    </span>
                    <span>Perpus Digital</span>
                </a>
                <nav class="hidden flex-1 items-center justify-center gap-6 text-sm font-medium text-slate-300 md:flex">
                    <a href="{{ route('dashboard') }}" class="transition hover:text-white">Dashboard</a>
                    @php $navUser = auth()->user(); @endphp
                    @if($navUser->isAdmin())
                    <a href="{{ route('books.index.web') }}" class="transition hover:text-white">Kelola Buku</a>
                    <a href="{{ route('categories.index.web') }}" class="transition hover:text-white">Kelola Kategori</a>
                    <a href="{{ route('borrow-requests.index') }}" class="transition hover:text-white">Permintaan Peminjaman</a>
                    <a href="{{ route('borrowings.history') }}" class="transition hover:text-white">Riwayat Peminjaman</a>
                    <a href="{{ route('reports.index') }}" class="transition hover:text-white">Laporan</a>
                    @elseif($navUser->isLibrarian())
                    <a href="{{ route('books.catalog') }}" class="transition hover:text-white">Daftar Buku</a>
                    <a href="{{ route('borrowings.member') }}" class="transition hover:text-white">Peminjaman Saya</a>
                    @else
                    <a href="{{ route('books.catalog') }}" class="transition hover:text-white">Daftar Buku</a>
                    <a href="{{ route('borrowings.member') }}" class="transition hover:text-white">Peminjaman Saya</a>
                    @endif
                </nav>
                <div class="flex items-center gap-6">
                    <div class="hidden text-right text-sm md:block">
                        <div class="font-semibold">{{ auth()->user()->name }}</div>
                        <div class="text-xs capitalize text-slate-400">{{ auth()->user()->role }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg bg-sky-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-sky-500/30 transition hover:bg-sky-400">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="relative mx-auto max-w-6xl px-6 py-10">
            @yield('content')
        </main>
    </div>
</body>

</html>