@extends('layouts.dashboard')

@section('title', 'Detail Buku')

@section('content')
@php
$isBlacklisted = $isBlacklisted ?? false;
$averageRating = round($averageRating ?? 0, 1);
$reviewsCount = $reviewsCount ?? 0;
$filledStars = (int) floor($averageRating);
@endphp
<div class="space-y-10">
    <div class="flex flex-col gap-6 lg:flex-row">
        <div class="mx-auto w-full max-w-[12rem] flex-shrink-0">
            <div class="aspect-[3/4] overflow-hidden rounded-3xl border border-white/10 bg-slate-900/80 shadow-2xl shadow-slate-950/40">
                <img src="{{ $book->cover_path ? asset('storage/' . $book->cover_path) : asset('images/cover-placeholder.svg') }}" alt="Cover {{ $book->title }}" class="h-full w-full object-cover">
            </div>
        </div>
        <div class="flex-1 space-y-6">
            <div class="space-y-4">
                <div class="inline-flex items-center gap-2 rounded-full bg-violet-500/10 px-4 py-1 text-xs font-medium text-violet-200">
                    <x-icon name="tag" class="h-3.5 w-3.5" />
                    {{ $book->category->name }}
                </div>
                <h1 class="text-4xl font-bold text-white">{{ $book->title }}</h1>
                <p class="text-lg text-slate-300">Oleh {{ $book->author }}</p>
                <div class="flex flex-wrap items-center gap-3 text-sm text-slate-300">
                    <div class="flex items-center gap-1">
                        @foreach(range(1, 5) as $star)
                        @if($star <= $filledStars)
                            <svg class="h-5 w-5 text-amber-300" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 2.5l2.3 5.58 6.04.44-4.6 3.74 1.45 5.84L12 15.98l-5.19 3.12 1.45-5.84-4.6-3.74 6.04-.44L12 2.5z" />
                            </svg>
                            @else
                            <svg class="h-5 w-5 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path d="M12 2.5l2.3 5.58 6.04.44-4.6 3.74 1.45 5.84L12 15.98l-5.19 3.12 1.45-5.84-4.6-3.74 6.04-.44L12 2.5z" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            @endif
                            @endforeach
                    </div>
                    <span class="font-semibold text-white">{{ number_format($averageRating, 1) }} / 5</span>
                    <span class="text-xs uppercase tracking-widest text-slate-400">{{ $reviewsCount }} ulasan</span>
                </div>
                <dl class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs uppercase tracking-widest text-slate-400">Penerbit</dt>
                        <dd class="text-sm text-slate-100">{{ $book->publisher ?: 'Belum ada data' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-widest text-slate-400">Tahun Terbit</dt>
                        <dd class="text-sm text-slate-100">{{ $book->published_year ?: 'Belum ada data' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-widest text-slate-400">ISBN</dt>
                        <dd class="text-sm font-mono text-slate-100">{{ $book->isbn }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-widest text-slate-400">Stok Saat Ini</dt>
                        <dd class="text-sm text-slate-100">{{ $book->stock > 0 ? $book->stock . ' eksemplar' : 'Stok habis' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="space-y-3 rounded-3xl border border-white/10 bg-slate-900/70 p-6 text-sm leading-relaxed text-slate-200">
                <h2 class="text-lg font-semibold text-white">Sinopsis</h2>
                <p>{{ $book->description ?: 'Belum ada deskripsi yang tersedia untuk buku ini.' }}</p>
            </div>

            @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const groups = document.querySelectorAll('[data-rating-group]');

                    groups.forEach((group) => {
                        const labels = Array.from(group.querySelectorAll('[data-rating-value]'));
                        let currentValue = parseInt(group.dataset.initialRating || '0', 10);

                        if (Number.isNaN(currentValue)) {
                            currentValue = 0;
                        }

                        const updateStars = (value) => {
                            labels.forEach((label) => {
                                const star = label.querySelector('.rating-star');
                                if (!star) {
                                    return;
                                }

                                const labelValue = parseInt(label.dataset.ratingValue || '0', 10);
                                if (labelValue <= value) {
                                    star.classList.add('text-amber-300');
                                    star.classList.remove('text-slate-600');
                                } else {
                                    star.classList.add('text-slate-600');
                                    star.classList.remove('text-amber-300');
                                }
                            });
                        };

                        updateStars(currentValue);

                        labels.forEach((label) => {
                            const radio = label.querySelector('input[type="radio"]');
                            const labelValue = parseInt(label.dataset.ratingValue || '0', 10);

                            label.addEventListener('mouseenter', () => updateStars(labelValue));
                            label.addEventListener('mouseleave', () => updateStars(currentValue));

                            if (radio) {
                                radio.addEventListener('change', () => {
                                    currentValue = labelValue;
                                    group.dataset.ratingValue = String(currentValue);
                                    updateStars(currentValue);
                                });

                                radio.addEventListener('focus', () => updateStars(labelValue));
                                radio.addEventListener('blur', () => updateStars(currentValue));
                            }
                        });

                        group.addEventListener('mouseleave', () => updateStars(currentValue));
                    });
                });
            </script>
            @endpush

            <div class="rounded-3xl border border-slate-800 bg-slate-900/60 p-6">
                <h2 class="text-lg font-semibold text-white">Ajukan Peminjaman</h2>
                <p class="mt-2 text-sm text-slate-300">Isi catatan singkat jika diperlukan lalu kirim permintaan. Admin akan menerima notifikasi dan menghubungi kamu ketika peminjaman disetujui.</p>

                @if(session('success'))
                <div class="mt-4 rounded-2xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm text-emerald-200">
                    {{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="mt-4 rounded-2xl border border-rose-500/20 bg-rose-500/10 p-4 text-sm text-rose-200">
                    {{ session('error') }}
                </div>
                @endif

                @if(session('info'))
                <div class="mt-4 rounded-2xl border border-sky-500/20 bg-sky-500/10 p-4 text-sm text-sky-200">
                    {{ session('info') }}
                </div>
                @endif

                @if($isBlacklisted)
                <div class="mt-4 rounded-2xl border border-rose-500/20 bg-rose-500/10 p-4 text-sm text-rose-200">
                    Akun kamu sedang diblacklist sehingga tidak dapat mengajukan peminjaman buku. Silakan hubungi admin untuk bantuan lebih lanjut.
                </div>
                @elseif($pendingRequest)
                <div class="mt-4 rounded-2xl border border-amber-500/20 bg-amber-500/10 p-4 text-sm text-amber-200">
                    Permintaan peminjaman kamu untuk buku ini sedang diproses admin sejak {{ $pendingRequest->created_at->translatedFormat('d F Y H:i') }}.
                </div>
                @else
                <form method="POST" action="{{ route('books.catalog.borrow', $book) }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="note" class="block text-sm font-medium text-slate-200">Catatan (opsional)</label>
                        <textarea id="note" name="note" rows="3" class="mt-2 w-full rounded-xl border border-white/10 bg-slate-950/80 px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40" placeholder="Tulis pesan untuk admin, misalnya jadwal pengambilan atau kebutuhan khusus."></textarea>
                    </div>
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-sky-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-sky-500/30 transition hover:bg-sky-400 {{ $book->stock < 1 ? 'pointer-events-none opacity-60' : '' }}" {{ $book->stock < 1 ? 'disabled' : '' }}>
                        <x-icon name="bookmark" class="h-4 w-4" />
                        Ajukan Peminjaman
                    </button>
                </form>
                @endif
            </div>
            <div class="rounded-3xl border border-white/10 bg-slate-900/60 p-6 space-y-6">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <h2 class="text-lg font-semibold text-white">Ulasan Anggota</h2>
                    <span class="text-xs uppercase tracking-widest text-slate-400">{{ $reviewsCount }} ulasan</span>
                </div>

                @if(session('review_success'))
                <div class="rounded-2xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm text-emerald-200">
                    {{ session('review_success') }}
                </div>
                @endif

                @if(session('review_error'))
                <div class="rounded-2xl border border-rose-500/20 bg-rose-500/10 p-4 text-sm text-rose-200">
                    {{ session('review_error') }}
                </div>
                @endif

                @if($canReview)
                <form method="POST" action="{{ route('books.catalog.review', $book) }}" class="space-y-4">
                    @csrf
                    <div class="space-y-2">
                        <p class="text-sm font-medium text-slate-200">Penilaian kamu</p>
                        <div class="flex items-center gap-2" data-rating-group data-initial-rating="{{ (int) old('rating', $userReview->rating ?? 0) }}">
                            @foreach(range(1, 5) as $value)
                            <label class="cursor-pointer" data-rating-value="{{ $value }}">
                                <input type="radio" name="rating" value="{{ $value }}" class="sr-only" {{ (int) old('rating', $userReview->rating ?? 0) === $value ? 'checked' : '' }}>
                                <svg class="h-8 w-8 rating-star text-slate-600 transition" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M12 2.5l2.3 5.58 6.04.44-4.6 3.74 1.45 5.84L12 15.98l-5.19 3.12 1.45-5.84-4.6-3.74 6.04-.44L12 2.5z" />
                                </svg>
                            </label>
                            @endforeach
                        </div>
                        @error('rating')
                        <p class="text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="comment" class="block text-sm font-medium text-slate-200">Ulasan (opsional)</label>
                        <textarea id="comment" name="comment" rows="4" class="mt-2 w-full rounded-xl border border-white/10 bg-slate-950/80 px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40" placeholder="Bagikan pengalaman kamu dengan buku ini.">{{ old('comment', $userReview->comment ?? '') }}</textarea>
                        @error('comment')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-amber-500 px-5 py-2 text-sm font-semibold text-slate-900 shadow-lg shadow-amber-500/30 transition hover:bg-amber-400">
                            <x-icon name="sparkle" class="h-4 w-4" />
                            Simpan Ulasan
                        </button>
                        @if($userReview)
                        <span class="text-xs text-slate-400">Perubahan akan memperbarui ulasan kamu sebelumnya.</span>
                        @endif
                    </div>
                </form>
                @elseif($isBlacklisted)
                <div class="rounded-2xl border border-rose-500/20 bg-rose-500/10 p-4 text-sm text-rose-200">
                    Akun kamu sedang diblacklist sehingga tidak dapat memberikan ulasan.
                </div>
                @else
                <div class="rounded-2xl border border-white/10 bg-slate-800/50 p-4 text-sm text-slate-300">
                    @auth
                    Hanya anggota yang dapat memberikan ulasan pada buku.
                    @else
                    Masuk sebagai anggota untuk memberikan ulasan.
                    @endauth
                </div>
                @endif

                <div class="space-y-4">
                    @forelse($reviews as $review)
                    <article class="rounded-2xl border border-white/10 bg-slate-900/70 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-white">{{ $review->user->name }}</p>
                                <p class="text-xs text-slate-400">{{ $review->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="flex items-center gap-1">
                                @foreach(range(1, 5) as $star)
                                @if($star <= $review->rating)
                                    <svg class="h-4 w-4 text-amber-300" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M12 2.5l2.3 5.58 6.04.44-4.6 3.74 1.45 5.84L12 15.98l-5.19 3.12 1.45-5.84-4.6-3.74 6.04-.44L12 2.5z" />
                                    </svg>
                                    @else
                                    <svg class="h-4 w-4 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path d="M12 2.5l2.3 5.58 6.04.44-4.6 3.74 1.45 5.84L12 15.98l-5.19 3.12 1.45-5.84-4.6-3.74 6.04-.44L12 2.5z" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    @endif
                                    @endforeach
                            </div>
                        </div>
                        @if($review->comment)
                        <p class="mt-3 text-sm text-slate-300">{{ $review->comment }}</p>
                        @endif
                    </article>
                    @empty
                    <div class="rounded-2xl border border-dashed border-white/10 bg-slate-900/40 p-6 text-center text-sm text-slate-400">
                        Belum ada ulasan untuk buku ini.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @if($relatedBooks->isNotEmpty())
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-white">Buku lain di kategori {{ $book->category->name }}</h2>
            <a href="{{ route('books.catalog') }}" class="text-sm font-semibold text-sky-300 transition hover:text-sky-200">Lihat semua</a>
        </div>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($relatedBooks as $related)
            <article class="group flex h-full flex-col overflow-hidden rounded-3xl border border-white/10 bg-slate-900/70 shadow-lg shadow-slate-950/40 transition hover:border-sky-500/40 hover:shadow-sky-500/20">
                <div class="relative h-44 w-full overflow-hidden bg-slate-800/60">
                    <img src="{{ $related->cover_path ? asset('storage/' . $related->cover_path) : asset('images/cover-placeholder.svg') }}" alt="Cover {{ $related->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                </div>
                <div class="flex flex-1 flex-col gap-3 p-5">
                    <h3 class="text-lg font-semibold text-white">
                        <a href="{{ route('books.catalog.show', $related) }}" class="transition hover:text-sky-300">
                            {{ $related->title }}
                        </a>
                    </h3>
                    <p class="text-xs uppercase tracking-widest text-slate-400">{{ $related->author }}</p>
                    <div class="mt-auto inline-flex items-center gap-2 text-xs text-slate-400">
                        <x-icon name="check-circle" class="h-3.5 w-3.5 {{ $related->stock > 0 ? 'text-emerald-300' : 'text-rose-300' }}" />
                        {{ $related->stock > 0 ? 'Tersedia' : 'Stok habis' }}
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection