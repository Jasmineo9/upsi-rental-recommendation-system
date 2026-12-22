<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPSI Off-Campus Rental System</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('welcome') }}" class="brand">
            <div class="logo-box">
                <img src="{{ asset('images/upsi-logo.webp') }}" alt="UPSI Logo">
                <div class="logo-divider"></div>
                <img src="{{ asset('images/uklk-logo.webp') }}" alt="UKLK Logo">
            </div>
            <div class="brand-text">
                <h2>UPSI Rental</h2>
                <span>UKLK Off-Campus Portal</span>
            </div>
        </a>

        <div class="nav-links">
            <a href="{{ route('notifications') }}">Notifications</a>
            <a href="{{ route('profile') }}">My Profile</a>
            @auth
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-white" style="border:none; cursor:pointer; color:#dc2626 !important;">
                        Logout
                    </button>
                </form>
            @endauth
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>

    <footer class="footer">
        &copy; 2026 UPSI UKLK Off-Campus Rental Management System
    </footer>

</body>
</html>
