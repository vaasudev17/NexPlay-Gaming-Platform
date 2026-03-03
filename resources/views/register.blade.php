<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Registration | Sign Up</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        .error-list {
            background: rgba(255, 69, 58, 0.2);
            color: #ff453a;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            border: 1px solid rgba(255, 69, 58, 0.3);
            text-align: left;
            list-style: none;
        }

        .error-list li::before {
            content: "• ";
            margin-right: 5px;
        }
    </style>
</head>

<body>
    <div class="well">
        <h2>Sign Up</h2>

        @if ($errors->any())
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form class="material-form" method="POST" action="/register">
            @csrf

            <div class="form-group">
                <input type="text" name="name" class="form-control" id="name" required value="{{ old('name') }}">
                <label for="name">Full Name</label>
                <span class="input-border"></span>
            </div>

            <div class="form-group">
                <input type="email" name="email" class="form-control" id="email" required value="{{ old('email') }}">
                <label for="email">Email Address</label>
                <span class="input-border"></span>
            </div>

            <div class="form-group">
                <input type="password" name="password" class="form-control" id="password" required>
                <label for="password">Password</label>
                <span class="input-border"></span>
            </div>

            <div class="form-group">
                <input type="password" name="password_confirmation" class="form-control" id="password_confirmation"
                    required>
                <label for="password_confirmation">Confirm Password</label>
                <span class="input-border"></span>
            </div>

            <button type="submit" class="btn btn-primary btn-lg">Register</button>
            <p class="helper-text">Already have an account? <a href="/login">Sign in</a> here.</p>
        </form>
    </div>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('js/login.js') }}"></script>
</body>

</html>