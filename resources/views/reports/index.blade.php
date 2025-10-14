@extends('layouts.dashboard')

@section('title', 'Laporan Peminjaman Mingguan')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Laporan Peminjaman Mingguan</h1>
            <p class="mt-2 text-sm text-slate-300">
                Periode: {{ $startOfWeek->format('d M Y') }} - {{ $endOfWeek->format('d M Y') }}
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('reports.export-pdf', ['week' => $weekOffset]) }}"
                class="inline-flex items-center gap-2 rounded-xl bg-rose-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-rose-500/30 transition hover:bg-rose-400">
                <x-icon name="document-text" class="h-5 w-5" />
                Download PDF
            </a>
        </div>
    </div>

    <!-- Week Navigation -->
    <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('reports.index', ['week' => $weekOffset - 1]) }}"
                class="inline-flex items-center gap-2 rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-slate-200 transition hover:bg-slate-700">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Minggu Sebelumnya
            </a>
            <div class="text-center">
                <p class="text-sm text-slate-400">Minggu</p>
                <p class="text-lg font-semibold text-white">
                    {{ $startOfWeek->format('d M') }} - {{ $endOfWeek->format('d M Y') }}
                </p>
            </div>
            <a href="{{ route('reports.index', ['week' => $weekOffset + 1]) }}"
                class="inline-flex items-center gap-2 rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-slate-200 transition hover:bg-slate-700">
                Minggu Berikutnya
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="space-y-6">
        <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
            <div class="rounded-2xl border border-white/10 bg-gradient-to-br from-sky-500/20 via-sky-500/10 to-transparent p-6">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1">
                        <p class="text-sm text-slate-300">Total Peminjaman</p>
                        <p class="mt-2 text-3xl font-semibold text-white">{{ $stats['total_borrowings'] }}</p>
                    </div>
                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-sky-500/20">
                        <x-icon name="book-open" class="h-7 w-7 text-sky-300" />
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-white/10 bg-gradient-to-br from-emerald-500/20 via-emerald-500/10 to-transparent p-6">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1">
                        <p class="text-sm text-slate-300">Dikembalikan</p>
                        <p class="mt-2 text-3xl font-semibold text-white">{{ $stats['total_returned'] }}</p>
                    </div>
                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-emerald-500/20">
                        <x-icon name="check-circle" class="h-7 w-7 text-emerald-300" />
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-white/10 bg-gradient-to-br from-amber-500/20 via-amber-500/10 to-transparent p-6">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1">
                        <p class="text-sm text-slate-300">Masih Dipinjam</p>
                        <p class="mt-2 text-3xl font-semibold text-white">{{ $stats['total_active'] }}</p>
                    </div>
                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-amber-500/20">
                        <x-icon name="clock" class="h-7 w-7 text-amber-300" />
                    </div>
                </div>
            </div>
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <div class="rounded-2xl border border-white/10 bg-gradient-to-br from-rose-500/20 via-rose-500/10 to-transparent p-6">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1">
                        <p class="text-sm text-slate-300">Terlambat</p>
                        <p class="mt-2 text-3xl font-semibold text-white">{{ $stats['total_late'] }}</p>
                    </div>
                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-rose-500/20">
                        <x-icon name="exclamation-triangle" class="h-7 w-7 text-rose-300" />
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-white/10 bg-gradient-to-br from-violet-500/20 via-violet-500/10 to-transparent p-6">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1">
                        <p class="text-sm text-slate-300">Total Denda</p>
                        <p class="mt-2 text-3xl font-semibold text-white">Rp {{ number_format($stats['total_fines'], 0, ',', '.') }}</p>
                    </div>
                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-violet-500/20">
                        <x-icon name="currency-dollar" class="h-7 w-7 text-violet-300" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid gap-6 lg:grid-cols-2">
        <!-- Category Breakdown -->
        <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Kategori Terpopuler</h3>
            <div class="space-y-3">
                @forelse($categoryStats as $category => $count)
                @php
                $percentage = $stats['total_borrowings'] > 0 ? ($count / $stats['total_borrowings']) * 100 : 0;
                $percentageWidth = number_format($percentage, 2, '.', '') . '%';
                @endphp
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-sm text-slate-300">{{ $category ?? 'Tanpa Kategori' }}</span>
                        <span class="text-sm font-semibold text-white">{{ $count }}</span>
                    </div>
                    <div class="h-2 w-full rounded-full bg-slate-800">
                        @php
                        echo '<div class="h-2 rounded-full bg-sky-500" style="width: ' . $percentageWidth . ';"></div>';
                        @endphp
                    </div>

                </div>
                @empty
                <p class="text-sm text-slate-400 text-center py-4">Belum ada data kategori</p>
                @endforelse
            </div>
        </div>

        <!-- Popular Books -->
        <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Buku Terpopuler</h3>
            <div class="space-y-3">
                @forelse($popularBooks as $index => $book)
                <div class="flex items-center gap-3 rounded-lg border border-white/10 bg-slate-800/50 p-3">
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-sky-500/20">
                        <span class="text-sm font-bold text-sky-300">#{{ $index + 1 }}</span>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-white">{{ $book['title'] }}</p>
                        <p class="text-xs text-slate-400">{{ $book['author'] }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold text-white">{{ $book['count'] }}x</p>
                        <p class="text-xs text-slate-400">dipinjam</p>
                    </div>
                </div>
                @empty
                <p class="text-sm text-slate-400 text-center py-4">Belum ada data buku</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Borrowings Table -->
    <div class="overflow-hidden rounded-2xl border border-white/10 bg-slate-900/60">
        <div class="px-6 py-4 border-b border-white/10">
            <h3 class="text-lg font-semibold text-white">Detail Peminjaman</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="border-b border-white/10 bg-slate-900/80">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-300">Tanggal Pinjam</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-300">Peminjam</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-300">Buku</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-300">Kategori</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-300">Jatuh Tempo</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-300">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-300">Denda</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($borrowings as $borrowing)
                    <tr class="transition hover:bg-white/5">
                        <td class="px-6 py-4 text-sm text-slate-300">
                            {{ \Carbon\Carbon::parse($borrowing->borrow_date)->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4">
                            <div>
                                <p class="text-sm font-medium text-white">{{ $borrowing->user->name }}</p>
                                <p class="text-xs text-slate-400">{{ $borrowing->user->email }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div>
                                <p class="text-sm font-medium text-white">{{ $borrowing->book->title }}</p>
                                <p class="text-xs text-slate-400">{{ $borrowing->book->author }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center rounded-full bg-violet-500/10 px-3 py-1 text-xs font-medium text-violet-200">
                                {{ $borrowing->book->category->name ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-300">
                            {{ \Carbon\Carbon::parse($borrowing->due_date)->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4">
                            @if($borrowing->return_date)
                            <span class="inline-flex items-center rounded-full bg-emerald-500/10 px-3 py-1 text-xs font-medium text-emerald-200">
                                Dikembalikan
                            </span>
                            @elseif(\Carbon\Carbon::parse($borrowing->due_date)->isPast())
                            <span class="inline-flex items-center rounded-full bg-rose-500/10 px-3 py-1 text-xs font-medium text-rose-200">
                                Terlambat
                            </span>
                            @else
                            <span class="inline-flex items-center rounded-full bg-amber-500/10 px-3 py-1 text-xs font-medium text-amber-200">
                                Dipinjam
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm font-semibold {{ $borrowing->fine > 0 ? 'text-rose-300' : 'text-slate-400' }}">
                            {{ $borrowing->fine > 0 ? 'Rp ' . number_format($borrowing->fine, 0, ',', '.') : '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-400">
                            Tidak ada data peminjaman untuk minggu ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection