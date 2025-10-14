<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Models\BorrowRequest;
use Illuminate\Support\Facades\Notification;
use App\Models\User;
use App\Notifications\BorrowingReturned;

class BorrowingController extends Controller
{
    public function index(): JsonResponse
    {
        $borrowings = Borrowing::with(['book.category', 'user'])
            ->latest('borrow_date')
            ->get();

        return response()->json($borrowings);
    }

    public function history(Request $request): View
    {
        $user = $request->user();

        abort_unless($user && $user->isAdmin(), 403);

        $search = (string) $request->query('q', '');
        $status = $request->query('status', 'dikembalikan');

        $query = Borrowing::with(['book.category', 'user'])
            ->orderByDesc('return_date')
            ->orderByDesc('borrow_date');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->whereHas('book', function ($bookQuery) use ($search) {
                    $bookQuery->where('title', 'like', '%' . $search . '%')
                        ->orWhere('author', 'like', '%' . $search . '%');
                })->orWhereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            });
        }

        $borrowings = $query->paginate(12)->withQueryString();

        $completedCount = Borrowing::where('status', 'dikembalikan')->count();
        $activeCount = Borrowing::where('status', 'dipinjam')->count();
        $lateCount = Borrowing::where('status', 'telat')->count();

        return view('borrowings.history', [
            'borrowings' => $borrowings,
            'search' => $search,
            'status' => $status,
            'summary' => [
                'completed' => $completedCount,
                'active' => $activeCount,
                'late' => $lateCount,
            ],
            'availableStatuses' => [
                'dikembalikan' => 'Dikembalikan',
                'dipinjam' => 'Sedang Dipinjam',
                'telat' => 'Terlambat',
                'all' => 'Semua',
            ],
        ]);
    }

    public function myBorrowings(Request $request): View
    {
        $user = $request->user();

        abort_unless($user && ($user->isMember() || $user->isLibrarian()), 403);

        $user->loadCount('borrowings');

        $activeBorrowings = Borrowing::with('book.category')
            ->where('user_id', $user->id)
            ->where('status', 'dipinjam')
            ->orderByDesc('borrow_date')
            ->get();

        $completedBorrowings = Borrowing::with('book.category')
            ->where('user_id', $user->id)
            ->where('status', 'dikembalikan')
            ->orderByDesc('return_date')
            ->get();

        $pendingRequests = BorrowRequest::with('book.category')
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->latest()
            ->get();

        $rejectedRequests = BorrowRequest::with('book.category')
            ->where('user_id', $user->id)
            ->where('status', 'rejected')
            ->latest()
            ->get();

        return view('member.borrowings', [
            'currentUser' => $user,
            'activeBorrowings' => $activeBorrowings,
            'completedBorrowings' => $completedBorrowings,
            'pendingRequests' => $pendingRequests,
            'rejectedRequests' => $rejectedRequests,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'book_id' => ['required', 'exists:books,id'],
            'borrow_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:borrow_date'],
            'fine' => ['nullable', 'numeric', 'min:0'],
        ]);

        $borrowingUser = User::findOrFail($data['user_id']);

        if ($borrowingUser->isBlacklisted()) {
            throw ValidationException::withMessages([
                'user_id' => 'Pengguna sedang diblacklist sehingga tidak dapat meminjam buku.',
            ]);
        }

        $borrowing = DB::transaction(function () use ($data) {
            $book = Book::query()->whereKey($data['book_id'])->lockForUpdate()->firstOrFail();

            if ($book->stock < 1) {
                throw ValidationException::withMessages([
                    'book_id' => 'Stok buku tidak mencukupi untuk peminjaman.',
                ]);
            }

            $book->decrement('stock');

            return Borrowing::create([
                'user_id' => $data['user_id'],
                'book_id' => $data['book_id'],
                'borrow_date' => $data['borrow_date'],
                'due_date' => $data['due_date'],
                'status' => 'dipinjam',
                'fine' => $data['fine'] ?? 0,
            ]);
        });

        return response()->json($borrowing->load(['book.category', 'user']), 201);
    }

    public function show(Borrowing $borrowing): JsonResponse
    {
        $borrowing->load(['book.category', 'user']);

        return response()->json($borrowing);
    }

    public function update(Request $request, Borrowing $borrowing): JsonResponse
    {
        $data = $request->validate([
            'borrow_date' => ['sometimes', 'date'],
            'due_date' => ['sometimes', 'date', 'after_or_equal:borrow_date'],
            'return_date' => ['nullable', 'date', 'after_or_equal:borrow_date'],
            'status' => ['sometimes', 'in:dipinjam,dikembalikan,telat'],
            'fine' => ['sometimes', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($borrowing, $data) {
            $originalStatus = $borrowing->status;

            $borrowing->fill($data);

            if (($data['status'] ?? $originalStatus) === 'dikembalikan' && $originalStatus !== 'dikembalikan') {
                $borrowing->return_date = $borrowing->return_date ?? Carbon::now();
                $book = Book::query()->whereKey($borrowing->book_id)->lockForUpdate()->firstOrFail();
                $book->increment('stock');
            }

            if (($data['status'] ?? $originalStatus) !== 'dikembalikan' && $originalStatus === 'dikembalikan') {
                $book = Book::query()->whereKey($borrowing->book_id)->lockForUpdate()->firstOrFail();

                if ($book->stock < 1) {
                    throw ValidationException::withMessages([
                        'status' => 'Stok buku tidak mencukupi untuk mengubah status peminjaman.',
                    ]);
                }

                $book->decrement('stock');
            }

            $borrowing->save();
        });

        return response()->json($borrowing->fresh()->load(['book.category', 'user']));
    }

    public function destroy(Borrowing $borrowing): JsonResponse|Response
    {
        DB::transaction(function () use ($borrowing) {
            if ($borrowing->status !== 'dikembalikan') {
                $book = Book::query()->whereKey($borrowing->book_id)->lockForUpdate()->firstOrFail();
                $book->increment('stock');
            }

            $borrowing->delete();
        });

        return response()->noContent();
    }

    public function returnBook(Request $request, Borrowing $borrowing): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        abort_unless($user, 403);

        $isAdmin = $user->isAdmin() || $user->isLibrarian();
        abort_if(!$isAdmin && $borrowing->user_id !== $user->id, 403);

        if ($borrowing->status !== 'dipinjam') {
            $message = 'Peminjaman ini sudah tidak aktif.';

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => $message,
                ], 422);
            }

            return redirect()->route('borrowings.member')->with('info', $message);
        }

        $data = $request->validate([
            'return_date' => ['nullable', 'date', 'after_or_equal:borrow_date'],
            'fine' => ['nullable', 'numeric', 'min:0'],
        ]);

        $updatedBorrowing = DB::transaction(function () use ($borrowing, $data) {
            $book = Book::query()->whereKey($borrowing->book_id)->lockForUpdate()->firstOrFail();
            $book->increment('stock');

            $borrowing->update([
                'status' => 'dikembalikan',
                'return_date' => $data['return_date'] ?? Carbon::now(),
                'fine' => $data['fine'] ?? $borrowing->fine,
            ]);
            return $borrowing->fresh()->load(['book', 'user', 'book.category']);
        });

        $administrators = User::whereIn('role', ['admin', 'librarian'])->get();

        if ($administrators->isNotEmpty()) {
            Notification::send($administrators, new BorrowingReturned($updatedBorrowing));
        }

        if ($request->wantsJson()) {
            return response()->json($updatedBorrowing->load(['book.category', 'user']));
        }

        return redirect()
            ->route('borrowings.member')
            ->with('success', 'Terima kasih! Buku berhasil ditandai sudah dikembalikan.');
    }

    public function extend(Request $request, Borrowing $borrowing): RedirectResponse|JsonResponse
    {
        $user = $request->user();

        abort_unless($user, 403);

        $isOwnLibrarian = $user->isLibrarian() && $borrowing->user_id === $user->id;

        abort_unless($isOwnLibrarian, 403);

        if ($borrowing->status !== 'dipinjam') {
            $message = 'Hanya peminjaman aktif yang dapat diperpanjang.';

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => $message,
                ], 422);
            }

            return redirect()->route('borrowings.member')->with('error', $message);
        }

        $validated = $request->validate([
            'due_date' => ['required', 'date', 'after:' . $borrowing->due_date->toDateString()],
        ]);

        $borrowing->update([
            'due_date' => Carbon::parse($validated['due_date']),
        ]);

        if ($request->wantsJson()) {
            return response()->json($borrowing->fresh()->load(['book.category', 'user']));
        }

        return redirect()
            ->route('borrowings.member')
            ->with('success', 'Batas peminjaman berhasil diperpanjang.');
    }
}
