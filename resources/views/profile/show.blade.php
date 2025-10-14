@extends('layouts.dashboard')

@section('title', 'Profil Saya')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <!-- Success Message -->
    @if(session('success'))
    <div class="rounded-xl border border-emerald-500/50 bg-emerald-500/10 p-4">
        <div class="flex items-center gap-3">
            <x-icon name="check-circle" class="h-5 w-5 text-emerald-400" />
            <p class="text-sm text-emerald-200">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    <!-- Profile Header -->
    <div class="overflow-hidden rounded-2xl border border-white/10 bg-slate-900/60">
        <div class="h-32 bg-gradient-to-br from-violet-500/20 via-sky-500/20 to-emerald-500/20"></div>
        <div class="px-6 pb-6">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div class="flex flex-col items-center gap-4 sm:flex-row sm:items-end">
                    <!-- Avatar -->
                    <div class="relative -mt-16">
                        @if($user->avatar)
                        <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}"
                            class="h-32 w-32 rounded-2xl border-4 border-slate-900 bg-slate-800 object-cover">
                        @else
                        <div class="flex h-32 w-32 items-center justify-center rounded-2xl border-4 border-slate-900 bg-gradient-to-br from-violet-500 to-sky-500">
                            <span class="text-4xl font-bold text-white">{{ substr($user->name, 0, 1) }}</span>
                        </div>
                        @endif

                        <!-- Upload Button Overlay -->
                        <form action="{{ route('profile.avatar.update') }}" method="POST" enctype="multipart/form-data" id="avatar-form">
                            @csrf
                            <label for="avatar" class="absolute bottom-0 right-0 flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl bg-violet-500 text-white shadow-lg transition hover:bg-violet-400">
                                <x-icon name="camera" class="h-5 w-5" />
                            </label>
                            <input type="file" name="avatar" id="avatar" class="hidden" accept="image/*" onchange="document.getElementById('avatar-form').submit()">
                        </form>
                    </div>

                    <!-- User Info -->
                    <div class="text-center sm:text-left">
                        <h1 class="text-2xl font-bold text-white">{{ $user->name }}</h1>
                        <p class="text-sm text-slate-400">{{ $user->email }}</p>
                        <div class="mt-2 inline-flex items-center gap-2 rounded-full bg-{{ $user->isAdmin() ? 'rose' : 'sky' }}-500/10 px-3 py-1">
                            <span class="h-2 w-2 rounded-full bg-{{ $user->isAdmin() ? 'rose' : 'sky' }}-400"></span>
                            <span class="text-xs font-medium text-{{ $user->isAdmin() ? 'rose' : 'sky' }}-200">
                                {{ $user->isAdmin() ? 'Administrator' : 'Member' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col gap-2 sm:flex-row">
                    @if($user->avatar)
                    <form action="{{ route('profile.avatar.delete') }}" method="POST" onsubmit="return confirm('Hapus foto profil?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-white/10 bg-slate-800 px-4 py-2 text-sm font-medium text-slate-200 transition hover:bg-slate-700">
                            <x-icon name="trash" class="h-4 w-4" />
                            Hapus Foto
                        </button>
                    </form>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-violet-500 px-5 py-2 text-sm font-semibold text-white shadow-lg shadow-violet-500/30 transition hover:bg-violet-400">
                        <x-icon name="pencil" class="h-4 w-4" />
                        Edit Profil
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Details -->
    <div class="grid gap-6 md:grid-cols-2">
        <!-- Personal Information -->
        <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
            <h2 class="mb-4 text-lg font-semibold text-white">Informasi Pribadi</h2>
            <div class="space-y-4">
                <div>
                    <label class="text-xs font-medium uppercase tracking-wider text-slate-400">Nama Lengkap</label>
                    <p class="mt-1 text-sm text-white">{{ $user->name }}</p>
                </div>
                <div>
                    <label class="text-xs font-medium uppercase tracking-wider text-slate-400">Email</label>
                    <p class="mt-1 text-sm text-white">{{ $user->email }}</p>
                </div>
                <div>
                    <label class="text-xs font-medium uppercase tracking-wider text-slate-400">Nomor Telepon</label>
                    <p class="mt-1 text-sm text-white">{{ $user->phone ?? '-' }}</p>
                </div>
                <div>
                    <label class="text-xs font-medium uppercase tracking-wider text-slate-400">Bio</label>
                    <p class="mt-1 text-sm text-slate-300">{{ $user->bio ?? 'Belum ada bio' }}</p>
                </div>
            </div>
        </div>

        <!-- Account Information -->
        <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
            <h2 class="mb-4 text-lg font-semibold text-white">Informasi Akun</h2>
            <div class="space-y-4">
                <div>
                    <label class="text-xs font-medium uppercase tracking-wider text-slate-400">Role</label>
                    <p class="mt-1 text-sm text-white">{{ $user->isAdmin() ? 'Administrator' : 'Member' }}</p>
                </div>
                <div>
                    <label class="text-xs font-medium uppercase tracking-wider text-slate-400">Bergabung Sejak</label>
                    <p class="mt-1 text-sm text-white">{{ $user->created_at->format('d M Y') }}</p>
                </div>
                <div>
                    <label class="text-xs font-medium uppercase tracking-wider text-slate-400">Terakhir Update</label>
                    <p class="mt-1 text-sm text-white">{{ $user->updated_at->format('d M Y, H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    @if(!$user->isAdmin())
    <!-- Borrowing Statistics (For Members Only) -->
    <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
        <h2 class="mb-4 text-lg font-semibold text-white">Statistik Peminjaman</h2>

        @php
        $streakTarget = 3;
        $streakCount = $user->borrow_streak;
        $streakProgress = min(100, (int) round(($streakCount / $streakTarget) * 100));
        $streakWidthClass = 'w-0';

        if ($streakCount >= $streakTarget) {
        $streakWidthClass = 'w-full';
        } elseif ($streakCount === 2) {
        $streakWidthClass = 'w-2/3';
        } elseif ($streakCount === 1) {
        $streakWidthClass = 'w-1/3';
        }
        @endphp

        <div class="mb-6 rounded-3xl border border-amber-500/20 bg-amber-500/10 p-6 text-amber-100">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div class="flex items-start gap-3">
                    <div class="relative inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-500/20">
                        <x-icon name="crown" class="pointer-events-none absolute inset-1 text-amber-300" />
                        <span class="relative text-lg font-bold text-white">{{ $streakCount }}</span>
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs font-semibold uppercase tracking-widest">Streak Peminjaman</p>
                        <p class="text-lg font-semibold text-white">{{ $streakCount }} buku berturut-turut</p>
                        @if($user->hasBorrowStreak())
                        <p class="text-xs text-amber-100/80">Mantap! Pertahankan streak ini dengan terus membaca buku favoritmu.</p>
                        @else
                        <p class="text-xs text-amber-100/80">Pinjam {{ max(0, $streakTarget - $streakCount) }} buku lagi untuk meraih streak pencapaian.</p>
                        @endif
                    </div>
                </div>
                <div class="w-full md:w-48">
                    <div class="flex items-center justify-between text-xs font-semibold uppercase tracking-widest text-amber-200">
                        <span>Kemajuan</span>
                        <span>{{ $streakProgress }}%</span>
                    </div>
                    <div class="mt-2 h-2 rounded-full bg-amber-500/20">
                        <div class="h-full rounded-full bg-amber-400 transition-all duration-500 {{ $streakWidthClass }}"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-white/10 bg-slate-800/50 p-4">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Total Peminjaman</p>
                <p class="mt-2 text-2xl font-bold text-white">{{ $user->borrowings_count ?? 0 }}</p>
            </div>
            <div class="rounded-xl border border-white/10 bg-slate-800/50 p-4">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Sedang Dipinjam</p>
                <p class="mt-2 text-2xl font-bold text-amber-400">{{ $user->active_borrowings_count ?? 0 }}</p>
            </div>
            <div class="rounded-xl border border-white/10 bg-slate-800/50 p-4">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Sudah Dikembalikan</p>
                <p class="mt-2 text-2xl font-bold text-emerald-400">{{ $user->returned_borrowings_count ?? 0 }}</p>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection