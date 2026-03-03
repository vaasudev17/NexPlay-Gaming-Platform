<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flappy Bird</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/flappy.css') }}">
    <link rel="stylesheet" href="{{ asset('css/games_shared.css') }}">
    <script>
        window.tournamentId = "{{ request('tournament_id') }}";
        window.currentUserId = "{{ session('user_id') }}";
    </script>
</head>

<body>
    <a href="{{ url('/dashboard') }}" class="back-to-dashboard">
        <span>‹</span> Dashboard
    </a>

    <header>
        <h1>Floppy Bird</h1>
        <div class="score-container">
            <div id="bestScore"></div>
            <div id="currentScore"></div>
        </div>
    </header>

    <div class="live-leaderboard">
        <h3>Live Leaders</h3>
        <ul id="live-leaderboard-list">
            <!-- Loaded via AJAX -->
        </ul>
    </div>

    <div id="game-over-overlay"
        style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 100; flex-direction: column; justify-content: center; align-items: center; color: white; font-family: 'Outfit', sans-serif;">
        <h2 style="font-size: 3rem; margin-bottom: 20px;">GAME OVER</h2>
        <p style="font-size: 1.5rem; margin-bottom: 20px;">Your score: <span id="final-score">0</span></p>
        <div style="display: flex; flex-direction: column; gap: 10px; align-items: center;">
            <button id="submit-score" class="submit-score-btn">Submit Score</button>
        </div>
        <div id="status-message"></div>
        <p style="margin-top: 20px; font-size: 0.9rem;">Click anywhere to try again</p>
    </div>

    <canvas id="canvas" width="431" height="768"></canvas>

    <script type="module">
        import { updateLeaderboard } from "{{ asset('js/live_leaderboard.js') }}";

        // Initial load
        updateLeaderboard('flappy_bird', 'live-leaderboard-list');

        // Poll every 2 seconds for real-time competition feel
        setInterval(() => {
            updateLeaderboard('flappy_bird', 'live-leaderboard-list');
        }, 2000);
    </script>
    <script src="{{ asset('js/flappy.js') }}"></script>
</body>

</html>