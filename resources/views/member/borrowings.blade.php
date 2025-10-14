@extends('layouts.dashboard')

@section('title', 'Peminjaman Saya')

@section('content')
@php
$isLibrarian = $currentUser && $currentUser->isLibrarian();
@endphp

<div class="space-y-10">
    @if(session('success') || session('info') || session('error'))
    <div class="rounded-2xl border border-white/10 bg-white/5 px-6 py-4 text-sm text-slate-200">
        @if(session('success'))
        <div class="flex items-center gap-2 text-emerald-200">
            <x-icon name="check-circle" class="h-4 w-4" />
            <span>{{ session('success') }}</span>
        </div>
        @elseif(session('info'))
        <div class="flex items-center gap-2 text-sky-200">
            <x-icon name="information-circle" class="h-4 w-4" />
            <span>{{ session('info') }}</span>
        </div>
        @elseif(session('error'))
        <div class="flex items-center gap-2 text-rose-200">
            <x-icon name="exclamation-triangle" class="h-4 w-4" />
            <span>{{ session('error') }}</span>
        </div>
        @endif
    </div>
    @endif

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Peminjaman Saya</h1>
            <p class="mt-2 max-w-2xl text-sm text-slate-300">
                Lihat status permintaan peminjaman yang masih menunggu persetujuan, buku yang sedang kamu pinjam, dan riwayat peminjaman yang sudah selesai.
                @if($isLibrarian)
                Sebagai petugas, kamu juga bisa memperpanjang batas peminjaman langsung dari halaman ini.
                @endif
            </p>
        </div>
        <div class="inline-flex items-center gap-2 rounded-2xl border border-white/10 bg-white/5 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-slate-300">
            <x-icon name="bookmark" class="h-4 w-4 text-sky-300" />
            <span>Total aktif: {{ $activeBorrowings->count() }}</span>
        </div>
    </div>

    @if($currentUser->hasBorrowStreak())
    <div class="rounded-3xl border border-amber-500/20 bg-amber-500/10 p-6 text-sm text-amber-100">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-500/20 text-amber-200">
                    <x-icon name="crown" class="h-6 w-6" />
                </div>
                <div>
                    <p class="text-xs uppercase tracking-widest">Streak Peminjaman</p>
                    <p class="text-lg font-semibold text-white">{{ $currentUser->borrow_streak }} buku</p>
                    <p class="text-xs text-amber-100/80">Teruskan kebiasaan membaca untuk mempertahankan streak kamu!</p>
                </div>
            </div>
            <span class="inline-flex items-center gap-2 rounded-full bg-amber-500/20 px-3 py-1 text-xs font-semibold uppercase tracking-widest">
                <x-icon name="sparkle" class="h-3.5 w-3.5" />
                Achiever
            </span>
        </div>
    </div>
    @endif

    @if($pendingRequests->isNotEmpty())
    <section class="space-y-4">
        <div class="flex items-center gap-3 text-sm font-semibold text-amber-200">
            <x-icon name="clock" class="h-4 w-4" />
            Permintaan menunggu persetujuan
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach($pendingRequests as $request)
            <article class="rounded-3xl border border-amber-500/20 bg-amber-500/10 p-6 text-sm text-amber-100">
                <div class="flex flex-col gap-2">
                    <div class="flex items-center justify-between text-xs uppercase tracking-widest">
                        <span>Diajuukan {{ $request->created_at->translatedFormat('d F Y') }}</span>
                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-500/20 px-2 py-0.5 text-[10px] font-semibold">Pending</span>
                    </div>
                    <h2 class="text-lg font-semibold text-white">{{ $request->book->title }}</h2>
                    <p class="text-xs text-amber-200/80">Kategori: {{ $request->book->category->name }}</p>
                    <p class="text-xs text-amber-200/70">Catatan: {{ $request->note ?: 'Tidak ada catatan' }}</p>
                </div>
            </article>
            @endforeach
        </div>
    </section>
    @endif

    @if($activeBorrowings->isNotEmpty())
    <section class="space-y-4">
        <div class="flex items-center gap-3 text-sm font-semibold text-emerald-200">
            <x-icon name="check-circle" class="h-4 w-4" />
            Buku yang sedang dipinjam
        </div>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($activeBorrowings as $borrowing)
            <article class="group flex h-full flex-col overflow-hidden rounded-3xl border border-emerald-500/20 bg-slate-900/70 shadow-lg shadow-emerald-500/10">
                <div class="relative h-48 w-full overflow-hidden bg-slate-800/60">
                    <img src="{{ $borrowing->book->cover_path ? asset('storage/' . $borrowing->book->cover_path) : asset('images/cover-placeholder.svg') }}" alt="Cover {{ $borrowing->book->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                </div>
                <div class="flex flex-1 flex-col gap-3 p-6 text-sm text-slate-200">
                    <h3 class="text-lg font-semibold text-white">{{ $borrowing->book->title }}</h3>
                    <p class="text-xs uppercase tracking-widest text-slate-400">{{ $borrowing->book->category->name }}</p>
                    <div class="mt-auto space-y-1 rounded-2xl bg-slate-800/50 px-4 py-3">
                        <div class="flex items-center justify-between text-xs text-slate-300">
                            <span>Tanggal Pinjam</span>
                            <span>{{ $borrowing->borrow_date->translatedFormat('d F Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-xs text-slate-300">
                            <span>Batas Pengembalian</span>
                            <span class="font-semibold text-emerald-200">{{ $borrowing->due_date->translatedFormat('d F Y') }}</span>
                        </div>
                    </div>
                    @if($isLibrarian)
                    @php
                    $currentDueDate = $borrowing->due_date ? $borrowing->due_date->copy() : now();
                    $minExtendDate = $currentDueDate->copy()->addDay()->format('Y-m-d');
                    $suggestedExtendDate = $currentDueDate->copy()->addDays(7)->format('Y-m-d');
                    @endphp
                    <form method="POST" action="{{ route('borrowings.extend', $borrowing) }}" class="mt-4 space-y-3">
                        @csrf
                        <div class="flex flex-col gap-2">
                            <label for="extend-{{ $borrowing->id }}" class="text-xs font-semibold uppercase tracking-widest text-slate-400">Perpanjang hingga</label>
                            <div class="flex flex-col gap-2 sm:flex-row">
                                <input type="date" id="extend-{{ $borrowing->id }}" name="due_date" required min="{{ $minExtendDate }}" value="{{ $suggestedExtendDate }}" class="w-full rounded-xl border border-emerald-500/20 bg-slate-900/80 px-4 py-2 text-sm text-white focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-400/40" />
                                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500/90 px-4 py-2 text-sm font-semibold text-emerald-950 shadow-lg shadow-emerald-500/30 transition hover:bg-emerald-400">
                                    <x-icon name="clock" class="h-4 w-4" />
                                    Perpanjang
                                </button>
                            </div>
                        </div>
                    </form>
                    @endif

                    <form method="POST" action="{{ route('borrowings.return', $borrowing) }}" class="mt-4" onsubmit="return confirm('Kembalikan buku ini sekarang?');">
                        @csrf
                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-500/90 px-4 py-2 text-sm font-semibold text-emerald-950 shadow-lg shadow-emerald-500/30 transition hover:bg-emerald-400">
                            <x-icon name="arrow-uturn-left" class="h-4 w-4" />
                            Tandai Sudah Dikembalikan
                        </button>
                    </form>
                </div>
            </article>
            @endforeach
        </div>
    </section>
    @else
    <section class="rounded-3xl border border-emerald-500/10 bg-slate-900/60 p-8 text-center text-sm text-slate-400">
        <p>Belum ada buku yang sedang kamu pinjam.</p>
    </section>
    @endif

    @if($completedBorrowings->isNotEmpty())
    <section class="space-y-4">
        <div class="flex items-center gap-3 text-sm font-semibold text-slate-200">
            <x-icon name="sparkle" class="h-4 w-4 text-violet-200" />
            Riwayat peminjaman
        </div>
        <div class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900/50">
            <table class="w-full text-sm">
                <thead class="border-b border-white/10 bg-slate-900/80 text-xs uppercase tracking-widest text-slate-400">
                    <tr>
                        <th class="px-6 py-4 text-left">Judul</th>
                        <th class="px-6 py-4 text-left">Kategori</th>
                        <th class="px-6 py-4 text-left">Tanggal Pinjam</th>
                        <th class="px-6 py-4 text-left">Pengembalian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach($completedBorrowings as $borrowing)
                    <tr class="transition hover:bg-white/5">
                        <td class="px-6 py-4 text-slate-200">{{ $borrowing->book->title }}</td>
                        <td class="px-6 py-4 text-slate-200">{{ $borrowing->book->category->name }}</td>
                        <td class="px-6 py-4 text-slate-200">{{ $borrowing->borrow_date->translatedFormat('d F Y') }}</td>
                        <td class="px-6 py-4 text-slate-200">{{ optional($borrowing->return_date)->translatedFormat('d F Y') ?: '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
    @endif

    @if($rejectedRequests->isNotEmpty())
    <section class="space-y-4">
        <div class="flex items-center gap-3 text-sm font-semibold text-rose-200">
            <x-icon name="x-circle" class="h-4 w-4" />
            Permintaan yang ditolak
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach($rejectedRequests as $request)
            <article class="rounded-3xl border border-rose-500/20 bg-rose-500/10 p-6 text-sm text-rose-100">
                <div class="flex flex-col gap-2">
                    <div class="flex items-center justify-between text-xs uppercase tracking-widest">
                        <span>Diajuukan {{ $request->created_at->translatedFormat('d F Y') }}</span>
                        <span class="inline-flex items-center gap-1 rounded-full bg-rose-500/30 px-2 py-0.5 text-[10px] font-semibold">Ditolak</span>
                    </div>
                    <h2 class="text-lg font-semibold text-white">{{ $request->book->title }}</h2>
                    <p class="text-xs text-rose-200/80">Kategori: {{ $request->book->category->name }}</p>
                    <p class="text-xs text-rose-200/70">Catatan admin: {{ $request->admin_note ?: 'Tidak ada catatan tambahan' }}</p>
                </div>
            </article>
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection