<?php

namespace App\Http\Controllers;

use App\Models\SkillSession;
use App\Models\SwapRequest;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();

        $upcomingSessions = SkillSession::where(function ($q) use ($user) {
                                            $q->where('teacher_id', $user->id)
                                              ->orWhere('student_id', $user->id);
                                        })
                                        ->where('status', 'scheduled')
                                        ->where('start_time', '>', now())
                                        ->with(['teacher', 'student', 'swapRequest'])
                                        ->orderBy('start_time')
                                        ->get();

        $pastSessions = SkillSession::where(function ($q) use ($user) {
                                        $q->where('teacher_id', $user->id)
                                          ->orWhere('student_id', $user->id);
                                    })
                                    ->where('status', 'completed')
                                    ->with(['teacher', 'student', 'swapRequest'])
                                    ->orderBy('start_time', 'desc')
                                    ->paginate(10);

        return view('sessions.index', compact('upcomingSessions', 'pastSessions'));
    }

    public function create(SwapRequest $swapRequest)
    {
        if ($swapRequest->status !== 'accepted') {
            return redirect()->back()->with('error', 'Swap must be accepted first.');
        }

        if (Auth::id() !== $swapRequest->requester_id && Auth::id() !== $swapRequest->receiver_id) {
            abort(403);
        }

        return view('sessions.create', compact('swapRequest'));
    }

    public function store(Request $request, SwapRequest $swapRequest)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'platform' => 'required|in:zoom,google_meet,microsoft_teams,skype,in_person,other',
            'meeting_link' => 'nullable|url',
            'meeting_id' => 'nullable|string|max:100',
            'meeting_password' => 'nullable|string|max:100',
            'start_time' => 'required|date|after:now',
            'duration_minutes' => 'required|integer|min:15|max:480',
        ]);

        $session = SkillSession::create([
            'swap_request_id' => $swapRequest->id,
            'teacher_id' => $swapRequest->requester_id,
            'student_id' => $swapRequest->receiver_id,
            'title' => $request->title,
            'description' => $request->description,
            'platform' => $request->platform,
            'meeting_link' => $request->meeting_link,
            'meeting_id' => $request->meeting_id,
            'meeting_password' => $request->meeting_password,
            'start_time' => $request->start_time,
            'duration_minutes' => $request->duration_minutes,
            'status' => 'scheduled',
        ]);

        // Notify both parties
        Notification::send(
            $swapRequest->receiver_id,
            'Session Scheduled! 📅',
            'A session has been scheduled for ' . $session->start_time->format('M d, Y h:i A'),
            'session_reminder',
            ['session_id' => $session->id],
            route('sessions.show', $session)
        );

        Notification::send(
            $swapRequest->requester_id,
            'Session Scheduled! 📅',
            'A session has been scheduled for ' . $session->start_time->format('M d, Y h:i A'),
            'session_reminder',
            ['session_id' => $session->id],
            route('sessions.show', $session)
        );

        return redirect()->route('sessions.show', $session)
                         ->with('success', 'Session scheduled successfully!');
    }

    public function show(SkillSession $session)
    {
        if (Auth::id() !== $session->teacher_id && Auth::id() !== $session->student_id) {
            abort(403);
        }

        $session->load(['teacher', 'student', 'swapRequest', 'review']);

        return view('sessions.show', compact('session'));
    }

    public function complete(Request $request, SkillSession $session)
    {
        if (Auth::id() !== $session->teacher_id && Auth::id() !== $session->student_id) {
            abort(403);
        }

        $request->validate([
            'actual_duration_minutes' => 'nullable|integer|min:1',
            'notes' => 'nullable|string|max:1000',
        ]);

        $session->complete($request->actual_duration_minutes);

        if ($request->notes) {
            $field = Auth::id() === $session->teacher_id ? 'teacher_notes' : 'student_notes';
            $session->update([$field => $request->notes]);
        }

        return redirect()->route('sessions.show', $session)
                         ->with('success', 'Session marked as completed!');
    }

    public function cancel(Request $request, SkillSession $session)
    {
        if (Auth::id() !== $session->teacher_id && Auth::id() !== $session->student_id) {
            abort(403);
        }

        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        $session->cancel($request->reason);

        $otherUserId = Auth::id() === $session->teacher_id
            ? $session->student_id
            : $session->teacher_id;

        Notification::send(
            $otherUserId,
            'Session Cancelled',
            Auth::user()->name . ' cancelled the scheduled session.',
            'system',
            ['session_id' => $session->id],
            route('sessions.index')
        );

        return redirect()->route('sessions.index')
                         ->with('info', 'Session cancelled.');
    }

    public function reschedule(Request $request, SkillSession $session)
    {
        if (Auth::id() !== $session->teacher_id && Auth::id() !== $session->student_id) {
            abort(403);
        }

        $request->validate([
            'start_time' => 'required|date|after:now',
            'duration_minutes' => 'required|integer|min:15|max:480',
        ]);

        $session->update([
            'start_time' => $request->start_time,
            'duration_minutes' => $request->duration_minutes,
            'status' => 'rescheduled',
        ]);

        $otherUserId = Auth::id() === $session->teacher_id
            ? $session->student_id
            : $session->teacher_id;

        Notification::send(
            $otherUserId,
            'Session Rescheduled 📅',
            Auth::user()->name . ' rescheduled the session to ' . $session->fresh()->start_time->format('M d, Y h:i A'),
            'session_reminder',
            ['session_id' => $session->id],
            route('sessions.show', $session)
        );

        return redirect()->route('sessions.show', $session)
                         ->with('success', 'Session rescheduled successfully!');
    }
}