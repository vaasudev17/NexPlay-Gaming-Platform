<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Models\TournamentParticipant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TournamentController extends Controller
{
    public function index()
    {
        if (!session()->has('user_id') && !session()->has('admin_id')) {
            return redirect('/login');
        }

        $userId = session('user_id');
        $tournaments = Tournament::where('status', 'active')
            ->where('end_date', '>', now())
            ->get();

        // Check participation, scores, and build per-tournament leaderboards
        foreach ($tournaments as $t) {
            $t->user_participation = TournamentParticipant::where('tournament_id', $t->id)
                ->where('user_id', $userId)
                ->first();

            // Get user's specific score if approved
            if ($t->user_participation && $t->user_participation->status === 'approved') {
                $t->user_score = \App\Models\Score::where('user_id', $userId)
                    ->where('tournament_id', $t->id)
                    ->first();
            }

            // Tournament-Specific Leaderboard (for View Rank)
            $t->leaderboard = \App\Models\Score::where('tournament_id', $t->id)
                ->with('user')
                ->orderBy('score', 'desc')
                ->take(10)
                ->get();
        }

        // Global Leaderboard (for default view)
        $globalLeaderboard = \App\Models\Score::with(['user', 'tournament'])
            ->whereNotNull('tournament_id')
            ->orderBy('score', 'desc')
            ->take(10)
            ->get();

        return view('tournaments.index', compact('tournaments', 'globalLeaderboard'));
    }

    public function showRegister($id)
    {
        if (!session()->has('user_id')) {
            return redirect('/login');
        }

        $tournament = Tournament::findOrFail($id);
        return view('tournaments.register', compact('tournament'));
    }

    public function register(Request $request, $id)
    {
        if (!session()->has('user_id')) {
            return redirect('/login');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        $userId = session('user_id');

        // Check if already registered
        $exists = TournamentParticipant::where('tournament_id', $id)
            ->where('user_id', $userId)
            ->first();

        if ($exists) {
            return redirect()->route('tournaments.index')->with('status', 'You have already registered for this tournament.');
        }

        TournamentParticipant::create([
            'tournament_id' => $id,
            'user_id' => $userId,
            'name' => $request->name,
            'email' => $request->email,
            'status' => 'pending',
        ]);

        // Notify tournament creator
        $tournament = Tournament::findOrFail($id);
        \App\Models\Notification::create([
            'user_id' => $tournament->user_id,
            'user_name' => session('user_name'),
            'type' => 'private',
            'message' => session('user_name') . " requested to join your tournament: " . $tournament->title
        ]);

        return redirect()->route('tournaments.index')->with('status', 'Registration submitted. Waiting for creator approval.');
    }

    public function manageParticipants($id)
    {
        if (!session()->has('user_id')) {
            return redirect('/login');
        }

        $tournament = Tournament::findOrFail($id);

        // Ensure only creator can manage
        if ($tournament->user_id != session('user_id')) {
            return redirect()->route('tournaments.index')->with('error', 'Unauthorized.');
        }

        $participants = TournamentParticipant::where('tournament_id', $id)->get();
        return view('tournaments.manage_participants', compact('tournament', 'participants'));
    }

    public function approveParticipant($id)
    {
        if (!session()->has('user_id')) {
            return redirect('/login');
        }

        $participant = TournamentParticipant::findOrFail($id);
        $tournament = Tournament::findOrFail($participant->tournament_id);

        if ($tournament->user_id != session('user_id')) {
            return back()->with('error', 'Unauthorized.');
        }

        $participant->status = 'approved';
        $participant->save();

        // Notify participant
        \App\Models\Notification::create([
            'user_id' => $participant->user_id,
            'user_name' => 'System',
            'type' => 'private',
            'message' => "Your request to join '{$tournament->title}' has been approved!"
        ]);

        return back()->with('success', 'Participant approved.');
    }

    public function rejectParticipant($id)
    {
        if (!session()->has('user_id')) {
            return redirect('/login');
        }

        $participant = TournamentParticipant::findOrFail($id);
        $tournament = Tournament::findOrFail($participant->tournament_id);

        if ($tournament->user_id != session('user_id')) {
            return back()->with('error', 'Unauthorized.');
        }

        $participant->delete();

        return back()->with('success', 'Participant rejected.');
    }

    public function create()
    {
        if (!session()->has('user_id')) {
            return redirect('/login');
        }

        return view('tournaments.create');
    }

    public function store(Request $request)
    {
        if (!session()->has('user_id')) {
            return redirect('/login');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'game_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'max_participants' => 'nullable|integer|min:2',
        ]);

        Tournament::create([
            'user_id' => session('user_id'),
            'title' => $request->title,
            'game_name' => $request->game_name,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'max_participants' => $request->max_participants,
            'status' => 'pending',
        ]);

        // Add Notification for Admin
        \App\Models\Notification::create([
            'user_id' => session('user_id'),
            'user_name' => session('user_name'),
            'type' => 'admin',
            'message' => "This user " . session('user_name') . " sent a request for tournament approval."
        ]);

        return redirect('/dashboard')->with('status', 'Tournament request submitted and pending admin approval.');
    }

    // Admin Methods
    public function adminTournaments()
    {
        if (!session()->has('admin_id')) {
            return redirect('/login');
        }

        $allTournaments = Tournament::with('user')->orderBy('created_at', 'desc')->get();
        $pendingTournamentsCount = Tournament::where('status', 'pending')->count();
        $pendingCount = \App\Models\JoinRequest::where('status', 'pending')->count();

        return view('admin.tournaments', compact('allTournaments', 'pendingTournamentsCount', 'pendingCount'));
    }

    public function approve($id)
    {
        if (!session()->has('admin_id')) {
            return redirect('/login');
        }

        $tournament = Tournament::findOrFail($id);
        $tournament->status = 'active';
        $tournament->save();

        // Add Public Notification
        $creator = \App\Models\User::find($tournament->user_id);
        \App\Models\Notification::create([
            'user_id' => $tournament->user_id,
            'user_name' => $creator->name ?? 'User',
            'type' => 'public',
            'message' => ($creator->name ?? 'This user') . " created a tournament."
        ]);

        return back()->with('success', 'Tournament approved successfully.');
    }

    public function dismiss($id)
    {
        if (!session()->has('admin_id')) {
            return redirect('/login');
        }

        $tournament = Tournament::findOrFail($id);
        $tournament->delete();

        return back()->with('success', 'Tournament request dismissed.');
    }
}
