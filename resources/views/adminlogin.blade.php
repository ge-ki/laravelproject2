<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trainer</title>
          <link rel="stylesheet" href="{{ asset('CSS/trainerlogin.css') }}">


</head>
<body>
    <main class="login-card">
        <header class="login-header">
            <h1>ADMIN LOGIN</h1>
        </header>

        <div class="login-content">
            <form action="{{ route('admin.login') }}" method="POST">
                @csrf

                @if ($errors->any())
                    <ul role="alert" style="color: red;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif

                <div class="form-row">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        autocomplete="username"
                        maxlength="50"
                        required
                    >
                </div>

                <div class="form-row">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="login-button">LOGIN</button>
            </form>
        </div>
    </main>
</body>
</html>