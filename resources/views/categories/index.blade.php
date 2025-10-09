@extends('layouts.dashboard')

@section('title', 'Kelola Kategori')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Kelola Kategori</h1>
            <p class="mt-2 text-sm text-slate-300">Susun koleksi agar mudah dicari dan dikelola</p>
        </div>
        <button onclick="openCreateModal()"
            class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-500/30 transition hover:bg-emerald-400">
            <x-icon name="tag" class="h-5 w-5" />
            Tambah Kategori
        </button>
    </div>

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

    <div class="grid gap-6 sm:grid-cols-3">
        <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500/20">
                    <x-icon name="layers" class="h-5 w-5 text-emerald-300" />
                </span>
                <div>
                    <p class="text-xs uppercase tracking-widest text-slate-400">Total kategori</p>
                    <p class="text-2xl font-semibold text-white">{{ number_format($metrics['totalCategories']) }}</p>
                </div>
            </div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-sky-500/20">
                    <x-icon name="book-open" class="h-5 w-5 text-sky-300" />
                </span>
                <div>
                    <p class="text-xs uppercase tracking-widest text-slate-400">Jumlah buku</p>
                    <p class="text-2xl font-semibold text-white">{{ number_format($metrics['totalBooks']) }}</p>
                </div>
            </div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-violet-500/20">
                    <x-icon name="sparkles" class="h-5 w-5 text-violet-300" />
                </span>
                <div>
                    <p class="text-xs uppercase tracking-widest text-slate-400">Kategori aktif</p>
                    <p class="text-2xl font-semibold text-white">{{ number_format($metrics['activeCategories']) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-white/10 bg-slate-900/60">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="border-b border-white/10 bg-slate-900/80">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-300">Nama Kategori</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-300">Deskripsi</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-300">Total Buku</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-300">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($categories as $category)
                    <tr class="transition hover:bg-white/5">
                        <td class="px-6 py-4">
                            <p class="font-medium text-white">{{ $category->name }}</p>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-300">
                            {{ $category->description ?: 'Belum ada deskripsi' }}
                        </td>
                        <td class="px-6 py-4 text-center text-sm font-semibold {{ $category->books_count > 0 ? 'text-emerald-300' : 'text-slate-400' }}">
                            {{ $category->books_count }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" data-category-id="{{ $category->id }}"
                                    class="js-edit-category rounded-lg bg-sky-500/20 px-3 py-1.5 text-xs font-medium text-sky-200 transition hover:bg-sky-500/30">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('categories.destroy.web', $category) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?')" class="inline">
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
                        <td colspan="4" class="px-6 py-12 text-center text-sm text-slate-400">
                            Belum ada kategori. Tambahkan kategori agar koleksi buku lebih terstruktur.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($categories->hasPages())
        <div class="border-t border-white/10 bg-slate-900/80 px-6 py-4">
            {{ $categories->links() }}
        </div>
        @endif
    </div>
</div>

@php
    $categoryItems = $categories->items();
    $categoryStoreRoute = route('categories.store.web');
@endphp

<div id="categoryModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm">
    <div class="w-full max-w-xl rounded-3xl border border-white/10 bg-slate-900 p-8 shadow-2xl">
        <div class="mb-6 flex items-start justify-between">
            <div>
                <h2 id="modalTitle" class="text-2xl font-semibold text-white">Tambah Kategori</h2>
                <p class="mt-1 text-sm text-slate-300">Tentukan kategori agar buku mudah ditemukan.</p>
            </div>
            <button onclick="closeModal()" class="rounded-lg p-2 text-slate-400 transition hover:bg-white/10 hover:text-white" aria-label="Tutup">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="categoryForm" method="POST" class="space-y-5">
            @csrf
            <input type="hidden" id="formMethod" name="_method" value="">

            <div class="space-y-2">
                <label for="name" class="block text-sm font-medium text-slate-200">Nama kategori</label>
                <input type="text" id="name" name="name" required
                    class="mt-2 w-full rounded-xl border border-white/10 bg-slate-950/80 px-4 py-2.5 text-sm text-white placeholder:text-slate-500 focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-400/40">
            </div>

            <div class="space-y-2">
                <label for="description" class="block text-sm font-medium text-slate-200">Deskripsi (opsional)</label>
                <textarea id="description" name="description" rows="4"
                    class="mt-2 w-full rounded-xl border border-white/10 bg-slate-950/80 px-4 py-2.5 text-sm text-white placeholder:text-slate-500 focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-400/40"></textarea>
            </div>

            <div class="flex gap-3 pt-4">
                <button type="button" onclick="closeModal()"
                    class="flex-1 rounded-xl border border-white/20 px-4 py-2.5 text-sm font-semibold text-slate-200 transition hover:bg-white/10">
                    Batal
                </button>
                <button type="submit"
                    class="flex-1 rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-emerald-500/30 transition hover:bg-emerald-400">
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const categories = <?php echo \Illuminate\Support\Js::from($categoryItems); ?>;
    const storeRoute = '{{ route("categories.store.web") }}';

    function openCreateModal() {
        document.getElementById('modalTitle').textContent = 'Tambah Kategori';
        document.getElementById('categoryForm').action = storeRoute;
        document.getElementById('formMethod').value = '';
        document.getElementById('categoryForm').reset();
        toggleModal(true);
    }

    function openEditModal(id) {
        const category = categories.find((c) => c.id === id);
        if (!category) return;

        document.getElementById('modalTitle').textContent = 'Edit Kategori';
        document.getElementById('categoryForm').action = `/categories/${id}`;
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('name').value = category.name;
        document.getElementById('description').value = category.description ?? '';
        toggleModal(true);
    }

    function closeModal() {
        toggleModal(false);
    }

    function toggleModal(show) {
        const modal = document.getElementById('categoryModal');
        if (show) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        } else {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    document.getElementById('categoryModal').addEventListener('click', function (e) {
        if (e.target === this) closeModal();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeModal();
    });

    document.querySelectorAll('.js-edit-category').forEach((button) => {
        button.addEventListener('click', () => {
            const categoryId = Number(button.dataset.categoryId);
            openEditModal(categoryId);
        });
    });
</script>
@endsection