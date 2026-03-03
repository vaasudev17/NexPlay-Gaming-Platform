<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaderboardController extends Controller
{
    public function index()
    {
        // Fetch top 10 scores for each game joined with users
        $crossyRoadTop = DB::table('scores')
            ->join('users', 'scores.user_id', '=', 'users.id')
            ->where('game_name', 'crossy_road')
            ->whereNull('scores.tournament_id')
            ->select('users.name', 'scores.score')
            ->orderBy('scores.score', 'desc')
            ->limit(10)
            ->get();

        $blockFallTop = DB::table('scores')
            ->join('users', 'scores.user_id', '=', 'users.id')
            ->where('game_name', 'block_fall')
            ->whereNull('scores.tournament_id')
            ->select('users.name', 'scores.score')
            ->orderBy('scores.score', 'desc')
            ->limit(10)
            ->get();

        $flappyBirdTop = DB::table('scores')
            ->join('users', 'scores.user_id', '=', 'users.id')
            ->where('game_name', 'flappy_bird')
            ->whereNull('scores.tournament_id')
            ->select('users.name', 'scores.score')
            ->orderBy('scores.score', 'desc')
            ->limit(10)
            ->get();

        $notifications = \App\Models\Notification::orderBy('created_at', 'desc')
            ->limit(15)
            ->get();

        return view('leaderboard', compact('crossyRoadTop', 'blockFallTop', 'flappyBirdTop', 'notifications'));
    }

    public function getLiveLeaderboard(Request $request)
    {
        $gameName = $request->query('game');
        if (!$gameName) {
            return response()->json(['error' => 'Game name is required'], 400);
        }

        // Fetch all users who have a score for this game, 
        // and left join with live_scores to get "in-progress" totals.
        $scores = DB::table('users')
            ->leftJoin('scores', function ($join) use ($gameName) {
                $join->on('users.id', '=', 'scores.user_id')
                    ->where('scores.game_name', '=', $gameName)
                    ->whereNull('scores.tournament_id');
            })
            ->leftJoin('live_scores', function ($join) use ($gameName) {
                $join->on('users.id', '=', 'live_scores.user_id')
                    ->where('live_scores.game_name', '=', $gameName);
            })
            ->select(
                'users.name',
                'users.id as user_id',
                DB::raw('COALESCE(live_scores.score, scores.score, 0) as current_score'),
                DB::raw('CASE WHEN live_scores.id IS NOT NULL THEN 1 ELSE 0 END as is_active')
            )
            ->where(function ($query) {
                $query->whereNotNull('scores.score')
                    ->orWhereNotNull('live_scores.score');
            })
            ->orderBy('current_score', 'desc')
            ->limit(10)
            ->get();

        // Map names to match expected frontend structure
        $formattedScores = $scores->map(function ($item) {
            return [
                'name' => $item->name . ($item->is_active ? ' 🎮' : ''),
                'score' => $item->current_score,
                'user_id' => $item->user_id
            ];
        });

        return response()->json($formattedScores);
    }
}
