<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - UPSI Off-Campus Rental System</title>
    <script src="https://tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-gray-800 min-h-screen flex flex-col">

    <nav class="bg-blue-700 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
            
            <a href="{{ route('welcome') }}" class="flex items-center space-x-3">
                <div class="flex items-center space-x-2 bg-white px-2.5 py-1 rounded-lg shadow-sm">
                    <img src="{{ asset('images/upsi-logo.webp') }}" alt="UPSI Logo" class="h-8 w-auto object-contain">
                    <div class="h-6 w-px bg-gray-300"></div>
                    <img src="{{ asset('images/uklk-logo.webp') }}" alt="UKLK Logo" class="h-8 w-auto object-contain">
                </div>
                <div>
                    <span class="font-bold text-lg tracking-wide block leading-tight">UPSI Rental</span>
                    <span class="text-xs text-blue-200 block">UKLK Off-Campus Portal</span>
                </div>
            </a>

            <div class="space-x-3">
                <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-white hover:text-blue-200 transition">
                    Login
                </a>
                <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-semibold bg-white text-blue-700 rounded-lg shadow hover:bg-blue-50 transition">
                    Register
                </a>
            </div>
        </div>
    </nav>


    <main class="flex-grow flex items-center justify-center px-4 py-12">
        <div class="max-w-3xl text-center">
            <span class="inline-block bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full mb-4">
                Verified by UKLK UPSI • Tanjong Malim & Proton City
            </span>
            <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900 tracking-tight mb-6">
                Find Your Safe & Comfortable Off-Campus Home
            </h1>
            <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                A centralized rental recommendation and verification platform for UPSI students, local landlords, and UKLK staff.
            </p>

            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('login') }}" class="px-8 py-3 bg-blue-700 text-white font-semibold rounded-lg shadow hover:bg-blue-800 transition">
                    Login to Account
                </a>
                <a href="{{ route('register') }}" class="px-8 py-3 bg-white text-blue-700 font-semibold border border-blue-700 rounded-lg hover:bg-blue-50 transition">
                    Create New Account
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mt-14 text-left">
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-blue-700 mb-1">For Students</h3>
                    <p class="text-sm text-gray-600">Filter houses by budget, campus, area, and save your favorite verified listings.</p>
                </div>
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-blue-700 mb-1">For Landlords</h3>
                    <p class="text-sm text-gray-600">Manage your property listings easily and get UKLK safety verification.</p>
                </div>
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-blue-700 mb-1">For UKLK Staff</h3>
                    <p class="text-sm text-gray-600">Review pending properties, conduct house inspections, and approve safe rentals.</p>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-white border-t text-center text-xs text-gray-500 py-4">
        &copy; 2026 UPSI UKLK Off-Campus Rental Management System
    </footer>

</body>
</html>
