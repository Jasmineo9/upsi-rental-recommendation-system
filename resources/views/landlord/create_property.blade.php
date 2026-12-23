@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-gray-200">
    <div class="flex justify-between items-center mb-6 pb-4 border-b border-gray-100">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Add New Property Listing</h1>
            <p class="text-sm text-gray-500">Submit your rental house details for UKLK verification</p>
        </div>
        <a href="{{ route('landlord.dashboard') }}" class="text-sm font-semibold text-blue-700 hover:underline">← Back</a>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm mb-6">
            @foreach ($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('landlord.listings.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Property Title</label>
            <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Double Storey Terrace House @ Taman Bahtera" required
                class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Area / Taman</label>
                <select name="area" required class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
                    <option value="Proton City" {{ old('area') == 'Proton City' ? 'selected' : '' }}>Proton City</option>
                    <option value="Taman Bahtera" {{ old('area') == 'Taman Bahtera' ? 'selected' : '' }}>Taman Bahtera</option>
                    <option value="Taman Universiti" {{ old('area') == 'Taman Universiti' ? 'selected' : '' }}>Taman Universiti</option>
                    <option value="Taman Bernam" {{ old('area') == 'Taman Bernam' ? 'selected' : '' }}>Taman Bernam</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Full House Address</label>
            <textarea name="address" rows="2" placeholder="No. 12, Jalan Bahtera 3, Taman Bahtera, 35900 Tanjong Malim, Perak" required
                class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">{{ old('address') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Monthly Rent (RM)</label>
                <input type="number" step="0.01" name="price" value="{{ old('price') }}" placeholder="250" required
                    class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Total Slots</label>
                <input type="number" name="total_slots" value="{{ old('total_slots', 6) }}" min="1" required
                    class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Available Slots</label>
                <input type="number" name="available_slots" value="{{ old('available_slots', 6) }}" min="0" required
                    class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Gender Preference</label>
                <select name="gender_preference" required class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
                    <option value="any">Any Gender</option>
                    <option value="male">Male Only</option>
                    <option value="female">Female Only</option>
                </select>
            </div>
        </div>

        <!-- choose amenities-->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Provided Amenities</label>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 text-sm">
                @foreach (['WiFi', 'Washing Machine', 'Refrigerator', 'Fully Furnished', 'Cooking Allowed', 'Water Heater', 'Air Conditioning', 'Parking Space'] as $item)
                    <label class="flex items-center gap-2 p-2.5 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50">
                        <input type="checkbox" name="amenities[]" value="{{ $item }}" class="rounded text-blue-700">
                        <span>{{ $item }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Description & House Rules</label>
            <textarea name="description" rows="3" placeholder="Describe room setup, deposit details, distance to bus stop, etc."
                class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Property Cover Photo</label>
            <input type="file" name="image" accept="image/*"
                class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm bg-gray-50">
            <span class="text-xs text-gray-400">Accepted formats: JPG, PNG, WEBP (Max 2MB)</span>
        </div>

        <div class="pt-3 flex justify-end gap-3">
            <a href="{{ route('landlord.dashboard') }}" class="px-5 py-2.5 border border-gray-300 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-xl text-sm shadow-sm transition">
                Submit Listing
            </button>
        </div>
    </form>
</div>
@endsection
