@extends('layouts.app')

@section('content')
<!-- 1. 顶部蓝色渐变欢迎横幅 (Hero Banner) -->
<div class="bg-gradient-to-r from-blue-700 via-blue-600 to-indigo-700 rounded-2xl p-6 sm:p-8 text-white shadow-lg mb-8 relative overflow-hidden">
    <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <span class="inline-block bg-white/20 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1 rounded-full mb-3">
                UPSI Student Accommodation Portal
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight mb-1">
                Find Your Ideal Off-Campus Home
            </h1>
            <p class="text-blue-100 text-sm max-w-xl">
                Browse UKLK-verified rental houses around Tanjong Malim & Proton City tailored to your budget and preferences.
            </p>
        </div>

        <!-- 快捷功能按钮组 -->
        <div class="flex flex-wrap gap-3 shrink-0">
            <a href="{{ route('student.favorites') }}"
                class="flex items-center gap-2 px-4 py-2.5 bg-white/15 hover:bg-white/25 backdrop-blur-sm border border-white/30 rounded-xl text-sm font-semibold text-white transition">
                <span>♥</span> My Favorites
            </a>
            <a href="{{ route('student.preferences') }}"
                class="flex items-center gap-2 px-4 py-2.5 bg-white text-blue-700 hover:bg-blue-50 rounded-xl text-sm font-bold shadow-sm transition">
                <span>⚙</span> My Preferences
            </a>
        </div>
    </div>
</div>

@if (session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm mb-6 flex items-center justify-between">
        <span>{{ session('success') }}</span>
    </div>
@endif

<!-- 2. 现代化筛选面板 (Filter Card) -->
<div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 mb-8">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wider">Filter Properties</h2>
        @if(request()->anyFilled(['max_budget', 'campus', 'area', 'gender', 'use_preferences']))
            <a href="{{ route('student.dashboard') }}" class="text-xs font-semibold text-red-600 hover:underline">
                ✕ Reset Filters
            </a>
        @endif
    </div>

    <form action="{{ route('student.dashboard') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
        <!-- Max Budget -->
        <div class="lg:col-span-2">
            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Max Budget (RM)</label>
            <input type="number" name="max_budget" value="{{ request('max_budget') }}" placeholder="e.g. 300"
                class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
        </div>

        <!-- Campus -->
        <div class="lg:col-span-3">
            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nearest Campus</label>
            <select name="campus" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                <option value="">All Campuses</option>
                <option value="KSAS" {{ request('campus') == 'KSAS' ? 'selected' : '' }}>Kampus Sultan Azlan Shah (KSAS)</option>
                <option value="KSAJS" {{ request('campus') == 'KSAJS' ? 'selected' : '' }}>Kampus Sultan Abdul Jalil Shah (KSAJS)</option>
            </select>
        </div>

        <!-- Area -->
        <div class="lg:col-span-2">
            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Area</label>
            <select name="area" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                <option value="">All Areas</option>
                <option value="Proton City" {{ request('area') == 'Proton City' ? 'selected' : '' }}>Proton City</option>
                <option value="Taman Bahtera" {{ request('area') == 'Taman Bahtera' ? 'selected' : '' }}>Taman Bahtera</option>
                <option value="Taman Universiti" {{ request('area') == 'Taman Universiti' ? 'selected' : '' }}>Taman Universiti</option>
                <option value="Taman Bernam" {{ request('area') == 'Taman Bernam' ? 'selected' : '' }}>Taman Bernam</option>
            </select>
        </div>

        <!-- Gender -->
        <div class="lg:col-span-2">
            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Gender</label>
            <select name="gender" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                <option value="any">Any Gender</option>
                <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>Male Only</option>
                <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>Female Only</option>
            </select>
        </div>

        <!-- 宽敞双按钮操作组 -->
        <div class="lg:col-span-3 flex gap-2">
            <button type="submit" class="flex-1 bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2.5 px-4 rounded-xl text-sm shadow-sm transition">
                Search
            </button>
            <a href="{{ route('student.dashboard', ['use_preferences' => 1]) }}"
                class="flex-1 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 font-semibold py-2.5 px-3 rounded-xl text-sm text-center transition whitespace-nowrap">
                Apply My Pref
            </a>
        </div>
    </form>
</div>

<!-- 3. 房源展示区 -->
<div class="flex items-center justify-between mb-4">
    <h2 class="text-lg font-bold text-gray-900">
        Available Rentals <span class="text-sm font-normal text-gray-500">({{ $listings->count() }} found)</span>
    </h2>
</div>

@if ($listings->isEmpty())
    <!-- 精美空状态设计 -->
    <div class="bg-white p-12 rounded-2xl text-center border border-dashed border-gray-300 shadow-sm">
        <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg xmlns="http://w3.org" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
        </div>
        <h3 class="text-lg font-bold text-gray-900 mb-1">No Approved Listings Yet</h3>
        <p class="text-sm text-gray-500 max-w-md mx-auto mb-5">
            There are currently no UKLK-approved rental houses matching your filter criteria. Try resetting your filters or check back soon!
        </p>
        @if(request()->anyFilled(['max_budget', 'campus', 'area', 'gender', 'use_preferences']))
            <a href="{{ route('student.dashboard') }}" class="inline-block px-5 py-2.5 bg-blue-700 text-white text-sm font-semibold rounded-xl hover:bg-blue-800 transition">
                Clear All Filters
            </a>
        @endif
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($listings as $listing)
            <div class="bg-white rounded-2xl shadow-sm hover:shadow-md border border-gray-200 overflow-hidden flex flex-col justify-between transition duration-200">
                <div>
                    <!-- 房屋封面图 -->
                    <div class="h-48 bg-slate-100 relative">
                        @if ($listing->image_path)
                            <img src="{{ asset('storage/' . $listing->image_path) }}" alt="{{ $listing->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-gray-400">
                                <svg xmlns="http://w3.org" class="h-10 w-10 mb-1 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                                </svg>
                                <span class="text-xs">No Photo Uploaded</span>
                            </div>
                        @endif

                        @if ($listing->is_verified)
                            <span class="absolute top-3 left-3 bg-emerald-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm flex items-center gap-1">
                                ✓ UKLK Verified
                            </span>
                        @endif

                        <!-- 右上角收藏按钮 -->
                        <form action="{{ route('student.favorites.toggle', $listing->id) }}" method="POST" class="absolute top-3 right-3">
                            @csrf
                            <button type="submit" title="Save to Favorites"
                                class="w-9 h-9 rounded-full bg-white/90 backdrop-blur-sm shadow flex items-center justify-center text-base transition hover:scale-105 {{ in_array($listing->id, $favoriteIds) ? 'text-red-500' : 'text-gray-400 hover:text-red-500' }}">
                                {{ in_array($listing->id, $favoriteIds) ? '♥' : '♡' }}
                            </button>
                        </form>
                    </div>

                                        <!-- 房屋信息 -->
                    <div class="p-5">
                        <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 mb-1.5">
                            <span>{{ $listing->area ?? 'Tanjong Malim' }}</span>
                            <span>•</span>
                            <span>{{ $listing->campus ?? 'UPSI' }}</span>
                        </div>

                        <h3 class="font-bold text-lg text-gray-900 mb-2 line-clamp-1">{{ $listing->title }}</h3>

                        <div class="flex items-baseline justify-between mb-4">
                            <div>
                                <span class="text-2xl font-extrabold text-blue-700">RM {{ number_format($listing->price, 0) }}</span>
                                <span class="text-xs text-gray-500">/ month</span>
                            </div>
                            <span class="text-xs font-medium text-gray-600 bg-gray-100 px-2.5 py-1 rounded-lg">
                                {{ $listing->available_slots }}/{{ $listing->total_slots }} Slots Left
                            </span>
                        </div>

                        <div class="flex flex-wrap gap-2 text-xs pt-3 border-t border-gray-100">
                            <span class="bg-blue-50 text-blue-700 px-2.5 py-1 rounded-md font-medium capitalize">
                                {{ $listing->gender_preference === 'any' ? 'Any Gender' : ucfirst($listing->gender_preference) . ' Only' }}
                            </span>
                            <span class="bg-slate-100 text-slate-600 px-2.5 py-1 rounded-md font-medium">
                                By {{ $listing->landlord->name ?? 'Landlord' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- 卡片底部操作按钮 -->
                <div class="px-5 py-3.5 bg-gray-50 border-t border-gray-100">
                    <a href="{{ route('student.listings.show', $listing->id) }}"
                        class="block w-full text-center py-2 bg-white hover:bg-blue-700 text-blue-700 hover:text-white border border-blue-200 hover:border-blue-700 font-semibold rounded-xl text-sm transition">
                        View Property Details
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
