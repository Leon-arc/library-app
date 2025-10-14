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
use App\Models\Review;

class BookController extends Controller
{
    public function indexWeb(Request $request): View
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'admin') {
            abort(403);
        }

        $search = trim((string) $request->query('q', ''));
        $selectedCategory = $request->query('category', 'all');
        $availability = $request->query('availability', 'all');
        $sort = $request->query('sort', 'newest');

        $categories = Category::orderBy('name')->get();

        $baseQuery = Book::with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        if ($search !== '') {
            $baseQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        if ($selectedCategory !== 'all' && $selectedCategory !== null) {
            $baseQuery->where('category_id', $selectedCategory);
        }

        if ($availability === 'available') {
            $baseQuery->where('stock', '>', 0);
        } elseif ($availability === 'out-of-stock') {
            $baseQuery->where('stock', '=', 0);
        } elseif ($availability === 'low-stock') {
            $baseQuery->whereBetween('stock', [1, 3]);
        }

        $summaryQuery = clone $baseQuery;

        $sortedQuery = clone $baseQuery;

        switch ($sort) {
            case 'title_asc':
                $sortedQuery->orderBy('title');
                break;
            case 'title_desc':
                $sortedQuery->orderByDesc('title');
                break;
            case 'stock_desc':
                $sortedQuery->orderByDesc('stock')->orderBy('title');
                break;
            case 'stock_asc':
                $sortedQuery->orderBy('stock')->orderBy('title');
                break;
            default:
                $sortedQuery->orderByDesc('created_at');
                break;
        }

        $books = $sortedQuery->paginate(12)->appends($request->query());

        $summary = [
            'total_books' => (clone $summaryQuery)->count(),
            'total_stock' => (clone $summaryQuery)->sum('stock'),
            'available' => (clone $summaryQuery)->where('stock', '>', 0)->count(),
            'out_of_stock' => (clone $summaryQuery)->where('stock', '=', 0)->count(),
            'low_stock' => (clone $summaryQuery)->whereBetween('stock', [1, 3])->count(),
        ];

        return view('books.index', [
            'books' => $books,
            'categories' => $categories,
            'search' => $search,
            'selectedCategory' => $selectedCategory,
            'availability' => $availability,
            'sort' => $sort,
            'summary' => $summary,
        ]);
    }

    public function catalog(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedCategory = $request->query('category', 'all');
        $availability = $request->query('availability', 'all');
        $sort = $request->query('sort', 'newest');
        $currentUser = $request->user();
        $isBlacklisted = $currentUser ? $currentUser->isBlacklisted() : false;

        $categories = Category::orderBy('name')->get();

        $baseQuery = Book::with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        if ($search !== '') {
            $baseQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('publisher', 'like', "%{$search}%");
            });
        }

        if ($selectedCategory !== 'all' && $selectedCategory !== null) {
            $baseQuery->where('category_id', $selectedCategory);
        }

        if ($availability === 'available') {
            $baseQuery->where('stock', '>', 0);
        } elseif ($availability === 'out-of-stock') {
            $baseQuery->where('stock', '=', 0);
        }

        $summaryQuery = clone $baseQuery;
        $sortedQuery = clone $baseQuery;

        switch ($sort) {
            case 'title_asc':
                $sortedQuery->orderBy('title');
                break;
            case 'title_desc':
                $sortedQuery->orderByDesc('title');
                break;
            case 'stock_desc':
                $sortedQuery->orderByDesc('stock')->orderBy('title');
                break;
            case 'stock_asc':
                $sortedQuery->orderBy('stock')->orderBy('title');
                break;
            default:
                $sortedQuery->orderByDesc('created_at');
                break;
        }

        $books = $sortedQuery->paginate(12)->appends($request->query());

        $availabilitySummary = [
            'total' => (clone $summaryQuery)->count(),
            'available' => (clone $summaryQuery)->where('stock', '>', 0)->count(),
            'out_of_stock' => (clone $summaryQuery)->where('stock', '=', 0)->count(),
        ];

        return view('member.books', [
            'books' => $books,
            'categories' => $categories,
            'search' => $search,
            'selectedCategory' => $selectedCategory,
            'availability' => $availability,
            'sort' => $sort,
            'availabilitySummary' => $availabilitySummary,
            'isBlacklisted' => $isBlacklisted,
        ]);
    }

    public function showCatalogBook(Request $request, Book $book): View
    {
        $book->load([
            'category',
            'reviews' => function ($query) {
                $query->with('user')->latest();
            },
        ])
            ->loadCount('reviews')
            ->loadAvg('reviews', 'rating');

        $relatedBooks = Book::with('category')
            ->withAvg('reviews', 'rating')
            ->where('category_id', $book->category_id)
            ->where('id', '<>', $book->id)
            ->latest()
            ->limit(6)
            ->get();

        $pendingRequest = null;
        $currentUser = $request->user();

        if ($currentUser) {
            $pendingRequest = BorrowRequest::where('book_id', $book->id)
                ->where('user_id', $currentUser->id)
                ->where('status', 'pending')
                ->latest()
                ->first();
        }

        $userReview = null;
        $canReview = false;

        if ($currentUser && $currentUser->isMember()) {
            $canReview = !$currentUser->isBlacklisted();
            $userReview = $book->reviews->firstWhere('user_id', $currentUser->id);
        }

        return view('member.book-detail', [
            'book' => $book,
            'relatedBooks' => $relatedBooks,
            'pendingRequest' => $pendingRequest,
            'isBlacklisted' => $currentUser ? $currentUser->isBlacklisted() : false,
            'reviews' => $book->reviews,
            'reviewsCount' => $book->reviews_count,
            'averageRating' => $book->reviews_avg_rating ?? 0,
            'userReview' => $userReview,
            'canReview' => $canReview,
        ]);
    }

    public function requestBorrow(Request $request, Book $book): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user && ($user->isMember() || $user->isLibrarian()), 403, 'Hanya anggota atau petugas yang dapat mengajukan peminjaman.');

        if ($user->isBlacklisted()) {
            return back()->with('error', 'Akun kamu sedang diblacklist sehingga tidak dapat mengajukan peminjaman. Silakan hubungi admin.');
        }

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

    public function storeReview(Request $request, Book $book): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user && $user->isMember(), 403, 'Hanya anggota yang dapat memberikan ulasan.');

        if ($user->isBlacklisted()) {
            return redirect()->route('books.catalog.show', $book)
                ->with('review_error', 'Akun kamu sedang diblacklist sehingga tidak dapat memberikan ulasan.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        Review::updateOrCreate(
            [
                'book_id' => $book->id,
                'user_id' => $user->id,
            ],
            [
                'rating' => $validated['rating'],
                'comment' => $validated['comment'] ?? null,
            ]
        );

        return redirect()->route('books.catalog.show', $book)
            ->with('review_success', 'Terima kasih! Ulasan kamu tersimpan.');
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
