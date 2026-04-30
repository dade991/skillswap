<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $conversations = Conversation::where('user_one', Auth::id())
                                     ->orWhere('user_two', Auth::id())
                                     ->where('status', 'active')
                                     ->with(['userOne', 'userTwo', 'lastMessage'])
                                     ->orderBy('last_message_at', 'desc')
                                     ->paginate(20);

        return view('messages.index', compact('conversations'));
    }

    public function show(Conversation $conversation)
    {
        $this->authorizeConversation($conversation);

        $conversation->markAsRead(Auth::id());

        $messages = $conversation->messages()
                                 ->with(['sender', 'replyTo.sender'])
                                 ->paginate(50);

        $otherUser = $conversation->getOtherUser(Auth::id());

        return view('messages.show', compact('conversation', 'messages', 'otherUser'));
    }

    public function store(Request $request, Conversation $conversation)
    {
        $this->authorizeConversation($conversation);

        $request->validate([
            'content' => 'required_without:file|nullable|string|max:5000',
            'file' => 'nullable|file|max:10240',
            'type' => 'nullable|in:text,image,file,audio',
            'reply_to_id' => 'nullable|exists:messages,id',
        ]);

        $data = [
            'user_id' => Auth::id(),
            'type' => $request->type ?? 'text',
            'content' => $request->content,
            'reply_to_id' => $request->reply_to_id,
        ];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $data['file_url'] = $file->store('messages', 'public');
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
            $data['file_type'] = $file->getMimeType();
            $data['type'] = str_contains($file->getMimeType(), 'image') ? 'image' : 'file';
        }

        $message = $conversation->sendMessage(Auth::id(), $request->content, $data['type']);
        $message->update($data);

        $otherUser = $conversation->getOtherUser(Auth::id());

        Notification::send(
            $otherUser->id,
            'New Message',
            Auth::user()->name . ': ' . substr($request->content ?? 'Sent a file', 0, 50),
            'new_message',
            ['conversation_id' => $conversation->id],
            route('messages.show', $conversation)
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message->load('sender', 'replyTo.sender'),
                'success' => true
            ]);
        }

        return redirect()->route('messages.show', $conversation);
    }

    public function react(Request $request, Message $message)
    {
        $request->validate([
            'emoji' => 'required|string|max:10',
        ]);

        $message->addReaction(Auth::id(), $request->emoji);

        return response()->json(['success' => true, 'reactions' => $message->fresh()->reactions]);
    }

    public function edit(Request $request, Message $message)
    {
        if ($message->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'content' => 'required|string|max:5000',
        ]);

        $message->editMessage($request->content);

        return response()->json(['success' => true, 'message' => $message->fresh()]);
    }

    public function destroy(Message $message)
    {
        if ($message->user_id !== Auth::id()) {
            abort(403);
        }

        $message->deleteMessage();

        return response()->json(['success' => true]);
    }

    public function archive(Conversation $conversation)
    {
        $this->authorizeConversation($conversation);

        $userId = Auth::id();

        if ($conversation->user_one === $userId) {
            $conversation->update(['user_one_archived' => true]);
        } else {
            $conversation->update(['user_two_archived' => true]);
        }

        return redirect()->route('messages.index')
                         ->with('success', 'Conversation archived.');
    }

    private function authorizeConversation(Conversation $conversation)
    {
        if (Auth::id() !== $conversation->user_one && Auth::id() !== $conversation->user_two) {
            abort(403, 'Unauthorized action.');
        }
    }
}