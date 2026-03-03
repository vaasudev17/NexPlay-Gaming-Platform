<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\LeaderboardController;


Route::get('/games', function () {
    return view('games.index');
});
// games list
Route::get('/games', [GameController::class, 'index']);

// search games
Route::get('/search-games', [GameController::class, 'search'])->name('games.search');
Route::get('/games/crossy-road', [GameController::class, 'crossyRoad'])->name('games.crossy-road');
Route::get('/games/block-fall', [GameController::class, 'blockFall'])->name('games.block-fall');
Route::get('/games/flappy', [GameController::class, 'flappy'])->name('games.flappy');

// save score
Route::post('/games/save-score', [GameController::class, 'saveScore']);
Route::post('/games/start-live', [GameController::class, 'startLiveSession']);
Route::post('/games/update-live', [GameController::class, 'updateLiveScore']);


/*
|--------------------------------------------------------------------------
| AUTH (Single Login for User + Admin)
|--------------------------------------------------------------------------
*/

Route::redirect('/login', '/');

Route::get('/', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| USER DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');
Route::get('/dashboard', [AuthController::class, 'dashboard'])
    ->name('dashboard');


Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');
Route::get('/leaderboard/live', [LeaderboardController::class, 'getLiveLeaderboard'])->name('leaderboard.live');

/*
|--------------------------------------------------------------------------
| ADMIN DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
Route::get('/admin/requests', [AdminController::class, 'requests']);
Route::get('/admin/users', [AdminController::class, 'users']);
Route::get('/admin/games', [AdminController::class, 'games']);
Route::post('/admin/users/delete/{id}', [AdminController::class, 'deleteUser']);
Route::post('/admin/approve/{id}', [AdminController::class, 'approve']);
Route::post('/admin/dismiss/{id}', [AdminController::class, 'dismiss']);



Route::post('/join-request', [AuthController::class, 'sendJoinRequest']);

/*
|--------------------------------------------------------------------------
| TOURNAMENT ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/tournaments', [\App\Http\Controllers\TournamentController::class, 'index'])->name('tournaments.index');
Route::get('/tournaments/create', [\App\Http\Controllers\TournamentController::class, 'create'])->name('tournaments.create');
Route::post('/tournaments', [\App\Http\Controllers\TournamentController::class, 'store'])->name('tournaments.store');
Route::get('/tournaments/register/{id}', [\App\Http\Controllers\TournamentController::class, 'showRegister'])->name('tournaments.register');
Route::post('/tournaments/register/{id}', [\App\Http\Controllers\TournamentController::class, 'register'])->name('tournaments.register.store');
Route::get('/tournaments/manage/{id}', [\App\Http\Controllers\TournamentController::class, 'manageParticipants'])->name('tournaments.manage');
Route::post('/tournaments/approve-participant/{id}', [\App\Http\Controllers\TournamentController::class, 'approveParticipant'])->name('tournaments.approve-participant');
Route::post('/tournaments/reject-participant/{id}', [\App\Http\Controllers\TournamentController::class, 'rejectParticipant'])->name('tournaments.reject-participant');

Route::get('/admin/tournaments', [\App\Http\Controllers\TournamentController::class, 'adminTournaments'])->name('admin.tournaments');
Route::post('/admin/tournaments/approve/{id}', [\App\Http\Controllers\TournamentController::class, 'approve'])->name('admin.tournaments.approve');
Route::post('/admin/tournaments/dismiss/{id}', [\App\Http\Controllers\TournamentController::class, 'dismiss'])->name('admin.tournaments.dismiss');


