<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPSI Off-Campus Rental System</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>

    <nav class="navbar">
        @php
            $homeRoute = route('welcome');
            if (Auth::check()) {
                $role = Auth::user()->role;
                if ($role === 'student') {
                    $homeRoute = route('student.dashboard');
                } elseif ($role === 'landlord') {
                    $homeRoute = route('landlord.dashboard');
                } elseif ($role === 'admin') {
                    $homeRoute = route('admin.dashboard');
                }
            }
        @endphp

        <a href="{{ $homeRoute }}" class="brand">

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
            @if(!request()->routeIs('login', 'register'))
                @if(Auth::check() && Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a href="{{ route('admin.listings.pending') }}">Pending Listings</a>
                    <a href="{{ route('admin.users') }}">User Profiles</a>
                @endif

                <a href="{{ route('notifications') }}">Notifications</a>
                <a href="{{ Auth::check() && Auth::user()->role === 'admin' ? route('admin.profile') : url('/profile') }}">
                    My Profile
                </a>

                @auth
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-white" style="border:none; cursor:pointer; color:#dc2626 !important;">
                            Logout
                        </button>
                    </form>
                @endauth
            @else
                <a href="{{ route('welcome') }}" class="btn-white" style="text-decoration:none;">
                    &larr; Back to Home
                </a>
            @endif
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
