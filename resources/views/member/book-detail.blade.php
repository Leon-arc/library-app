@extends('layouts.dashboard')

@section('title', 'Detail Buku')

@section('content')
<div class="space-y-10">
    <div class="flex flex-col gap-6 lg:flex-row">
        <div class="mx-auto w-full max-w-[12rem] flex-shrink-0">
            <div class="aspect-[3/4] overflow-hidden rounded-3xl border border-white/10 bg-slate-900/80 shadow-2xl shadow-slate-950/40">
                <img src="{{ $book->cover_path ? asset('storage/' . $book->cover_path) : asset('images/cover-placeholder.svg') }}" alt="Cover {{ $book->title }}" class="h-full w-full object-cover">
            </div>
        </div>
        <div class="flex-1 space-y-6">
            <div class="space-y-4">
                <div class="inline-flex items-center gap-2 rounded-full bg-violet-500/10 px-4 py-1 text-xs font-medium text-violet-200">
                    <x-icon name="tag" class="h-3.5 w-3.5" />
                    {{ $book->category->name }}
                </div>
                <h1 class="text-4xl font-bold text-white">{{ $book->title }}</h1>
                <p class="text-lg text-slate-300">Oleh {{ $book->author }}</p>
                <dl class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs uppercase tracking-widest text-slate-400">Penerbit</dt>
                        <dd class="text-sm text-slate-100">{{ $book->publisher ?: 'Belum ada data' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-widest text-slate-400">Tahun Terbit</dt>
                        <dd class="text-sm text-slate-100">{{ $book->published_year ?: 'Belum ada data' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-widest text-slate-400">ISBN</dt>
                        <dd class="text-sm font-mono text-slate-100">{{ $book->isbn }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-widest text-slate-400">Stok Saat Ini</dt>
                        <dd class="text-sm text-slate-100">{{ $book->stock > 0 ? $book->stock . ' eksemplar' : 'Stok habis' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="space-y-3 rounded-3xl border border-white/10 bg-slate-900/70 p-6 text-sm leading-relaxed text-slate-200">
                <h2 class="text-lg font-semibold text-white">Sinopsis</h2>
                <p>{{ $book->description ?: 'Belum ada deskripsi yang tersedia untuk buku ini.' }}</p>
            </div>

            <div class="rounded-3xl border border-slate-800 bg-slate-900/60 p-6">
                <h2 class="text-lg font-semibold text-white">Ajukan Peminjaman</h2>
                <p class="mt-2 text-sm text-slate-300">Isi catatan singkat jika diperlukan lalu kirim permintaan. Admin akan menerima notifikasi dan menghubungi kamu ketika peminjaman disetujui.</p>

                @if(session('success'))
                <div class="mt-4 rounded-2xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm text-emerald-200">
                    {{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="mt-4 rounded-2xl border border-rose-500/20 bg-rose-500/10 p-4 text-sm text-rose-200">
                    {{ session('error') }}
                </div>
                @endif

                @if(session('info'))
                <div class="mt-4 rounded-2xl border border-sky-500/20 bg-sky-500/10 p-4 text-sm text-sky-200">
                    {{ session('info') }}
                </div>
                @endif

                @if($pendingRequest)
                <div class="mt-4 rounded-2xl border border-amber-500/20 bg-amber-500/10 p-4 text-sm text-amber-200">
                    Permintaan peminjaman kamu untuk buku ini sedang diproses admin sejak {{ $pendingRequest->created_at->translatedFormat('d F Y H:i') }}.
                </div>
                @else
                <form method="POST" action="{{ route('books.catalog.borrow', $book) }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="note" class="block text-sm font-medium text-slate-200">Catatan (opsional)</label>
                        <textarea id="note" name="note" rows="3" class="mt-2 w-full rounded-xl border border-white/10 bg-slate-950/80 px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40" placeholder="Tulis pesan untuk admin, misalnya jadwal pengambilan atau kebutuhan khusus."></textarea>
                    </div>
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-sky-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-sky-500/30 transition hover:bg-sky-400 {{ $book->stock < 1 ? 'pointer-events-none opacity-60' : '' }}" {{ $book->stock < 1 ? 'disabled' : '' }}>
                        <x-icon name="bookmark" class="h-4 w-4" />
                        Ajukan Peminjaman
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>

    @if($relatedBooks->isNotEmpty())
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-white">Buku lain di kategori {{ $book->category->name }}</h2>
            <a href="{{ route('books.catalog') }}" class="text-sm font-semibold text-sky-300 transition hover:text-sky-200">Lihat semua</a>
        </div>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($relatedBooks as $related)
            <article class="group flex h-full flex-col overflow-hidden rounded-3xl border border-white/10 bg-slate-900/70 shadow-lg shadow-slate-950/40 transition hover:border-sky-500/40 hover:shadow-sky-500/20">
                <div class="relative h-44 w-full overflow-hidden bg-slate-800/60">
                    <img src="{{ $related->cover_path ? asset('storage/' . $related->cover_path) : asset('images/cover-placeholder.svg') }}" alt="Cover {{ $related->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                </div>
                <div class="flex flex-1 flex-col gap-3 p-5">
                    <h3 class="text-lg font-semibold text-white">
                        <a href="{{ route('books.catalog.show', $related) }}" class="transition hover:text-sky-300">
                            {{ $related->title }}
                        </a>
                    </h3>
                    <p class="text-xs uppercase tracking-widest text-slate-400">{{ $related->author }}</p>
                    <div class="mt-auto inline-flex items-center gap-2 text-xs text-slate-400">
                        <x-icon name="check-circle" class="h-3.5 w-3.5 {{ $related->stock > 0 ? 'text-emerald-300' : 'text-rose-300' }}" />
                        {{ $related->stock > 0 ? 'Tersedia' : 'Stok habis' }}
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection