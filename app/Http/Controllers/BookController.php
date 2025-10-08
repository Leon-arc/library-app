<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index(): JsonResponse
    {
        $books = Book::with('category')
            ->orderBy('title')
            ->get();

        return response()->json($books);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'max:255', 'unique:books,isbn'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
        ]);

        $book = Book::create($data)->load('category');

        return response()->json($book, 201);
    }

    public function show(Book $book): JsonResponse
    {
        $book->load(['category', 'borrowings' => fn($query) => $query->latest('borrow_date')]);

        return response()->json($book);
    }

    public function update(Request $request, Book $book): JsonResponse
    {
        $data = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'author' => ['sometimes', 'string', 'max:255'],
            'isbn' => ['sometimes', 'string', 'max:255', Rule::unique('books', 'isbn')->ignore($book->id)],
            'stock' => ['sometimes', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'category_id' => ['sometimes', 'exists:categories,id'],
        ]);

        $book->fill($data);
        $book->save();

        return response()->json($book->load('category'));
    }

    public function destroy(Book $book): JsonResponse|Response
    {
        if ($book->borrowings()->where('status', 'dipinjam')->exists()) {
            return response()->json([
                'message' => 'Buku masih dalam status dipinjam. Selesaikan peminjaman terlebih dahulu.',
            ], 422);
        }

        $book->delete();

        return response()->noContent();
    }
}
