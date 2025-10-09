@extends('layouts.dashboard')

@section('title', 'Permintaan Peminjaman Buku')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Permintaan Peminjaman</h1>
            <p class="mt-2 text-sm text-slate-300">Tinjau dan proses pengajuan peminjaman buku dari siswa. Setujui jika buku siap dipinjam atau tolak jika persyaratan belum terpenuhi.</p>
        </div>
        <div class="grid grid-cols-3 gap-3 text-center text-xs font-semibold uppercase tracking-widest text-slate-300">
            <div class="rounded-2xl border border-amber-500/30 bg-amber-500/10 px-4 py-3">
                <div class="text-2xl text-white">{{ $summary['pending'] }}</div>
                <div>Pending</div>
            </div>
            <div class="rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3">
                <div class="text-2xl text-white">{{ $summary['approved'] }}</div>
                <div>Disetujui</div>
            </div>
            <div class="rounded-2xl border border-rose-500/30 bg-rose-500/10 px-4 py-3">
                <div class="text-2xl text-white">{{ $summary['rejected'] }}</div>
                <div>Ditolak</div>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-3 text-sm">
        <span class="text-slate-400">Filter status:</span>
        <a href="{{ route('borrow-requests.index', ['status' => 'pending']) }}" class="rounded-full px-4 py-1.5 {{ $statusFilter === 'pending' ? 'bg-sky-500 text-white' : 'bg-white/5 text-slate-300 hover:bg-white/10' }}">Pending</a>
        <a href="{{ route('borrow-requests.index', ['status' => 'approved']) }}" class="rounded-full px-4 py-1.5 {{ $statusFilter === 'approved' ? 'bg-sky-500 text-white' : 'bg-white/5 text-slate-300 hover:bg-white/10' }}">Disetujui</a>
        <a href="{{ route('borrow-requests.index', ['status' => 'rejected']) }}" class="rounded-full px-4 py-1.5 {{ $statusFilter === 'rejected' ? 'bg-sky-500 text-white' : 'bg-white/5 text-slate-300 hover:bg-white/10' }}">Ditolak</a>
        <a href="{{ route('borrow-requests.index', ['status' => 'all']) }}" class="rounded-full px-4 py-1.5 {{ $statusFilter === 'all' ? 'bg-sky-500 text-white' : 'bg-white/5 text-slate-300 hover:bg-white/10' }}">Semua</a>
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

    <div class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900/50">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="border-b border-white/10 bg-slate-900/80 text-xs font-semibold uppercase tracking-widest text-slate-300">
                    <tr>
                        <th class="px-6 py-4 text-left">Siswa</th>
                        <th class="px-6 py-4 text-left">Buku</th>
                        <th class="px-6 py-4 text-left">Waktu Permintaan</th>
                        <th class="px-6 py-4 text-left">Catatan</th>
                        <th class="px-6 py-4 text-left">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($borrowRequests as $requestItem)
                    <tr class="transition hover:bg-white/5">
                        <td class="px-6 py-4 text-sm text-slate-200">
                            <div class="font-semibold text-white">{{ $requestItem->user->name }}</div>
                            <div class="text-xs text-slate-400">{{ $requestItem->user->email }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-200">
                            <div class="font-semibold text-white">{{ $requestItem->book->title }}</div>
                            <div class="text-xs text-slate-400">Kategori: {{ $requestItem->book->category->name }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-200">
                            <div>{{ $requestItem->created_at->translatedFormat('d F Y') }}</div>
                            <div class="text-xs text-slate-400">{{ $requestItem->created_at->format('H:i') }} WIB</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-200">
                            {{ $requestItem->note ?: '-' }}
                        </td>
                        <td class="px-6 py-4">
                            @if($requestItem->status === 'pending')
                            <span class="inline-flex items-center gap-2 rounded-full bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-200">
                                <span class="h-2 w-2 rounded-full bg-amber-300"></span>
                                Pending
                            </span>
                            @elseif($requestItem->status === 'approved')
                            <span class="inline-flex items-center gap-2 rounded-full bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-200">
                                <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                                Disetujui
                            </span>
                            @else
                            <span class="inline-flex items-center gap-2 rounded-full bg-rose-500/10 px-3 py-1 text-xs font-semibold text-rose-200">
                                <span class="h-2 w-2 rounded-full bg-rose-300"></span>
                                Ditolak
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right text-sm">
                            @if($requestItem->status === 'pending')
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" class="js-open-approve-modal inline-flex items-center gap-2 rounded-lg bg-emerald-500/20 px-4 py-2 text-xs font-semibold text-emerald-200 transition hover:bg-emerald-500/30" data-request-id="{{ $requestItem->id }}" data-request-book="{{ $requestItem->book->title }}" data-request-user="{{ $requestItem->user->name }}">
                                    <x-icon name="check" class="h-3.5 w-3.5" />
                                    Setujui
                                </button>
                                <button type="button" class="js-open-reject-modal inline-flex items-center gap-2 rounded-lg bg-rose-500/20 px-4 py-2 text-xs font-semibold text-rose-200 transition hover:bg-rose-500/30" data-request-id="{{ $requestItem->id }}" data-request-book="{{ $requestItem->book->title }}" data-request-user="{{ $requestItem->user->name }}">
                                    <x-icon name="x-circle" class="h-3.5 w-3.5" />
                                    Tolak
                                </button>
                            </div>
                            @else
                            <div class="text-xs text-slate-400">
                                Diproses {{ optional($requestItem->processed_at)->translatedFormat('d F Y H:i') ?? '-' }}
                            </div>
                            <div class="mt-1 text-xs text-slate-500">Catatan admin: {{ $requestItem->admin_note ?: '-' }}</div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-400">
                            Belum ada permintaan peminjaman pada status ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($borrowRequests->hasPages())
        <div class="border-t border-white/10 bg-slate-900/80 px-6 py-4">
            {{ $borrowRequests->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Approve Modal -->
<div id="approveModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm">
    <div class="w-full max-w-lg rounded-3xl border border-white/10 bg-slate-900 p-6 shadow-2xl">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-white">Setujui Peminjaman</h2>
                <p class="mt-1 text-sm text-slate-300">Pastikan stok tersedia dan tentukan batas pengembalian.</p>
            </div>
            <button type="button" class="js-close-modal rounded-lg p-2 text-slate-400 transition hover:bg-white/10 hover:text-white">
                <x-icon name="x-mark" class="h-5 w-5" />
            </button>
        </div>

        <form method="POST" class="mt-6 space-y-5" data-modal-form>
            @csrf
            <div>
                <label class="block text-xs uppercase tracking-widest text-slate-400">Pemohon</label>
                <p id="approveUser" class="text-sm font-semibold text-white"></p>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest text-slate-400">Judul Buku</label>
                <p id="approveBook" class="text-sm font-semibold text-white"></p>
            </div>
            <div>
                <label for="due_date" class="block text-sm font-medium text-slate-200">Batas Pengembalian</label>
                <input type="date" id="due_date" name="due_date" required class="mt-2 w-full rounded-xl border border-white/10 bg-slate-950/80 px-4 py-2.5 text-sm text-white focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-400/40">
            </div>
            <div>
                <label for="approve_admin_note" class="block text-sm font-medium text-slate-200">Catatan Admin (opsional)</label>
                <textarea id="approve_admin_note" name="admin_note" rows="3" class="mt-2 w-full rounded-xl border border-white/10 bg-slate-950/80 px-4 py-2.5 text-sm text-white placeholder:text-slate-500 focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-400/40"></textarea>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" class="js-close-modal rounded-xl border border-white/10 px-4 py-2 text-sm font-semibold text-slate-300 transition hover:bg-white/10">Batal</button>
                <button type="submit" class="rounded-xl bg-emerald-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-emerald-500/30 transition hover:bg-emerald-400">Setujui Permintaan</button>
            </div>
        </form>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm">
    <div class="w-full max-w-lg rounded-3xl border border-white/10 bg-slate-900 p-6 shadow-2xl">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-white">Tolak Permintaan</h2>
                <p class="mt-1 text-sm text-slate-300">Berikan alasan singkat agar siswa memahami keputusan ini.</p>
            </div>
            <button type="button" class="js-close-modal rounded-lg p-2 text-slate-400 transition hover:bg-white/10 hover:text-white">
                <x-icon name="x-mark" class="h-5 w-5" />
            </button>
        </div>

        <form method="POST" class="mt-6 space-y-5" data-modal-form>
            @csrf
            <div>
                <label class="block text-xs uppercase tracking-widest text-slate-400">Pemohon</label>
                <p id="rejectUser" class="text-sm font-semibold text-white"></p>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest text-slate-400">Judul Buku</label>
                <p id="rejectBook" class="text-sm font-semibold text-white"></p>
            </div>
            <div>
                <label for="reject_admin_note" class="block text-sm font-medium text-slate-200">Catatan Admin (opsional)</label>
                <textarea id="reject_admin_note" name="admin_note" rows="3" class="mt-2 w-full rounded-xl border border-white/10 bg-slate-950/80 px-4 py-2.5 text-sm text-white placeholder:text-slate-500 focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-400/40"></textarea>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" class="js-close-modal rounded-xl border border-white/10 px-4 py-2 text-sm font-semibold text-slate-300 transition hover:bg-white/10">Batal</button>
                <button type="submit" class="rounded-xl bg-rose-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-rose-500/30 transition hover:bg-rose-400">Tolak Permintaan</button>
            </div>
        </form>
    </div>
</div>

<script>
    const approveModal = document.getElementById('approveModal');
    const rejectModal = document.getElementById('rejectModal');
    const approveForm = approveModal.querySelector('[data-modal-form]');
    const rejectForm = rejectModal.querySelector('[data-modal-form]');
    const approveUser = document.getElementById('approveUser');
    const approveBook = document.getElementById('approveBook');
    const rejectUser = document.getElementById('rejectUser');
    const rejectBook = document.getElementById('rejectBook');
    const dueDateInput = document.getElementById('due_date');

    document.querySelectorAll('.js-open-approve-modal').forEach(button => {
        button.addEventListener('click', () => {
            const id = button.dataset.requestId;
            const bookTitle = button.dataset.requestBook;
            const userName = button.dataset.requestUser;
            approveUser.textContent = userName;
            approveBook.textContent = bookTitle;
            approveForm.action = `{{ url('/borrow-requests') }}/${id}/approve`;
            const today = new Date();
            const defaultDue = new Date();
            defaultDue.setDate(defaultDue.getDate() + 7);
            const format = date => date.toISOString().split('T')[0];
            dueDateInput.min = format(today);
            dueDateInput.value = format(defaultDue);
            approveModal.classList.remove('hidden');
            approveModal.classList.add('flex');
        });
    });

    document.querySelectorAll('.js-open-reject-modal').forEach(button => {
        button.addEventListener('click', () => {
            const id = button.dataset.requestId;
            const bookTitle = button.dataset.requestBook;
            const userName = button.dataset.requestUser;
            rejectUser.textContent = userName;
            rejectBook.textContent = bookTitle;
            rejectForm.action = `{{ url('/borrow-requests') }}/${id}/reject`;
            rejectModal.classList.remove('hidden');
            rejectModal.classList.add('flex');
        });
    });

    document.querySelectorAll('.js-close-modal').forEach(button => {
        button.addEventListener('click', () => {
            approveModal.classList.add('hidden');
            approveModal.classList.remove('flex');
            rejectModal.classList.add('hidden');
            rejectModal.classList.remove('flex');
            approveForm.reset();
            rejectForm.reset();
        });
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            approveModal.classList.add('hidden');
            approveModal.classList.remove('flex');
            rejectModal.classList.add('hidden');
            rejectModal.classList.remove('flex');
        }
    });

    [approveModal, rejectModal].forEach(modal => {
        modal.addEventListener('click', event => {
            if (event.target === modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        });
    });
</script>
@endsection