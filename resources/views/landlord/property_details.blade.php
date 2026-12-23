@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-4">
        <a href="{{ route('landlord.dashboard') }}" class="text-sm font-semibold text-blue-700 hover:underline">
            ← Back to My Listings
        </a>
        <a href="{{ route('landlord.listings.edit', $listing->id) }}" class="px-4 py-2 bg-blue-700 text-white text-xs font-semibold rounded-xl hover:bg-blue-800">
            Edit Property
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="h-64 bg-slate-100">
            @if ($listing->image_path)
                <img src="{{ asset('storage/' . $listing->image_path) }}" alt="{{ $listing->title }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-gray-400">No Photo Uploaded</div>
            @endif
        </div>

        <div class="p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row justify-between items-start gap-4 mb-6">
                <div>
                    <span class="inline-block text-xs font-bold px-3 py-1 rounded-full mb-2
                        {{ $listing->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($listing->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                        Status: {{ ucfirst($listing->status) }}
                    </span>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $listing->title }}</h1>
                    <p class="text-sm text-gray-600 mt-1">{{ $listing->address }}</p>
                </div>
                <div class="text-left sm:text-right">
                    <span class="text-3xl font-extrabold text-blue-700">RM {{ number_format($listing->price, 2) }}</span>
                    <span class="text-xs text-gray-500 block">per month</span>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-4 bg-slate-50 rounded-xl border border-gray-200 mb-6 text-sm">
                <div>
                    <span class="text-gray-500 block text-xs">Area</span>
                    <span class="font-semibold text-gray-900">{{ $listing->area }}</span>
                </div>
                <div>
                    <span class="text-gray-500 block text-xs">Gender</span>
                    <span class="font-semibold text-gray-900 capitalize">{{ $listing->gender_preference }}</span>
                </div>
                <div>
                    <span class="text-gray-500 block text-xs">Slots</span>
                    <span class="font-semibold text-gray-900">{{ $listing->available_slots }} / {{ $listing->total_slots }}</span>
                </div>
            </div>

            @if (!empty($listing->amenities))
                <div class="mb-6">
                    <h3 class="font-bold text-gray-900 text-sm mb-2">Amenities</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($listing->amenities as $item)
                            <span class="bg-blue-50 text-blue-700 text-xs font-semibold px-3 py-1 rounded-lg">{{ $item }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            <div>
                <h3 class="font-bold text-gray-900 text-sm mb-1">Description</h3>
                <p class="text-sm text-gray-600 leading-relaxed">{{ $listing->description ?? 'No description provided.' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
