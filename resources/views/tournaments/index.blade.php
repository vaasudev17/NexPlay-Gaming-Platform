<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Active Tournaments | NexPlay</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #f0f2f5;
            color: #1c1e21;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .btn-back {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #444;
            font-weight: 700;
            font-size: 14px;
        }

        h2 {
            font-weight: 850;
            margin: 0 0 30px;
            font-size: 28px;
            color: #111;
        }

        .action-header {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 40px;
        }

        .btn-action {
            padding: 14px 32px;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 950;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn-create {
            background: #e50914;
        }

        .btn-rank {
            background: #134b21ff;
        }

        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 28px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid #eef0f2;
            transition: all 0.3s;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 10px;
            font-weight: 850;
            text-transform: uppercase;
            background: #e7f5eb;
            color: #0d6d2b;
            margin-bottom: 15px;
        }

        .btn-join {
            display: inline-block;
            min-width: 180px;
            padding: 14px 25px;
            background: #111;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 800;
            transition: 0.2s;
            margin-top: auto;
        }

        /* Rankings UI Overlay */
        #rankingsOverlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 1000;
            display: none;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(8px);
        }

        .rankings-modal {
            background: #fff;
            width: 90%;
            max-width: 500px;
            max-height: 85vh;
            border-radius: 32px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .modal-header {
            padding: 25px;
            text-align: center;
            border-bottom: 1px solid #f0f0f0;
            position: relative;
        }

        .modal-header h3 {
            margin: 0;
            font-weight: 950;
            font-size: 24px;
            text-transform: uppercase;
        }

        .btn-close {
            position: absolute;
            right: 20px;
            top: 20px;
            background: #f0f0f0;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            cursor: pointer;
            font-weight: bold;
        }

        .modal-content {
            padding: 20px;
            overflow-y: auto;
            flex: 1;
        }

        .selection-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .selection-item {
            padding: 20px;
            background: #f8f9fa;
            border-radius: 20px;
            border: 1px solid #eee;
            cursor: pointer;
            font-weight: 800;
            font-size: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: 0.2s;
        }

        .selection-item:hover {
            background: #eee;
            transform: translateX(5px);
        }

        .rank-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            border-radius: 12px;
            background: #fffafa;
            margin-bottom: 8px;
            border: 1px solid #fff5f5;
        }

        .rank-avatar {
            width: 36px;
            height: 36px;
            background: #eee;
            border-radius: 10px;
            margin-right: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .rank-info {
            flex: 1;
            font-weight: 800;
            font-size: 14px;
        }

        .rank-score {
            font-weight: 950;
            color: #e50914;
            font-size: 16px;
            margin-right: 10px;
        }
    </style>
</head>

<body>
    <div class="container">
        <a href="{{ session('role') === 'admin' ? url('/admin/dashboard') : url('/dashboard') }}" class="btn-back">←
            Back to Dashboard</a>

        <div class="action-header">
            <a href="{{ route('tournaments.create') }}" class="btn-action btn-create">Create New Event</a>
            <button onclick="openRankings()" class="btn-action btn-rank">View Rank</button>
        </div>

        <h2 style="text-align: center;">Active Tournaments</h2>

        <div class="grid">
            @forelse($tournaments as $t)
                <div class="card">
                    <span class="badge">Live Now</span>
                    <h3 style="margin: 0 0 10px; font-size: 22px;">{{ $t->title }}</h3>
                    <div style="font-size: 14px; color: #666; margin-bottom: 20px;">
                        <strong>Game:</strong> {{ $t->game_name }}<br>
                        <strong>Date:</strong> {{ \Carbon\Carbon::parse($t->start_date)->format('M d, H:i') }}
                        @if(isset($t->user_score))
                            <br><strong style="color: #e50914;">My Points: {{ $t->user_score->score }}</strong>
                        @endif
                    </div>

                    @if($t->user_id == session('user_id'))
                        <a href="{{ route('tournaments.manage', $t->id) }}" class="btn-join" style="background: #e50914;">Manage
                            Users</a>
                    @elseif($t->user_participation)
                        @if($t->user_participation->status === 'approved')
                            @php
                                $gameRoute = 'games.crossy-road';
                                if (stripos($t->game_name, 'Block') !== false)
                                    $gameRoute = 'games.block-fall';
                                if (stripos($t->game_name, 'Flappy') !== false)
                                    $gameRoute = 'games.flappy';
                            @endphp
                            <a href="{{ route($gameRoute, ['tournament_id' => $t->id]) }}" class="btn-join"
                                style="background: #134b21ff;">Play Now</a>
                        @else
                            <button class="btn-join" style="background: #ccc; cursor: not-allowed;" disabled>Pending
                                Approval</button>
                        @endif
                    @else
                        <a href="{{ route('tournaments.register', $t->id) }}" class="btn-join">Join Tournament</a>
                    @endif
                </div>
            @empty
                <div style="grid-column: 1/-1; text-align: center; padding: 60px;">
                    <p style="color: #888; font-weight: 700;">No active tournaments. Create one to start the fun!</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Rankings Modal -->
    <div id="rankingsOverlay">
        <div class="rankings-modal">
            <div class="modal-header">
                <button class="btn-close" onclick="closeRankings()">×</button>
                <h3 id="modalTitle">Select Game</h3>
            </div>
            <div class="modal-content" id="modalBody">
                <!-- Content will be injected by JS -->
            </div>
        </div>
    </div>

    <script>
        const tournaments = {!! json_encode($tournaments) !!};
        const games = ['Crossy Road', 'Block Fall', 'Flappy Bird'];

        function openRankings() {
            document.getElementById('rankingsOverlay').style.display = 'flex';
            showGameSelection();
        }

        function closeRankings() {
            document.getElementById('rankingsOverlay').style.display = 'none';
        }

        function showGameSelection() {
            document.getElementById('modalTitle').innerText = 'Select Game';
            let html = '<div class="selection-list">';
            games.forEach(game => {
                html += `<div class="selection-item" onclick="showTournamentsForGame('${game}')">
                    <span>${game}</span>
                    <span>→</span>
                </div>`;
            });
            html += '</div>';
            document.getElementById('modalBody').innerHTML = html;
        }

        function showTournamentsForGame(gameName) {
            const filteredTournaments = tournaments.filter(t => t.game_name.toLowerCase().includes(gameName.toLowerCase().split(' ')[0]));

            document.getElementById('modalTitle').innerText = gameName;
            let html = '<div class="selection-list">';
            html += '<div class="selection-item" style="background: #eee;" onclick="showGameSelection()">← Back to Games</div>';

            if (filteredTournaments.length === 0) {
                html += '<p style="text-align: center; color: #888; padding: 20px;">No tournaments for this game yet.</p>';
            } else {
                filteredTournaments.forEach(t => {
                    html += `<div class="selection-item" onclick="showLeaderboard('${t.id}')">
                        <span>${t.title}</span>
                        <span>View Rank →</span>
                    </div>`;
                });
            }
            html += '</div>';
            document.getElementById('modalBody').innerHTML = html;
        }

        function showLeaderboard(tournamentId) {
            const t = tournaments.find(tourney => tourney.id == tournamentId);
            document.getElementById('modalTitle').innerText = t.title;

            let html = '<div class="selection-list">';
            html += `<div class="selection-item" style="background: #eee;" onclick="showTournamentsForGame('${t.game_name}')">← Back to List</div>`;

            if (!t.leaderboard || t.leaderboard.length === 0) {
                html += '<p style="text-align: center; color: #888; padding: 20px;">No scores recorded yet!</p>';
            } else {
                t.leaderboard.forEach((score, index) => {
                    const rank = index + 1;
                    let medal = '🏅';
                    if (rank === 1) medal = '🥇';
                    else if (rank <= 3) medal = '🥈';
                    else if (rank <= 6) medal = '🥉';

                    const avatars = ['🏃', '👟', '⭐', '🔥', '👑', '🚀', '🎯', '🌈', '⚡', '💎'];
                    const avatar = avatars[index % avatars.length];

                    html += `
                        <div class="rank-item">
                            <div class="rank-avatar">${avatar}</div>
                            <div class="rank-info">
                                <div>${score.user.name}</div>
                            </div>
                            <div class="rank-score">${parseInt(score.score).toLocaleString()}</div>
                            <div style="font-size: 20px;">${medal}</div>
                        </div>
                    `;
                });
            }
            html += '</div>';
            document.getElementById('modalBody').innerHTML = html;
        }
    </script>
</body>

</html>