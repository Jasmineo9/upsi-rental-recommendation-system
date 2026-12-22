<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPSI Off-Campus Rental System</title>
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

            <div class="flex items-center space-x-5 text-sm font-medium">
                <a href="{{ route('notifications') }}" class="hover:text-blue-200 transition">Notifications</a>
                <a href="{{ route('profile') }}" class="hover:text-blue-200 transition">My Profile</a>
                @auth
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-grow max-w-7xl w-full mx-auto px-4 py-6">
        @yield('content')
    </main>

    <footer class="bg-white border-t text-center text-xs text-gray-500 py-4">
        &copy; 2026 UPSI UKLK Off-Campus Rental Management System
    </footer>

</body>
</html>
