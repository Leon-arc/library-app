@extends('layouts.dashboard')

@section('title', 'Profil Anggota')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Profil Anggota</h1>
            <p class="mt-1 text-sm text-slate-300">Detail lengkap anggota perpustakaan dan status keanggotaannya.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.members.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-slate-800/60 px-4 py-2 text-sm font-semibold text-slate-200 transition hover:bg-slate-700">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="rounded-xl border border-emerald-500/40 bg-emerald-500/10 p-4 text-sm text-emerald-200">
        {{ session('success') }}
    </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
                <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                    <div class="flex items-center gap-4">
                        @if($member->avatar)
                        <img src="{{ Storage::url($member->avatar) }}" alt="{{ $member->name }}" class="h-20 w-20 rounded-2xl object-cover">
                        @else
                        <div class="flex h-20 w-20 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-500 to-violet-500 text-3xl font-bold text-white">
                            {{ strtoupper(substr($member->name, 0, 1)) }}
                        </div>
                        @endif
                        <div>
                            <h2 class="text-2xl font-bold text-white">{{ $member->name }}</h2>
                            <p class="text-sm text-slate-400">{{ $member->email }}</p>
                            <div class="mt-2 inline-flex items-center gap-2 rounded-full bg-slate-800/80 px-3 py-1">
                                <span class="h-2 w-2 rounded-full {{ $member->is_blacklisted ? 'bg-rose-400' : 'bg-emerald-400' }}"></span>
                                <span class="text-xs font-semibold uppercase tracking-wider {{ $member->is_blacklisted ? 'text-rose-300' : 'text-emerald-300' }}">
                                    {{ $member->is_blacklisted ? 'Blacklisted' : 'Aktif' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="text-sm text-slate-300">
                        <p><span class="text-slate-400">Role:</span> <span class="capitalize">{{ $member->role }}</span></p>
                        <p><span class="text-slate-400">Bergabung:</span> {{ $member->created_at->format('d M Y') }}</p>
                        <p><span class="text-slate-400">Terakhir Update:</span> {{ $member->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                @if($member->bio)
                <div class="mt-6 rounded-xl border border-white/10 bg-slate-800/50 p-4 text-sm text-slate-300">
                    <h3 class="mb-2 text-xs font-semibold uppercase tracking-wider text-slate-400">Bio</h3>
                    <p>{{ $member->bio }}</p>
                </div>
                @endif
            </div>

            <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
                <h3 class="mb-4 text-lg font-semibold text-white">Statistik Peminjaman</h3>
                <div class="grid gap-4 md:grid-cols-4">
                    <div class="rounded-xl border border-white/10 bg-slate-800/50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total</p>
                        <p class="mt-2 text-2xl font-bold text-white">{{ $stats['total_borrowings'] }}</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-slate-800/50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Sedang Dipinjam</p>
                        <p class="mt-2 text-2xl font-bold text-amber-300">{{ $stats['active'] }}</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-slate-800/50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Dikembalikan</p>
                        <p class="mt-2 text-2xl font-bold text-emerald-300">{{ $stats['returned'] }}</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-slate-800/50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Terlambat</p>
                        <p class="mt-2 text-2xl font-bold text-rose-300">{{ $stats['late'] }}</p>
                    </div>
                </div>
                <div class="mt-4 rounded-xl border border-white/10 bg-slate-800/50 p-4 text-sm text-slate-300">
                    <p><span class="text-slate-400">Total Denda:</span> Rp {{ number_format($stats['total_fines'], 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-white">Riwayat Terakhir</h3>
                    <a href="{{ route('borrowings.history') }}" class="text-xs font-semibold text-sky-300 hover:text-sky-200">Lihat halaman riwayat</a>
                </div>
                <div class="mt-4 space-y-3">
                    @forelse($latestBorrowings as $borrowing)
                    <div class="rounded-xl border border-white/10 bg-slate-800/40 p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-white">{{ $borrowing->book->title }}</p>
                                <p class="text-xs text-slate-400">{{ $borrowing->book->author }}</p>
                            </div>
                            <span class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($borrowing->borrow_date)->format('d M Y') }}</span>
                        </div>
                        <div class="mt-3 flex flex-wrap items-center gap-3 text-xs">
                            <span class="inline-flex items-center gap-1 rounded-full bg-slate-900 px-3 py-1 text-slate-300">
                                <x-icon name="tag" class="h-3 w-3" />
                                {{ $borrowing->book->category->name ?? 'Tanpa Kategori' }}
                            </span>
                            <span class="inline-flex items-center gap-1 rounded-full bg-slate-900 px-3 py-1 text-slate-300">
                                <x-icon name="calendar" class="h-3 w-3" />
                                Jatuh tempo {{ \Carbon\Carbon::parse($borrowing->due_date)->format('d M Y') }}
                            </span>
                            @if($borrowing->return_date)
                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/10 px-3 py-1 text-emerald-200">
                                Selesai {{ \Carbon\Carbon::parse($borrowing->return_date)->format('d M Y') }}
                            </span>
                            @elseif(\Carbon\Carbon::parse($borrowing->due_date)->isPast())
                            <span class="inline-flex items-center gap-1 rounded-full bg-rose-500/10 px-3 py-1 text-rose-200">
                                Terlambat
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1 rounded-full bg-amber-500/10 px-3 py-1 text-amber-200">
                                Dipinjam
                            </span>
                            @endif
                        </div>
                    </div>
                    @empty
                    <p class="rounded-xl border border-dashed border-white/10 bg-slate-800/40 p-6 text-center text-sm text-slate-400">
                        Belum ada aktivitas peminjaman.
                    </p>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="space-y-6">
            <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
                <h3 class="text-lg font-semibold text-white">Informasi Kontak</h3>
                <dl class="mt-4 space-y-3 text-sm">
                    <div>
                        <dt class="text-slate-400">Email</dt>
                        <dd class="text-white">{{ $member->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400">Nomor Telepon</dt>
                        <dd class="text-white">{{ $member->phone ?? 'Belum diisi' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400">Alamat</dt>
                        <dd class="text-slate-400">Tidak tersedia</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
                <h3 class="text-lg font-semibold text-white">Status Keanggotaan</h3>
                <div class="mt-4 space-y-3 text-sm text-slate-300">
                    <p><span class="text-slate-400">Status Saat Ini:</span> {{ $member->is_blacklisted ? 'Blacklisted' : 'Aktif' }}</p>
                    @if($member->banned_at)
                    <p><span class="text-slate-400">Diblacklist Sejak:</span> {{ $member->banned_at->format('d M Y, H:i') }}</p>
                    @endif
                    @if($member->ban_reason)
                    <div class="rounded-xl border border-rose-500/40 bg-rose-500/5 p-3 text-xs text-rose-200">
                        <span class="font-semibold">Alasan:</span> {{ $member->ban_reason }}
                    </div>
                    @endif
                </div>

                @if(!$member->is_blacklisted)
                <form action="{{ route('admin.members.ban', $member) }}" method="POST" class="mt-6 space-y-3" onsubmit="return confirm('Blacklist anggota ini?')">
                    @csrf
                    <label for="ban_reason" class="block text-xs font-semibold uppercase tracking-wider text-rose-300">Alasan Blacklist <span class="text-rose-400">*</span></label>
                    <textarea name="ban_reason" id="ban_reason" rows="3" required class="w-full rounded-xl border border-rose-500/40 bg-rose-500/10 p-3 text-sm text-white placeholder-rose-200 focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-400/40" placeholder="Contoh: Melanggar batas peminjaman atau merusak buku."></textarea>
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-rose-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-rose-500/30 transition hover:bg-rose-400">
                        <x-icon name="no-symbol" class="h-4 w-4" />
                        Blacklist Anggota
                    </button>
                </form>
                @else
                <form action="{{ route('admin.members.unban', $member) }}" method="POST" class="mt-6" onsubmit="return confirm('Pulihkan anggota ini?')">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-500/30 transition hover:bg-emerald-400">
                        <x-icon name="arrow-path" class="h-4 w-4" />
                        Pulihkan Anggota
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection