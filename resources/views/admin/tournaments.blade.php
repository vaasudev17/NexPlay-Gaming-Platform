<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tournament Requests | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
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

        h2 {
            font-weight: 700;
            margin-bottom: 30px;
            color: #111;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 10px;
            display: inline-block;
        }

        .status-pending {
            background: #fff8e1;
            color: #b78103;
            border: 1px solid #ffe082;
        }

        .status-active {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
        }

        .status-expired {
            background: #f5f5f5;
            color: #666;
            border: 1px solid #ddd;
        }

        .request-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: transform 0.2s;
            border-left: 5px solid #eee;
        }

        .card-pending {
            border-left-color: #ffc107;
        }

        .card-active {
            border-left-color: #2e7d32;
        }

        .card-expired {
            border-left-color: #666;
        }

        .request-card:hover {
            transform: translateY(-2px);
        }

        .info {
            flex-grow: 1;
        }

        .info h4 {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
            color: #000;
        }

        .info p {
            margin: 5px 0 0;
            font-size: 14px;
            color: #666;
        }

        .meta {
            display: flex;
            gap: 20px;
            margin-top: 10px;
            font-size: 12px;
            color: #888;
            font-weight: 600;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 14px;
        }

        .btn-approve {
            background: #111;
            color: white;
        }

        .btn-approve:hover {
            background: #333;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .btn-dismiss {
            background: #f1f1f1;
            color: #666;
        }

        .btn-dismiss:hover {
            background: #e5e5e5;
            color: #ff453a;
        }

        .btn-back {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            background: #111;
            color: white;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 14px;
            transition: 0.2s;
        }

        .alert {
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }
    </style>
</head>

<body>
    <div class="container">
        <a href="{{ url('/admin/dashboard') }}" class="btn-back">← Back to Dashboard</a>
        <h2>Tournament Management</h2>
        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @forelse($allTournaments as $req)
            @php
                $isExpired = \Carbon\Carbon::parse($req->end_date)->isPast();
                $statusClass = 'status-pending';
                $cardClass = 'card-pending';
                $statusText = 'Pending Approval';

                if ($req->status === 'active') {
                    if ($isExpired) {
                        $statusClass = 'status-expired';
                        $cardClass = 'card-expired';
                        $statusText = 'Expired';
                    } else {
                        $statusClass = 'status-active';
                        $cardClass = 'card-active';
                        $statusText = 'Active';
                    }
                }
            @endphp
            <div class="request-card {{ $cardClass }}">
                <div class="info">
                    <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
                    <h4>{{ $req->title }} ({{ $req->game_name }})</h4>
                    <p>Requested by: <strong>{{ $req->user->name }}</strong> ({{ $req->user->email }})</p>
                    <p>{{ $req->description }}</p>
                    <div class="meta">
                        <span>📅 {{ \Carbon\Carbon::parse($req->start_date)->format('M d, H:i') }} -
                            {{ \Carbon\Carbon::parse($req->end_date)->format('M d, H:i') }}</span>
                        <span>👥 Max: {{ $req->max_participants ?? 'N/A' }}</span>
                    </div>
                </div>
                <div class="actions">
                    @if($req->status === 'pending')
                        <form method="POST" action="{{ route('admin.tournaments.approve', $req->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-approve">Approve</button>
                        </form>
                        <form method="POST" action="{{ route('admin.tournaments.dismiss', $req->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-dismiss">Reject</button>
                        </form>
                    @elseif($req->status === 'active' && !$isExpired)
                        <form method="POST" action="{{ route('admin.tournaments.dismiss', $req->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-dismiss">End Early</button>
                        </form>
                    @else
                        <span style="color: #999; font-size: 13px; font-weight: 700;">Complete</span>
                    @endif
                </div>
            </div>
        @empty
            <p style="color: #666; text-align: center; padding: 40px;">No tournaments found.</p>
        @endforelse
    </div>
</body>

</html>