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

        <header class="relative z-40 border-b border-white/10 backdrop-blur">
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
                    <div class="relative nav-dropdown">
                        <button type="button" class="flex items-center gap-1 rounded-lg px-2 py-1 transition hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-400/60" aria-haspopup="menu" aria-expanded="false">
                            Manajemen
                            <svg class="h-4 w-4 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="dropdown-menu absolute left-0 top-full z-50 mt-2 hidden w-60 rounded-xl border border-white/10 bg-slate-900/95 py-2 shadow-2xl shadow-sky-900/30 backdrop-blur-xl">
                            <a href="{{ route('books.index.web') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-slate-300 transition hover:bg-slate-800 hover:text-white">
                                <x-icon name="book-open" class="h-4 w-4" />
                                Kelola Buku
                            </a>
                            <a href="{{ route('categories.index.web') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-slate-300 transition hover:bg-slate-800 hover:text-white">
                                <x-icon name="tag" class="h-4 w-4" />
                                Kelola Kategori
                            </a>
                            <a href="{{ route('admin.members.index') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-slate-300 transition hover:bg-slate-800 hover:text-white">
                                <x-icon name="users" class="h-4 w-4" />
                                Kelola Anggota
                            </a>
                        </div>
                    </div>

                    <!-- Dropdown Peminjaman -->
                    <div class="relative nav-dropdown">
                        <button type="button" class="flex items-center gap-1 rounded-lg px-2 py-1 transition hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-400/60" aria-haspopup="menu" aria-expanded="false">
                            Peminjaman
                            <svg class="h-4 w-4 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="dropdown-menu absolute left-0 top-full z-50 mt-2 hidden w-60 rounded-xl border border-white/10 bg-slate-900/95 py-2 shadow-2xl shadow-sky-900/30 backdrop-blur-xl">
                            <a href="{{ route('borrow-requests.index') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-slate-300 transition hover:bg-slate-800 hover:text-white">
                                <x-icon name="clipboard-document-list" class="h-4 w-4" />
                                Permintaan Peminjaman
                            </a>
                            <a href="{{ route('borrowings.history') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-slate-300 transition hover:bg-slate-800 hover:text-white">
                                <x-icon name="clock" class="h-4 w-4" />
                                Riwayat Peminjaman
                            </a>
                        </div>
                    </div>

                    <a href="{{ route('reports.index') }}" class="transition hover:text-white">Laporan</a>
                    @elseif($navUser->isLibrarian())
                    <a href="{{ route('books.catalog') }}" class="transition hover:text-white">Daftar Buku</a>
                    <a href="{{ route('borrowings.member') }}" class="transition hover:text-white">Peminjaman Saya</a>
                    @else
                    <a href="{{ route('books.catalog') }}" class="transition hover:text-white">Daftar Buku</a>
                    <a href="{{ route('borrowings.member') }}" class="transition hover:text-white">Peminjaman Saya</a>
                    @endif
                </nav>
                <div class="flex items-center gap-3">
                    <!-- Profile Button -->
                    <a href="{{ route('profile.show') }}" class="flex items-center gap-3 rounded-xl border border-white/10 bg-slate-800/50 px-3 py-2 transition hover:bg-slate-700">
                        @if(auth()->user()->avatar)
                        <img src="{{ Storage::url(auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="h-8 w-8 rounded-lg object-cover">
                        @else
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-violet-500 to-sky-500">
                            <span class="text-sm font-bold text-white">{{ substr(auth()->user()->name, 0, 1) }}</span>
                        </div>
                        @endif
                        <div class="hidden text-left text-sm md:block">
                            <div class="font-semibold text-white">{{ auth()->user()->name }}</div>
                            <div class="text-xs capitalize text-slate-400">{{ auth()->user()->role }}</div>
                        </div>
                    </a>

                    <!-- Logout Button -->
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

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.nav-dropdown').forEach((dropdown) => {
                const button = dropdown.querySelector('button');
                const menu = dropdown.querySelector('.dropdown-menu');
                const icon = button.querySelector('svg');
                let closeTimer = null;

                const openMenu = () => {
                    clearTimeout(closeTimer);
                    menu.classList.remove('hidden');
                    button.setAttribute('aria-expanded', 'true');
                    icon?.classList.add('rotate-180');
                };

                const closeMenu = () => {
                    closeTimer = setTimeout(() => {
                        menu.classList.add('hidden');
                        button.setAttribute('aria-expanded', 'false');
                        icon?.classList.remove('rotate-180');
                    }, 120);
                };

                button.addEventListener('mouseenter', openMenu);
                button.addEventListener('focus', openMenu);
                button.addEventListener('mouseleave', closeMenu);
                button.addEventListener('blur', closeMenu);

                menu.addEventListener('mouseenter', openMenu);
                menu.addEventListener('mouseleave', closeMenu);

                button.addEventListener('click', (event) => {
                    event.preventDefault();
                    if (menu.classList.contains('hidden')) {
                        openMenu();
                    } else {
                        menu.classList.add('hidden');
                        button.setAttribute('aria-expanded', 'false');
                        icon?.classList.remove('rotate-180');
                    }
                });
            });
        });
    </script>
    @stack('scripts')
</body>

</html>