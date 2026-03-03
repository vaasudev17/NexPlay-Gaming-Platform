<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard | NexPlay</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-cream: #fcfbf7;
            --text-dark: #1a1a1a;
            --accent-blue: #007AFF;
            --accent-gold: #FFD700;
            --card-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-cream);
            color: var(--text-dark);
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        .navbar {
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .logo {
            font-weight: 800;
            font-size: 1.2rem;
            letter-spacing: 1px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-dark);
            margin-left: 20px;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .container {
            max-width: 1000px;
            /* Slimmer centered layout */
            margin: 40px auto;
            padding: 0 20px;
        }

        .main-content {
            width: 100%;
        }

        .sidebar {
            display: none;
        }

        h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 10px;
            text-align: left;
        }

        .subtitle {
            color: #888;
            margin-bottom: 40px;
            font-size: 1.1rem;
        }

        .leaderboard-grid {
            display: flex;
            flex-direction: column;
            gap: 40px;
        }

        .game-leaderboard {
            background: white;
            border-radius: 40px;
            padding: 50px;
            box-shadow: var(--card-shadow);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            /* Premium easing */
            cursor: default;
        }

        .game-leaderboard:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(178, 190, 181, 0.3);
            /* New light ash shadow */
        }

        .game-title {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 20px;
            color: var(--accent-blue);
        }

        .game-title img {
            width: 55px;
            height: 55px;
            border-radius: 22%;
            /* iOS Squircle approximation */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            cursor: pointer;
        }

        .game-title img:hover {
            transform: translateY(-8px) scale(1.1);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
            /* Black shadow as requested */
        }

        .score-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .score-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 25px;
            /* Added horizontal padding for bar feel */
            margin-bottom: 8px;
            /* Spacing between bars */
            border-radius: 20px;
            /* Highly rounded as in modern UI */
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            border-bottom: 1px solid transparent;
            /* Hide default border */
        }

        .score-item:hover {
            background: white;
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
            /* Black shadow effect as requested */
            z-index: 10;
        }

        .score-item:last-child {
            margin-bottom: 0;
        }

        .rank {
            font-weight: 800;
            width: 40px;
            font-size: 1.2rem;
            color: #ddd;
        }

        .rank-1 {
            color: #FFD700;
        }

        .rank-2 {
            color: #C0C0C0;
        }

        .rank-3 {
            color: #CD7F32;
        }

        .user-name {
            flex-grow: 1;
            font-weight: 700;
            font-size: 1.2rem;
            color: #111;
        }

        .user-score {
            font-weight: 900;
            font-size: 1.5rem;
            color: var(--accent-blue);
        }

        /* SIDEBAR / NOTIFICATIONS */
        .activity-card {
            background: white;
            border-radius: 40px;
            padding: 40px;
            box-shadow: var(--card-shadow);
            position: sticky;
            top: 100px;
        }

        .activity-card h3 {
            font-size: 1.5rem;
            font-weight: 800;
            margin-top: 0;
            margin-bottom: 25px;
        }

        .notification-item {
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 0.95rem;
            line-height: 1.4;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-time {
            display: block;
            font-size: 0.75rem;
            color: #aaa;
            margin-top: 5px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: #999;
            margin-bottom: 15px;
            font-weight: 600;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: var(--text-dark);
        }

        @media (max-width: 1000px) {
            .container {
                flex-direction: column;
            }

            .sidebar {
                max-width: 100%;
                position: static;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="logo" style="display: flex; align-items: center; gap: 10px;">
            <img src="{{ asset('img/logo_icon.png') }}" alt="NexPlay Logo" style="height: 40px; width: auto;">
            <span style="font-weight: 800; font-size: 1.4rem; letter-spacing: 0.5px; color: #111;">NexPlay</span>
        </div>
        <div class="nav-links">
            <a href="{{ session('role') === 'admin' ? url('/admin/dashboard') : url('/dashboard') }}">Dashboard</a>
            <a href="{{ url('/games') }}">Games</a>
            <a href="{{ url('/logout') }}">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="main-content">
            <a href="{{ session('role') === 'admin' ? url('/admin/dashboard') : url('/dashboard') }}" class="back-link">
                <span>‹</span> Back to Dashboard
            </a>

            <h1>Leaderboard</h1>
            <p class="subtitle">Top performers across the platform</p>

            <div class="leaderboard-grid">
                <!-- Crossy Road -->
                <div class="game-leaderboard">
                    <div class="game-title">
                        <img src="/img/crossy-road-logo.png" alt=""
                            onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 1 1%22><rect width=%221%22 height=%221%22 fill=%22%23FF6B6B%22/></svg>'">
                        Crossy Road
                    </div>
                    <ul class="score-list">
                        @forelse($crossyRoadTop as $index => $score)
                            <li class="score-item">
                                <span class="rank @if($index < 3) rank-{{ $index + 1 }} @endif">{{ $index + 1 }}</span>
                                <span class="user-name">{{ $score->name }}</span>
                                <span class="user-score">{{ $score->score }}</span>
                            </li>
                        @empty
                            <p style="color: #888;">No scores yet</p>
                        @endforelse
                    </ul>
                </div>

                <!-- Block Fall -->
                <div class="game-leaderboard">
                    <div class="game-title">
                        <img src="/img/block-fall-logo.png" alt=""
                            onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 1 1%22><rect width=%221%22 height=%221%22 fill=%22%234ECDC4%22/></svg>'">
                        Block Fall
                    </div>
                    <ul class="score-list">
                        @forelse($blockFallTop as $index => $score)
                            <li class="score-item">
                                <span class="rank @if($index < 3) rank-{{ $index + 1 }} @endif">{{ $index + 1 }}</span>
                                <span class="user-name">{{ $score->name }}</span>
                                <span class="user-score">{{ $score->score }}</span>
                            </li>
                        @empty
                            <p style="color: #888;">No scores yet</p>
                        @endforelse
                    </ul>
                </div>

                <!-- Flappy Bird -->
                <div class="game-leaderboard">
                    <div class="game-title">
                        <img src="/img/flappy-bird-logo.png" alt=""
                            onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 1 1%22><rect width=%221%22 height=%221%22 fill=%22%23FFD93D%22/></svg>'">
                        Flappy Bird
                    </div>
                    <ul class="score-list">
                        @forelse($flappyBirdTop as $index => $score)
                            <li class="score-item">
                                <span class="rank @if($index < 3) rank-{{ $index + 1 }} @endif">{{ $index + 1 }}</span>
                                <span class="user-name">{{ $score->name }}</span>
                                <span class="user-score">{{ $score->score }}</span>
                            </li>
                        @empty
                            <p style="color: #888;">No scores yet</p>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

</body>

</html>