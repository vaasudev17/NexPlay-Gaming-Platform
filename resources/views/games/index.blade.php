<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexPlay</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-cream: #fcfbf7;
            --text-dark: #1a1a1a;
            --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            --accent-blue: #007AFF;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-cream);
            color: var(--text-dark);
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        /* Navbar placeholder to match screenshot style */
        .navbar {
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-weight: 800;
            font-size: 1.2rem;
            letter-spacing: 1px;
            text-transform: uppercase;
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
            margin: 60px auto;
            padding: 0 20px;
        }

        .hero-section {
            margin-bottom: 50px;
        }

        h1 {
            font-size: 3rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 10px;
            color: #000;
        }

        .subtitle {
            font-size: 1.1rem;
            color: #555;
            margin-bottom: 40px;
        }

        .games-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
            max-width: 600px;
        }

        .game-card {
            background: white;
            border-radius: 40px;
            /* Highly rounded corners */
            padding: 20px;
            display: flex;
            align-items: center;
            box-shadow: var(--card-shadow);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            text-decoration: none;
            color: inherit;
            position: relative;
            overflow: hidden;
        }

        .game-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        .game-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 20px;
            background-color: #eee;
            flex-shrink: 0;
        }

        /* Specific icon colors for variety if image fails */
        .game-card:nth-child(1) .game-icon {
            background-color: #FF6B6B;
        }

        .game-card:nth-child(2) .game-icon {
            background-color: #4ECDC4;
        }

        .game-card:nth-child(3) .game-icon {
            background-color: #FFD93D;
        }

        .game-info {
            flex-grow: 1;
        }

        .game-title {
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 4px;
        }

        .game-desc {
            font-size: 0.9rem;
            color: #888;
            font-weight: 400;
        }

        .action-arrow {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ccc;
            font-size: 1.5rem;
        }

        /* SEARCH BAR STYLES */
        .search-container {
            margin-bottom: 40px;
            max-width: 600px;
            position: relative;
        }

        .search-form {
            display: flex;
            gap: 10px;
        }

        .search-input {
            flex-grow: 1;
            padding: 16px 25px;
            border-radius: 30px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            background: #fff;
            font-family: inherit;
            font-size: 1rem;
            outline: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .search-input:focus {
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border-color: var(--accent-blue);
        }

        .search-btn {
            background: #111;
            color: white;
            border: none;
            padding: 0 30px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .search-btn:hover {
            background: #333;
            transform: translateY(-2px);
        }

        .no-games {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 40px;
            box-shadow: var(--card-shadow);
            max-width: 600px;
        }

        .no-games h3 {
            margin: 0 0 10px;
            color: #111;
        }

        .no-games p {
            color: #666;
            margin-bottom: 20px;
        }

        .btn-clear {
            text-decoration: none;
            color: var(--accent-blue);
            font-weight: 600;
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="logo" style="display: flex; align-items: center; gap: 10px;">
            <img src="{{ asset('img/logo_icon.png') }}" alt="NexPlay Logo" style="height: 40px; width: auto;">
            <span style="font-weight: 800; font-size: 1.4rem; letter-spacing: 0.5px; color: #111;">NexPlay</span>
        </div>
    </nav>

    <div class="container">
        @php
            $dashboardLink = session('role') === 'admin' ? '/admin/dashboard' : '/dashboard';
        @endphp
        <a href="{{ url($dashboardLink) }}"
            style="text-decoration: none; color: #666; font-weight: 500; display: flex; align-items: center; gap: 5px; margin-bottom: 30px; transition: color 0.2s;"
            onmouseover="this.style.color='#000'" onmouseout="this.style.color='#666'">
            <span style="font-size: 1.2rem;">‹</span> Back to Dashboard
        </a>
        <div class="hero-section">
            <h1>GAMES AVAILABLE</h1>
            @if(isset($query) && $query)
                <p class="subtitle">Search results for "{{ $query }}"</p>
            @endif
        </div>

        <div class="search-container">
            <form action="{{ route('games.search') }}" method="GET" class="search-form">
                <input type="text" name="query" class="search-input" placeholder="Search games..."
                    value="{{ $query ?? '' }}">
                <button type="submit" class="search-btn">Search</button>
            </form>
        </div>

        <div class="games-list">
            @forelse($games as $game)
                <a href="{{ route($game['route']) }}" class="game-card">
                    <img src="{{ $game['image'] }}" alt="{{ $game['title'] }}" class="game-icon">
                    <div class="game-info">
                        <div class="game-title">{{ $game['title'] }}</div>
                        <div class="game-desc">{{ $game['description'] }}</div>
                    </div>
                    <div class="action-arrow">›</div>
                </a>
            @empty
                <div class="no-games">
                    <h3>No games found</h3>
                    <p>We couldn't find any games matching "{{ $query ?? '' }}".</p>
                    <a href="{{ url('/games') }}" class="btn-clear">View all games</a>
                </div>
            @endforelse
        </div>
    </div>

</body>

</html>