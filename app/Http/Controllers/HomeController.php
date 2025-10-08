<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'bookCount' => Book::count(),
            'categoryCount' => Category::count(),
            'activeBorrowings' => Borrowing::where('status', 'dipinjam')->count(),
        ];

        return view('welcome', compact('stats'));
    }
}
