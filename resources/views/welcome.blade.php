<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - UPSI Off-Campus Rental System</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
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
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}" class="btn-white">Register</a>
        </div>
    </nav>

    <main class="container">
        <div class="hero">
            <span class="badge">Verified by UKLK UPSI • Tanjong Malim & Proton City</span>
            <h1>Find Your Safe & Comfortable <span>Off-Campus Home</span></h1>
            <p>A centralized rental recommendation and verification platform for UPSI students, local landlords, and UKLK staff.</p>

            <div class="hero-buttons">
                <a href="{{ route('login') }}" class="btn-primary">Login to Account</a>
                <a href="{{ route('register') }}" class="btn-outline">Create New Account</a>
            </div>

            <div class="grid-3">
                <div class="card">
                    <h3>For Students</h3>
                    <p>Filter houses by budget, campus, area, and save your favorite verified listings.</p>
                </div>
                <div class="card">
                    <h3>For Landlords</h3>
                    <p>Manage your property listings easily and get official UKLK safety verification.</p>
                </div>
                <div class="card">
                    <h3>For UKLK Staff</h3>
                    <p>Review pending properties, conduct house inspections, and approve safe rentals.</p>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        &copy; 2026 UPSI UKLK Off-Campus Rental Management System
    </footer>

</body>
</html>
