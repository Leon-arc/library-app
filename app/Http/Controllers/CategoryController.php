<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CategoryController extends Controller
{
    // Web views
    public function indexWeb(): View
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'admin') {
            abort(403);
        }

        $categories = Category::withCount('books')->orderBy('name')->paginate(15);
        $metrics = [
            'totalCategories' => Category::count(),
            'totalBooks' => Book::count(),
            'activeCategories' => Category::has('books')->count(),
        ];

        return view('categories.index', compact('categories', 'metrics'));
    }

    public function storeWeb(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (!$user || $user->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string'],
        ]);

        Category::create($validated);

        return redirect()->route('categories.index.web')
            ->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function updateWeb(Request $request, Category $category): RedirectResponse
    {
        $user = $request->user();

        if (!$user || $user->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', "unique:categories,name,{$category->id}"],
            'description' => ['nullable', 'string'],
        ]);

        $category->update($validated);

        return redirect()->route('categories.index.web')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroyWeb(Category $category): RedirectResponse
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'admin') {
            abort(403);
        }

        if ($category->books()->exists()) {
            return redirect()->route('categories.index.web')
                ->with('error', 'Kategori masih memiliki buku. Pindahkan atau hapus buku terlebih dahulu.');
        }

        $category->delete();

        return redirect()->route('categories.index.web')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    // API endpoints remain for integrations
    public function index(): JsonResponse
    {
        $categories = Category::withCount('books')
            ->orderBy('name')
            ->get();

        return response()->json($categories);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string'],
        ]);

        $category = Category::create($data);

        return response()->json($category, 201);
    }

    public function show(Category $category): JsonResponse
    {
        $category->load('books');

        return response()->json($category);
    }

    public function update(Request $request, Category $category): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', "unique:categories,name,{$category->id}"],
            'description' => ['nullable', 'string'],
        ]);

        $category->update($data);

        return response()->json($category);
    }

    public function destroy(Category $category): JsonResponse|Response
    {
        if ($category->books()->exists()) {
            return response()->json([
                'message' => 'Kategori masih memiliki buku yang terhubung. Hapus atau pindahkan buku terlebih dahulu.',
            ], 422);
        }

        $category->delete();

        return response()->noContent();
    }
}
