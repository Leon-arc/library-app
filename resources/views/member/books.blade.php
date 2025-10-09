@extends('layouts.dashboard')

@section('title', 'Daftar Buku')

@section('content')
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