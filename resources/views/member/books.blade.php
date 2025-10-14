@extends('layouts.dashboard')

@section('title', 'Daftar Buku')

@section('content')
@php
$isBlacklisted = $isBlacklisted ?? false;
@endphp
<div class="space-y-10">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Daftar Buku</h1>
            <p class="mt-2 max-w-2xl text-sm text-slate-300">Jelajahi koleksi buku yang telah ditambahkan oleh admin perpustakaan. Gunakan informasi di bawah untuk memilih buku yang ingin kamu baca atau pinjam.</p>
        </div>
        <div class="inline-flex items-center gap-2 rounded-2xl border border-white/10 bg-white/5 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-slate-300">
            <x-icon name="book-open" class="h-4 w-4 text-sky-300" />
            <span>{{ $books->total() }} Buku</span>
        </div>
    </div>

    @if($isBlacklisted)
    <div class="rounded-3xl border border-rose-500/20 bg-rose-500/10 p-5 text-sm text-rose-100">
        <div class="flex items-start gap-3">
            <x-icon name="shield-exclamation" class="h-5 w-5 flex-shrink-0 text-rose-200" />
            <div class="space-y-1">
                <p class="text-sm font-semibold text-white">Akun kamu sedang diblacklist.</p>
                <p class="text-xs text-rose-100/80">Selama status ini aktif kamu tidak dapat mengajukan peminjaman buku. Silakan hubungi admin perpustakaan untuk informasi lebih lanjut.</p>
            </div>
        </div>
    </div>
    @endif

    <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
        <form method="GET" action="{{ route('books.catalog') }}" class="grid gap-4 md:grid-cols-12">
            <div class="md:col-span-5">
                <label for="search" class="block text-xs font-semibold uppercase tracking-widest text-slate-400">Cari Buku</label>
                <div class="relative mt-2">
                    <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3 top-3 h-5 w-5 text-slate-500" />
                    <input type="text" id="search" name="q" value="{{ $search }}" placeholder="Judul, penulis, atau penerbit"
                        class="w-full rounded-xl border border-white/10 bg-slate-800/70 py-2.5 pl-9 pr-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40">
                </div>
            </div>
            <div class="md:col-span-3">
                <label for="category" class="block text-xs font-semibold uppercase tracking-widest text-slate-400">Kategori</label>
                <select id="category" name="category" class="mt-2 w-full rounded-xl border border-white/10 bg-slate-800/70 py-2.5 px-3 text-sm text-white focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40">
                    <option value="all" {{ $selectedCategory === 'all' ? 'selected' : '' }}>Semua Kategori</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) $selectedCategory === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label for="availability" class="block text-xs font-semibold uppercase tracking-widest text-slate-400">Status</label>
                <select id="availability" name="availability" class="mt-2 w-full rounded-xl border border-white/10 bg-slate-800/70 py-2.5 px-3 text-sm text-white focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40">
                    <option value="all" {{ $availability === 'all' ? 'selected' : '' }}>Semua</option>
                    <option value="available" {{ $availability === 'available' ? 'selected' : '' }}>Tersedia</option>
                    <option value="out-of-stock" {{ $availability === 'out-of-stock' ? 'selected' : '' }}>Stok Habis</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label for="sort" class="block text-xs font-semibold uppercase tracking-widest text-slate-400">Urutkan</label>
                <select id="sort" name="sort" class="mt-2 w-full rounded-xl border border-white/10 bg-slate-800/70 py-2.5 px-3 text-sm text-white focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40">
                    <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="title_asc" {{ $sort === 'title_asc' ? 'selected' : '' }}>Judul A-Z</option>
                    <option value="title_desc" {{ $sort === 'title_desc' ? 'selected' : '' }}>Judul Z-A</option>
                    <option value="stock_desc" {{ $sort === 'stock_desc' ? 'selected' : '' }}>Stok Terbanyak</option>
                    <option value="stock_asc" {{ $sort === 'stock_asc' ? 'selected' : '' }}>Stok Tersedikit</option>
                </select>
            </div>
            <div class="md:col-span-12 flex items-center justify-end gap-3">
                <a href="{{ route('books.catalog') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 px-4 py-2 text-sm text-slate-200 transition hover:bg-slate-800/70">
                    Reset
                </a>
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-sky-500 px-5 py-2 text-sm font-semibold text-white shadow-lg shadow-sky-500/30 transition hover:bg-sky-400">
                    Terapkan
                </button>
            </div>
        </form>

        <div class="mt-6 grid gap-3 sm:grid-cols-3">
            <div class="rounded-xl border border-white/10 bg-slate-800/50 p-4 text-sm text-slate-200">
                <p class="text-xs uppercase tracking-widest text-slate-400">Total Buku</p>
                <p class="mt-2 text-xl font-semibold text-white">{{ $availabilitySummary['total'] }}</p>
            </div>
            <div class="rounded-xl border border-white/10 bg-slate-800/50 p-4 text-sm text-slate-200">
                <p class="text-xs uppercase tracking-widest text-slate-400">Tersedia</p>
                <p class="mt-2 text-xl font-semibold text-emerald-300">{{ $availabilitySummary['available'] }}</p>
            </div>
            <div class="rounded-xl border border-white/10 bg-slate-800/50 p-4 text-sm text-slate-200">
                <p class="text-xs uppercase tracking-widest text-slate-400">Stok Habis</p>
                <p class="mt-2 text-xl font-semibold text-rose-300">{{ $availabilitySummary['out_of_stock'] }}</p>
            </div>
        </div>
    </div>

    @if($books->count())
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($books as $book)
        <article class="group flex h-full flex-col overflow-hidden rounded-3xl border border-white/10 bg-slate-900/70 shadow-lg shadow-slate-950/40 transition hover:border-sky-500/40 hover:shadow-sky-500/20">
            <div class="relative h-52 w-full overflow-hidden bg-slate-800/60">
                <img src="{{ $book->cover_path ? asset('storage/' . $book->cover_path) : asset('images/cover-placeholder.svg') }}" alt="Cover {{ $book->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent"></div>
                <div class="absolute left-4 top-4 inline-flex items-center rounded-full bg-slate-950/60 px-3 py-1 text-xs font-medium text-slate-200">
                    <x-icon name="tag" class="mr-2 h-3.5 w-3.5 text-violet-300" />
                    {{ $book->category->name }}
                </div>
            </div>
            <div class="flex flex-1 flex-col gap-4 p-6">
                <div class="space-y-2">
                    <h2 class="text-xl font-semibold text-white">
                        <a href="{{ route('books.catalog.show', $book) }}" class="transition hover:text-sky-300">
                            {{ $book->title }}
                        </a>
                    </h2>
                    <p class="text-sm text-slate-300">Oleh {{ $book->author }}</p>
                    @if($book->reviews_count > 0)
                    @php
                    $cardAverage = round($book->reviews_avg_rating ?? 0, 1);
                    $cardFilledStars = (int) floor($cardAverage);
                    @endphp
                    <div class="flex items-center gap-2 text-xs text-slate-400">
                        <div class="flex items-center gap-1">
                            @foreach(range(1, 5) as $star)
                            @if($star <= $cardFilledStars)
                                <svg class="h-4 w-4 text-amber-300" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12 2.5l2.3 5.58 6.04.44-4.6 3.74 1.45 5.84L12 15.98l-5.19 3.12 1.45-5.84-4.6-3.74 6.04-.44L12 2.5z" />
                                </svg>
                                @else
                                <svg class="h-4 w-4 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path d="M12 2.5l2.3 5.58 6.04.44-4.6 3.74 1.45 5.84L12 15.98l-5.19 3.12 1.45-5.84-4.6-3.74 6.04-.44L12 2.5z" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                @endif
                                @endforeach
                        </div>
                        <span>{{ number_format($cardAverage, 1) }} / 5</span>
                        <span>({{ $book->reviews_count }} ulasan)</span>
                    </div>
                    @else
                    <div class="text-xs text-slate-500">Belum ada ulasan</div>
                    @endif
                    @if($book->publisher || $book->published_year)
                    <p class="text-xs text-slate-400">{{ $book->publisher ? 'Penerbit: ' . $book->publisher : '' }}{{ $book->publisher && $book->published_year ? ' • ' : '' }}{{ $book->published_year ? 'Terbit ' . $book->published_year : '' }}</p>
                    @endif
                </div>

                @if($book->description)
                <p class="flex-1 text-sm leading-relaxed text-slate-300/90">{{ \Illuminate\Support\Str::limit($book->description, 160) }}</p>
                @else
                <p class="flex-1 text-sm text-slate-500">Belum ada deskripsi untuk buku ini.</p>
                @endif

                <div class="flex items-center justify-between rounded-2xl bg-slate-800/50 px-4 py-3 text-sm text-slate-200">
                    <div class="inline-flex items-center gap-2">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full {{ $book->stock > 0 ? 'bg-emerald-500/20 text-emerald-300' : 'bg-rose-500/20 text-rose-300' }}">
                            <x-icon name="check-circle" class="h-4 w-4" />
                        </span>
                        <span>{{ $book->stock > 0 ? $book->stock . ' eksemplar tersedia' : 'Stok sedang habis' }}</span>
                    </div>
                    <div class="text-xs uppercase tracking-widest text-slate-400">ID: {{ str_pad($book->id, 4, '0', STR_PAD_LEFT) }}</div>
                </div>
                <a href="{{ route('books.catalog.show', $book) }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-sky-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-sky-500/30 transition hover:bg-sky-400">
                    <x-icon name="arrow-right" class="h-4 w-4" />
                    Lihat Detail
                </a>
            </div>
        </article>
        @endforeach
    </div>

    @if($books->hasPages())
    <div class="border-t border-white/10 pt-6">
        {{ $books->links() }}
    </div>
    @endif
    @else
    <div class="flex flex-col items-center justify-center rounded-3xl border border-dashed border-white/10 bg-slate-900/40 p-12 text-center">
        <div class="mb-6 inline-flex h-16 w-16 items-center justify-center rounded-full bg-sky-500/10 text-sky-300">
            <x-icon name="sparkle" class="h-8 w-8" />
        </div>
        <h2 class="text-2xl font-semibold text-white">Belum ada buku tersedia</h2>
        <p class="mt-2 max-w-md text-sm text-slate-400">Admin perpustakaan belum menambahkan buku apa pun ke dalam koleksi. Silakan kembali lagi nanti atau hubungi petugas perpustakaan.</p>
    </div>
    @endif
</div>
@endsection