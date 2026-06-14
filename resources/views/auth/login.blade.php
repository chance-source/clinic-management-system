<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Clinic Appointment Management System</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login-page">
    <main class="login-shell">
        <section class="login-panel">
            <div class="login-copy">
                <span class="brand-mark">C</span>
                <p class="eyebrow">Nyarugenge District</p>
                <h1>Clinic Appointment Management System</h1>
                <p>Manage appointments, doctor schedules, patients, and daily reports from one secure workspace.</p>
            </div>
            <form class="login-card" method="POST" action="{{ route('login.store') }}">
                @csrf
                <h2>Admin Login</h2>
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @error('username')
                    <div class="alert alert-error">{{ $message }}</div>
                @enderror
                <label>
                    <span>Username</span>
                    <input type="text" name="username" value="{{ old('username') }}" required autofocus>
                </label>
                <label>
                    <span>Password</span>
                    <input type="password" name="password" required>
                </label>
                <button class="button button-primary" type="submit">Sign in</button>
                <p class="hint">Default: admin / admin123</p>
            </form>
        </section>
    </main>
</body>
</html>
