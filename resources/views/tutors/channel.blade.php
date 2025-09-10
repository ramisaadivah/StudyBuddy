@extends('layouts.app')

@section('content')
    <h2 class="text-xl font-bold">{{ $channel->tutor->name }} ({{ $channel->subject }})'s Channel</h2>

    <!-- Chat messages -->
    <div id="messages" class="bg-white rounded-lg p-4 mb-4">
        @foreach ($messages as $message)
            <div class="mb-2">
                <strong>{{ $message->user->name }}:</strong> {{ $message->message }}
            </div>
        @endforeach
    </div>

    <!-- Message form -->
    <form method="POST" action="{{ route('tutors.sendMessage', $channel->id) }}" class="flex gap-2 mb-6">
        @csrf
        <input type="text" name="message" class="border rounded px-3 py-1 flex-1" placeholder="Type your question..." required />
        <button type="submit" class="btn-pastel-yellow">Send</button>
    </form>

    <!-- Tutor's Whiteboard -->
    @if(Auth::id() === $channel->tutor_id)
        @include('tutors.whiteboard', compact('channel'))
    @endif
@endsection
