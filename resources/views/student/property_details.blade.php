@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <a href="{{ route('student.dashboard') }}" class="inline-block text-sm text-blue-700 font-semibold mb-4 hover:underline">
        ← Back to Listings
    </a>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg text-sm mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="h-72 bg-gray-200 relative">
            @if ($listing->image_path)
                <img src="{{ asset('storage/' . $listing->image_path) }}" alt="{{ $listing->title }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-gray-400">No House Photo Uploaded</div>
            @endif
        </div>

        <div class="p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row justify-between items-start gap-4 mb-6">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <h1 class="text-2xl font-bold text-gray-900">{{ $listing->title }}</h1>
                        @if ($listing->is_verified)
                            <span class="bg-green-100 text-green-800 text-xs font-bold px-2.5 py-0.5 rounded-full">UKLK Verified</span>
                        @endif
                    </div>
                    <p class="text-sm text-gray-600">{{ $listing->address }}</p>
                </div>
                <div class="text-left sm:text-right">
                    <span class="text-3xl font-extrabold text-blue-700">RM {{ number_format($listing->price, 2) }}</span>
                    <span class="text-sm text-gray-500 block">per month</span>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-4 bg-slate-50 rounded-xl border border-gray-200 mb-6 text-sm">
                <div>
                    <span class="text-gray-500 block text-xs">Nearest Campus</span>
                    <span class="font-semibold text-gray-900">{{ $listing->campus ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-gray-500 block text-xs">Area</span>
                    <span class="font-semibold text-gray-900">{{ $listing->area ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-gray-500 block text-xs">Gender Preference</span>
                    <span class="font-semibold text-gray-900 capitalize">{{ $listing->gender_preference }}</span>
                </div>
                <div>
                    <span class="text-gray-500 block text-xs">Available Slots</span>
                    <span class="font-semibold text-gray-900">{{ $listing->available_slots }} / {{ $listing->total_slots }}</span>
                </div>
            </div>

            <div class="mb-6">
                <h3 class="font-bold text-gray-900 mb-2">Description</h3>
                <p class="text-sm text-gray-600 leading-relaxed">{{ $listing->description ?? 'No description provided.' }}</p>
            </div>

            <!-- 房东联系与收藏操作 -->
            <div class="border-t pt-6 flex flex-col sm:flex-row justify-between items-center gap-4">
                <div>
                    <span class="text-xs text-gray-500 block">Landlord Contact</span>
                    <span class="font-bold text-gray-900">{{ $listing->landlord->name ?? 'Landlord' }}</span>
                    <span class="text-sm text-gray-600 ml-2">({{ $listing->landlord->phone ?? 'No phone' }})</span>
                </div>

                <div class="flex gap-3 w-full sm:w-auto">
                    @if ($listing->landlord && $listing->landlord->phone)
                        <a href="https://wa.me{{ preg_replace('/[^0-9]/', '', $listing->landlord->phone) }}" target="_blank"
                            class="flex-1 sm:flex-none text-center bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-2.5 rounded-lg text-sm">
                            Contact via WhatsApp
                        </a>
                    @endif

                    <form action="{{ route('student.favorites.toggle', $listing->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-5 py-2.5 rounded-lg text-sm font-semibold border {{ $isFavorited ? 'bg-red-50 text-red-600 border-red-200' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}">
                            {{ $isFavorited ? '♥ Saved' : '♡ Save Listing' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
