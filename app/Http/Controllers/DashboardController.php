<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tournament;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $availableTournaments = Tournament::with('participants')
        ->get()
        ->filter(function ($tournament) use ($user) {
            // Show tournament if:
            // 1. User has not joined OR
            // 2. User has joined (to show Pending/Confirmed/Cancelled)
            return !$tournament->participants->contains($user) 
                || $tournament->participants->contains($user);
        });

        return view('dashboard', compact('user', 'availableTournaments'));
    }
}
