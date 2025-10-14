<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BorrowRequest;
use App\Models\Borrowing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowRequestController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if (!$user || $user->role !== 'admin') {
            abort(403);
        }

        $statusFilter = $request->query('status', 'pending');

        $query = BorrowRequest::with(['book.category', 'user'])
            ->latest();

        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        $borrowRequests = $query->paginate(10);
        $borrowRequests->appends($request->query());

        $summary = [
            'pending' => BorrowRequest::where('status', 'pending')->count(),
            'approved' => BorrowRequest::where('status', 'approved')->count(),
            'rejected' => BorrowRequest::where('status', 'rejected')->count(),
        ];

        return view('borrow_requests.index', [
            'borrowRequests' => $borrowRequests,
            'statusFilter' => $statusFilter,
            'summary' => $summary,
        ]);
    }

    public function approve(Request $request, BorrowRequest $borrowRequest): RedirectResponse
    {
        $user = $request->user();

        if (!$user || $user->role !== 'admin') {
            abort(403);
        }

        if ($borrowRequest->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        $borrowRequest->loadMissing('user');

        if ($borrowRequest->user && $borrowRequest->user->isBlacklisted()) {
            return back()->with('error', 'Permintaan ini tidak dapat disetujui karena anggota sedang diblacklist.');
        }

        $validated = $request->validate([
            'due_date' => ['required', 'date', 'after_or_equal:today'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($borrowRequest, $validated, $user) {
            $book = Book::query()->whereKey($borrowRequest->book_id)->lockForUpdate()->firstOrFail();

            if ($book->stock < 1) {
                throw ValidationException::withMessages([
                    'due_date' => 'Stok buku tidak mencukupi untuk disetujui.',
                ]);
            }

            $book->decrement('stock');

            Borrowing::create([
                'user_id' => $borrowRequest->user_id,
                'book_id' => $borrowRequest->book_id,
                'borrow_date' => Carbon::now(),
                'due_date' => Carbon::parse($validated['due_date']),
                'status' => 'dipinjam',
            ]);

            $borrowRequest->update([
                'status' => 'approved',
                'admin_note' => $validated['admin_note'] ?? null,
                'processed_at' => Carbon::now(),
                'processed_by' => $user->id,
            ]);
        });

        return back()->with('success', 'Permintaan peminjaman disetujui dan stok buku telah diperbarui.');
    }

    public function reject(Request $request, BorrowRequest $borrowRequest): RedirectResponse
    {
        $user = $request->user();

        if (!$user || $user->role !== 'admin') {
            abort(403);
        }

        if ($borrowRequest->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $borrowRequest->update([
            'status' => 'rejected',
            'admin_note' => $validated['admin_note'] ?? null,
            'processed_at' => Carbon::now(),
            'processed_by' => $user->id,
        ]);

        return back()->with('success', 'Permintaan peminjaman ditolak.');
    }
}
