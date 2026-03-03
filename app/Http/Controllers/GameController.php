<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GameController extends Controller
{
    // GAMES DATA
    private function getGames()
    {
        return [
            [
                'id' => 1,
                'title' => 'Crossy Road',
                'description' => 'Cross the road without getting hit!',
                'image' => '/img/crossy-road-logo.png',
                'route' => 'games.crossy-road'
            ],
            [
                'id' => 2,
                'title' => 'Block Fall',
                'description' => 'Stack the blocks as high as you can!',
                'image' => '/img/block-fall-logo.png',
                'route' => 'games.block-fall'
            ],
            [
                'id' => 3,
                'title' => 'Flappy Bird',
                'description' => 'Fly through the pipes!',
                'image' => '/img/flappy-bird-logo.png',
                'route' => 'games.flappy'
            ]
        ];
    }

    // SHOW GAMES LIST
    public function index()
    {
        $error = $this->checkApproval();
        if ($error)
            return redirect()->route('dashboard')->with('error', $error);

        $games = $this->getGames();
        return view('games.index', compact('games'));
    }

    // SHOW CROSSY ROAD GAME
    public function crossyRoad()
    {
        $error = $this->checkApproval();
        if ($error)
            return redirect()->route('dashboard')->with('error', $error);

        return view('games.crossy-road');
    }

    // SAVE SCORE

    // START LIVE SESSION (Initialize with current total score)
    public function startLiveSession(Request $request)
    {
        $userId = session('user_id');
        if (!$userId)
            return response()->json(['success' => false], 401);

        $gameName = $request->game_name;

        // Get existing total score
        $currentTotal = \App\Models\Score::where('user_id', $userId)
            ->where('game_name', $gameName)
            ->whereNull('tournament_id')
            ->value('score') ?? 0;

        \App\Models\LiveScore::updateOrCreate(
            ['user_id' => $userId, 'game_name' => $gameName],
            ['score' => $currentTotal, 'last_active' => now()]
        );

        return response()->json(['success' => true]);
    }

    // UPDATE LIVE SCORE (Current Total + Session progress)
    public function updateLiveScore(Request $request)
    {
        $userId = session('user_id');
        if (!$userId)
            return response()->json(['success' => false], 401);

        $gameName = $request->game_name;
        $sessionScore = (int) $request->score;

        // Get existing total score to calculate projected total
        $baseTotal = \App\Models\Score::where('user_id', $userId)
            ->where('game_name', $gameName)
            ->whereNull('tournament_id')
            ->value('score') ?? 0;

        \App\Models\LiveScore::updateOrCreate(
            ['user_id' => $userId, 'game_name' => $gameName],
            ['score' => $baseTotal + $sessionScore, 'last_active' => now()]
        );

        return response()->json(['success' => true]);
    }

    // SAVE SCORE
    public function saveScore(Request $request)
    {
        $userId = session('user_id');
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'User not logged in'], 401);
        }

        $gameName = $request->game_name;
        $scoreValue = (int) $request->score;
        $tournamentId = $request->has('tournament_id') ? $request->tournament_id : null;

        // Clear Live Session upon final submission
        \App\Models\LiveScore::where('user_id', $userId)
            ->where('game_name', $gameName)
            ->delete();

        \Illuminate\Support\Facades\Log::info('Score submission attempt', [
            'user_id' => $userId,
            'game_name' => $gameName,
            'score' => $scoreValue,
            'tournament_id' => $tournamentId
        ]);

        $query = \App\Models\Score::where('user_id', $userId)->where('game_name', $gameName);

        if ($tournamentId) {
            $query->where('tournament_id', $tournamentId);
        } else {
            $query->whereNull('tournament_id');
        }

        $record = $query->first();

        if ($record) {
            $record->score += $scoreValue;
            $record->save();
        } else {
            \App\Models\Score::create([
                'user_id' => $userId,
                'tournament_id' => $tournamentId,
                'game_name' => $gameName,
                'score' => $scoreValue,
            ]);
        }

        // --- NOTIFICATION LOGIC (Simplified for brevity) ---
        $userName = session('user_name') ?? 'Player';
        $rank = \App\Models\Score::where('game_name', $gameName)->where('score', '>=', $scoreValue)->count();
        $message = "{$userName} scored {$scoreValue} on " . ucwords(str_replace('_', ' ', $gameName)) . "! Now ranked #{$rank}";

        \App\Models\Notification::updateOrCreate(
            ['user_id' => $userId, 'game_name' => $gameName],
            ['user_name' => $userName, 'score' => $scoreValue, 'rank' => $rank, 'message' => $message, 'updated_at' => now()]
        );

        return response()->json(['success' => true]);
    }

    // SEARCH GAMES
    public function search(Request $request)
    {
        $query = $request->input('query');
        $allGames = $this->getGames();

        if ($query) {
            $games = array_filter($allGames, function ($game) use ($query) {
                return stripos($game['title'], $query) !== false ||
                    stripos($game['description'], $query) !== false;
            });
        } else {
            $games = $allGames;
        }

        return view('games.index', compact('games', 'query'));
    }

    // BLOCK FALL GAME
    public function blockFall()
    {
        $error = $this->checkApproval();
        if ($error)
            return redirect()->route('dashboard')->with('error', $error);

        return view('games.block-fall');
    }

    // FLAPPY BIRD GAME
    public function flappy()
    {
        $error = $this->checkApproval();
        if ($error)
            return redirect()->route('dashboard')->with('error', $error);

        return view('games.flappy');
    }


    /**
     * Check if user is approved to play
     */
    private function checkApproval()
    {
        // Allow admins to bypass all checks
        if (session()->has('admin_id')) {
            return null;
        }

        $userId = session('user_id');
        if (!$userId)
            return "Please login first.";

        $request = \App\Models\JoinRequest::where('user_id', $userId)->first();

        if (!$request) {
            return "You need to 'Request to Join' before you can access games.";
        }

        if ($request->status !== 'approved') {
            return "Your join request is still pending approval by an admin.";
        }

        return null;
    }
}
