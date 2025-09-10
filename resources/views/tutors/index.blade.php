@extends('layouts.app')

@section('header')
    <h2 class="text-2xl font-bold mb-6">Tutor Channels</h2>
    <a href="{{ route('tutors.create') }}" class="btn-pastel-yellow mb-6 inline-block px-4 py-2 rounded-lg bg-yellow-300 font-semibold shadow hover:bg-yellow-400">
        + Create New Channel
    </a>
@endsection

@section('content')
    @if(session('success'))
        <div class="mb-4 text-green-600">
            {{ session('success') }}
        </div>
    @endif

    @if ($channels->count())
        @foreach ($channels as $channel)
            <div class="mb-4 p-4 bg-yellow-50 rounded-lg shadow">
                <h3 class="font-semibold text-lg">{{ $channel->tutor->name }} ({{ $channel->subject }})</h3>
                <a href="{{ route('tutors.channel', $channel->id) }}" class="btn-pastel-yellow mt-2 inline-block px-4 py-2 rounded bg-yellow-200 shadow hover:bg-yellow-300">Join Channel</a>
            </div>
        @endforeach
    @else
        <div class="text-gray-600 text-lg mt-12 text-center">
            No tutor channels yet.<br>
            <a href="{{ route('tutors.create') }}" class="text-indigo-600 underline font-bold hover:text-indigo-800">Be the first to create one!</a>
        </div>
    @endif
@endsection

