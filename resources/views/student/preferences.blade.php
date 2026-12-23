@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-200">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">My Rental Preferences</h1>
            <p class="text-sm text-gray-500">Set your default criteria for quick filtering</p>
        </div>
        <a href="{{ route('student.dashboard') }}" class="text-sm text-blue-700 font-semibold hover:underline">← Back</a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg text-sm mb-4">{{ session('success') }}</div>
    @endif

    <form action="{{ route('student.preferences.save') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Maximum Monthly Budget (RM)</label>
            <input type="number" name="max_budget" value="{{ old('max_budget', $preference->max_budget ?? '') }}" placeholder="e.g. 250"
                class="w-full px-3.5 py-2.5 border border-gray-300 rounded-lg text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Preferred Area</label>
            <select name="preferred_area" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-lg text-sm">
                <option value="">No Preference</option>
                <option value="Proton City" {{ ($preference->preferred_area ?? '') == 'Proton City' ? 'selected' : '' }}>Proton City</option>
                <option value="Taman Bahtera" {{ ($preference->preferred_area ?? '') == 'Taman Bahtera' ? 'selected' : '' }}>Taman Bahtera</option>
                <option value="Taman Universiti" {{ ($preference->preferred_area ?? '') == 'Taman Universiti' ? 'selected' : '' }}>Taman Universiti</option>
                <option value="Taman Bernam" {{ ($preference->preferred_area ?? '') == 'Taman Bernam' ? 'selected' : '' }}>Taman Bernam</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Gender Preference</label>
            <select name="gender_preference" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-lg text-sm">
                <option value="any" {{ ($preference->gender_preference ?? '') == 'any' ? 'selected' : '' }}>Any Gender</option>
                <option value="male" {{ ($preference->gender_preference ?? '') == 'male' ? 'selected' : '' }}>Male Only</option>
                <option value="female" {{ ($preference->gender_preference ?? '') == 'female' ? 'selected' : '' }}>Female Only</option>
            </select>
        </div>

        <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2.5 rounded-lg shadow transition">
            Save Preferences
        </button>
    </form>
</div>
@endsection
