<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Games | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            color: #1a1a1a;
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        h2 {
            font-weight: 800;
            margin: 0;
            color: #111;
            font-size: 2rem;
            letter-spacing: -1px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            background: #111;
            color: white;
            padding: 10px 20px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-back:hover {
            background: #333;
            transform: translateX(-5px);
        }

        .game-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .game-row {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            padding: 20px 30px;
            border: 1px solid #eee;
            transition: all 0.3s ease;
        }

        .game-row:hover {
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            border-color: #ddd;
            transform: translateY(-2px);
        }

        .game-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            object-fit: cover;
            margin-right: 25px;
            background: #eee;
        }

        .game-info {
            flex-grow: 1;
        }

        .game-info h4 {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 700;
            color: #000;
        }

        .game-info p {
            margin: 5px 0 0;
            font-size: 0.9rem;
            color: #666;
            max-width: 600px;
        }

        .game-status {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: #e8f5e9;
            color: #2e7d32;
            padding: 6px 12px;
            border-radius: 20px;
            margin-left: 20px;
        }

        .action-link {
            margin-left: 30px;
            text-decoration: none;
            color: #007AFF;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .action-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2>System Games</h2>
            <a href="{{ url('/admin/dashboard') }}" class="btn-back">
                ‹ Dashboard
            </a>
        </div>

        <div class="game-list">
            @forelse($games as $game)
                <div class="game-row">
                    <img src="{{ $game['image'] }}" alt="{{ $game['title'] }}" class="game-icon">
                    <div class="game-info">
                        <h4>{{ $game['title'] }}</h4>
                        <p>{{ $game['description'] }}</p>
                    </div>
                    <div class="game-status">{{ $game['status'] }}</div>
                </div>
            @empty
                <p style="text-align: center; padding: 50px; color: #888;">No games found in the system.</p>
            @endforelse
        </div>
    </div>
</body>

</html>