<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crossy Road Clone</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/cross_road.css') }}">
    <link rel="stylesheet" href="{{ asset('css/games_shared.css') }}">
    <script>
        window.tournamentId = "{{ request('tournament_id') }}";
        window.currentUserId = "{{ session('user_id') }}";
    </script>
    <script type="importmap">
        {
          "imports": {
            "three": "https://esm.sh/three"
          }
        }
    </script>
</head>

<body>
    <canvas class="game"></canvas>

    <a href="{{ url('/dashboard') }}" class="back-to-dashboard">
        <span>‹</span> Dashboard
    </a>

    <div id="controls">
        <div>
            <button id="forward">▲</button>
            <button id="left">◀</button>
            <button id="backward">▼</button>
            <button id="right">▶</button>
        </div>
    </div>
    <div id="score">0</div>

    <div class="live-leaderboard">
        <h3>Live Leaders</h3>
        <ul id="live-leaderboard-list">
            <!-- Loaded via AJAX -->
        </ul>
    </div>

    <div id="start-screen">
        <div id="start-content">
            <h1>Crossy Road<br>Clone</h1>
            <p>Use arrow keys to move</p>
            <button id="start-button">Start Game</button>
        </div>
    </div>

    <div id="result-container">
        <div id="result">
            <h1>Game Over</h1>
            <p>Your score: <span id="final-score"></span></p>
            <div style="display: flex; flex-direction: column; gap: 10px; align-items: center;">
                <button id="submit-score" class="submit-score-btn">Submit Score</button>
                <button id="retry">Retry</button>
            </div>
            <div id="status-message"></div>
        </div>
    </div>

    <script type="module">
        import { updateLeaderboard } from "{{ asset('js/live_leaderboard.js') }}";

        // Initial load
        updateLeaderboard('crossy_road', 'live-leaderboard-list');

        // Poll every 2 seconds for real-time competition feel
        setInterval(() => {
            updateLeaderboard('crossy_road', 'live-leaderboard-list');
        }, 2000);
    </script>
    <script type="module" src="{{ asset('js/cross_road.js') }}"></script>
</body>

</html>