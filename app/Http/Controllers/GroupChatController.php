<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Events\GroupMessageSent;

class GroupChatController extends Controller
{
    /**
     * Show all groups the authenticated user belongs to.
     */
    public function index()
    {
        $groups = Auth::user()->groups()->with('members')->get();
        return view('groupchat.index', compact('groups'));
    }

    /**
     * Show group creation form.
     */
    public function create()
    {
        $this->authorize('create', Group::class);

        $users = Auth::user()->matchedUsers(); // Only matched users available
        return view('groupchat.create', compact('users'));
    }

    /**
     * Store a new group with selected members.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Group::class);

        $request->validate([
            'name' => 'required|string|max:255',
            'member_ids' => 'required|array',
            'member_ids.*' => 'exists:users,id',
        ]);

        $group = Group::create([
            'name' => $request->name,
            'created_by' => Auth::id(),
        ]);

        // Attach creator + selected members
        $group->members()->attach(array_merge([$group->created_by], $request->member_ids));

        return redirect()
            ->route('groupchats.show', $group)
            ->with('success', 'Group created successfully!');
    }

    /**
     * Show a specific group chat with messages and members.
     */
    public function show(Group $group)
    {
        $this->authorize('view', $group);

        $messages = $group->messages()
            ->with('sender')
            ->latest()
            ->take(50)
            ->get()
            ->reverse();

        $members = $group->members;
        $allUsers = Auth::user()->matchedUsers(); // For adding new members

        return view('groupchat.show', compact('group', 'messages', 'members', 'allUsers'));
    }

    /**
     * Send a message to the group with optional media.
     */
    public function sendMessage(Request $request, Group $group)
    {
        $this->authorize('view', $group);

        $request->validate([
            'message' => 'nullable|string',
            'media' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,mov|max:10240',
        ]);

        $mediaPath = null;
        $mediaType = null;

        if ($request->hasFile('media')) {
            $mediaPath = $request->file('media')->store('group_chat_media', 'public');
            $mediaType = $request->file('media')->getMimeType();
        }

        if (!$request->message && !$mediaPath) {
            return $request->ajax() || $request->expectsJson()
                ? response()->json(['error' => 'Message or media required'], 422)
                : back()->withErrors(['message' => 'Message or media required']);
        }

        $message = $group->messages()->create([
            'sender_id' => Auth::id(),
            'message' => $request->message,
            'media_path' => $mediaPath,
            'media_type' => $mediaType,
        ]);

        broadcast(new GroupMessageSent($message, $group->id))->toOthers();

        return $request->ajax() || $request->expectsJson()
            ? response()->json($message->load('sender'))
            : redirect()->route('groupchats.show', $group)->with('success', 'Message sent!');
    }

    /**
     * Add one or multiple users to the group.
     */
    public function addUser(Request $request, Group $group)
    {
        $this->authorize('manage', $group);

        $request->validate([
            'user_id' => 'required',
        ]);

        // Allow single or multiple users
        $userIds = (array) $request->user_id;
        $group->members()->syncWithoutDetaching($userIds);

        if ($request->ajax() || $request->expectsJson()) {
            return response()->json(['success' => true, 'added_users' => $userIds]);
        }

        return back()->with('success', 'User(s) added to group!');
    }

    /**
     * Remove a user from the group.
     */
    public function removeUser(Request $request, Group $group, User $user)
    {
        $this->authorize('manage', $group);

        $group->members()->detach($user->id);

        if ($request->ajax() || $request->expectsJson()) {
            return response()->json(['success' => true, 'removed_user' => $user->id]);
        }

        return back()->with('success', 'User removed from group!');
    }
}


