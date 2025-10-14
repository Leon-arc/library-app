<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $admin = $request->user();
        abort_unless($admin && $admin->isAdmin(), 403);

        $search = $request->query('q');
        $status = $request->query('status');
        $role = $request->query('role', 'member');

        $members = User::query()
            ->withCount('borrowings')
            ->where('id', '!=', $admin->id)
            ->when($role !== 'all', fn($query) => $query->where('role', $role))
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($status === 'blacklisted', fn($query) => $query->where('is_blacklisted', true))
            ->when($status === 'active', fn($query) => $query->where('is_blacklisted', false))
            ->orderBy('is_blacklisted', 'desc')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.members.index', compact('members', 'search', 'status', 'role'));
    }

    public function show(Request $request, User $member)
    {
        $admin = $request->user();
        abort_unless($admin && $admin->isAdmin(), 403);

        if ($member->id === $admin->id) {
            return redirect()->route('admin.members.index')->with('warning', 'Anda tidak dapat memantau akun Anda sendiri di halaman anggota.');
        }

        $member->loadCount('borrowings');

        $borrowingsQuery = Borrowing::with(['book.category'])
            ->where('user_id', $member->id)
            ->orderByDesc('borrow_date');

        $stats = [
            'total_borrowings' => (clone $borrowingsQuery)->count(),
            'active' => (clone $borrowingsQuery)->whereNull('return_date')->count(),
            'returned' => (clone $borrowingsQuery)->whereNotNull('return_date')->count(),
            'late' => (clone $borrowingsQuery)->whereNull('return_date')->where('due_date', '<', now())->count(),
            'total_fines' => (clone $borrowingsQuery)->sum('fine'),
        ];

        $latestBorrowings = $borrowingsQuery->limit(6)->get();

        return view('admin.members.show', compact('member', 'stats', 'latestBorrowings'));
    }

    public function ban(Request $request, User $member)
    {
        $admin = $request->user();
        abort_unless($admin && $admin->isAdmin(), 403);

        if ($member->isAdmin()) {
            return redirect()->route('admin.members.index')->with('error', 'Anda tidak dapat mem-blacklist akun admin.');
        }

        $validated = $request->validate([
            'ban_reason' => ['required', 'string', 'max:255'],
        ]);

        $member->update([
            'is_blacklisted' => true,
            'banned_at' => Carbon::now(),
            'ban_reason' => $validated['ban_reason'],
        ]);

        return redirect()->route('admin.members.show', $member)->with('success', 'Anggota berhasil di-blacklist.');
    }

    public function unban(Request $request, User $member)
    {
        $admin = $request->user();
        abort_unless($admin && $admin->isAdmin(), 403);

        $member->update([
            'is_blacklisted' => false,
            'banned_at' => null,
            'ban_reason' => null,
        ]);

        return redirect()->route('admin.members.show', $member)->with('success', 'Anggota berhasil dipulihkan.');
    }
}
