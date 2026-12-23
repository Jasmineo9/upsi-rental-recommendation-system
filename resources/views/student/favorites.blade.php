@extends('layouts.app')

@section('content')
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm mb-6 font-semibold">
            ✓ {{ session('success') }}
        </div>
    @endif

    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-bold text-gray-900">
            Saved Properties <span class="text-sm font-normal text-gray-500">({{ $favorites->count() }} saved)</span>
        </h2>
    </div>

    @if ($favorites->isEmpty())
        <div class="bg-white p-12 rounded-2xl text-center border border-dashed border-gray-300 shadow-sm">
            <div class="w-16 h-16 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                ♡
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-1">No Favourite Houses Yet</h3>
            <p class="text-sm text-gray-500 max-w-md mx-auto mb-5">
                Click the heart icon on any rental listing to save it here for easy comparison later.
            </p>
            <a href="{{ route('student.dashboard') }}" class="inline-block px-6 py-2.5 bg-blue-700 text-white text-sm font-semibold rounded-xl hover:bg-blue-800 transition">
                Explore Rentals
            </a>
        </div>
    @else
        <!-- listing card -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($favorites as $fav)
                @if ($fav->listing)
                    @php $listing = $fav->listing; @endphp
                    <div class="bg-white rounded-2xl shadow-sm hover:shadow-md hover:border-blue-300 border border-gray-200 overflow-hidden flex flex-col justify-between transition duration-200 relative group">
                        
                        <!--heart at top right corner-->
                        <form action="{{ route('student.favorites.toggle', $listing->id) }}" method="POST" class="absolute top-3 right-3 z-10">
                            @csrf
                            <button type="submit" title="Remove from Favorites"
                                class="w-9 h-9 rounded-full bg-white/95 backdrop-blur-sm shadow flex items-center justify-center text-red-500 hover:bg-red-50 text-base transition hover:scale-105">
                                ♥
                            </button>
                        </form>

                        <!-- upper side -->
                        <a href="{{ route('student.listings.show', $listing->id) }}" class="block flex-1 cursor-pointer">
                            <div class="h-48 bg-slate-100 relative overflow-hidden">
                                @if ($listing->image_path)
                                    <img src="{{ asset('storage/' . $listing->image_path) }}" alt="{{ $listing->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-gray-400">
                                        <span class="text-xs">No Photo Uploaded</span>
                                    </div>
                                @endif

                                @if ($listing->is_verified)
                                    <span class="absolute top-3 left-3 bg-emerald-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">
                                        ✓ UKLK Verified
                                    </span>
                                @endif
                            </div>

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

                        <div class="px-5 pb-5">
                            <a href="{{ route('student.listings.show', $listing->id) }}"
                                class="block w-full text-center py-2.5 bg-slate-900 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition">
                                View Property Details
                            </a>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @endif
@endsection
