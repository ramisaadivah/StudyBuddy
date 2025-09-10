@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create Tutor Channel</h2>
@endsection

@section('content')
    <div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-md">
        <form method="POST" action="{{ route('tutors.store') }}">
            @csrf
            <div class="mb-4">
                <label for="subject" class="block text-gray-700 font-bold mb-2">Subject / Topic</label>
                <input id="subject" name="subject" type="text" value="{{ old('subject') }}"
                       class="w-full border border-gray-300 rounded-md p-2 @error('subject') border-red-500 @enderror" required>
                @error('subject')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="btn-pastel-yellow w-full px-4 py-2 rounded bg-yellow-300 shadow hover:bg-yellow-400">
                Create Channel
            </button>
        </form>
    </div>
@endsection
