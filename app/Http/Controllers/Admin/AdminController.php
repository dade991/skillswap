<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SwapRequest;
use App\Models\SkillSession;
use App\Models\Review;
use App\Models\Report;
use App\Models\Transaction;
use App\Models\Skill;
use App\Models\Notification;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'new_users_today' => User::whereDate('created_at', today())->count(),
            'total_swaps' => SwapRequest::count(),
            'completed_swaps' => SwapRequest::where('status', 'completed')->count(),
            'pending_swaps' => SwapRequest::where('status', 'pending')->count(),
            'total_sessions' => SkillSession::count(),
            'total_reviews' => Review::count(),
            'pending_reports' => Report::where('status', 'pending')->count(),
            'total_revenue' => Transaction::where('type', 'commission')
                                           ->where('status', 'completed')
                                           ->sum('amount'),
            'revenue_today' => Transaction::where('type', 'commission')
                                           ->where('status', 'completed')
                                           ->whereDate('created_at', today())
                                           ->sum('amount'),
        ];

        $recentUsers = User::latest()->limit(5)->get();
        $recentSwaps = SwapRequest::with(['requester', 'receiver'])->latest()->limit(5)->get();
        $pendingReports = Report::where('status', 'pending')->with(['reporter', 'reported'])->latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentSwaps', 'pendingReports'));
    }

    public function users(Request $request)
    {
        $query = User::withTrashed();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            match($request->status) {
                'banned' => $query->where('is_banned', true),
                'verified' => $query->where('is_verified', true),
                'deleted' => $query->onlyTrashed(),
                'premium' => $query->where('account_type', 'premium'),
                default => null
            };
        }

        $users = $query->latest()->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function banUser(Request $request, User $user)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $user->update(['is_banned' => true]);

        Notification::send(
            $user->id,
            'Account Suspended',
            'Your account has been suspended. Reason: ' . $request->reason,
            'system'
        );

        return redirect()->back()->with('success', 'User banned successfully.');
    }

    public function unbanUser(User $user)
    {
        $user->update(['is_banned' => false]);

        Notification::send(
            $user->id,
            'Account Reinstated',
            'Your account has been reinstated. You can now use SkillSwap again.',
            'system'
        );

        return redirect()->back()->with('success', 'User unbanned successfully.');
    }

    public function verifyUser(User $user)
    {
        $user->update([
            'is_verified' => true,
            'verified_at' => now()
        ]);

        Notification::send(
            $user->id,
            'Account Verified ✅',
            'Congratulations! Your SkillSwap account has been verified.',
            'system'
        );

        return redirect()->back()->with('success', 'User verified successfully.');
    }

    public function reports(Request $request)
    {
        $query = Report::with(['reporter', 'reported']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $reports = $query->latest()->paginate(20);

        return view('admin.reports.index', compact('reports'));
    }

    public function resolveReport(Request $request, Report $report)
    {
        $request->validate([
            'action' => 'required|in:resolve,dismiss',
            'notes' => 'nullable|string|max:1000',
            'ban_user' => 'nullable|boolean',
        ]);

        if ($request->action === 'resolve') {
            $report->resolve(auth()->id(), $request->notes);
        } else {
            $report->dismiss(auth()->id(), $request->notes);
        }

        if ($request->boolean('ban_user')) {
            $report->reported->update(['is_banned' => true]);
        }

        return redirect()->back()->with('success', 'Report ' . $request->action . 'd successfully.');
    }

    public function swaps(Request $request)
    {
        $query = SwapRequest::with(['requester', 'receiver']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('disputed')) {
            $query->where('is_disputed', true);
        }

        $swaps = $query->latest()->paginate(20);

        return view('admin.swaps.index', compact('swaps'));
    }

    public function skills(Request $request)
    {
        $skills = Skill::withCount(['usersWhoOffer', 'usersWhoWant'])
                        ->latest()
                        ->paginate(20);

        return view('admin.skills.index', compact('skills'));
    }

    public function transactions(Request $request)
    {
        $query = Transaction::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $transactions = $query->latest()->paginate(20);

        $totalRevenue = Transaction::where('type', 'commission')
                                    ->where('status', 'completed')
                                    ->sum('amount');

        return view('admin.transactions.index', compact('transactions', 'totalRevenue'));
    }

    public function sendSystemNotification(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|max:1000',
            'target' => 'required|in:all,premium,free',
        ]);

        $query = User::where('is_banned', false);

        if ($request->target !== 'all') {
            $query->where('account_type', $request->target);
        }

        $users = $query->get();

        foreach ($users as $user) {
            Notification::send(
                $user->id,
                $request->title,
                $request->body,
                'system'
            );
        }

        return redirect()->back()
                         ->with('success', 'Notification sent to ' . $users->count() . ' users.');
    }
}