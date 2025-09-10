<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * Show form to edit user's courses.
     *
     * @return \Illuminate\View\View
     */
    public function edit()
    {
        $user = Auth::user();

        if (!$user) {
            abort(403, 'Unauthorized');
        }

        // Load user's courses
        $user->load('courses');

        // Get all available courses
        $courses = Course::all();

        // Get user's course IDs for pre-checking checkboxes
        $userCourseIds = $user->courses->pluck('id')->toArray();

        return view('profile.courses', compact('courses', 'userCourseIds', 'user'));
    }

    /**
     * Update user's selected courses.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $request->validate([
            'courses' => 'nullable|array',
            'courses.*' => 'exists:courses,id',
        ]);

        $user = Auth::user();

        if (!$user) {
            abort(403, 'Unauthorized');
        }

        // Sync user's courses: add new and remove unchecked
        $user->courses()->sync($request->input('courses', []));

        return redirect()->route('profile.courses.edit')->with('status', 'courses-updated');
    }
}





