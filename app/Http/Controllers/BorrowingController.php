<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    public function index(): JsonResponse
    {
        $borrowings = Borrowing::with(['book.category', 'user'])
            ->latest('borrow_date')
            ->get();

        return response()->json($borrowings);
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

    public function returnBook(Request $request, Borrowing $borrowing): JsonResponse
    {
        if ($borrowing->status === 'dikembalikan') {
            return response()->json([
                'message' => 'Peminjaman sudah dikembalikan.',
            ], 422);
        }

        $data = $request->validate([
            'return_date' => ['nullable', 'date', 'after_or_equal:borrow_date'],
            'fine' => ['nullable', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($borrowing, $data) {
            $book = Book::query()->whereKey($borrowing->book_id)->lockForUpdate()->firstOrFail();
            $book->increment('stock');

            $borrowing->update([
                'status' => 'dikembalikan',
                'return_date' => $data['return_date'] ?? Carbon::now(),
                'fine' => $data['fine'] ?? $borrowing->fine,
            ]);
        });

        return response()->json($borrowing->fresh()->load(['book.category', 'user']));
    }
}
