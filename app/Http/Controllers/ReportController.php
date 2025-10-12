<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        
        abort_unless($user && $user->isAdmin(), 403);

        // Get week parameter or default to current week
        $weekOffset = (int) $request->query('week', 0);
        $startOfWeek = Carbon::now()->startOfWeek()->addWeeks($weekOffset);
        $endOfWeek = Carbon::now()->endOfWeek()->addWeeks($weekOffset);

        // Get borrowings for the selected week
        $borrowings = Borrowing::with(['book.category', 'user'])
            ->whereBetween('borrow_date', [$startOfWeek, $endOfWeek])
            ->orderBy('borrow_date', 'desc')
            ->get();

        // Calculate statistics
        $stats = [
            'total_borrowings' => $borrowings->count(),
            'total_returned' => $borrowings->where('return_date', '!=', null)->count(),
            'total_active' => $borrowings->where('return_date', null)->where('due_date', '>=', now())->count(),
            'total_late' => $borrowings->where('return_date', null)->where('due_date', '<', now())->count(),
            'total_fines' => $borrowings->sum('fine'),
        ];

        // Category breakdown
        $categoryStats = $borrowings->groupBy('book.category.name')
            ->map(fn($group) => $group->count())
            ->sortDesc()
            ->take(5);

        // Popular books
        $popularBooks = $borrowings->groupBy('book_id')
            ->map(function($group) {
                $book = $group->first()->book;
                return [
                    'title' => $book->title,
                    'author' => $book->author,
                    'count' => $group->count(),
                ];
            })
            ->sortByDesc('count')
            ->take(5)
            ->values();

        return view('reports.index', compact(
            'borrowings',
            'stats',
            'categoryStats',
            'popularBooks',
            'startOfWeek',
            'endOfWeek',
            'weekOffset'
        ));
    }

    public function exportPdf(Request $request)
    {
        $user = $request->user();
        
        abort_unless($user && $user->isAdmin(), 403);

        $weekOffset = (int) $request->query('week', 0);
        $startOfWeek = Carbon::now()->startOfWeek()->addWeeks($weekOffset);
        $endOfWeek = Carbon::now()->endOfWeek()->addWeeks($weekOffset);

        $borrowings = Borrowing::with(['book.category', 'user'])
            ->whereBetween('borrow_date', [$startOfWeek, $endOfWeek])
            ->orderBy('borrow_date', 'desc')
            ->get();

        $stats = [
            'total_borrowings' => $borrowings->count(),
            'total_returned' => $borrowings->where('return_date', '!=', null)->count(),
            'total_active' => $borrowings->where('return_date', null)->where('due_date', '>=', now())->count(),
            'total_late' => $borrowings->where('return_date', null)->where('due_date', '<', now())->count(),
            'total_fines' => $borrowings->sum('fine'),
        ];

        $categoryStats = $borrowings->groupBy('book.category.name')
            ->map(fn($group) => $group->count())
            ->sortDesc()
            ->take(5);

        $popularBooks = $borrowings->groupBy('book_id')
            ->map(function($group) {
                $book = $group->first()->book;
                return [
                    'title' => $book->title,
                    'author' => $book->author,
                    'count' => $group->count(),
                ];
            })
            ->sortByDesc('count')
            ->take(5)
            ->values();

        $pdf = Pdf::loadView('reports.pdf', compact(
            'borrowings',
            'stats',
            'categoryStats',
            'popularBooks',
            'startOfWeek',
            'endOfWeek'
        ));

        $filename = 'laporan-peminjaman-' . $startOfWeek->format('d-M-Y') . '-to-' . $endOfWeek->format('d-M-Y') . '.pdf';

        return $pdf->download($filename);
    }
}