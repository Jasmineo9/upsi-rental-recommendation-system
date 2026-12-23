@extends('layouts.app')

@section('content')


    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm mb-6 flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- 2. Filter Card -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wider">Filter Properties</h2>
            @if(request()->anyFilled(['max_budget', 'area', 'gender', 'use_preferences']))
                <a href="{{ route('student.dashboard') }}" class="text-xs font-semibold text-red-600 hover:underline">
                    ✕ Reset Filters
                </a>
            @endif
        </div>

        <form action="{{ route('student.dashboard') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
            <!-- Keyword search -->
            <div class="lg:col-span-3">
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Keyword</label>
                <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="House name, street, WiFi..."
                    class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>
            
            <!-- Max Budget -->
            <div class="lg:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Max Budget (RM)</label>
                <input type="number" name="max_budget" value="{{ request('max_budget') }}" placeholder="e.g. 300"
                    class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>

            <!-- Area -->
            <div class="lg:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Area</label>
                <select name="area" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    <option value="">All Areas</option>
                    @foreach ($areas as $areaOption)
                        <option value="{{ $areaOption }}" {{ request('area') == $areaOption ? 'selected' : '' }}>
                            {{ $areaOption }}
                        </option>
                    @endforeach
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

            <!-- two buttons search and apply preferences -->
            <div class="lg:col-span-3 flex gap-2">
                <button type="submit" class="flex-1 bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2.5 px-4 rounded-xl text-sm shadow-sm transition">
                    Search
                </button>
                <a href="{{ route('student.dashboard', ['use_preferences' => 1]) }}"
                    class="flex-1 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 font-semibold py-2.5 px-3 rounded-xl text-sm text-center transition whitespace-nowrap">
                    Apply My Preferences
                </a>
            </div>
        </form>
    </div>

    <!-- 3. show available listings -->
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-bold text-gray-900">
            Available Rentals <span class="text-sm font-normal text-gray-500">({{ $listings->count() }} found)</span>
        </h2>
    </div>

    @if ($listings->isEmpty())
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
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-md hover:border-blue-300 border border-gray-200 overflow-hidden flex flex-col justify-between transition duration-200 relative group">
                    
                    <!-- top right corner save as favorite button -->
                    <form action="{{ route('student.favorites.toggle', $listing->id) }}" method="POST" class="absolute top-3 right-3 z-10">
                        @csrf
                        <button type="submit" title="Save to Favorites"
                            class="w-9 h-9 rounded-full bg-white/95 backdrop-blur-sm shadow flex items-center justify-center text-base transition hover:scale-105 {{ in_array($listing->id, $favoriteIds) ? 'text-red-500' : 'text-gray-400 hover:text-red-500' }}">
                            {{ in_array($listing->id, $favoriteIds) ? '♥' : '♡' }}
                        </button>
                    </form>

                    <!-- whole card -->
                    <a href="{{ route('student.listings.show', $listing->id) }}" class="block flex-1 cursor-pointer">
                        <!-- image -->
                        <div class="h-48 bg-slate-100 relative overflow-hidden">
                            @if ($listing->image_path)
                                <img src="{{ asset('storage/' . $listing->image_path) }}" alt="{{ $listing->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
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
                        </div>

                        <!--listing infos -->
                        <div class="p-5">
                            <div class="text-xs font-semibold text-blue-600 mb-1">
                                {{ $listing->area ?? 'Tanjong Malim' }}
                            </div>

                            <h3 class="font-bold text-lg text-gray-900 group-hover:text-blue-700 line-clamp-1 mb-3 transition">
                                {{ $listing->title }}
                            </h3>

                            <div class="flex items-baseline justify-between mb-4 pb-4 border-b border-gray-100">
                                <div>
                                    <span class="text-2xl font-extrabold text-blue-700">RM {{ number_format($listing->price, 0) }}</span>
                                    <span class="text-xs text-gray-500">/ month</span>
                                </div>
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-slate-100 text-gray-700">
                                    {{ $listing->available_slots }}/{{ $listing->total_slots }} Slots Left
                                </span>
                            </div>

                            <div class="flex items-center justify-between text-xs text-gray-600">
                                <span class="capitalize bg-blue-50 text-blue-700 px-2.5 py-1 rounded-md font-semibold">
                                    {{ $listing->gender_preference === 'any' ? 'Any Gender' : ucfirst($listing->gender_preference) . ' Only' }}
                                </span>
                                <span class="text-gray-400">By {{ $listing->landlord->name ?? 'Landlord' }}</span>
                            </div>
                        </div>
                    </a>

                    <!-- center bottom button -->
                    <div class="px-5 pb-5">
                        <a href="{{ route('student.listings.show', $listing->id) }}"
                            class="block w-full text-center py-2.5 bg-slate-900 group-hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition">
                            View Property Details
                        </a>
                    </div>
                </div>
            @endforeach

        </div>
    @endif
@endsection
