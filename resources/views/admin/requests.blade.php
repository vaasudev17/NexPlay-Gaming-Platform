<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Requests | Admin</title>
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
            max-width: 900px;
            margin: 0 auto;
        }

        h2 {
            font-weight: 700;
            margin-bottom: 30px;
            color: #111;
        }

        .request-card {
            background: white;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: transform 0.2s;
        }

        .request-card:hover {
            transform: translateY(-2px);
        }

        .user-info h4 {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
        }

        .user-info p {
            margin: 5px 0 0;
            font-size: 14px;
            color: #666;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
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

        .btn-back:hover {
            background: #333;
        }


        .alert {
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            background: #e1f5fe;
            color: #01579b;
        }
    </style>
</head>

<body>

    <div class="container">
        <a href="{{ url('/admin/dashboard') }}" class="btn-back">← Back to Dashboard</a>

        <h2>New User Join Requests</h2>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @forelse($requests as $req)
            <div class="request-card">
                <div class="user-info">
                    <h4>{{ $req->user->name }}</h4>
                    <p>{{ $req->user->email }}</p>
                </div>
                <div class="actions">
                    <form method="POST" action="{{ url('/admin/approve/' . $req->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-approve">Approve Access</button>
                    </form>
                    <form method="POST" action="{{ url('/admin/dismiss/' . $req->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-dismiss">Dismiss</button>
                    </form>
                </div>
            </div>
        @empty
            <p style="color: #666; text-align: center; padding: 40px;">No pending join requests.</p>
        @endforelse
    </div>

</body>

</html>