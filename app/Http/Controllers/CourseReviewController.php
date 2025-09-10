<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\CourseReview;
use Illuminate\Support\Facades\Auth;

class CourseReviewController extends Controller
{
    // Show review form and recent reviews for any course
    public function index()
    {
        // Fetch all courses for the selection dropdown
        $courses = Course::all();
        // Fetch recent reviews for all courses, include course and user relationship
        $recentReviews = CourseReview::with('user', 'course')->latest()->take(10)->get();

        return view('course_reviews.index', compact('courses', 'recentReviews'));
    }

    // Store a new review for the selected course
    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'review_text' => 'required|string|max:2000',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        // One review per user per course
        CourseReview::updateOrCreate(
            [
                'course_id' => $request->course_id,
                'user_id' => Auth::id()
            ],
            [
                'review_text' => $request->review_text,
                'rating' => $request->rating
            ]
        );

        return redirect()->route('course_reviews.index')
            ->with('success', 'Review submitted successfully.');
    }
}
