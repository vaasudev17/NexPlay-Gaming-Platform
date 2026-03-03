<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AllNotifications | NexPlay</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-cream: #fcfbf7;
            --text-dark: #1a1a1a;
            --accent-blue: #007AFF;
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

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h1 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 30px;
        }

        .notif-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: var(--card-shadow);
        }

        .notif-item {
            padding: 20px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .notif-item:last-child {
            border-bottom: none;
        }

        .notif-message {
            font-size: 1.1rem;
            margin-bottom: 8px;
            line-height: 1.5;
        }

        .notif-time {
            font-size: 0.85rem;
            color: #888;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: #666;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .back-link:hover {
            color: var(--text-dark);
        }

        .pagination {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .pagination a,
        .pagination span {
            padding: 8px 16px;
            background: white;
            border-radius: 8px;
            text-decoration: none;
            color: var(--text-dark);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .pagination .active {
            background: var(--accent-blue);
            color: white;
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
            $backUrl = session('role') === 'admin' ? '/admin/dashboard' : '/dashboard';
        @endphp
        <a href="{{ url($backUrl) }}" class="back-link">
            <span>‹</span> Back to Dashboard
        </a>

        <h1>Platform Activity</h1>

        <div class="notif-card">
            @forelse($notifications as $notif)
                <div class="notif-item">
                    <div class="notif-message">
                        {!! preg_replace('/(#\d+)/', '<strong style="color: #007AFF">$1</strong>', e($notif->message)) !!}
                    </div>
                    <div class="notif-time">{{ $notif->created_at->format('M d, Y h:i A') }}
                        ({{ $notif->created_at->diffForHumans() }})</div>
                </div>
            @empty
                <p style="color: #888; text-align: center; padding: 40px 0;">No activity found</p>
            @endforelse
        </div>

        <div class="pagination">
            {{ $notifications->links() }}
        </div>
    </div>
</body>

</html>