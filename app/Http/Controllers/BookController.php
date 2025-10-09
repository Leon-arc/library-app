<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\BorrowRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewBorrowRequest;
use App\Models\User;

class BookController extends Controller
{
    public function indexWeb(): View
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'admin') {
            abort(403);
        }

        $books = Book::with('category')->latest()->paginate(12);
        $categories = Category::orderBy('name')->get();

        return view('books.index', compact('books', 'categories'));
    }

    public function catalog(): View
    {
        $books = Book::with('category')->latest()->paginate(12);

        return view('member.books', compact('books'));
    }

    public function showCatalogBook(Book $book): View
    {
        $book->load(['category']);
        $relatedBooks = Book::with('category')
            ->where('category_id', $book->category_id)
            ->where('id', '<>', $book->id)
            ->latest()
            ->limit(6)
            ->get();

        $pendingRequest = null;
        if (auth()->check()) {
            $pendingRequest = BorrowRequest::where('book_id', $book->id)
                ->where('user_id', auth()->id())
                ->where('status', 'pending')
                ->latest()
                ->first();
        }

        return view('member.book-detail', compact('book', 'relatedBooks', 'pendingRequest'));
    }

    public function requestBorrow(Request $request, Book $book): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user && ($user->isMember() || $user->isLibrarian()), 403, 'Hanya anggota atau petugas yang dapat mengajukan peminjaman.');

        if ($book->stock < 1) {
            return back()->with('error', 'Stok buku sedang habis. Silakan pilih buku lain.');
        }

        $request->validate([
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $existingPending = BorrowRequest::where('book_id', $book->id)
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->exists();

        if ($existingPending) {
            return back()->with('info', 'Kamu sudah memiliki permintaan peminjaman yang sedang diproses untuk buku ini.');
        }

        $borrowRequest = BorrowRequest::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'note' => $request->input('note'),
            'status' => 'pending',
        ]);

        $administrators = User::whereIn('role', ['admin', 'librarian'])->get();

        if ($administrators->isNotEmpty()) {
            Notification::send($administrators, new NewBorrowRequest($borrowRequest));
        }

        return redirect()->route('books.catalog.show', $book)
            ->with('success', 'Permintaan peminjaman terkirim. Silakan menunggu persetujuan admin.');
    }

    public function index(): JsonResponse
    {
        $books = Book::with('category')
            ->orderBy('title')
            ->get();

        return response()->json($books);
    }

    public function storeWeb(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (!$user || $user->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publisher' => ['required', 'string', 'max:255'],
            'published_year' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'isbn' => ['required', 'string', 'max:20', 'unique:books,isbn'],
            'category_id' => ['required', 'exists:categories,id'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'cover' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('cover')) {
            $validated['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        unset($validated['cover']);

        Book::create($validated);

        return redirect()->route('books.index.web')
            ->with('success', 'Buku berhasil ditambahkan ke koleksi.');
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

    public function updateWeb(Request $request, Book $book): RedirectResponse
    {
        $user = $request->user();

        if (!$user || $user->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publisher' => ['required', 'string', 'max:255'],
            'published_year' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'isbn' => ['required', 'string', 'max:20', Rule::unique('books', 'isbn')->ignore($book->id)],
            'category_id' => ['required', 'exists:categories,id'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'cover' => ['nullable', 'image', 'max:2048'],
            'remove_cover' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('cover')) {
            if ($book->cover_path) {
                Storage::disk('public')->delete($book->cover_path);
            }
            $validated['cover_path'] = $request->file('cover')->store('covers', 'public');
        } elseif ($request->boolean('remove_cover')) {
            if ($book->cover_path) {
                Storage::disk('public')->delete($book->cover_path);
            }
            $validated['cover_path'] = null;
        }

        unset($validated['cover'], $validated['remove_cover']);

        $book->update($validated);

        return redirect()->route('books.index.web')
            ->with('success', 'Buku berhasil diperbarui.');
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

    public function destroyWeb(Book $book): RedirectResponse
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'admin') {
            abort(403);
        }

        if ($book->borrowings()->where('status', 'dipinjam')->exists()) {
            return redirect()->route('books.index.web')
                ->with('error', 'Tidak dapat menghapus buku yang sedang dipinjam.');
        }

        if ($book->cover_path) {
            Storage::disk('public')->delete($book->cover_path);
        }

        $book->delete();

        return redirect()->route('books.index.web')
            ->with('success', 'Buku berhasil dihapus dari koleksi.');
    }

    public function destroy(Book $book): JsonResponse|Response
    {
        if ($book->borrowings()->where('status', 'dipinjam')->exists()) {
            return response()->json([
                'message' => 'Buku masih dalam status dipinjam. Selesaikan peminjaman terlebih dahulu.',
            ], 422);
        }

        if ($book->cover_path) {
            Storage::disk('public')->delete($book->cover_path);
        }

        $book->delete();

        return response()->noContent();
    }
}
