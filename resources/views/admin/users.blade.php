<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management | Admin</title>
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
            max-width: 1100px;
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

        .alert {
            padding: 15px 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            background: #e1f5fe;
            color: #01579b;
            font-weight: 600;
            border: 1px solid #b3e5fc;
        }

        /* NEW LIST LAYOUT */
        .user-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .user-row-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            border: 1px solid #eee;
            transition: all 0.3s ease;
        }

        .user-row-container:hover {
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            border-color: #ddd;
        }

        .user-main-info {
            display: flex;
            align-items: center;
            padding: 20px 30px;
            cursor: pointer;
            justify-content: space-between;
        }

        .user-identity {
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .user-identity h4 {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 700;
            color: #000;
        }

        .user-identity p {
            margin: 2px 0 0;
            font-size: 0.9rem;
            color: #666;
        }

        .expand-hint {
            font-size: 12px;
            color: #007AFF;
            font-weight: 600;
            margin-right: 40px;
            opacity: 0.6;
            transition: 0.3s;
        }

        .user-row-container:hover .expand-hint {
            opacity: 1;
        }

        /* REMOVE BUTTON AT THE END */
        .btn-remove {
            background: #364b35;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
            font-size: 13px;
            white-space: nowrap;
        }

        .btn-remove:hover {
            background: #434141;
            transform: scale(1.05);
        }

        /* SCORE SECTION (EXPANDABLE) */
        .score-drawer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease-out;
            background: #fafafa;
            border-top: 1px solid transparent;
        }

        .score-drawer.open {
            max-height: 500px;
            border-top: 1px solid #eee;
        }

        .score-content {
            padding: 25px 30px;
        }

        .score-content h5 {
            margin: 0 0 15px;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #888;
        }

        .score-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
        }

        .score-item {
            background: white;
            padding: 12px 18px;
            border-radius: 12px;
            border: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .game-name {
            font-size: 0.9rem;
            font-weight: 600;
            color: #444;
        }

        .score-value {
            font-weight: 800;
            color: #007AFF;
            font-size: 1rem;
        }

        .no-scores {
            font-size: 0.9rem;
            color: #aaa;
            font-style: italic;
            text-align: center;
            padding: 10px 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2>User Management</h2>
            <a href="{{ url('/admin/dashboard') }}" class="btn-back">
                ‹ Dashboard
            </a>
        </div>

        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="user-list">
            @forelse($users as $user)
                <div class="user-row-container" id="user-{{ $user->id }}">
                    <!-- TOP BAR -->
                    <div class="user-main-info" onclick="toggleScores({{ $user->id }})">
                        <div class="user-identity">
                            <h4>{{ $user->name }}</h4>
                            <p>{{ $user->email }}</p>
                        </div>

                        <div class="expand-hint">Click to view scores</div>

                        <form action="{{ url('/admin/users/delete/' . $user->id) }}" method="POST"
                            onsubmit="return confirm('WARNING: Are you sure you want to completely remove this user and all their data? This action cannot be undone.')">
                            @csrf
                            <button type="submit" class="btn-remove">Remove User</button>
                        </form>
                    </div>

                    <!-- HIDDEN DRAWER -->
                    <div class="score-drawer" id="drawer-{{ $user->id }}">
                        <div class="score-content">
                            <h5>Performance Breakdown</h5>
                            <div class="score-grid">
                                @forelse($user->scores as $score)
                                    <div class="score-item">
                                        <span class="game-name">{{ str_replace('-', ' ', ucwords($score->game_name)) }}</span>
                                        <span class="score-value">{{ $score->score }}</span>
                                    </div>
                                @empty
                                    <p class="no-scores" style="grid-column: 1/-1;">No records found for this user.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p style="text-align: center; padding: 50px; color: #888;">No users registered yet.</p>
            @endforelse
        </div>
    </div>

    <script>
        function toggleScores(userId) {
            // Prevent toggling if user clicked the remove button
            if (event.target.closest('.btn-remove')) return;

            const drawer = document.getElementById('drawer-' + userId);
            drawer.classList.toggle('open');

            // Subtle indicator change
            const hint = document.querySelector('#user-' + userId + ' .expand-hint');
            if (drawer.classList.contains('open')) {
                hint.textContent = 'Click to hide scores';
            } else {
                hint.textContent = 'Click to view scores';
            }
        }
    </script>
</body>

</html>