<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPSI Off-Campus Rental System</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .sidebar-transition {
            transition: width 0.25s ease, transform 0.25s ease;
        }
    </style>
</head>
<body class="bg-slate-50 text-gray-800 min-h-screen flex flex-col font-sans">

    @php
        $homeRoute = route('welcome');
        $role = Auth::check() ? Auth::user()->role : null;
        if ($role === 'student') {
            $homeRoute = route('student.dashboard');
        } elseif ($role === 'landlord') {
            $homeRoute = route('landlord.dashboard');
        } elseif ($role === 'admin') {
            $homeRoute = route('admin.dashboard');
        }
        $isAuthPage = request()->routeIs('login', 'register');
    @endphp

    <!-- Header -->
    <header class="bg-blue-700 text-white shadow-md sticky top-0 z-30 h-16 flex items-center justify-between px-4">
        <div class="flex items-center gap-3">
            <!-- sidebar button -->
            @if(Auth::check() && !$isAuthPage)
                <button type="button" onclick="toggleSidebar()" title="Toggle Navigation"
                    class="p-2 rounded-lg hover:bg-blue-600 focus:outline-none transition">
                    <svg xmlns="http://w3.org" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            @endif

            <!-- top left corner -->
            <a href="{{ $homeRoute }}" class="flex items-center space-x-3">
                <div class="flex items-center space-x-2 bg-white px-2.5 py-1 rounded-lg shadow-sm">
                    <img src="{{ asset('images/upsi-logo.webp') }}" alt="UPSI Logo" class="h-7 w-auto object-contain">
                    <div class="h-5 w-px bg-gray-300"></div>
                    <img src="{{ asset('images/uklk-logo.webp') }}" alt="UKLK Logo" class="h-7 w-auto object-contain">
                </div>
                <div class="hidden sm:block">
                    <span class="font-bold text-base tracking-wide block leading-tight">UPSI Rental</span>
                    <span class="text-[11px] text-blue-200 block">UKLK Off-Campus Portal</span>
                </div>
            </a>
        </div>

        <!-- top right corner -->
        <div class="flex items-center gap-4 text-sm">
            @if(Auth::check() && !$isAuthPage)
                <div class="hidden md:flex flex-col text-right leading-tight">
                    <span class="font-semibold text-white">{{ Auth::user()->name }}</span>
                    <span class="text-[11px] text-blue-200 uppercase">{{ $role === 'admin' ? 'UKLK Staff' : $role }}</span>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-white text-red-600 hover:bg-red-50 px-3.5 py-1.5 rounded-lg text-xs font-bold shadow-sm transition">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('welcome') }}" class="bg-white text-blue-700 hover:bg-blue-50 px-3.5 py-1.5 rounded-lg text-xs font-bold shadow-sm transition">
                    &larr; Back to Home
                </a>
            @endif
        </div>
    </header>

    <div class="flex flex-1">
        @if(Auth::check() && !$isAuthPage)
            <!-- left sidebar -->
            <aside id="sidebar" class="sidebar-transition w-64 bg-white border-r border-gray-200 flex flex-col justify-between shrink-0 shadow-sm sticky top-16 h-[calc(100vh-4rem)] overflow-y-auto">
                <nav class="p-3 space-y-1.5 mt-2">

                    <!-- ========== STUDENT menu ========== -->
                    @if($role === 'student')
                        <div class="sidebar-label px-3 py-1 text-[11px] font-bold text-gray-400 uppercase tracking-wider">Student Menu</div>

                        <a href="{{ route('student.dashboard') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('student.dashboard', 'student.listings.show') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            <span class="sidebar-text whitespace-nowrap">Browse Rentals</span>
                        </a>

                        <a href="{{ route('student.favorites') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('student.favorites') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            <span class="sidebar-text whitespace-nowrap">My Favorites</span>
                        </a>

                        <a href="{{ route('student.preferences') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('student.preferences') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                            <span class="sidebar-text whitespace-nowrap">My Preferences</span>
                        </a>
                    @endif

                    <!-- ========== LANDLORD menu ========== -->
                    @if($role === 'landlord')
                        <div class="sidebar-label px-3 py-1 text-[11px] font-bold text-gray-400 uppercase tracking-wider">Landlord Menu</div>

                        <a href="{{ route('landlord.dashboard') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('landlord.dashboard', 'landlord.listings.show', 'landlord.listings.edit') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            <span class="sidebar-text whitespace-nowrap">My Listings</span>
                        </a>

                        <a href="{{ route('landlord.listings.create') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('landlord.listings.create') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            <span class="sidebar-text whitespace-nowrap">Add New Listing</span>
                        </a>
                    @endif

                    <!-- ========== ADMIN menu ========== -->
                   @if($role === 'admin')
                        <div class="sidebar-label px-3 py-1 text-[11px] font-bold text-gray-400 uppercase tracking-wider">UKLK Staff Menu</div>

                        <a href="{{ route('admin.dashboard') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            <span class="sidebar-text whitespace-nowrap">Dashboard</span>
                        </a>

                        @php
                            $pendingUrl = Route::has('admin.listings.pending') ? route('admin.listings.pending') : (Route::has('admin.pending') ? route('admin.pending') : '#');
                            $inspectionsUrl = Route::has('admin.inspections') ? route('admin.inspections') : '#';
                            $recordsUrl = Route::has('admin.records') ? route('admin.records') : '#';
                            $usersUrl = Route::has('admin.users') ? route('admin.users') : '#';
                        @endphp

                        <a href="{{ $pendingUrl }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.pending', 'admin.listings.pending') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span class="sidebar-text whitespace-nowrap">Pending Listings</span>
                        </a>

                        <a href="{{ $inspectionsUrl }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.inspections*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                            <span class="sidebar-text whitespace-nowrap">Inspections</span>
                        </a>

                        <a href="{{ route('admin.approvals.records') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.approvals.records') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span class="sidebar-text whitespace-nowrap">Approval Records</span>
                        </a>

                        <a href="{{ $usersUrl }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.users') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            <span class="sidebar-text whitespace-nowrap">User Profiles</span>
                        </a>
                    @endif

                    <!-- ========== all roles Menu (for profile and navigation page) ========== -->
                    <div class="pt-3 mt-3 border-t border-gray-100">
                        <div class="sidebar-label px-3 py-1 text-[11px] font-bold text-gray-400 uppercase tracking-wider">Account</div>

                        @if($role !== 'student')
                            @php
                                $unreadNotifCount = Auth::user()->unreadNotifications()->count();
                            @endphp
                            <a href="{{ route('notifications.index') }}"
                                class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('notifications*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-100' }}">
                                <div class="relative shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                    </svg>
                                    @if($unreadNotifCount > 0)
                                        <span class="sidebar-dot hidden absolute -top-1 -right-1 w-2.5 h-2.5 bg-red-600 rounded-full ring-2 ring-white"></span>
                                    @endif
                                </div>
                                <span class="sidebar-text whitespace-nowrap flex-1">Notifications</span>
                                @if($unreadNotifCount > 0)
                                    <span class="sidebar-text inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 text-[11px] font-bold text-white bg-red-600 rounded-full">
                                        {{ $unreadNotifCount }}
                                    </span>
                                @endif
                            </a>
                        @endif

                        @php
                            $profileUrl = ($role === 'admin' && Route::has('admin.profile')) 
                                ? route('admin.profile') 
                                : route('profile');
                        @endphp

                        <a href="{{ $profileUrl }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('profile*', 'admin.profile*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span class="sidebar-text whitespace-nowrap">My Profile</span>
                        </a>

                    </div>
                </nav>
            
            </aside>
        @endif

        <div class="flex-1 flex flex-col min-w-0">
             <!-- right content -->
            <main class="flex-1 min-w-0 px-4 sm:px-8 py-6">
                @yield('content')
            </main>

            <!-- footer -->
            <footer class="bg-white border-t border-gray-200 text-center text-xs text-gray-500 py-4">
                &copy; 2026 UPSI UKLK Off-Campus Rental Management System
            </footer>
        </div>
       
    </div>


    <script>
        function applySidebarState(collapsed) {
            const sidebar = document.getElementById('sidebar');
            if (!sidebar) return;

            const texts = document.querySelectorAll('.sidebar-text');
            const labels = document.querySelectorAll('.sidebar-label');
            const icon = document.getElementById('collapse-icon');

            if (collapsed) {
                sidebar.classList.remove('w-64');
                sidebar.classList.add('w-20');
                texts.forEach(el => el.classList.add('hidden'));
                labels.forEach(el => el.classList.add('hidden'));
                if (icon) icon.classList.add('rotate-180');
            } else {
                sidebar.classList.remove('w-20');
                sidebar.classList.add('w-64');
                texts.forEach(el => el.classList.remove('hidden'));
                labels.forEach(el => el.classList.remove('hidden'));
                if (icon) icon.classList.remove('rotate-180');
            }
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            if (!sidebar) return;
            const isCurrentlyCollapsed = sidebar.classList.contains('w-20');
            const newState = !isCurrentlyCollapsed;
            localStorage.setItem('sidebarCollapsed', newState ? 'true' : 'false');
            applySidebarState(newState);
        }

        document.addEventListener('DOMContentLoaded', function () {
            const savedState = localStorage.getItem('sidebarCollapsed') === 'true';
            applySidebarState(savedState);
        });

        function applySidebarState(collapsed) {
            const sidebar = document.getElementById('sidebar');
            if (!sidebar) return;

            const texts = document.querySelectorAll('.sidebar-text');
            const labels = document.querySelectorAll('.sidebar-label');
            const dots = document.querySelectorAll('.sidebar-dot');
            const icon = document.getElementById('collapse-icon');

            if (collapsed) {
                sidebar.classList.remove('w-64');
                sidebar.classList.add('w-20');
                texts.forEach(el => el.classList.add('hidden'));
                labels.forEach(el => el.classList.add('hidden'));
                dots.forEach(el => el.classList.remove('hidden'));
                if (icon) icon.classList.add('rotate-180');
            } else {
                sidebar.classList.remove('w-20');
                sidebar.classList.add('w-64');
                texts.forEach(el => el.classList.remove('hidden'));
                labels.forEach(el => el.classList.remove('hidden'));
                dots.forEach(el => el.classList.add('hidden'));
                if (icon) icon.classList.remove('rotate-180');
            }
        }
    </script>

</body>
</html>

