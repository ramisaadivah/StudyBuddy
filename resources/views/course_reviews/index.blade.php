@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    <h2 class="text-3xl font-extrabold mb-6 text-pastel-purple">Post a Review About Any Course</h2>

    @if(session('success'))
        <div class="mb-4 p-3 bg-pastel-green bg-opacity-40 border border-pastel-green rounded-md text-pastel-green-dark font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('course_reviews.store') }}" class="mb-12 bg-pastel-yellow-light rounded-xl p-6 shadow-md max-w-xl mx-auto">
        @csrf
        <h3 class="text-xl font-semibold mb-4 text-pastel-pink">Write a Review</h3>

        <!-- Course Selector -->
        <label for="course_id" class="block mb-1 font-semibold text-pastel-purple">Course</label>
        <select id="course_id" name="course_id" class="w-full mb-4 rounded-lg border border-pastel-orange shadow-inner focus:ring-pastel-orange focus:border-pastel-orange" required>
            <option value="" disabled selected>Choose a course...</option>
            @foreach($courses as $course)
                <option value="{{ $course->id }}">{{ $course->name }} [{{ $course->code }}]</option>
            @endforeach
        </select>

        <label for="rating" class="block mb-1 font-semibold text-pastel-purple">Rating</label>
        <select id="rating" name="rating" class="w-full mb-4 rounded-lg border border-pastel-orange shadow-inner focus:ring-pastel-orange focus:border-pastel-orange" required>
            <option value="5">5 – Excellent</option>
            <option value="4">4 – Very Good</option>
            <option value="3">3 – Good</option>
            <option value="2">2 – Fair</option>
            <option value="1">1 – Poor</option>
        </select>

        <label for="review_text" class="block mb-1 font-semibold text-pastel-purple">Your Review</label>
        <textarea id="review_text" name="review_text" rows="5" class="w-full mb-4 rounded-lg border border-pastel-orange shadow-inner focus:ring-pastel-orange focus:border-pastel-orange" required>{{ old('review_text') }}</textarea>

        <button type="submit" class="bg-pastel-pink hover:bg-pastel-pink-dark text-white font-bold py-2 px-6 rounded-full shadow-lg transition duration-300 ease-in-out w-full">
            Submit Review
        </button>
    </form>

    <h3 class="text-2xl font-bold mb-6 text-pastel-purple text-center">All Recent Reviews</h3>
    <div class="space-y-6 max-w-3xl mx-auto">
        @forelse($recentReviews as $review)
            <div class="bg-pastel-blue-light rounded-lg p-5 shadow-md border border-pastel-blue">
                <div class="flex justify-between items-center mb-2">
                    <div class="font-semibold text-pastel-purple">{{ $review->user->name }}</div>
                    <div class="font-semibold text-pastel-orange">
                        For: <span class="italic">{{ $review->course->name }}</span>
                        • Rating: {{ $review->rating }}/5
                    </div>
                </div>
                <p class="text-pastel-purple-light leading-relaxed">{{ $review->review_text }}</p>
                <small class="block mt-3 text-pastel-purple-light">{{ $review->created_at->format('M d, Y') }}</small>
            </div>
        @empty
            <p class="text-center text-pastel-purple-light font-light italic">No reviews yet. Be the first to share your thoughts!</p>
        @endforelse
    </div>
</div>
<style>
    .text-pastel-purple { color: #6B5B95; }
    .text-pastel-purple-light { color: #A398D1; }
    .text-pastel-orange { color: #F4A261; }
    .text-pastel-pink { color: #E76F51; }
    .bg-pastel-pink-dark { background-color: #D1573C !important; }
    .bg-pastel-yellow-light { background-color: #FFF5BA; }
    .bg-pastel-green { background-color: #9AE6B4; }
    .text-pastel-green-dark { color: #276749; }
    .bg-pastel-blue-light { background-color: #BEE3F8; }
    .border-pastel-blue { border-color: #90CDF4; }
    .border-pastel-orange { border-color: #F4A261; }
    .focus\:ring-pastel-orange:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(244, 162, 97, 0.6);
    }
    .focus\:border-pastel-orange:focus {
        border-color: #F4A261;
    }
</style>
@endsection
