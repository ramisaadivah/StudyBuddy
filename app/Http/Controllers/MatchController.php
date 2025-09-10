<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class MatchController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $matchedUsers = $user->matchedUsers();

        return view('matches.index', compact('matchedUsers'));
    }
}
