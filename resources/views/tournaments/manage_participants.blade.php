<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Participants | NexPlay</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f7f4ef;
            color: #111;
            padding: 40px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        h2 {
            font-weight: 800;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .info h4 {
            margin: 0;
            font-size: 18px;
        }

        .info p {
            margin: 5px 0 0;
            font-size: 14px;
            color: #666;
        }

        .badge {
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
        }

        .badge-pending {
            background: #fff3e0;
            color: #e65100;
        }

        .badge-approved {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            font-size: 13px;
            transition: 0.2s;
        }

        .btn-approve {
            background: #111;
            color: white;
        }

        .btn-reject {
            background: #f1f1f1;
            color: #666;
        }

        .btn-reject:hover {
            color: #d32f2f;
        }

        .btn-back {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #111;
            font-weight: 700;
        }
    </style>
</head>

<body>
    <div class="container">
        <a href="{{ route('tournaments.index') }}" class="btn-back">← Back to Tournaments</a>
        <h2>Manage Participants: {{ $tournament->title }}</h2>

        @if(session('success'))
            <div style="background: #e8f5e9; color: #2e7d32; padding: 15px; border-radius: 12px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        @forelse($participants as $p)
            <div class="card">
                <div class="info">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <h4>{{ $p->name }}</h4>
                        <span class="badge badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span>
                    </div>
                    <p>{{ $p->email }}</p>
                </div>
                <div class="actions">
                    @if($p->status === 'pending')
                        <form action="{{ route('tournaments.approve-participant', $p->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-approve">Approve</button>
                        </form>
                    @endif
                    <form action="{{ route('tournaments.reject-participant', $p->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-reject">Remove</button>
                    </form>
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 50px; background: white; border-radius: 20px; color: #888;">
                No registration requests yet.
            </div>
        @endforelse
    </div>
</body>

</html>