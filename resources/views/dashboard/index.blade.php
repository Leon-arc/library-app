@extends('layouts.dashboard', ['title' => 'Dashboard'])

@section('content')
<div class="space-y-12">
    <section class="rounded-3xl border border-white/10 bg-white/5 p-8 shadow-xl shadow-sky-500/10 backdrop-blur">
        <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-widest text-sky-300">Selamat datang kembali</p>
                <h1 class="text-2xl font-semibold text-white">
                    Selamat datang, {{ $user->name }}
                </h1>
                <p class="mt-4 max-w-2xl text-sm text-slate-300 md:text-base">
                    Kelola ekosistem perpustakaan digital dengan mudah. Pantau koleksi, kategori, dan aktivitas peminjaman
                    dalam satu dashboard yang responsif dengan dukungan data waktu nyata.
                </p>
            </div>
            <div class="flex items-center gap-4 rounded-2xl border border-white/10 bg-slate-900/70 p-6">
                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-sky-500/20">
                    <x-icon name="bolt" class="h-7 w-7 text-sky-300" />
                </div>
                <div>
                    <p class="text-sm text-slate-400">Peran aktif</p>
                    <p class="text-xl font-semibold capitalize text-white">{{ $user->role }}</p>
                </div>
            </div>
        </div>
    </section>

    <section>
        <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-400">Statistik Inti</h2>
        <div class="mt-4 grid gap-6 md:grid-cols-3">
            <article class="group relative overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br from-sky-500/20 via-sky-500/10 to-transparent p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-300">Total Buku</p>
                        <p class="mt-2 text-3xl font-semibold text-white">{{ number_format($metrics['totalBooks']) }}</p>
                    </div>
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-sky-500/20">
                        <x-icon name="book-open" class="h-7 w-7 text-sky-100" />
                    </span>
                </div>
                <p class="mt-3 text-xs text-slate-400">Jumlah keseluruhan koleksi yang tersedia di sistem.</p>
            </article>

            <article class="group relative overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br from-emerald-500/20 via-emerald-500/10 to-transparent p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-300">Buku Tersedia</p>
                        <p class="mt-2 text-3xl font-semibold text-white">{{ number_format($metrics['availableBooks']) }}</p>
                    </div>
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-500/20">
                        <x-icon name="check-circle" class="h-7 w-7 text-emerald-100" />
                    </span>
                </div>
                <p class="mt-3 text-xs text-slate-400">Ketersediaan terkini yang bisa segera dipinjam.</p>
            </article>

            <article class="group relative overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br from-violet-500/20 via-violet-500/10 to-transparent p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-300">Kategori</p>
                        <p class="mt-2 text-3xl font-semibold text-white">{{ number_format($metrics['categories']) }}</p>
                    </div>
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-violet-500/20">
                        <x-icon name="tag" class="h-7 w-7 text-violet-100" />
                    </span>
                </div>
                <p class="mt-3 text-xs text-slate-400">Susun dan kelompokkan koleksi sesuai kebutuhan literasi.</p>
            </article>
        </div>
    </section>

    <section class="grid gap-8 lg:grid-cols-3">
        <div class="rounded-2xl border border-white/10 bg-white/5 p-6 lg:col-span-2">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white">Aktivitas Peminjaman</h3>
                <span class="rounded-full bg-sky-500/20 px-3 py-1 text-xs font-semibold text-sky-300">
                    {{ number_format($metrics['activeBorrowings']) }} aktif
                </span>
            </div>
            <dl class="mt-6 grid gap-4 sm:grid-cols-3">
                <div class="rounded-xl border border-white/10 bg-slate-900/70 p-4">
                    <dt class="text-xs uppercase tracking-wider text-slate-400">Aktif</dt>
                    <dd class="mt-2 text-2xl font-semibold text-white">{{ number_format($metrics['activeBorrowings']) }}</dd>
                    <p class="mt-1 text-xs text-slate-500">Sedang berlangsung</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-slate-900/70 p-4">
                    <dt class="text-xs uppercase tracking-wider text-slate-400">Selesai</dt>
                    <dd class="mt-2 text-2xl font-semibold text-white">{{ number_format($metrics['completedBorrowings']) }}</dd>
                    <p class="mt-1 text-xs text-slate-500">Telah dikembalikan</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-slate-900/70 p-4">
                    <dt class="text-xs uppercase tracking-wider text-slate-400">Terlambat</dt>
                    <dd class="mt-2 text-2xl font-semibold text-white">{{ number_format($metrics['lateBorrowings']) }}</dd>
                    <p class="mt-1 text-xs text-slate-500">Perlu tindak lanjut</p>
                </div>
            </dl>
            <div class="mt-6 border-t border-white/10 pt-6">
                @switch($user->role)
                @case('admin')
                <h4 class="text-sm font-semibold text-slate-200">Langkah cepat admin</h4>
                <ul class="mt-4 grid gap-3 text-sm text-slate-300 sm:grid-cols-2">
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-sky-500/15">
                                <x-icon name="check-circle" class="h-5 w-5 text-sky-300" />
                            </span>
                            <span>Audit keamanan & pemeriksaan log aktivitas pengguna.</span>
                        </div>
                    </li>
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-sky-500/15">
                                <x-icon name="users" class="h-5 w-5 text-sky-300" />
                            </span>
                            <span>Evaluasi hak akses peran dan distribusi akun.</span>
                        </div>
                    </li>
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-sky-500/15">
                                <x-icon name="chart" class="h-5 w-5 text-sky-300" />
                            </span>
                            <span>Unduh laporan peminjaman bulanan untuk pimpinan.</span>
                        </div>
                    </li>
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-sky-500/15">
                                <x-icon name="cog" class="h-5 w-5 text-sky-300" />
                            </span>
                            <span>Sesuaikan konfigurasi sistem & integrasi layanan.</span>
                        </div>
                    </li>
                </ul>
                @break

                @case('librarian')
                <h4 class="text-sm font-semibold text-slate-200">Prioritas petugas</h4>
                <ul class="mt-4 grid gap-3 text-sm text-slate-300 sm:grid-cols-2">
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-500/15">
                                <x-icon name="sparkle" class="h-5 w-5 text-emerald-300" />
                            </span>
                            <span>Tambahkan koleksi terbaru untuk semester ini.</span>
                        </div>
                    </li>
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-500/15">
                                <x-icon name="package" class="h-5 w-5 text-emerald-300" />
                            </span>
                            <span>Lakukan pendataan stok dan kondisi fisik buku.</span>
                        </div>
                    </li>
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-500/15">
                                <x-icon name="bell" class="h-5 w-5 text-emerald-300" />
                            </span>
                            <span>Hubungi anggota yang terlambat mengembalikan buku.</span>
                        </div>
                    </li>
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-500/15">
                                <x-icon name="pencil" class="h-5 w-5 text-emerald-300" />
                            </span>
                            <span>Kurasi rekomendasi bacaan mingguan untuk siswa.</span>
                        </div>
                    </li>
                </ul>
                @break

                @default
                <h4 class="text-sm font-semibold text-slate-200">Agenda anggota</h4>
                <ul class="mt-4 grid gap-3 text-sm text-slate-300 sm:grid-cols-2">
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-violet-500/15">
                                <x-icon name="target" class="h-5 w-5 text-violet-300" />
                            </span>
                            <span>Lanjutkan bacaan yang sedang dipinjam dan catat insight penting.</span>
                        </div>
                    </li>
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-violet-500/15">
                                <x-icon name="sparkles" class="h-5 w-5 text-violet-300" />
                            </span>
                            <span>Jelajahi kategori populer untuk menemukan referensi baru.</span>
                        </div>
                    </li>
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-violet-500/15">
                                <x-icon name="mail" class="h-5 w-5 text-violet-300" />
                            </span>
                            <span>Pantau kotak masuk untuk pengingat jatuh tempo otomatis.</span>
                        </div>
                    </li>
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-violet-500/15">
                                <x-icon name="pen" class="h-5 w-5 text-violet-300" />
                            </span>
                            <span>Buat daftar bacaan pribadi dan rencanakan target literasi.</span>
                        </div>
                    </li>
                </ul>
                @endswitch
            </div>
        </div>

        <aside class="space-y-6">
            <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
                <h3 class="text-lg font-semibold text-white">Integrasi Cepat</h3>
                <p class="mt-2 text-sm text-slate-400">
                    Hubungkan dashboard dengan aplikasi lain menggunakan layanan terintegrasi yang tersedia.
                </p>
                <ul class="mt-4 space-y-3 text-xs text-slate-300">
                    <li class="rounded-lg border border-white/10 bg-white/5 p-3">Daftar buku</li>
                    <li class="rounded-lg border border-white/10 bg-white/5 p-3">Daftar kategori</li>
                    <li class="rounded-lg border border-white/10 bg-white/5 p-3">Catat peminjaman baru</li>
                </ul>
            </div>

            <div class="rounded-2xl border border-white/10 bg-gradient-to-br from-sky-500/20 via-sky-500/5 to-transparent p-6">
                <h3 class="text-lg font-semibold text-white">Tips Produktif</h3>
                <ul class="mt-4 space-y-3 text-sm text-slate-200">
                    <li class="flex items-start gap-3">
                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-sky-500/15">
                            <x-icon name="calendar" class="h-4 w-4 text-sky-300" />
                        </span>
                        <span>Jadwalkan reminder otomatis untuk jatuh tempo peminjaman.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-sky-500/15">
                            <x-icon name="search" class="h-4 w-4 text-sky-300" />
                        </span>
                        <span>Gunakan filter kategori untuk pencarian koleksi yang lebih cepat.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-sky-500/15">
                            <x-icon name="handshake" class="h-4 w-4 text-sky-300" />
                        </span>
                        <span>Ajak siswa berbagi review bacaan untuk meningkatkan engagement.</span>
                    </li>
                </ul>
            </div>
        </aside>
    </section>
</div>
@endsection