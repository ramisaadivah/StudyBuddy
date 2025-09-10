<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TutorChannel;
use App\Models\ChannelMessage;
use Illuminate\Support\Facades\Auth;

class TutorChannelController extends Controller
{
    // Show list of tutor channels
    public function index()
    {
        // Load all tutor channels with tutor relationship
        $channels = TutorChannel::with('tutor')->get();

        return view('tutors.index', compact('channels'));
    }

    // Show form to create a new tutor channel
    public function create()
    {
        return view('tutors.create');
    }

    // Store new tutor channel
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
        ]);

        TutorChannel::create([
            'tutor_id' => Auth::id(),
            'subject' => $request->subject,
        ]);

        return redirect()->route('tutors.index')->with('success', 'Tutor channel created successfully.');
    }

    // Show specific tutor channel with messages
    public function show($id)
    {
        $channel = TutorChannel::with('tutor')->findOrFail($id);

        // Load messages with user relationship
        $messages = ChannelMessage::where('channel_id', $id)->with('user')->orderBy('created_at')->get();

        return view('tutors.channel', compact('channel', 'messages'));
    }

    // Handle sending message in the tutor channel
    public function sendMessage(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        ChannelMessage::create([
            'channel_id' => $id,
            'user_id' => Auth::id(),
            'message' => $request->message,
        ]);

        return redirect()->route('tutors.channel', $id);
    }
}
