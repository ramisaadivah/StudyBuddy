<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseReviewController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\GroupChatController;
use App\Http\Controllers\TutorChannelController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
| These routes are loaded by the RouteServiceProvider within a group
| which contains the "web" middleware group. 
|
*/

// -------------------------------
// Public Landing Page
// -------------------------------
Route::get('/', function () {
    return view('welcome');
});

// -------------------------------
// Dashboard (auth + verified)
// -------------------------------
Route::get('/dashboard', function () {
    // Fetch the latest 5 notifications for the logged-in user
    $notifications = \App\Models\Notification::where('user_id', auth()->id())
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();
    return view('dashboard', compact('notifications'));
})->middleware(['auth', 'verified'])->name('dashboard');

// -------------------------------
// Authenticated Routes
// -------------------------------
Route::middleware('auth')->group(function () {

    // -------------------------------
    // Profile Management
    // -------------------------------
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // -------------------------------
    // Courses
    // -------------------------------
    Route::get('/profile/courses', [CourseController::class, 'edit'])->name('profile.courses.edit');
    Route::post('/profile/courses', [CourseController::class, 'update'])->name('profile.courses.update');

    // -------------------------------
    // Course Reviews (Allow posting for ANY course)
    // -------------------------------
    Route::get('/course-reviews', [CourseReviewController::class, 'index'])->name('course_reviews.index');
    Route::post('/course-reviews', [CourseReviewController::class, 'store'])->name('course_reviews.store');

    // -------------------------------
    // Dashboard Tasks (requires verified email)
    // -------------------------------
    Route::post('/dashboard/save-tasks', function (Request $request) {
        session(['tasks' => $request->input('tasks', [])]);
        return redirect()->route('dashboard')->with('status', 'Tasks saved!');
    })->name('dashboard.saveTasks')->middleware('verified');

    // -------------------------------
    // Matches
    // -------------------------------
    Route::get('/matches', [MatchController::class, 'index'])->name('matches.index');
    Route::post('/matches/{match}/block', [MatchController::class, 'block'])->name('matches.block');
    Route::post('/matches/{match}/unblock', [MatchController::class, 'unblock'])->name('matches.unblock');

    // -------------------------------
    // One-on-One Chats
    // -------------------------------
    Route::prefix('chat')->name('chat.')->group(function () {
        Route::get('/start/{user}', [ChatController::class, 'start'])->name('start');
        Route::post('/send', [ChatController::class, 'sendMessage'])->name('send');
    });

    // -------------------------------
    // Group Chats
    // -------------------------------
    Route::prefix('groupchats')->name('groupchats.')->group(function () {
        Route::get('/', [GroupChatController::class, 'index'])->name('index');
        Route::get('/create', [GroupChatController::class, 'create'])->name('create');
        Route::post('/', [GroupChatController::class, 'store'])->name('store');
        Route::get('/{group}', [GroupChatController::class, 'show'])->name('show');
        Route::post('/{group}/send', [GroupChatController::class, 'sendMessage'])->name('sendMessage');
        Route::post('/{group}/add-user', [GroupChatController::class, 'addUser'])->name('addUser');
        Route::delete('/{group}/remove-user/{user}', [GroupChatController::class, 'removeUser'])->name('removeUser');
    });

    // -------------------------------
    // Tutors Channels
    // -------------------------------
    Route::prefix('tutors')->name('tutors.')->group(function () {
        Route::get('/', [TutorChannelController::class, 'index'])->name('index');
        Route::get('/create', [TutorChannelController::class, 'create'])->name('create');
        Route::post('/', [TutorChannelController::class, 'store'])->name('store');
        Route::get('/channel/{id}', [TutorChannelController::class, 'show'])->name('channel');
        Route::post('/channel/{id}/message', [TutorChannelController::class, 'sendMessage'])->name('sendMessage');
    });
});

// -------------------------------
// Authentication Routes (login, register, password reset, etc.)
// -------------------------------
require __DIR__ . '/auth.php';


