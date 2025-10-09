@extends('layouts.dashboard')

@section('title', 'Riwayat Peminjaman Buku')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Riwayat Peminjaman</h1>
            <p class="mt-2 text-sm text-slate-300">Pantau seluruh buku yang telah dikembalikan oleh siswa beserta tanggal peminjaman dan pengembaliannya. Gunakan pencarian untuk menelusuri berdasarkan judul buku atau nama siswa.</p>
        </div>
        <div class="grid grid-cols-3 gap-3 text-center text-xs font-semibold uppercase tracking-widest text-slate-300">
            <div class="rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3">
                <div class="text-2xl text-white">{{ number_format($summary['completed']) }}</div>
                <div>Telah kembali</div>
            </div>
            <div class="rounded-2xl border border-sky-500/30 bg-sky-500/10 px-4 py-3">
                <div class="text-2xl text-white">{{ number_format($summary['active']) }}</div>
                <div>Masih dipinjam</div>
            </div>
            <div class="rounded-2xl border border-amber-500/30 bg-amber-500/10 px-4 py-3">
                <div class="text-2xl text-white">{{ number_format($summary['late']) }}</div>
                <div>Terlambat</div>
            </div>
        </div>
    </div>

    <div class="flex flex-col gap-4 rounded-3xl border border-white/10 bg-slate-900/60 p-6 lg:flex-row lg:items-center lg:justify-between">
        <form method="GET" action="{{ route('borrowings.history') }}" class="flex w-full flex-col gap-3 sm:flex-row sm:items-center">
            <div class="relative w-full sm:max-w-sm">
                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2">
                    <x-icon name="magnifying-glass" class="h-4 w-4 text-slate-400" />
                </span>
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul buku atau nama siswa" class="w-full rounded-xl border border-white/10 bg-slate-950/70 pl-12 pr-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40" />
            </div>
            <div class="relative">
                <label for="status" class="sr-only">Status</label>
                <select id="status" name="status" class="appearance-none w-full rounded-xl border border-white/10 bg-slate-950/70 px-4 py-3 text-sm text-white focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40">
                    @foreach($availableStatuses as $value => $label)
                    <option value="{{ $value }}" @selected($status===$value)>{{ $label }}</option>
                    @endforeach
                </select>
                <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2">
                    <x-icon name="chevron-down" class="h-4 w-4 text-slate-400" />
                </span>
            </div>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-sky-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-sky-500/30 transition hover:bg-sky-400">
                <x-icon name="adjustments-horizontal" class="h-4 w-4" />
                Terapkan
            </button>
        </form>
        @if($search !== '')
        <a href="{{ route('borrowings.history') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-slate-300 transition hover:bg-white/10">
            <x-icon name="x-mark" class="h-4 w-4" />
            Reset
        </a>
        @endif
    </div>

    <div class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900/50">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-white/10 bg-slate-900/80 text-xs uppercase tracking-widest text-slate-400">
                    <tr>
                        <th class="px-6 py-4 text-left">Judul Buku</th>
                        <th class="px-6 py-4 text-left">Peminjam</th>
                        <th class="px-6 py-4 text-left">Dipinjam</th>
                        <th class="px-6 py-4 text-left">Jatuh Tempo</th>
                        <th class="px-6 py-4 text-left">Dikembalikan</th>
                        <th class="px-6 py-4 text-left">Status</th>
                        <th class="px-6 py-4 text-right">Denda</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($borrowings as $borrowing)
                    <tr class="transition hover:bg-white/5">
                        <td class="px-6 py-4 text-slate-200">
                            <div class="font-semibold text-white">{{ $borrowing->book->title }}</div>
                            <div class="text-xs text-slate-400">{{ $borrowing->book->author }}</div>
                            <div class="text-xs text-slate-500">Kategori: {{ optional($borrowing->book->category)->name ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 text-slate-200">
                            <div class="font-semibold text-white">{{ $borrowing->user->name }}</div>
                            <div class="text-xs text-slate-400">{{ $borrowing->user->email }}</div>
                        </td>
                        <td class="px-6 py-4 text-slate-200">{{ optional($borrowing->borrow_date)->translatedFormat('d F Y') ?? '-' }}</td>
                        <td class="px-6 py-4 text-slate-200">{{ optional($borrowing->due_date)->translatedFormat('d F Y') ?? '-' }}</td>
                        <td class="px-6 py-4 text-slate-200">{{ optional($borrowing->return_date)->translatedFormat('d F Y') ?? '-' }}</td>
                        <td class="px-6 py-4">
                            @php
                            $statusLabel = $availableStatuses[$borrowing->status] ?? ucfirst($borrowing->status);
                            $badgeStyles = [
                            'dikembalikan' => 'bg-emerald-500/10 text-emerald-200',
                            'dipinjam' => 'bg-sky-500/10 text-sky-200',
                            'telat' => 'bg-amber-500/10 text-amber-200',
                            ];
                            @endphp
                            <span class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold {{ $badgeStyles[$borrowing->status] ?? 'bg-white/10 text-slate-200' }}">
                                <span class="h-2 w-2 rounded-full bg-current"></span>
                                {{ $statusLabel }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right text-slate-200">
                            @if($borrowing->fine > 0)
                            Rp {{ number_format($borrowing->fine, 0, ',', '.') }}
                            @else
                            -
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-400">
                            Belum ada data peminjaman untuk filter saat ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($borrowings->hasPages())
        <div class="border-t border-white/10 bg-slate-900/80 px-6 py-4">
            {{ $borrowings->links() }}
        </div>
        @endif
    </div>
</div>
@endsection