<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Login | Sign In</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        .error-msg {
            background: rgba(255, 69, 58, 0.2);
            color: #ff453a;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            border: 1px solid rgba(255, 69, 58, 0.3);
        }
    </style>
</head>

<body>
    <div class="well">
        <h2>Sign In</h2>

        @if(session('error'))
            <div class="error-msg">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div
                style="background: rgba(48, 209, 88, 0.2); color: #30d158; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border: 1px solid rgba(48, 209, 88, 0.3);">
                {{ session('success') }}
            </div>
        @endif

        <form class="material-form" method="POST" action="{{ url('/login') }}">
            @csrf
            <div class="form-group">
                <input type="email" name="email" class="form-control" id="email" required value="{{ old('email') }}">
                <label for="email">Email</label>
                <span class="input-border"></span>
            </div>
            <div class="form-group">
                <input type="password" name="password" class="form-control" id="password" required>
                <label for="password">Password</label>
                <span class="input-border"></span>
            </div>
            <button type="submit" class="btn btn-primary btn-lg">Submit</button>
            <p class="helper-text">Don't have an account? <a href="/register">Sign up</a> here.</p>
        </form>
    </div>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('js/login.js') }}"></script>
</body>

</html>