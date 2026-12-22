<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPSI Rental System</title>
    <script src="https://tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

    <nav class="bg-blue-700 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
            <a href="/" class="font-bold text-lg tracking-wide">UPSI Off-Campus Rental</a>
            <div class="space-x-4 text-sm">
                <!-- 之后在这里根据登录角色放对应菜单 -->
                <a href="#" class="hover:underline">Home</a>
                <a href="#" class="hover:underline">Notifications</a>
                <a href="#" class="hover:underline">Profile</a>
            </div>
        </div>
    </nav>

    <main class="flex-grow max-w-7xl w-full mx-auto px-4 py-6">
        @yield('content')
    </main>

    <footer class="bg-white border-t text-center text-xs text-gray-500 py-4">
        &copy; 2026 UPSI UKLK Rental Management System
    </footer>

</body>
</html>
