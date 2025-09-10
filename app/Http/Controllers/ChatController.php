<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Conversation;
use App\Models\Message;
use App\Events\MessageSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /**
     * Display the chat interface with a specific user.
     *
     * @param User $user
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function start(User $user)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $authUser = Auth::user();

        // Sort user IDs to uniquely identify conversation
        $ids = [$authUser->id, $user->id];
        sort($ids);

        // Retrieve or create conversation between users
        $conversation = Conversation::firstOrCreate([
            'user_one_id' => $ids[0],
            'user_two_id' => $ids[1],
        ]);

        // Get last 50 messages, oldest first
        $messages = $conversation->messages()
            ->with('sender')
            ->latest()
            ->take(50)
            ->get()
            ->reverse();

        return view('chat.start', compact('conversation', 'user', 'messages'));
    }

    /**
     * Handle sending a new chat message, with optional media upload.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendMessage(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        // Validate request
        $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'message' => 'nullable|string|max:2000',
            'media' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,mov,avi|max:10240', // max 10MB
        ]);

        $conversation = Conversation::findOrFail($request->conversation_id);
        $authUser = Auth::user();

        $mediaPath = null;
        $mediaType = null;

        if ($request->hasFile('media')) {
            $file = $request->file('media');
            $mediaPath = $file->store('chat_media', 'public'); // storage/app/public/chat_media
            $mediaType = $file->getMimeType();
        }

        if (empty($request->message) && !$mediaPath) {
            return response()->json(['error' => 'Message or media required'], 422);
        }

        // Create message
        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $authUser->id,
            'message' => $request->message,
            'media_path' => $mediaPath,
            'media_type' => $mediaType,
        ]);

        // Load sender relationship
        $message->load('sender');

        // Add media_url attribute
        $message->media_url = $message->media_path ? asset('storage/' . $message->media_path) : null;

        // Broadcast message to other user(s)
        broadcast(new MessageSent($message))->toOthers();

        // Return JSON response
        return response()->json($message);
    }
}







