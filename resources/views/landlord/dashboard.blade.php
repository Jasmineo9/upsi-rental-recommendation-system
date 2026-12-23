@extends('layouts.app')

@section('content')

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- Data View -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm">
            <span class="text-xs font-semibold text-gray-500 uppercase">Total Properties</span>
            <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $listings->count() }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm">
            <span class="text-xs font-semibold text-emerald-600 uppercase">Approved & Live</span>
            <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $listings->where('status', 'approved')->count() }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm">
            <span class="text-xs font-semibold text-amber-600 uppercase">Pending Approval</span>
            <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ $listings->where('status', 'pending')->count() }}</p>
        </div>
    </div>

    <!-- listing cards -->
    @if ($listings->isEmpty())
        <div class="bg-white p-12 rounded-2xl text-center border border-dashed border-gray-300">
            <h3 class="text-lg font-bold text-gray-900 mb-1">No Property Listings Yet</h3>
            <p class="text-sm text-gray-500 mb-5">Click the button below to advertise your first rental house to UPSI students.</p>
            <a href="{{ route('landlord.listings.create') }}" class="inline-block px-6 py-2.5 bg-blue-700 text-white text-sm font-semibold rounded-xl hover:bg-blue-800 transition">
                + Add Your First Property
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($listings as $listing)
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-md hover:border-blue-300 border border-gray-200 overflow-hidden flex flex-col justify-between transition duration-200">
                    <!-- click to enter the detail page -->
                    <a href="{{ route('landlord.listings.show', $listing->id) }}" class="block group cursor-pointer flex-1">
                        <div class="h-44 bg-slate-100 relative overflow-hidden">
                            @if ($listing->image_path)
                                <img src="{{ asset('storage/' . $listing->image_path) }}" alt="{{ $listing->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">No Photo Uploaded</div>
                            @endif

                            <!-- inspection result label -->
                            @if ($listing->status === 'approved')
                                <span class="absolute top-3 left-3 bg-emerald-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">Approved</span>
                            @elseif ($listing->status === 'rejected')
                                <span class="absolute top-3 left-3 bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">Rejected</span>
                            @else
                                <span class="absolute top-3 left-3 bg-amber-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">Pending Review</span>
                            @endif
                        </div>

                        <div class="p-5">
                            <p class="text-xs font-semibold text-blue-600 mb-1">{{ $listing->area }} • {{ $listing->campus }}</p>
                            <h3 class="font-bold text-lg text-gray-900 group-hover:text-blue-700 mb-2 line-clamp-1 transition">{{ $listing->title }}</h3>
                            <div class="flex items-baseline justify-between mb-1">
                                <div>
                                    <span class="text-xl font-extrabold text-blue-700">RM {{ number_format($listing->price, 0) }}</span>
                                    <span class="text-xs text-gray-500">/ month</span>
                                </div>
                                <span class="text-xs font-medium bg-gray-100 text-gray-700 px-2.5 py-1 rounded-lg">
                                    Slots: {{ $listing->available_slots }}/{{ $listing->total_slots }}
                                </span>
                            </div>
                        </div>
                    </a>

                    <!-- View Details / Edit / Delete -->
                    <div class="px-5 py-3.5 bg-gray-50 border-t border-gray-100 flex items-center justify-between gap-2 text-xs font-semibold">
                        <a href="{{ route('landlord.listings.show', $listing->id) }}" class="text-gray-700 hover:text-blue-700">View Details →</a>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('landlord.listings.edit', $listing->id) }}" class="text-blue-700 hover:underline">Edit</a>
                            <form action="{{ route('landlord.listings.destroy', $listing->id) }}" method="POST" onsubmit="return confirm('Delete this listing?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    @endif
@endsection
