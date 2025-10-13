@extends('layouts.dashboard')

@section('title', 'Edit Profil')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="{{ route('profile.show') }}" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-slate-800 text-slate-300 transition hover:bg-slate-700">
            <x-icon name="arrow-left" class="h-5 w-5" />
        </a>
        <div>
            <h1 class="text-2xl font-bold text-white">Edit Profil</h1>
            <p class="text-sm text-slate-400">Perbarui informasi profil Anda</p>
        </div>
    </div>

    <!-- Edit Profile Form -->
    <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid gap-6 md:grid-cols-2">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-300">Nama Lengkap <span class="text-rose-400">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                        class="mt-2 block w-full rounded-xl border border-white/10 bg-slate-800 px-4 py-3 text-white placeholder-slate-400 transition focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/20">
                    @error('name')
                    <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-300">Email <span class="text-rose-400">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                        class="mt-2 block w-full rounded-xl border border-white/10 bg-slate-800 px-4 py-3 text-white placeholder-slate-400 transition focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/20">
                    @error('email')
                    <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-slate-300">Nomor Telepon</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                        class="mt-2 block w-full rounded-xl border border-white/10 bg-slate-800 px-4 py-3 text-white placeholder-slate-400 transition focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/20"
                        placeholder="08xx xxxx xxxx">
                    @error('phone')
                    <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Bio -->
            <div>
                <label for="bio" class="block text-sm font-medium text-slate-300">Bio</label>
                <textarea name="bio" id="bio" rows="4"
                    class="mt-2 block w-full rounded-xl border border-white/10 bg-slate-800 px-4 py-3 text-white placeholder-slate-400 transition focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/20"
                    placeholder="Ceritakan sedikit tentang diri Anda...">{{ old('bio', $user->bio) }}</textarea>
                @error('bio')
                <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-slate-400">Maksimal 500 karakter</p>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end gap-3">
                <a href="{{ route('profile.show') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-slate-800 px-5 py-3 text-sm font-medium text-slate-200 transition hover:bg-slate-700">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-violet-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-500/30 transition hover:bg-violet-400">
                    <x-icon name="check" class="h-5 w-5" />
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- Change Password Form -->
    <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
        <h2 class="mb-4 text-lg font-semibold text-white">Ubah Password</h2>
        <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Current Password -->
            <div>
                <label for="current_password" class="block text-sm font-medium text-slate-300">Password Saat Ini <span class="text-rose-400">*</span></label>
                <input type="password" name="current_password" id="current_password" required
                    class="mt-2 block w-full rounded-xl border border-white/10 bg-slate-800 px-4 py-3 text-white placeholder-slate-400 transition focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/20">
                @error('current_password')
                <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <!-- New Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-300">Password Baru <span class="text-rose-400">*</span></label>
                    <input type="password" name="password" id="password" required
                        class="mt-2 block w-full rounded-xl border border-white/10 bg-slate-800 px-4 py-3 text-white placeholder-slate-400 transition focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/20">
                    @error('password')
                    <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-300">Konfirmasi Password <span class="text-rose-400">*</span></label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                        class="mt-2 block w-full rounded-xl border border-white/10 bg-slate-800 px-4 py-3 text-white placeholder-slate-400 transition focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/20">
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end">
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-rose-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-rose-500/30 transition hover:bg-rose-400">
                    <x-icon name="lock-closed" class="h-5 w-5" />
                    Ubah Password
                </button>
            </div>
        </form>
    </div>
</div>
@endsection