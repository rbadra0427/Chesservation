<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use Illuminate\Http\Request;

class TournamentController extends Controller
{
    // Display a list of tournaments
    public function index()
    {
        $tournaments = Tournament::where('user_id', auth()->id())->get();
        return view('tournaments.index', compact('tournaments'));
    }

    // Show available tournaments for participants
    public function availableTournaments()  
    {
        $userId = auth()->id();

        $tournaments = Tournament::whereDoesntHave('participants', function($query) use ($userId) {
            $query->where('user_id', $userId);    
        })->get();

        return view('tournaments.available', compact('tournaments'));
    }

    // Show form to create a new tournament
    public function create()
    {
        return view('tournaments.create');
    }

    // Store a new tournament
    public function store(Request $request)
    {
        $request->validate([
            'tour_name' => 'required|string|max:255',
            'tour_venue' => 'required|string|max:255',
            'tour_date' => 'required|date',
            'tour_max_participants' => 'required|integer|min:1',
            'tour_description' => 'required|string',
        ]);

        Tournament::create([
        'tour_name' => $request->tour_name,
        'tour_venue' => $request->tour_venue,
        'tour_date' => $request->tour_date,
        'tour_max_participants' => $request->tour_max_participants,
        'tour_description' => $request->tour_description,
        'user_id' => auth()->id(),
    ]);

        return redirect()->route('tournaments.index')
            ->with('success', 'Tournament created successfully.');
    }

    // Show a single tournament
    public function show(Tournament $tournament)
    {
        return view('tournaments.show', compact('tournament'));
    }

    // Show form to edit a tournament
    public function edit(Tournament $tournament)
    {
        return view('tournaments.edit', compact('tournament'));
    }

    // Update a tournament
    public function update(Request $request, Tournament $tournament)
    {
        $request->validate([
            'tour_name' => 'required|string|max:255',
            'tour_venue' => 'required|string|max:255',
            'tour_date' => 'required|date',
            'tour_max_participants' => 'required|integer|min:1',
            'tour_description' => 'required|string',
        ]);

        $tournament->update($request->all());

        return redirect()->route('tournaments.index')
            ->with('success', 'Tournament updated successfully.');
    }

    // Delete a tournament
    public function destroy(Tournament $tournament)
    {
        $tournament->delete();

        return redirect()->route('tournaments.index')
            ->with('success', 'Tournament deleted successfully.');
    }

    // Join a tournament
    public function join(Tournament $tournament)
    {
        $user = auth()->user();

        // Check if the participant has already joined
        if ($tournament->participants()->where('user_id', $user->id)->exists()) {
        return redirect()->back()->with('error', 'You have already joined this tournament.');
        }

        // Add the participant to the tournament
        $tournament->participants()->attach($user->id, [
        'par_status' => 'Pending'
    ]);

        return redirect()->back()->with('success', 'You have successfully joined the tournament!');
    }

    // Update participant status
    public function updateParticipantStatus(Tournament $tournament, $participantId, Request $request)
    {
    $request->validate([
        'status' => 'required|in:Pending,Confirmed,Cancelled',
    ]);

    // Update the pivot table (participants)
    $tournament->participants()->updateExistingPivot($participantId, [
        'par_status' => $request->status
    ]);

    return back()->with('success', 'Participant status updated successfully.');
    }

    // Display participants for a tournament (for organizer)
    public function participants(Tournament $tournament)
    {
        // Ensure only the organizer can view this
        if ($tournament->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        return view('tournaments.participants', compact('tournament'));
    }

}
