<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SwapRequest;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SwapController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();

        $sentRequests = $user->sentSwapRequests()
                             ->with(['receiver', 'requesterSkill.skill', 'receiverSkill.skill'])
                             ->latest()
                             ->paginate(10);

        $receivedRequests = $user->receivedSwapRequests()
                                 ->with(['requester', 'requesterSkill.skill', 'receiverSkill.skill'])
                                 ->latest()
                                 ->paginate(10);

        $activeSwaps = SwapRequest::where(function ($q) use ($user) {
                                    $q->where('requester_id', $user->id)
                                      ->orWhere('receiver_id', $user->id);
                                  })
                                  ->where('status', 'accepted')
                                  ->with(['requester', 'receiver'])
                                  ->get();

        return view('swaps.index', compact('sentRequests', 'receivedRequests', 'activeSwaps'));
    }

    public function create($userId)
    {
        $receiver = User::with(['skillsOffered', 'skillsWanted'])->findOrFail($userId);
        $currentUser = Auth::user()->load(['skillsOffered', 'skillsWanted']);

        if ($receiver->id === Auth::id()) {
            return redirect()->back()->with('error', 'You cannot swap with yourself.');
        }

        return view('swaps.create', compact('receiver', 'currentUser'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'requester_skill_id' => 'required|exists:user_skills,id',
            'receiver_skill_id' => 'required|exists:user_skills,id',
            'title' => 'required|string|max:255',
            'message' => 'nullable|string|max:1000',
            'type' => 'required|in:swap,paid',
            'amount' => 'nullable|required_if:type,paid|numeric|min:1',
            'duration_weeks' => 'nullable|integer|min:1|max:52',
            'sessions_per_week' => 'nullable|integer|min:1|max:7',
            'minutes_per_session' => 'nullable|integer|min:15|max:480',
            'scheduled_at' => 'nullable|date|after:now',
        ]);

        $validated['requester_id'] = Auth::id();
        $validated['status'] = 'pending';

        $swap = SwapRequest::create($validated);

        // Send notification
        Notification::send(
            $validated['receiver_id'],
            'New Swap Request!',
            Auth::user()->name . ' wants to swap skills with you.',
            'swap_request',
            ['swap_id' => $swap->id],
            route('swaps.show', $swap)
        );

        return redirect()->route('swaps.show', $swap)
                         ->with('success', 'Swap request sent successfully!');
    }

    public function show(SwapRequest $swapRequest)
    {
        $this->authorizeSwap($swapRequest);

        $swapRequest->load([
            'requester', 'receiver',
            'requesterSkill.skill',
            'receiverSkill.skill',
            'sessions', 'reviews'
        ]);

        return view('swaps.show', compact('swapRequest'));
    }

    public function respond(Request $request, SwapRequest $swapRequest)
    {
        $this->authorizeSwap($swapRequest);

        $request->validate([
            'status' => 'required|in:accepted,rejected',
        ]);

        if ($request->status === 'accepted') {
            $swapRequest->accept();

            Notification::send(
                $swapRequest->requester_id,
                'Swap Request Accepted!',
                $swapRequest->receiver->name . ' accepted your swap request.',
                'swap_accepted',
                ['swap_id' => $swapRequest->id],
                route('swaps.show', $swapRequest)
            );

            return redirect()->route('swaps.show', $swapRequest)
                             ->with('success', 'Swap accepted! You can now message each other.');
        }

        $swapRequest->update(['status' => 'rejected']);

        Notification::send(
            $swapRequest->requester_id,
            'Swap Request Rejected',
            $swapRequest->receiver->name . ' rejected your swap request.',
            'swap_rejected',
            ['swap_id' => $swapRequest->id],
            route('swaps.index')
        );

        return redirect()->route('swaps.index')
                         ->with('info', 'Swap request rejected.');
    }

    public function complete(SwapRequest $swapRequest)
    {
        $this->authorizeSwap($swapRequest);

        $userId = Auth::id();

        if ($swapRequest->requester_id === $userId) {
            $swapRequest->update(['requester_completed' => true]);
        } else {
            $swapRequest->update(['receiver_completed' => true]);
        }

        // Complete only when both confirm
        if ($swapRequest->fresh()->requester_completed && $swapRequest->fresh()->receiver_completed) {
            $swapRequest->complete();

            Notification::send(
                $swapRequest->requester_id,
                'Swap Completed! 🎉',
                'Your swap with ' . $swapRequest->receiver->name . ' is complete. Leave a review!',
                'swap_completed',
                ['swap_id' => $swapRequest->id],
                route('reviews.create', $swapRequest)
            );

            Notification::send(
                $swapRequest->receiver_id,
                'Swap Completed! 🎉',
                'Your swap with ' . $swapRequest->requester->name . ' is complete. Leave a review!',
                'swap_completed',
                ['swap_id' => $swapRequest->id],
                route('reviews.create', $swapRequest)
            );
        }

        return redirect()->route('swaps.show', $swapRequest)
                         ->with('success', 'Marked as complete. Waiting for other party to confirm.');
    }

    public function cancel(Request $request, SwapRequest $swapRequest)
    {
        $this->authorizeSwap($swapRequest);

        $request->validate([
            'reason' => 'nullable|string|max:500'
        ]);

        $swapRequest->cancel($request->reason);

        return redirect()->route('swaps.index')
                         ->with('info', 'Swap cancelled.');
    }

    public function dispute(Request $request, SwapRequest $swapRequest)
    {
        $this->authorizeSwap($swapRequest);

        $request->validate([
            'dispute_reason' => 'required|string|max:1000'
        ]);

        $swapRequest->update([
            'is_disputed' => true,
            'dispute_reason' => $request->dispute_reason
        ]);

        return redirect()->route('swaps.show', $swapRequest)
                         ->with('warning', 'Dispute submitted. Admin will review within 24 hours.');
    }

    private function authorizeSwap(SwapRequest $swapRequest)
    {
        if (Auth::id() !== $swapRequest->requester_id && Auth::id() !== $swapRequest->receiver_id) {
            abort(403, 'Unauthorized action.');
        }
    }
}