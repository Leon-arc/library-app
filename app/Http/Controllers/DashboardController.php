<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = Auth::user();

        $metrics = [
            'totalBooks' => Book::count(),
            'availableBooks' => Book::where('stock', '>', 0)->count(),
            'categories' => Category::count(),
            'activeBorrowings' => Borrowing::where('status', 'dipinjam')->count(),
            'completedBorrowings' => Borrowing::where('status', 'dikembalikan')->count(),
            'lateBorrowings' => Borrowing::where('status', 'telat')->count(),
        ];

        return view('dashboard.index', compact('user', 'metrics'));
    }
}
