<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpus Digital | Perpustakaan Masa Kini</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 text-slate-100">
    <header class="relative isolate overflow-hidden bg-[#061534]">
        <div class="absolute inset-y-0 right-0 -z-10 hidden w-1/2 bg-[url('/images/library-hero.svg')] bg-cover bg-right-top opacity-70 lg:block"></div>
        <div class="absolute inset-x-0 top-0 -z-10 h-full bg-[#061534]"></div>

        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3 text-sm font-semibold">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-white/10">
                    <x-icon name="book-open" class="h-6 w-6 text-sky-200" />
                </span>
                <span>Perpus Digital</span>
            </a>
            <nav class="hidden items-center gap-8 text-sm font-medium text-slate-200 md:flex">
                <a href="#features" class="transition hover:text-white">Fitur</a>
                <a href="#stats" class="transition hover:text-white">Statistik</a>
                <a href="#testimonials" class="transition hover:text-white">Testimoni</a>
                <a href="#faq" class="transition hover:text-white">FAQ</a>
            </nav>
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="hidden rounded-xl border border-white/20 px-4 py-2 text-sm font-semibold text-slate-100 transition hover:bg-white/10 md:inline-flex">
                    Masuk
                </a>
                <a href="{{ route('login') }}" class="rounded-xl bg-white px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-slate-100">
                    Mulai Sekarang
                </a>
            </div>
        </div>

        <div class="mx-auto flex max-w-6xl flex-col gap-12 px-6 pb-24 pt-10 lg:flex-row lg:items-center">
            <div class="relative overflow-hidden rounded-3xl bg-[#061534] px-6 py-8 lg:w-1/2">
                <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 bg-[url('/images/library-hero.svg')] bg-contain bg-right-top bg-no-repeat opacity-30 mix-blend-screen"></div>
                <p class="text-sm uppercase tracking-[0.35em] text-sky-200">Perpustakaan 4.0</p>
                <h1 class="mt-6 text-4xl font-bold leading-tight text-white sm:text-5xl">
                    Digitalisasi Perpustakaan untuk Pengalaman Literasi yang Lebih Personal
                </h1>
                <p class="mt-6 text-lg text-slate-200">
                    Perpus Digital menghadirkan platform modern untuk mengelola koleksi, peminjaman, dan keterlibatan siswa.
                    Pantau data real-time, kurasi referensi, dan berikan layanan terbaik hanya dalam beberapa klik.
                </p>
                <div class="mt-8 flex flex-col gap-4 sm:flex-row">
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl bg-sky-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-sky-500/30 transition hover:bg-sky-400">
                        Masuk & Jelajahi Dashboard
                    </a>
                    <a href="#features" class="inline-flex items-center justify-center rounded-xl border border-white/20 px-6 py-3 text-sm font-semibold text-slate-100 transition hover:bg-white/10">
                        Lihat fitur unggulan
                    </a>
                </div>

                <dl class="mt-12 grid gap-8 sm:grid-cols-3" id="stats">
                    <div>
                        <dt class="text-xs uppercase tracking-widest text-sky-200">Koleksi</dt>
                        <dd class="mt-2 text-3xl font-semibold text-white">{{ number_format($stats['bookCount']) }}</dd>
                        <p class="mt-1 text-xs text-slate-300">Buku fisik & digital</p>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-widest text-sky-200">Kategori</dt>
                        <dd class="mt-2 text-3xl font-semibold text-white">{{ number_format($stats['categoryCount']) }}</dd>
                        <p class="mt-1 text-xs text-slate-300">Kurikulum & minat baca</p>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-widest text-sky-200">Peminjaman aktif</dt>
                        <dd class="mt-2 text-3xl font-semibold text-white">{{ number_format($stats['activeBorrowings']) }}</dd>
                        <p class="mt-1 text-xs text-slate-300">Dipantau real-time</p>
                    </div>
                </dl>
            </div>

            <div class="lg:w-1/2">
                <div class="relative isolate overflow-hidden rounded-[2rem] border border-white/10 bg-white/5 p-8 shadow-[0_40px_80px_-40px_rgba(14,165,233,0.45)]">
                    <div class="absolute -right-14 top-10 h-32 w-32 rounded-full bg-sky-500/50 blur-3xl"></div>
                    <div class="absolute -bottom-16 left-1/2 h-40 w-40 -translate-x-1/2 rounded-full bg-indigo-500/40 blur-3xl"></div>

                    <div class="relative space-y-6 text-sm text-slate-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs uppercase tracking-widest text-sky-200">Dashboard realtime</p>
                                <p class="text-lg font-semibold text-white">Insight koleksi & peminjaman</p>
                            </div>
                            <span class="rounded-full bg-sky-500/20 px-3 py-1 text-xs font-semibold text-sky-200">Live</span>
                        </div>

                        <div class="grid gap-4 rounded-2xl border border-white/10 bg-slate-900/60 p-4">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-300">Top kategori hari ini</span>
                                <span class="font-semibold text-white">Sains Terapan</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-300">Pengunjung aktif</span>
                                <span class="font-semibold text-white">24 Siswa</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-300">Rata-rata durasi baca</span>
                                <span class="font-semibold text-white">36 menit</span>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-4">
                            <p class="text-xs uppercase tracking-widest text-sky-200">Rekomendasi AI</p>
                            <ul class="mt-3 space-y-2 text-sm text-slate-300">
                                <li>• Kurikulum Merdeka - Referensi guru & siswa</li>
                                <li>• Literasi Digital - Seri penguatan karakter</li>
                                <li>• Kewirausahaan Muda - Ebook interaktif</li>
                            </ul>
                            <p class="mt-4 text-xs text-slate-400">Integrasi dengan API memudahkan pengayaan konten dari platform eksternal.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl space-y-24 px-6 py-24">
        <section id="features" class="space-y-12">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-xl">
                    <p class="text-sm uppercase tracking-[0.35em] text-sky-200">Modul utama</p>
                    <h2 class="mt-4 text-3xl font-semibold text-white">Semua alat yang Anda butuhkan untuk mengelola perpustakaan modern</h2>
                    <p class="mt-4 text-sm text-slate-300">Optimalkan operasional perpustakaan dengan workflow yang terstruktur dan desain antarmuka yang ramah pengguna.</p>
                </div>
            </div>

            <div class="grid gap-8 md:grid-cols-2">
                <article class="rounded-3xl border border-white/10 bg-white/5 p-8 shadow-lg shadow-sky-500/10">
                    <div class="flex items-center gap-4">
                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-500/20">
                            <x-icon name="layers" class="h-7 w-7 text-sky-200" />
                        </span>
                        <div>
                            <h3 class="text-xl font-semibold text-white">Manajemen Koleksi</h3>
                            <p class="mt-1 text-sm text-slate-300">Kelola stok, kategori, dan status buku dengan validasi otomatis.</p>
                        </div>
                    </div>
                    <ul class="mt-6 space-y-3 text-sm text-slate-300">
                        <li>• Import cepat dari file CSV atau API eksternal.</li>
                        <li>• Label kategori dinamis dengan warna berbeda.</li>
                        <li>• Monitoring stok tersedia & riwayat perubahan.</li>
                    </ul>
                </article>

                <article class="rounded-3xl border border-white/10 bg-white/5 p-8 shadow-lg shadow-rose-500/10">
                    <div class="flex items-center gap-4">
                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-500/20">
                            <x-icon name="lock-closed" class="h-7 w-7 text-rose-200" />
                        </span>
                        <div>
                            <h3 class="text-xl font-semibold text-white">Akses Multi-Peran</h3>
                            <p class="mt-1 text-sm text-slate-300">Admin, petugas, dan anggota memiliki pengalaman dashboard yang dipersonalisasi.</p>
                        </div>
                    </div>
                    <ul class="mt-6 space-y-3 text-sm text-slate-300">
                        <li>• Pengaturan hak akses granular untuk keamanan.</li>
                        <li>• Statistik dan rekomendasi yang relevan per peran.</li>
                        <li>• Log audit aktivitas untuk transparansi operasional.</li>
                    </ul>
                </article>

                <article class="rounded-3xl border border-white/10 bg-white/5 p-8 shadow-lg shadow-emerald-500/10">
                    <div class="flex items-center gap-4">
                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-500/20">
                            <x-icon name="cog" class="h-7 w-7 text-emerald-200" />
                        </span>
                        <div>
                            <h3 class="text-xl font-semibold text-white">Otomatisasi Pintar</h3>
                            <p class="mt-1 text-sm text-slate-300">Pengingat jatuh tempo, penyesuaian stok, dan pelaporan berlangsung otomatis.</p>
                        </div>
                    </div>
                    <ul class="mt-6 space-y-3 text-sm text-slate-300">
                        <li>• Pengingat email & WhatsApp untuk peminjaman telat.</li>
                        <li>• Notifikasi stok kritis kepada petugas.</li>
                        <li>• Laporan PDF siap unduh untuk rapat mingguan.</li>
                    </ul>
                </article>

                <article class="rounded-3xl border border-white/10 bg-white/5 p-8 shadow-lg shadow-violet-500/10">
                    <div class="flex items-center gap-4">
                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-violet-500/20">
                            <x-icon name="globe" class="h-7 w-7 text-violet-200" />
                        </span>
                        <div>
                            <h3 class="text-xl font-semibold text-white">Integrasi & API</h3>
                            <p class="mt-1 text-sm text-slate-300">Gunakan endpoint REST untuk menghubungkan sistem sekolah secara menyeluruh.</p>
                        </div>
                    </div>
                    <ul class="mt-6 space-y-3 text-sm text-slate-300">
                        <li>• Endpoint publik untuk aplikasi mobile dan kiosk.</li>
                        <li>• Webhook untuk sinkronisasi data real-time.</li>
                        <li>• Dokumentasi API siap pakai untuk tim dev.</li>
                    </ul>
                </article>
            </div>
        </section>

        <section id="testimonials" class="rounded-[2.5rem] border border-white/10 bg-gradient-to-br from-white/10 via-white/5 to-transparent p-12">
            <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
                <div class="space-y-6">
                    <p class="text-sm uppercase tracking-[0.35em] text-sky-200">Cerita sukses</p>
                    <h2 class="text-3xl font-semibold text-white">Dipercaya oleh sekolah dan komunitas literasi di seluruh Indonesia</h2>
                    <p class="text-sm text-slate-300">Perpus Digital membantu meningkatkan budaya baca dengan menghadirkan pengalaman yang personal, transparan, dan adaptif terhadap kebutuhan pembelajaran abad 21.</p>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/20 px-5 py-3 text-sm font-semibold text-slate-100 transition hover:bg-white/10">
                        Bergabung sebagai mitra sekolah
                        <span aria-hidden="true">→</span>
                    </a>
                </div>

                <div class="grid gap-6 text-sm text-slate-200">
                    <blockquote class="rounded-3xl border border-white/10 bg-slate-900/60 p-6">
                        <p>“Dashboard Perpus Digital membuat rapat kurikulum jadi lebih berbasis data. Kami bisa mengetahui minat baca siswa per kelas dan menyesuaikannya dengan materi ajar.”</p>
                        <footer class="mt-4 text-xs text-slate-400">- Rina, Kepala Sekolah SMAN 8 Bandung</footer>
                    </blockquote>
                    <blockquote class="rounded-3xl border border-white/10 bg-slate-900/60 p-6">
                        <p>“Sebagai petugas, saya terbantu dengan workflow peminjaman otomatis. Reminder jatuh tempo dan pelacakan stok menghemat banyak waktu.”</p>
                        <footer class="mt-4 text-xs text-slate-400">- Bima, Petugas Perpustakaan</footer>
                    </blockquote>
                </div>
            </div>
        </section>

        <section id="faq" class="space-y-10">
            <div class="max-w-2xl">
                <p class="text-sm uppercase tracking-[0.35em] text-sky-200">Pertanyaan populer</p>
                <h2 class="mt-4 text-3xl font-semibold text-white">Butuh informasi tambahan?</h2>
                <p class="mt-3 text-sm text-slate-300">Berikut jawaban singkat mengenai implementasi Perpus Digital.</p>
            </div>
            <div class="grid gap-6 md:grid-cols-2">
                <article class="rounded-2xl border border-white/10 bg-white/5 p-6">
                    <h3 class="text-lg font-semibold text-white">Bagaimana cara mendapatkan akun?</h3>
                    <p class="mt-3 text-sm text-slate-300">Admin sekolah akan membuatkan akun untuk petugas dan anggota. Gunakan email resmi sekolah untuk keamanan data.</p>
                </article>
                <article class="rounded-2xl border border-white/10 bg-white/5 p-6">
                    <h3 class="text-lg font-semibold text-white">Apakah tersedia mode offline?</h3>
                    <p class="mt-3 text-sm text-slate-300">Aplikasi utama berbasis web, namun kami menyediakan opsi sinkronisasi offline untuk transaksi peminjaman saat jaringan tidak stabil.</p>
                </article>
                <article class="rounded-2xl border border-white/10 bg-white/5 p-6">
                    <h3 class="text-lg font-semibold text-white">Bisakah terhubung ke sistem lain?</h3>
                    <p class="mt-3 text-sm text-slate-300">Ya, manfaatkan endpoint REST bawaan untuk integrasi dengan aplikasi akademik atau mobile sekolah.</p>
                </article>
                <article class="rounded-2xl border border-white/10 bg-white/5 p-6">
                    <h3 class="text-lg font-semibold text-white">Bagaimana dengan pelaporan?</h3>
                    <p class="mt-3 text-sm text-slate-300">Dashboard menyediakan laporan PDF & Excel yang dapat diunduh kapan saja, lengkap dengan grafik dan insight.</p>
                </article>
            </div>
        </section>
    </main>

    <footer class="border-t border-white/10 bg-slate-950/80">
        <div class="mx-auto flex max-w-6xl flex-col gap-6 px-6 py-12 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-3 text-sm text-slate-300">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-white/10">
                    <x-icon name="book-open" class="h-5 w-5 text-sky-200" />
                </span>
                <span>Perpus Digital • Menyalakan budaya baca Indonesia</span>
            </div>
            <div class="text-xs text-slate-500">
                © {{ now()->year }} Perpus Digital
            </div>
        </div>
    </footer>
</body>

</html>