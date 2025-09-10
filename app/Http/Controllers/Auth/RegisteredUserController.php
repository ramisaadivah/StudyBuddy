<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        // No need to pass courses anymore since input is free text
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'course_codes' => ['required', 'string'],
        ]);

        // Parse and clean course codes input
        $codesInput = $request->input('course_codes'); // e.g. "CSE101, MAT102"
        $codes = collect(explode(',', $codesInput))
            ->map(fn($code) => strtoupper(trim($code)))
            ->filter(fn($code) => $code !== '')
            ->unique()
            ->toArray();

        // Fetch existing courses by code
        $existingCourses = Course::whereIn('code', $codes)->get();

        // Create new courses if not exist
        $existingCodes = $existingCourses->pluck('code')->toArray();
        $newCodes = array_diff($codes, $existingCodes);

        foreach ($newCodes as $newCode) {
            $existingCourses->push(Course::create([
                'code' => $newCode,
                'name' => $newCode, // Optional, adjust as needed
            ]));
        }

        // Create the user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Attach all courses found or created
        $user->courses()->attach($existingCourses->pluck('id')->toArray());

        event(new Registered($user));

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }
}

