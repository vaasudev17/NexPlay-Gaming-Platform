<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Tournament | NexPlay</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f7f4ef;
            color: #111;
            padding: 40px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        h2 {
            font-weight: 800;
            margin-bottom: 25px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 12px;
            font-size: 14px;
            box-sizing: border-box;
        }

        textarea {
            height: 100px;
            resize: none;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: #e50914;
            color: white;
            border: none;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn-submit:hover {
            background: #b20710;
            transform: translateY(-2px);
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #666;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-back:hover {
            color: #111;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Create New Tournament</h2>
        <form action="{{ route('tournaments.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Tournament Title</label>
                <input type="text" name="title" placeholder="Enter tournament name" required>
            </div>
            <div class="form-group">
                <label>Select Game</label>
                <select name="game_name" required>
                    <option value="">Choose a game</option>
                    <option value="Crossy Road">Crossy Road</option>
                    <option value="Block Fall">Block Fall</option>
                    <option value="Flappy Bird">Flappy Bird</option>
                </select>
            </div>
            <div class="form-group">
                <label>Description (Optional)</label>
                <textarea name="description" placeholder="Brief details about the rules or prizes"></textarea>
            </div>
            <div style="display: flex; gap: 20px;">
                <div class="form-group" style="flex: 1;">
                    <label>Start Date & Time</label>
                    <input type="datetime-local" name="start_date" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>End Date & Time</label>
                    <input type="datetime-local" name="end_date" required>
                </div>
            </div>
            <div style="display: flex; gap: 20px;">
                <div class="form-group" style="flex: 1;">
                    <label>Max Participants</label>
                    <input type="number" name="max_participants" placeholder="e.g. 100" min="2">
                </div>
            </div>
            <button type="submit" class="btn-submit">Submit for Approval</button>
        </form>
        <a href="{{ session('role') === 'admin' ? url('/admin/dashboard') : url('/dashboard') }}" class="btn-back">←
            Back to Dashboard</a>
    </div>
</body>

</html>