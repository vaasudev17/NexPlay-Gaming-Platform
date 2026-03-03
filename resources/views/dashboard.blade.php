<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Dashboard | NexPlay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f7f4ef;
            color: #111;
        }

        /* NAVBAR */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 40px;
            background: #f2eee8;
            border-bottom: 1px solid #ddd;
            position: relative;
            /* For dropdown positioning */
        }

        .navbar h2 {
            margin: 0;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .nav-links {
            display: flex;
            align-items: center;
        }

        .nav-links a {
            margin-left: 10px;
            text-decoration: none;
            color: #111;
            font-weight: 600;
            font-size: 14px;
            padding: 10px 18px;
            background: rgba(0, 0, 0, 0.04);
            border-radius: 14px;
            /* iOS Squircle approximation */
            transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
            display: inline-block;
        }

        .nav-links a:hover {
            text-decoration: none;
            background: #fff;
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            /* Black shadow */
        }

        /* NOTIFICATION BELL */
        .notification-bell {
            margin-left: 25px;
            cursor: pointer;
            position: relative;
            display: flex;
            align-items: center;
        }

        .bell-dot {
            position: absolute;
            top: -2px;
            right: -2px;
            width: 8px;
            height: 8px;
            background: #007AFF;
            border-radius: 50%;
            border: 2px solid #f2eee8;
        }

        .notification-dropdown {
            position: absolute;
            top: 70px;
            right: 40px;
            width: 350px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            /* Black shadow effect */
            display: none;
            z-index: 1000;
            padding: 20px;
            max-height: 500px;
            overflow-y: auto;
        }

        .dropdown-header {
            font-weight: 800;
            font-size: 1.1rem;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .notif-item {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
            font-size: 0.9rem;
        }

        .notif-item:last-child {
            border-bottom: none;
        }

        .notif-time {
            font-size: 0.75rem;
            color: #888;
            margin-top: 4px;
        }

        /* MAIN */
        .container {
            display: flex;
            min-height: calc(100vh - 80px);
        }

        .left {
            flex: 1;
            padding: 80px 60px;
        }

        .left h1 {
            font-size: 56px;
            line-height: 1.1;
            margin-bottom: 20px;
        }

        .left p {
            font-size: 18px;
            margin-bottom: 25px;
        }

        .btn {
            padding: 14px 26px;
            background: transparent;
            border: 2px solid #111;
            cursor: pointer;
            font-size: 16px;
        }

        .btn:hover {
            background: #111;
            color: #fff;
        }

        .right {
            flex: 1;
            background: #000;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .right-box {
            max-width: 420px;
        }

        .right-box h2 {
            margin-bottom: 15px;
        }

        .alert {
            margin-top: 20px;
            padding: 12px;
            background: #e7f5ff;
            color: #084298;
            border: 1px solid #b6d4fe;
        }

        .welcome-text {
            font-size: 25px;
            font-weight: 700;
            color: #000;
            margin-top: 20px;
        }

        .admin-name {
            font-style: italic !important;
            font-weight: 700;
            color: #000000;
        }

        /* RED GLASS BUTTON */
        .red-btn {
            display: inline-block;
            padding: 14px 32px;
            border-radius: 50px;

            background: rgba(229, 9, 20, 0.85);
            /* red transparent */
            backdrop-filter: blur(6px);

            color: white !important;
            text-decoration: none;
            font-weight: 700;
            letter-spacing: 0.6px;

            border: 1px solid rgba(255, 255, 255, 0.2);

            /* BLACK SHADOW */
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.6);

            transition: all 0.3s ease;
        }

        /* POP UP ON HOVER */
        .red-btn:hover {
            transform: translateY(-5px) scale(1.03);
            box-shadow: 0 16px 30px rgba(0, 0, 0, 0.8);
            background: rgba(229, 9, 20, 1);
        }

        /* GLASS CARD STYLE */
        .glass-card {
            background: rgba(245, 240, 235, 0.92);
            /* OFF WHITE */
            backdrop-filter: blur(6px);

            border: 1px solid rgba(0, 0, 0, 0.08);
            border-radius: 26px;

            padding: 22px;
            margin-bottom: 20px;

            color: #111;
            /* dark text */

            transition: all 0.3s ease;
        }

        /* POP UP EFFECT */
        .glass-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        }


        .score-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;

            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            padding-bottom: 5px;

            color: #111;
        }

        .game-name {
            font-weight: 600;
            color: #111;
        }

        .score-value {
            color: #418543;
            font-weight: 800;
            font-size: 1.2rem;
        }

        .glass-card h2 {
            color: #000;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="logo" style="display: flex; align-items: center; gap: 10px;">
            <img src="{{ asset('img/logo_icon.png') }}" alt="NexPlay Logo" style="height: 40px; width: auto;">
            <span style="font-weight: 800; font-size: 1.4rem; letter-spacing: 0.5px; color: #111;">NexPlay</span>
        </div>
        <div class="nav-links">
            <a href="{{ url('/dashboard') }}">Dashboard</a>
            <a href="{{ url('/games') }}">Games</a>
            <a href="{{ route('tournaments.index') }}">Tournament</a>
            <a href="{{ url('/leaderboard') }}">Leaderboard</a>
            <a href="{{ url('/logout') }}">Logout</a>

            <!-- BELL ICON -->
            <div class="notification-bell" onclick="toggleNotif()">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                </svg>
                @if($notifications->count() > 0)
                    <div class="bell-dot"></div>
                @endif
            </div>
        </div>

        <!-- NOTIFICATION DROPDOWN -->
        <div class="notification-dropdown" id="notifDropdown">
            <div class="dropdown-header">
                Live Activity
            </div>
            @forelse($notifications as $notif)
                <div class="notif-item">
                    {!! preg_replace('/(#\d+)/', '<strong style="color: #007AFF">$1</strong>', e($notif->message)) !!}
                    <div class="notif-time">{{ $notif->created_at->diffForHumans() }}</div>
                </div>
            @empty
                <p style="color: #888; text-align: center; padding: 20px 0;">No recent activity</p>
            @endforelse

            @if($notifications->count() > 0)
                <div style="padding: 15px; text-align: center; border-top: 1px solid #eee;">
                    <a href="{{ route('notifications.index') }}"
                        style="color: #007AFF; text-decoration: none; font-weight: 700; font-size: 0.9rem;">
                        See More →
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- CONTENT -->
    <div class="container">
        <!-- LEFT -->
        <div class="left">
            <h1>NexPlay<br>GAMING<br>PLATFORM</h1>

            <h2 class="welcome-text">
                Hi <span class="admin-name">{{ session('user_name') }}</span>,
                Welcome To NexPlay
            </h2>







            <!-- JOIN REQUEST FORM -->
            @if(!$joinRequest)
                <form action="/join-request" method="POST" style="display: inline-block;">
                    @csrf
                    <button class="red-btn">Request to Join Competition</button>
                </form>

            @elseif($joinRequest->status === 'pending')
                <div
                    style="display:inline-block; padding: 14px 26px; background: #fff8e1; border: 2px solid #ffc107; border-radius: 8px; color: #856404; font-weight: 600;">
                    ⏳ Request Pending Approval
                </div>
            @else
                <div
                    style="display:inline-block; padding: 14px 26px; background: #e8f5e9; border: 2px solid #4caf50; border-radius: 8px; color: #2e7d32; font-weight: 600;">
                    Approved Participant
                </div>
            @endif

            <!-- STATUS MESSAGES -->
            @if(session('status'))
                <div class="alert">
                    {{ session('status') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert" style="background: #ffebee; color: #c62828; border-color: #ef9a9a; margin-top: 20px;">
                    🚫 {{ session('error') }}
                </div>
            @endif
        </div>

        <!-- RIGHT -->
        <div class="right">
            <div class="right-box">

                <!-- ========== STATS GLASS CARD ========== -->
                <div class="glass-card">

                    <h2>Your Stats</h2>

                    @if($scores->count() > 0)

                        @foreach($scores as $score)

                            <div class="score-row">
                                <span class="game-name">
                                    {{ str_replace('_', ' ', $score->game_name) }}
                                </span>

                                <span class="score-value">
                                    {{ $score->score }}
                                </span>
                            </div>

                        @endforeach

                    @else
                        <p class="empty-text">No scores submitted yet. Start playing!</p>
                    @endif

                </div>


                <!-- ========== WELCOME GLASS CARD ========== -->
                <div class="glass-card">

                    <h2>Welcome!</h2>

                    <p>
                        Once your request is approved by the admin, you will be able to
                        participate in competitions, appear on leaderboards, and access
                        exclusive features of the platform.
                    </p>

                </div>

            </div>
        </div>


        <script>
            function toggleNotif() {
                const dropdown = document.getElementById('notifDropdown');
                dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
            }

            // Close dropdown when clicking outside
            window.onclick = function (event) {
                if (!event.target.closest('.notification-bell') && !event.target.closest('.notification-dropdown')) {
                    document.getElementById('notifDropdown').style.display = 'none';
                }
            }
        </script>
</body>

</body>

</html>