<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Clinic Appointment Management System')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar" id="sidebar">
            <a class="brand" href="{{ route('dashboard') }}">
                <span class="brand-mark">C</span>
                <span>
                    <strong>Clinic AMS</strong>
                    <small>Nyarugenge</small>
                </span>
            </a>
            <nav class="side-nav">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('patients.index') }}" class="{{ request()->routeIs('patients.*') ? 'active' : '' }}">Patients</a>
                <a href="{{ route('doctors.index') }}" class="{{ request()->routeIs('doctors.*') ? 'active' : '' }}">Doctors</a>
                <a href="{{ route('appointments.index') }}" class="{{ request()->routeIs('appointments.*') ? 'active' : '' }}">Appointments</a>
                <a href="{{ route('reports.appointments') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">Reports</a>
            </nav>
        </aside>

        <main class="main-panel">
            <header class="topbar">
                <button class="menu-button" type="button" data-menu-toggle aria-label="Toggle navigation">☰</button>
                <div>
                    <p class="eyebrow">Clinic Appointment Management System</p>
                    <h1>@yield('page-title', 'Dashboard')</h1>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="button button-ghost" type="submit">Logout</button>
                </form>
            </header>

            <section class="content">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error">
                        @foreach ($errors->all() as $error)
                            <span>{{ $error }}</span>
                        @endforeach
                    </div>
                @endif

                @yield('content')
            </section>
        </main>
    </div>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
