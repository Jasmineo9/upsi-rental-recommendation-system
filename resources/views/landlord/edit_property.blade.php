@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-gray-200">
    <div class="flex justify-between items-center mb-6 pb-4 border-b border-gray-100">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Property Listing</h1>
            <p class="text-sm text-gray-500">Update rental price, available slots, or property photo</p>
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

    <form action="{{ route('landlord.listings.update', $listing->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Property Title</label>
            <input type="text" name="title" value="{{ old('title', $listing->title) }}" required
                class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Area / Taman</label>
                <select name="area" required class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
                    @foreach (['Proton City', 'Taman Bahtera', 'Taman Universiti', 'Taman Bernam'] as $areaOption)
                        <option value="{{ $areaOption }}" {{ old('area', $listing->area) == $areaOption ? 'selected' : '' }}>{{ $areaOption }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Full House Address</label>
            <textarea name="address" rows="2" required class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">{{ old('address', $listing->address) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Monthly Rent (RM)</label>
                <input type="number" step="0.01" name="price" value="{{ old('price', $listing->price) }}" required
                    class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Total Slots</label>
                <input type="number" name="total_slots" value="{{ old('total_slots', $listing->total_slots) }}" min="1" required
                    class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Available Slots</label>
                <input type="number" name="available_slots" value="{{ old('available_slots', $listing->available_slots) }}" min="0" required
                    class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Gender Preference</label>
                <select name="gender_preference" required class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
                    <option value="any" {{ old('gender_preference', $listing->gender_preference) == 'any' ? 'selected' : '' }}>Any Gender</option>
                    <option value="male" {{ old('gender_preference', $listing->gender_preference) == 'male' ? 'selected' : '' }}>Male Only</option>
                    <option value="female" {{ old('gender_preference', $listing->gender_preference) == 'female' ? 'selected' : '' }}>Female Only</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Provided Amenities</label>
            @php $savedAmenities = $listing->amenities ?? []; @endphp
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 text-sm">
                @foreach (['WiFi', 'Washing Machine', 'Refrigerator', 'Fully Furnished', 'Cooking Allowed', 'Water Heater', 'Air Conditioning', 'Parking Space'] as $item)
                    <label class="flex items-center gap-2 p-2.5 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50">
                        <input type="checkbox" name="amenities[]" value="{{ $item }}" {{ in_array($item, $savedAmenities) ? 'checked' : '' }} class="rounded text-blue-700">
                        <span>{{ $item }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Description & House Rules</label>
            <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">{{ old('description', $listing->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Replace Photo (Optional)</label>
            @if ($listing->image_path)
                <img src="{{ asset('storage/' . $listing->image_path) }}" alt="Current Photo" class="h-28 rounded-xl mb-2 object-cover">
            @endif
            <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm bg-gray-50">
        </div>

        <div class="pt-3 flex justify-end gap-3">
            <a href="{{ route('landlord.dashboard') }}" class="px-5 py-2.5 border border-gray-300 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-xl text-sm shadow-sm transition">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection
