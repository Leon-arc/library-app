@extends('layouts.dashboard', ['title' => 'Dashboard'])

@section('content')
<div class="space-y-12">
    <section class="rounded-3xl border border-white/10 bg-white/5 p-8 shadow-xl shadow-sky-500/10 backdrop-blur">
        <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-widest text-sky-300">Selamat datang kembali</p>
                <h1 class="mt-2 text-3xl font-bold text-white md:text-4xl">
                    Halo, {{ $user->name }} 👋
                </h1>
                <p class="mt-4 max-w-2xl text-sm text-slate-300 md:text-base">
                    Kelola ekosistem perpustakaan digital dengan mudah. Pantau koleksi, kategori, dan aktivitas peminjaman
                    dalam satu dashboard yang responsif dengan dukungan data waktu nyata.
                </p>
            </div>
            <div class="flex items-center gap-4 rounded-2xl border border-white/10 bg-slate-900/70 p-6">
                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-sky-500/20 text-2xl">⚡</div>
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
                    <span class="text-4xl">📘</span>
                </div>
                <p class="mt-3 text-xs text-slate-400">Jumlah keseluruhan koleksi yang tersedia di sistem.</p>
            </article>

            <article class="group relative overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br from-emerald-500/20 via-emerald-500/10 to-transparent p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-300">Buku Tersedia</p>
                        <p class="mt-2 text-3xl font-semibold text-white">{{ number_format($metrics['availableBooks']) }}</p>
                    </div>
                    <span class="text-4xl">✅</span>
                </div>
                <p class="mt-3 text-xs text-slate-400">Ketersediaan terkini yang bisa segera dipinjam.</p>
            </article>

            <article class="group relative overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br from-violet-500/20 via-violet-500/10 to-transparent p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-300">Kategori</p>
                        <p class="mt-2 text-3xl font-semibold text-white">{{ number_format($metrics['categories']) }}</p>
                    </div>
                    <span class="text-4xl">🏷️</span>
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
                        ✅ Audit keamanan & pemeriksaan log aktivitas pengguna.
                    </li>
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        👥 Evaluasi hak akses peran dan distribusi akun.
                    </li>
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        📊 Unduh laporan peminjaman bulanan untuk pimpinan.
                    </li>
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        ⚙️ Sesuaikan konfigurasi sistem & integrasi API.
                    </li>
                </ul>
                @break

                @case('librarian')
                <h4 class="text-sm font-semibold text-slate-200">Prioritas petugas</h4>
                <ul class="mt-4 grid gap-3 text-sm text-slate-300 sm:grid-cols-2">
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        🆕 Tambahkan koleksi terbaru untuk semester ini.
                    </li>
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        📦 Lakukan pendataan stok dan kondisi fisik buku.
                    </li>
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        🔔 Hubungi anggota yang terlambat mengembalikan buku.
                    </li>
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        📝 Kurasi rekomendasi bacaan mingguan untuk siswa.
                    </li>
                </ul>
                @break

                @default
                <h4 class="text-sm font-semibold text-slate-200">Agenda anggota</h4>
                <ul class="mt-4 grid gap-3 text-sm text-slate-300 sm:grid-cols-2">
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        🎯 Lanjutkan bacaan yang sedang dipinjam dan catat insight penting.
                    </li>
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        🌟 Jelajahi kategori populer untuk menemukan referensi baru.
                    </li>
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        📬 Pantau kotak masuk untuk pengingat jatuh tempo otomatis.
                    </li>
                    <li class="rounded-lg border border-white/10 bg-slate-900/60 p-3">
                        ✍️ Buat daftar bacaan pribadi dan rencanakan target literasi.
                    </li>
                </ul>
                @endswitch
            </div>
        </div>

        <aside class="space-y-6">
            <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
                <h3 class="text-lg font-semibold text-white">Integrasi Cepat</h3>
                <p class="mt-2 text-sm text-slate-400">
                    Hubungkan dashboard dengan aplikasi lain menggunakan endpoint API yang tersedia.
                </p>
                <ul class="mt-4 space-y-2 text-xs text-slate-300">
                    <li class="rounded-lg border border-white/10 bg-white/5 p-3 font-mono">GET /api/books</li>
                    <li class="rounded-lg border border-white/10 bg-white/5 p-3 font-mono">GET /api/categories</li>
                    <li class="rounded-lg border border-white/10 bg-white/5 p-3 font-mono">POST /api/borrowings</li>
                </ul>
            </div>

            <div class="rounded-2xl border border-white/10 bg-gradient-to-br from-sky-500/20 via-sky-500/5 to-transparent p-6">
                <h3 class="text-lg font-semibold text-white">Tips Produktif</h3>
                <ul class="mt-4 space-y-3 text-sm text-slate-200">
                    <li>📆 Jadwalkan reminder otomatis untuk jatuh tempo peminjaman.</li>
                    <li>🔎 Gunakan filter kategori untuk pencarian koleksi yang lebih cepat.</li>
                    <li>🤝 Ajak siswa berbagi review bacaan untuk meningkatkan engagement.</li>
                </ul>
            </div>
        </aside>
    </section>
</div>
@endsection