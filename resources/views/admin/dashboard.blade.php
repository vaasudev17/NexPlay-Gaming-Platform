<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | NexPlay</title>

    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f7f5ef;
            color: #111;
        }

        /* ---------- NAVBAR ---------- */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 60px;
            background: #f7f5ef;
            border-bottom: 1px solid #ddd;
            position: relative;
            /* For dropdown */
        }

        .logo {
            font-size: 20px;
            font-weight: 700;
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
            font-size: 13px;
            font-weight: 600;
            padding: 8px 16px;
            background: rgba(0, 0, 0, 0.04);
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
            display: inline-block;
            position: relative;
            /* For dot positioning */
        }

        /* RED NOTIFICATION DOT */
        .nav-dot {
            position: absolute;
            top: -4px;
            right: -4px;
            width: 10px;
            height: 10px;
            background: #e50914;
            border-radius: 50%;
            border: 2px solid #f7f5ef;
            box-shadow: 0 0 8px rgba(229, 9, 20, 0.3);
        }

        .nav-links a:hover {
            text-decoration: none;
            background: #fff;
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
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
            border: 2px solid #f7f5ef;
        }

        .notification-dropdown {
            position: absolute;
            top: 70px;
            right: 60px;
            width: 350px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            display: none;
            z-index: 1000;
            padding: 20px;
            max-height: 500px;
            overflow-y: auto;
            color: #111;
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

        /* ---------- MAIN LAYOUT ---------- */
        .container {
            display: flex;
            min-height: calc(100vh - 70px);
        }

        .left {
            width: 55%;
            padding: 80px 60px;
            background: #f7f5ef;
        }

        .right {
            width: 45%;
            background: #000;
            color: #fff;
            padding: 80px 60px;
            display: flex;
            align-items: center;
        }

        /* ---------- CONTENT ---------- */
        .title {
            font-size: 52px;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 25px;
        }

        .welcome {
            font-size: 16px;
            margin-bottom: 30px;
        }

        .btn {
            padding: 12px 22px;
            border: 1px solid #000;
            background: transparent;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            color: #000;
            display: inline-block;
        }

        .btn:hover {
            background: #000;
            color: #fff;
        }

        .admin-box {
            max-width: 420px;
        }

        .admin-box h2 {
            font-size: 26px;
            margin-bottom: 15px;
        }

        .admin-box p {
            font-size: 15px;
            line-height: 1.6;
            opacity: 0.85;
        }

        .admin-actions {
            margin-top: 30px;
        }

        .welcome-text {
            font-size: 25px;
            font-weight: 700;
            color: #000;
            margin-top: 20px;
        }

        .admin-name {
            font-style: italic;
            /* ONLY ITALIC */
            font-weight: 500;
            color: #000000;
            /* nice red text color */
        }

        .red-btn {
            display: inline-block;
            padding: 14px 32px;
            border-radius: 50px;
            /* curved edges */

            background: rgba(229, 9, 20, 0.85);
            /* red but slightly transparent */
            backdrop-filter: blur(6px);
            /* glass effect */

            color: white !important;
            text-decoration: none;
            font-weight: 700;
            letter-spacing: 0.6px;

            border: 1px solid rgba(255, 255, 255, 0.2);

            /* BLACK SHADOW BEHIND */
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.6);

            transition: all 0.3s ease;
        }

        /* POP UP EFFECT */
        .red-btn:hover {
            transform: translateY(-5px) scale(1.03);
            box-shadow: 0 16px 30px rgba(0, 0, 0, 0.8);
            background: rgba(229, 9, 20, 1);
        }




        .admin-actions a {
            display: block;
            margin-bottom: 10px;
            color: #fff;
            text-decoration: underline;
            font-size: 14px;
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
            <a href="{{ url('/admin/dashboard') }}">
                Dashboard
                @if(($pendingCount ?? 0) > 0)
                    <span class="nav-dot"></span>
                @endif
            </a>
            <a href="{{ url('/admin/games') }}">Games</a>
            <a href="{{ route('admin.tournaments') }}" style="position: relative;">
                Tournament Request
                @if(($pendingTournamentsCount ?? 0) > 0)
                    <span class="nav-dot"></span>
                @endif
            </a>
            <a href="{{ url('/leaderboard') }}">Leaderboard</a>
            <a href="/logout">Logout</a>

            <!-- BELL ICON -->
            <div class="notification-bell" onclick="toggleNotif()">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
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
                Platform Activity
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

    <!-- MAIN CONTENT -->
    <div class="container">

        <!-- LEFT -->
        <div class="left">
            <div class="title">
                ADMIN<br>
                CONTROL<br>
                PANEL
            </div>

            <div class="welcome">
                <h2 class="welcome-text">
                    Hi <span class="admin-name">{{ auth()->user()->name ?? 'Admin' }}</span>,
                    Welcome To NexPlay
                </h2>



            </div>

            <a href="/admin/requests" class="red-btn">Review Join Requests</a>

        </div>

        <!-- RIGHT -->
        <div class="right">
            <div class="admin-box">
                <h2>Admin Overview</h2>
                <p>
                    This is your administrator dashboard.
                    From here you can review user join requests, approve players for competitions,
                    monitor leaderboard activity, and manage the gaming platform.
                </p>

                <div style="margin-top: 25px; display: flex; gap: 15px; flex-wrap: wrap;">
                    <a href="{{ url('/admin/users') }}" class="red-btn">Manage Users</a>
                </div>
            </div>
        </div>

    </div>

    <script>
        function toggleNotif() {
            const dropdown = document.getElementById('notifDropdown');
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        }

        window.onclick = function (event) {
            if (!event.target.closest('.notification-bell') && !event.target.closest('.notification-dropdown')) {
                document.getElementById('notifDropdown').style.display = 'none';
            }
        }
    </script>
</body>

</body>

</html>