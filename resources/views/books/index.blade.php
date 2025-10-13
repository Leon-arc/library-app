@extends('layouts.dashboard')

@section('title', 'Kelola Buku')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Kelola Buku</h1>
            <p class="mt-2 text-sm text-slate-300">Tambah, edit, atau hapus koleksi perpustakaan</p>
        </div>
        <button onclick="openCreateModal()"
            class="inline-flex items-center gap-2 rounded-xl bg-sky-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-sky-500/30 transition hover:bg-sky-400">
            <x-icon name="sparkle" class="h-5 w-5" />
            Tambah Buku Baru
        </button>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
    <div class="rounded-2xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm text-emerald-200">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="rounded-2xl border border-rose-500/20 bg-rose-500/10 p-4 text-sm text-rose-200">
        {{ session('error') }}
    </div>
    @endif

    <!-- Stats -->
    <div class="grid gap-6 sm:grid-cols-3">
        <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-sky-500/20">
                    <x-icon name="book-open" class="h-5 w-5 text-sky-300" />
                </span>
                <div>
                    <p class="text-xs uppercase tracking-widest text-slate-400">Total Koleksi</p>
                    <p class="text-2xl font-semibold text-white">{{ $summary['total_books'] }}</p>
                </div>
            </div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500/20">
                    <x-icon name="check-circle" class="h-5 w-5 text-emerald-300" />
                </span>
                <div>
                    <p class="text-xs uppercase tracking-widest text-slate-400">Stok Tersedia</p>
                    <p class="text-2xl font-semibold text-white">{{ $summary['total_stock'] }}</p>
                </div>
            </div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-violet-500/20">
                    <x-icon name="tag" class="h-5 w-5 text-violet-300" />
                </span>
                <div>
                    <p class="text-xs uppercase tracking-widest text-slate-400">Kategori</p>
                    <p class="text-2xl font-semibold text-white">{{ $categories->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-4">
            <p class="text-xs uppercase tracking-widest text-slate-400">Tersedia</p>
            <p class="mt-2 text-xl font-semibold text-emerald-300">{{ $summary['available'] }}</p>
        </div>
        <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-4">
            <p class="text-xs uppercase tracking-widest text-slate-400">Stok Rendah (&le;3)</p>
            <p class="mt-2 text-xl font-semibold text-amber-300">{{ $summary['low_stock'] }}</p>
        </div>
        <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-4">
            <p class="text-xs uppercase tracking-widest text-slate-400">Stok Habis</p>
            <p class="mt-2 text-xl font-semibold text-rose-300">{{ $summary['out_of_stock'] }}</p>
        </div>
    </div>

    <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
        <form method="GET" action="{{ route('books.index.web') }}" class="grid gap-4 md:grid-cols-12">
            <div class="md:col-span-4">
                <label for="search" class="block text-xs font-semibold uppercase tracking-widest text-slate-400">Cari Buku</label>
                <div class="relative mt-2">
                    <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3 top-3 h-5 w-5 text-slate-500" />
                    <input type="text" id="search" name="q" value="{{ $search }}" placeholder="Judul, penulis, ISBN"
                        class="w-full rounded-xl border border-white/10 bg-slate-800/70 py-2.5 pl-9 pr-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40">
                </div>
            </div>
            <div class="md:col-span-3">
                <label for="category" class="block text-xs font-semibold uppercase tracking-widest text-slate-400">Kategori</label>
                <select id="category" name="category" class="mt-2 w-full rounded-xl border border-white/10 bg-slate-800/70 py-2.5 px-3 text-sm text-white focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40">
                    <option value="all" {{ $selectedCategory === 'all' ? 'selected' : '' }}>Semua Kategori</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) $selectedCategory === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label for="availability" class="block text-xs font-semibold uppercase tracking-widest text-slate-400">Status</label>
                <select id="availability" name="availability" class="mt-2 w-full rounded-xl border border-white/10 bg-slate-800/70 py-2.5 px-3 text-sm text-white focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40">
                    <option value="all" {{ $availability === 'all' ? 'selected' : '' }}>Semua</option>
                    <option value="available" {{ $availability === 'available' ? 'selected' : '' }}>Tersedia</option>
                    <option value="low-stock" {{ $availability === 'low-stock' ? 'selected' : '' }}>Stok Rendah (&le;3)</option>
                    <option value="out-of-stock" {{ $availability === 'out-of-stock' ? 'selected' : '' }}>Stok Habis</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label for="sort" class="block text-xs font-semibold uppercase tracking-widest text-slate-400">Urutkan</label>
                <select id="sort" name="sort" class="mt-2 w-full rounded-xl border border-white/10 bg-slate-800/70 py-2.5 px-3 text-sm text-white focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40">
                    <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="title_asc" {{ $sort === 'title_asc' ? 'selected' : '' }}>Judul A-Z</option>
                    <option value="title_desc" {{ $sort === 'title_desc' ? 'selected' : '' }}>Judul Z-A</option>
                    <option value="stock_desc" {{ $sort === 'stock_desc' ? 'selected' : '' }}>Stok Terbanyak</option>
                    <option value="stock_asc" {{ $sort === 'stock_asc' ? 'selected' : '' }}>Stok Tersedikit</option>
                </select>
            </div>
            <div class="md:col-span-1 flex items-end">
                <div class="flex w-full items-center justify-end gap-2">
                    <a href="{{ route('books.index.web') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 px-4 py-2 text-xs font-semibold text-slate-200 transition hover:bg-slate-800/70">
                        Reset
                    </a>
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-sky-500 px-4 py-2 text-xs font-semibold text-white shadow-lg shadow-sky-500/30 transition hover:bg-sky-400">
                        Terapkan
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Books Table -->
    <div class="overflow-hidden rounded-2xl border border-white/10 bg-slate-900/60">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="border-b border-white/10 bg-slate-900/80">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-300">Cover</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-300">Buku</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-300">Penulis</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-300">Kategori</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-300">ISBN</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-300">Stok</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-300">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($books as $book)
                    <tr class="transition hover:bg-white/5">
                        <td class="px-6 py-4">
                            <div class="flex justify-center">
                                <div class="h-24 w-16 overflow-hidden rounded-lg border border-white/10 bg-slate-800/60 shadow-inner">
                                    @if($book->cover_path)
                                    <img src="{{ asset('storage/' . $book->cover_path) }}" alt="Cover {{ $book->title }}" class="h-full w-full object-cover">
                                    @else
                                    <img src="{{ asset('images/cover-placeholder.svg') }}" alt="Cover placeholder" class="h-full w-full object-cover">
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div>
                                <p class="font-medium text-white">{{ $book->title }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-300">{{ $book->author }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center rounded-full bg-violet-500/10 px-3 py-1 text-xs font-medium text-violet-200">
                                {{ $book->category->name }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm font-mono text-slate-300">{{ $book->isbn }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1 text-sm font-semibold {{ $book->stock > 0 ? 'text-emerald-300' : 'text-rose-300' }}">
                                {{ $book->stock }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" data-book-id="{{ $book->id }}"
                                    class="js-edit-book rounded-lg bg-sky-500/20 px-3 py-1.5 text-xs font-medium text-sky-200 transition hover:bg-sky-500/30">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('books.destroy.web', $book) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus buku ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="rounded-lg bg-rose-500/20 px-3 py-1.5 text-xs font-medium text-rose-200 transition hover:bg-rose-500/30">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-400">
                            Belum ada buku dalam koleksi. Klik tombol "Tambah Buku Baru" untuk memulai.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($books->hasPages())
        <div class="border-t border-white/10 bg-slate-900/80 px-6 py-4">
            {{ $books->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Create/Edit Modal -->
@php
$bookItems = $books->items();
$bookStoreRoute = route('books.store.web');
@endphp
<div id="bookModal" class="fixed inset-0 z-50 hidden items-start justify-center overflow-y-auto bg-slate-950/80 p-4 backdrop-blur-sm sm:items-center">
    <div class="w-full max-w-2xl rounded-3xl border border-white/10 bg-slate-900 p-6 shadow-2xl sm:p-8 max-h-[calc(100vh-3rem)] overflow-y-auto">
        <div class="mb-6 flex items-start justify-between">
            <div>
                <h2 id="modalTitle" class="text-2xl font-semibold text-white">Tambah Buku Baru</h2>
                <p class="mt-1 text-sm text-slate-300">Lengkapi informasi buku yang akan ditambahkan</p>
            </div>
            <button onclick="closeModal()" class="rounded-lg p-2 text-slate-400 transition hover:bg-white/10 hover:text-white">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="bookForm" method="POST" enctype="multipart/form-data" class="space-y-5" data-mode="create" data-current-cover="">
            @csrf
            <input type="hidden" id="formMethod" name="_method" value="">
            <input type="hidden" id="remove_cover" name="remove_cover" value="0">

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="title" class="block text-sm font-medium text-slate-200">Judul Buku</label>
                    <input type="text" id="title" name="title" required
                        class="mt-2 w-full rounded-xl border border-white/10 bg-slate-950/80 px-4 py-2.5 text-sm text-white placeholder:text-slate-500 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40">
                </div>

                <div>
                    <label for="author" class="block text-sm font-medium text-slate-200">Penulis</label>
                    <input type="text" id="author" name="author" required
                        class="mt-2 w-full rounded-xl border border-white/10 bg-slate-950/80 px-4 py-2.5 text-sm text-white placeholder:text-slate-500 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40">
                </div>

                <div>
                    <label for="publisher" class="block text-sm font-medium text-slate-200">Penerbit</label>
                    <input type="text" id="publisher" name="publisher" required
                        class="mt-2 w-full rounded-xl border border-white/10 bg-slate-950/80 px-4 py-2.5 text-sm text-white placeholder:text-slate-500 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40">
                </div>

                <div>
                    <label for="published_year" class="block text-sm font-medium text-slate-200">Tahun Terbit</label>
                    <input type="number" id="published_year" name="published_year" required min="1900" max="{{ date('Y') + 1 }}"
                        class="mt-2 w-full rounded-xl border border-white/10 bg-slate-950/80 px-4 py-2.5 text-sm text-white placeholder:text-slate-500 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40">
                </div>

                <div>
                    <label for="isbn" class="block text-sm font-medium text-slate-200">ISBN</label>
                    <input type="text" id="isbn" name="isbn" required
                        class="mt-2 w-full rounded-xl border border-white/10 bg-slate-950/80 px-4 py-2.5 text-sm font-mono text-white placeholder:text-slate-500 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40">
                </div>

                <div>
                    <label for="category_id" class="block text-sm font-medium text-slate-200">Kategori</label>
                    <select id="category_id" name="category_id" required
                        class="mt-2 w-full rounded-xl border border-white/10 bg-slate-950/80 px-4 py-2.5 text-sm text-white focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40">
                        <option value="">Pilih kategori</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="stock" class="block text-sm font-medium text-slate-200">Jumlah Stok</label>
                    <input type="number" id="stock" name="stock" required min="0"
                        class="mt-2 w-full rounded-xl border border-white/10 bg-slate-950/80 px-4 py-2.5 text-sm text-white placeholder:text-slate-500 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40">
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="block text-sm font-medium text-slate-200">Deskripsi (opsional)</label>
                    <textarea id="description" name="description" rows="3"
                        class="mt-2 w-full rounded-xl border border-white/10 bg-slate-950/80 px-4 py-2.5 text-sm text-white placeholder:text-slate-500 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40"></textarea>
                </div>

                <div class="sm:col-span-2">
                    <label for="cover" class="block text-sm font-medium text-slate-200">Cover Buku</label>
                    <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-center">
                        <div class="flex h-32 w-24 items-center justify-center overflow-hidden rounded-xl border border-white/10 bg-slate-950/60">
                            <img id="coverPreview" src="{{ asset('images/cover-placeholder.svg') }}" alt="Preview cover buku" class="h-full w-full object-cover" data-placeholder="{{ asset('images/cover-placeholder.svg') }}">
                        </div>
                        <div class="flex-1 space-y-2">
                            <input type="file" id="cover" name="cover" accept="image/*"
                                class="block w-full cursor-pointer rounded-xl border border-white/10 bg-slate-950/80 px-4 py-2 text-sm text-white file:mr-4 file:rounded-lg file:border-0 file:bg-sky-500 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-sky-400 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/40">
                            <p class="text-xs text-slate-400">Format gambar JPG, PNG, atau WEBP dengan ukuran maksimal 2MB.</p>
                            <button type="button" id="removeCoverButton" class="hidden items-center gap-2 text-xs font-semibold text-rose-300 transition hover:text-rose-200">
                                <x-icon name="trash" class="h-3.5 w-3.5" />
                                Hapus cover
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex gap-3 pt-4">
                <button type="button" onclick="closeModal()"
                    class="flex-1 rounded-xl border border-white/20 px-4 py-2.5 text-sm font-semibold text-slate-200 transition hover:bg-white/10">
                    Batal
                </button>
                <button type="submit"
                    class="flex-1 rounded-xl bg-sky-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-sky-500/30 transition hover:bg-sky-400">
                    Simpan Buku
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const books = <?php echo \Illuminate\Support\Js::from($bookItems); ?>;
    const storeRoute = <?php echo \Illuminate\Support\Js::from($bookStoreRoute); ?>;
    const storageBaseUrl = <?php echo \Illuminate\Support\Js::from(rtrim(asset('storage'), '/')); ?>;
    const coverPlaceholder = <?php echo \Illuminate\Support\Js::from(asset('images/cover-placeholder.svg')); ?>;

    const bookModal = document.getElementById('bookModal');
    const bookForm = document.getElementById('bookForm');
    const modalTitle = document.getElementById('modalTitle');
    const formMethodInput = document.getElementById('formMethod');
    const coverInput = document.getElementById('cover');
    const coverPreview = document.getElementById('coverPreview');
    const removeCoverButton = document.getElementById('removeCoverButton');
    const removeCoverInput = document.getElementById('remove_cover');

    function showModal() {
        bookModal.classList.remove('hidden');
        bookModal.classList.add('flex');
    }

    function hideModal() {
        bookModal.classList.add('hidden');
        bookModal.classList.remove('flex');
    }

    function resetCoverPreview() {
        coverPreview.src = coverPlaceholder;
        removeCoverInput.value = '0';
        removeCoverButton.classList.add('hidden');
        removeCoverButton.classList.remove('inline-flex');
    }

    function openCreateModal() {
        modalTitle.textContent = 'Tambah Buku Baru';
        bookForm.action = storeRoute;
        bookForm.dataset.mode = 'create';
        bookForm.dataset.currentCover = '';
        formMethodInput.value = '';
        bookForm.reset();
        resetCoverPreview();
        showModal();
    }

    function openEditModal(bookId) {
        const book = books.find(b => b.id === bookId);
        if (!book) return;

        modalTitle.textContent = 'Edit Buku';
        bookForm.action = `/books/${bookId}`;
        bookForm.dataset.mode = 'edit';
        formMethodInput.value = 'PUT';

        document.getElementById('title').value = book.title;
        document.getElementById('author').value = book.author;
        document.getElementById('publisher').value = book.publisher;
        document.getElementById('published_year').value = book.published_year;
        document.getElementById('isbn').value = book.isbn;
        document.getElementById('category_id').value = book.category_id;
        document.getElementById('stock').value = book.stock;
        document.getElementById('description').value = book.description || '';

        coverInput.value = '';
        if (book.cover_path) {
            coverPreview.src = `${storageBaseUrl}/${book.cover_path}`;
            removeCoverButton.classList.remove('hidden');
            removeCoverButton.classList.add('inline-flex');
            removeCoverInput.value = '0';
            bookForm.dataset.currentCover = book.cover_path;
        } else {
            resetCoverPreview();
            bookForm.dataset.currentCover = '';
        }

        showModal();
    }

    function closeModal() {
        hideModal();
    }

    // Close modal on background click
    bookModal.addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });

    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeModal();
    });

    document.querySelectorAll('.js-edit-book').forEach((button) => {
        button.addEventListener('click', () => {
            const bookId = Number(button.dataset.bookId);
            openEditModal(bookId);
        });
    });

    coverInput.addEventListener('change', () => {
        if (coverInput.files && coverInput.files[0]) {
            coverPreview.src = URL.createObjectURL(coverInput.files[0]);
            removeCoverButton.classList.remove('hidden');
            removeCoverButton.classList.add('inline-flex');
            removeCoverInput.value = '0';
            bookForm.dataset.currentCover = '';
        } else {
            if (bookForm.dataset.mode === 'edit' && bookForm.dataset.currentCover) {
                coverPreview.src = `${storageBaseUrl}/${bookForm.dataset.currentCover}`;
                removeCoverButton.classList.remove('hidden');
                removeCoverButton.classList.add('inline-flex');
                removeCoverInput.value = '0';
            } else {
                resetCoverPreview();
            }
        }
    });

    removeCoverButton.addEventListener('click', () => {
        coverInput.value = '';
        resetCoverPreview();
        if (bookForm.dataset.mode === 'edit') {
            removeCoverInput.value = '1';
        }
        bookForm.dataset.currentCover = '';
    });
</script>
@endsection