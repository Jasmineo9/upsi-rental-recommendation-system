@extends('layouts.app')

@section('content')
    @php
        // read the new contact or else the old one
        $displayPhone = $listing->contact_phone ?: ($listing->landlord->phone ?? null);
        $waDigits = preg_replace('/\D/', '', $displayPhone ?? '');
        if (str_starts_with($waDigits, '0')) {
            $waDigits = '60' . substr($waDigits, 1);
        } elseif ($waDigits && !str_starts_with($waDigits, '60')) {
            $waDigits = '60' . $waDigits;
        }
        $waUrl = $waDigits
            ? 'https://wa.me/' . $waDigits . '?text=' . urlencode('Hi, I am interested in your listing: ' . $listing->title)
            : null;
    @endphp

    <div class="max-w-4xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('student.dashboard') }}" class="inline-flex items-center gap-1.5 text-sm text-blue-700 font-semibold hover:underline">
                &larr; Back to Listings
            </a>
        </div>

        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-xl text-sm mb-5 font-semibold">
                ✓ {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <!-- upper part: image at left side, info at right -->
            <div class="grid grid-cols-1 md:grid-cols-12 border-b border-gray-100">
                <div class="md:col-span-5 bg-slate-100 flex items-center justify-center p-4 min-h-[240px] relative">
                    @if ($listing->image_path)
                        <img src="{{ asset('storage/' . $listing->image_path) }}" alt="{{ $listing->title }}"
                            class="w-full h-56 object-cover rounded-xl shadow-sm">
                    @else
                        <div class="text-gray-400 text-sm">No House Photo Uploaded</div>
                    @endif

                    @if ($listing->is_verified)
                        <span class="absolute top-6 left-6 bg-emerald-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                            ✓ UKLK Verified
                        </span>
                    @endif
                </div>

                <div class="md:col-span-7 p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between gap-2 mb-2">
                            <span class="text-xs font-bold text-blue-600 uppercase tracking-wider">
                                {{ $listing->area ?? 'Tanjong Malim' }}
                            </span>
                            <div class="text-right shrink-0">
                                <span class="text-2xl font-extrabold text-blue-700">RM {{ number_format($listing->price, 2) }}</span>
                                <span class="text-xs text-gray-500 block">/ month</span>
                            </div>
                        </div>

                        <h1 class="text-2xl font-bold text-gray-900">{{ $listing->title }}</h1>
                        <p class="text-sm text-gray-500 mt-1">{{ $listing->address }}</p>
                    </div>

                    <!-- three main details -->
                    <div class="grid grid-cols-3 gap-3 p-3.5 bg-slate-50 rounded-xl border border-gray-200 mt-5 text-sm">
                        <div>
                            <span class="text-gray-500 block text-xs">Area</span>
                            <span class="font-bold text-gray-900">{{ $listing->area ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500 block text-xs">Gender</span>
                            <span class="font-bold text-gray-900 capitalize">{{ $listing->gender_preference }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500 block text-xs">Available Slots</span>
                            <span class="font-bold text-emerald-600">{{ $listing->available_slots }} / {{ $listing->total_slots }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- down part: amenities, description and owner contact -->
            <div class="p-6 space-y-6">
                @if (!empty($listing->amenities))
                    <div>
                        <h3 class="font-bold text-gray-900 text-sm mb-2.5">Provided Amenities</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($listing->amenities as $item)
                                <span class="bg-blue-50 text-blue-700 border border-blue-100 text-xs font-semibold px-3 py-1.5 rounded-lg">
                                    ✓ {{ $item }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div>
                    <h3 class="font-bold text-gray-900 text-sm mb-1.5">Description & House Rules</h3>
                    <p class="text-sm text-gray-600 leading-relaxed bg-gray-50 p-4 rounded-xl border border-gray-100">
                        {{ $listing->description ?? 'No description provided.' }}
                    </p>
                </div>

                <!-- owner contact and save as favorite -->
                <div class="bg-slate-900 text-white p-5 rounded-2xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <span class="text-xs text-slate-400 uppercase tracking-wider block">Landlord Contact</span>
                        <span class="font-bold text-lg text-white block">{{ $listing->landlord->name ?? 'Landlord' }}</span>
                        @if ($waUrl)
                            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                               class="text-sm text-emerald-400 hover:text-emerald-300 underline font-medium transition">
                                {{ $displayPhone }}
                            </a>
                        @else
                            <span class="text-sm text-slate-300">No phone listed</span>
                        @endif
                    </div>

                    <div class="flex flex-wrap gap-3 w-full sm:w-auto">
                        @if ($waUrl)
                            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                                class="flex-1 sm:flex-none text-center bg-emerald-500 hover:bg-emerald-600 text-white font-bold px-5 py-2.5 rounded-xl text-sm shadow transition">
                                Contact via WhatsApp
                            </a>
                        @endif

                        <form action="{{ route('student.favorites.toggle', $listing->id) }}" method="POST" class="flex-1 sm:flex-none">
                            @csrf
                            <button type="submit" class="w-full px-5 py-2.5 rounded-xl text-sm font-bold border transition {{ $isFavorited ? 'bg-red-500 text-white border-red-500 hover:bg-red-600' : 'bg-white/10 text-white border-white/20 hover:bg-white/20' }}">
                                {{ $isFavorited ? '♥ Saved' : '♡ Save Listing' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection