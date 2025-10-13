@extends('layouts.dashboard')

@section('title', 'Kelola Anggota')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Kelola Anggota</h1>
            <p class="mt-1 text-sm text-slate-300">Pantau status dan aktivitas seluruh anggota perpustakaan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('profile.show') }}" class="inline-flex items-center gap-2 rounded-lg border border-white/10 bg-slate-800/60 px-4 py-2 text-sm font-medium text-slate-200 transition hover:bg-slate-700">
                <x-icon name="user-circle" class="h-4 w-4" />
                Profil Saya
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="rounded-xl border border-emerald-500/40 bg-emerald-500/10 p-4 text-sm text-emerald-200">
        {{ session('success') }}
    </div>
    @endif

    @if(session('warning'))
    <div class="rounded-xl border border-amber-500/40 bg-amber-500/10 p-4 text-sm text-amber-200">
        {{ session('warning') }}
    </div>
    @endif

    @if(session('error'))
    <div class="rounded-xl border border-rose-500/40 bg-rose-500/10 p-4 text-sm text-rose-200">
        {{ session('error') }}
    </div>
    @endif

    <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
        <form method="GET" action="{{ route('admin.members.index') }}" class="grid gap-4 md:grid-cols-4">
            <div class="md:col-span-2">
                <label for="search" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Cari Anggota</label>
                <div class="relative mt-2">
                    <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3 top-3 h-5 w-5 text-slate-500" />
                    <input type="text" name="q" id="search" value="{{ $search }}" placeholder="Nama, email, atau nomor telepon"
                        class="w-full rounded-xl border border-white/10 bg-slate-800/70 py-2.5 pl-9 pr-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40">
                </div>
            </div>
            <div>
                <label for="role" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Role</label>
                <select name="role" id="role" class="mt-2 w-full rounded-xl border border-white/10 bg-slate-800/70 py-2.5 px-3 text-sm text-white focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40">
                    <option value="all" {{ $role === 'all' ? 'selected' : '' }}>Semua Role</option>
                    <option value="member" {{ $role === 'member' ? 'selected' : '' }}>Member</option>
                    <option value="librarian" {{ $role === 'librarian' ? 'selected' : '' }}>Librarian</option>
                </select>
            </div>
            <div>
                <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Status</label>
                <select name="status" id="status" class="mt-2 w-full rounded-xl border border-white/10 bg-slate-800/70 py-2.5 px-3 text-sm text-white focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40">
                    <option value="" {{ $status === null ? 'selected' : '' }}>Semua</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="blacklisted" {{ $status === 'blacklisted' ? 'selected' : '' }}>Blacklisted</option>
                </select>
            </div>
            <div class="md:col-span-4 flex items-center justify-end gap-3">
                <a href="{{ route('admin.members.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 px-4 py-2 text-sm text-slate-200 transition hover:bg-slate-800/70">
                    Reset
                </a>
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-sky-500 px-5 py-2 text-sm font-semibold text-white shadow-lg shadow-sky-500/30 transition hover:bg-sky-400">
                    Terapkan
                </button>
            </div>
        </form>
    </div>

    <div class="rounded-2xl border border-white/10 bg-slate-900/60">
        <div class="px-6 py-4 border-b border-white/10">
            <h2 class="text-lg font-semibold text-white">Daftar Anggota</h2>
            <p class="text-sm text-slate-400">{{ $members->total() }} Anggota ditemukan</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-900/70 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-6 py-4 text-left">Profil</th>
                        <th class="px-6 py-4 text-left">Kontak</th>
                        <th class="px-6 py-4 text-left">Status</th>
                        <th class="px-6 py-4 text-left">Bergabung</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse ($members as $member)
                    <tr class="transition hover:bg-white/5">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($member->avatar)
                                <img src="{{ Storage::url($member->avatar) }}" alt="{{ $member->name }}" class="h-10 w-10 rounded-lg object-cover">
                                @else
                                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-gradient-to-br from-sky-500 to-violet-500 text-sm font-semibold text-white">
                                    {{ strtoupper(substr($member->name, 0, 1)) }}
                                </div>
                                @endif
                                <div>
                                    <a href="{{ route('admin.members.show', $member) }}" class="text-sm font-semibold text-white hover:text-sky-300">
                                        {{ $member->name }}
                                    </a>
                                    <p class="text-xs text-slate-400 capitalize">{{ $member->role }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-300">
                            <p>{{ $member->email }}</p>
                            <p class="text-xs text-slate-500">{{ $member->phone ?? '-' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            @if($member->is_blacklisted)
                            <span class="inline-flex items-center gap-1 rounded-full bg-rose-500/10 px-3 py-1 text-xs font-semibold text-rose-300">
                                <span class="h-2 w-2 rounded-full bg-rose-400"></span>
                                Blacklisted
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-300">
                                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                                Aktif
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-300">
                            {{ $member->created_at->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.members.show', $member) }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 px-4 py-2 text-xs font-semibold text-slate-200 transition hover:bg-slate-800/70">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-400">
                            Tidak ada anggota yang ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-white/10">
            {{ $members->links() }}
        </div>
    </div>
</div>
@endsection