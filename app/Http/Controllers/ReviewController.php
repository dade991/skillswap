<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\SwapRequest;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create(SwapRequest $swapRequest)
    {
        if ($swapRequest->status !== 'completed') {
            return redirect()->route('swaps.show', $swapRequest)
                             ->with('error', 'You can only review completed swaps.');
        }

        if (Auth::id() !== $swapRequest->requester_id && Auth::id() !== $swapRequest->receiver_id) {
            abort(403);
        }

        $alreadyReviewed = Review::where('swap_request_id', $swapRequest->id)
                                  ->where('reviewer_id', Auth::id())
                                  ->exists();

        if ($alreadyReviewed) {
            return redirect()->route('swaps.show', $swapRequest)
                             ->with('error', 'You have already reviewed this swap.');
        }

        $reviewee = Auth::id() === $swapRequest->requester_id
            ? $swapRequest->receiver
            : $swapRequest->requester;

        return view('reviews.create', compact('swapRequest', 'reviewee'));
    }

    public function store(Request $request, SwapRequest $swapRequest)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'communication_rating' => 'nullable|integer|min:1|max:5',
            'knowledge_rating' => 'nullable|integer|min:1|max:5',
            'punctuality_rating' => 'nullable|integer|min:1|max:5',
            'title' => 'nullable|string|max:255',
            'comment' => 'nullable|string|max:1000',
            'tags' => 'nullable|array',
        ]);

        $revieweeId = Auth::id() === $swapRequest->requester_id
            ? $swapRequest->receiver_id
            : $swapRequest->requester_id;

        $review = Review::create([
            'swap_request_id' => $swapRequest->id,
            'reviewer_id' => Auth::id(),
            'reviewee_id' => $revieweeId,
            'rating' => $request->rating,
            'communication_rating' => $request->communication_rating,
            'knowledge_rating' => $request->knowledge_rating,
            'punctuality_rating' => $request->punctuality_rating,
            'title' => $request->title,
            'comment' => $request->comment,
            'tags' => $request->tags,
        ]);

        // Update reviewee average rating
        $review->reviewee->updateAverageRating();

        // Send notification
        Notification::send(
            $revieweeId,
            'New Review Received! ⭐',
            Auth::user()->name . ' left you a ' . $request->rating . '-star review.',
            'new_review',
            ['review_id' => $review->id],
            route('profile.show', $revieweeId)
        );

        return redirect()->route('profile.show', $revieweeId)
                         ->with('success', 'Review submitted successfully!');
    }

    public function index()
    {
        $reviews = Review::where('reviewee_id', Auth::id())
                          ->where('is_public', true)
                          ->with('reviewer')
                          ->latest()
                          ->paginate(10);

        return view('reviews.index', compact('reviews'));
    }

    public function report(Request $request, Review $review)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $review->update([
            'is_reported' => true,
            'report_reason' => $request->reason,
        ]);

        return response()->json(['success' => true, 'message' => 'Review reported successfully.']);
    }

    public function markHelpful(Review $review)
    {
        $review->increment('helpful_count');
        return response()->json(['success' => true, 'count' => $review->fresh()->helpful_count]);
    }
}