<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no">
    <title>Block Falling Game</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/block_fall.css') }}">
    <link rel="stylesheet" href="{{ asset('css/games_shared.css') }}">
    <script>
        window.tournamentId = "{{ request('tournament_id') }}";
        window.currentUserId = "{{ session('user_id') }}";
    </script>
</head>

<body>

    <div id="container">
        <a href="{{ url('/dashboard') }}" class="back-to-dashboard" style="background: rgba(0,0,0,0.5); color: white;">
            <span>‹</span> Dashboard
        </a>

        <div id="game"></div>
        <div id="score">0</div>

        <div class="live-leaderboard">
            <h3>Live Leaders</h3>
            <ul id="live-leaderboard-list">
                <!-- Loaded via AJAX -->
            </ul>
        </div>

        <div id="instructions">Click (or press the spacebar) to place the block</div>
        <div class="game-over">
            <h2>Game Over</h2>
            <p>Your score: <span id="final-score">0</span></p>
            <div style="display: flex; flex-direction: column; gap: 10px; align-items: center; margin-bottom: 20px;">
                <button id="submit-score" class="submit-score-btn">Submit Score</button>
            </div>
            <div id="status-message"></div>
            <p>Click or spacebar to start again</p>
        </div>
        <div class="game-ready">
            <div id="start-button">Start</div>
            <div></div>
        </div>
    </div>

    <!-- Three.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <!-- GSAP (TweenLite, Power1) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/2.1.3/TweenMax.min.js"></script>

    <script type="module">
        import { updateLeaderboard } from "{{ asset('js/live_leaderboard.js') }}";

        // Initial load
        updateLeaderboard('block_fall', 'live-leaderboard-list');

        // Poll every 2 seconds for real-time competition feel
        setInterval(() => {
            updateLeaderboard('block_fall', 'live-leaderboard-list');
        }, 2000);
    </script>
    <script src="{{ asset('js/block_fall.js') }}"></script>

</body>

</html>