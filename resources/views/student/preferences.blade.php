@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">My Preferences</h1>
            <p class="text-sm text-gray-500">Your preferences</p>
        </div>
        <a href="{{ route('student.dashboard') }}" class="text-sm font-semibold text-blue-700 hover:underline">
            ← Back to Browse
        </a>
    </div>

    <!-- save successful banner -->
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-xl text-sm mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 shadow-sm">
            <div class="flex items-center gap-2 font-semibold">
                <span class="w-5 h-5 rounded-full bg-emerald-600 text-white flex items-center justify-center text-xs">✓</span>
                <span>{{ session('success') }}</span>
            </div>
            <a href="{{ route('student.dashboard', ['use_preferences' => 1]) }}" class="font-bold underline text-emerald-900 hover:text-emerald-700">
                View Matching Houses &rarr;
            </a>
        </div>
    @endif

    <!-- Condition 1：read the saved preferences -->
    @if ($preference)
        <div id="view-mode" class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-gray-200">
            <div class="flex justify-between items-center pb-4 mb-6 border-b border-gray-100">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Saved Rental Criteria</h2>
                    <p class="text-xs text-gray-500">Last updated {{ $preference->updated_at->diffForHumans() }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
                <div class="bg-slate-50 p-4 rounded-xl border border-gray-100">
                    <span class="text-xs font-semibold text-gray-500 block mb-1">Maximum Monthly Budget</span>
                    <span class="text-base font-bold text-gray-900">
                        {{ $preference->max_budget ? 'RM ' . number_format($preference->max_budget, 0) . ' / month' : 'No Budget Limit' }}
                    </span>
                </div>

                <div class="bg-slate-50 p-4 rounded-xl border border-gray-100">
                    <span class="text-xs font-semibold text-gray-500 block mb-1">Preferred Area / Taman</span>
                    <span class="text-base font-bold text-gray-900">
                        {{ $preference->preferred_area ?: 'No Preference' }}
                    </span>
                </div>

                <div class="bg-slate-50 p-4 rounded-xl border border-gray-100">
                    <span class="text-xs font-semibold text-gray-500 block mb-1">Gender Preference</span>
                    <span class="text-base font-bold text-blue-700 capitalize">
                        {{ ($preference->gender_preference ?? 'any') === 'any' ? 'Any Gender' : $preference->gender_preference . ' Only' }}
                    </span>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('student.dashboard', ['use_preferences' => 1]) }}"
                    class="flex-1 text-center bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 px-6 rounded-xl text-sm shadow-sm transition">
                    Apply & Browse Matching Houses &rarr;
                </a>
                <button type="button" onclick="switchToEditMode()"
                    class="px-5 py-3 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 font-bold rounded-xl text-sm transition">
                    Edit Preferences
                </button>
            </div>
        </div>
    @endif

    <!-- Condition 2：First set / edit preferences -->
    <div id="edit-mode" class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-gray-200 {{ $preference ? 'hidden' : '' }}">
        <div class="flex justify-between items-center pb-4 mb-6 border-b border-gray-100">
            <div>
                <h2 class="text-lg font-bold text-gray-900">{{ $preference ? 'Edit Rental Preferences' : 'Set Your Rental Preferences' }}</h2>
                <p class="text-xs text-gray-500">Fill in your preferred budget, campus, and area below</p>
            </div>
            @if ($preference)
                <button type="button" onclick="switchToViewMode()" class="text-xs font-semibold text-gray-500 hover:text-gray-800">
                    ✕ Cancel
                </button>
            @endif
        </div>

        <form action="{{ route('student.preferences.save') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1.5">Maximum Monthly Budget (RM)</label>
                <input type="number" name="max_budget" value="{{ old('max_budget', $preference->max_budget ?? '') }}" placeholder="e.g. 250"
                    class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                <span class="text-xs text-gray-400 mt-1 block">Leave blank if you have no strict budget limit.</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Preferred Area / Taman</label>
                    <select name="preferred_area" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <option value="">No Preference</option>
                        <option value="Proton City" {{ ($preference->preferred_area ?? '') == 'Proton City' ? 'selected' : '' }}>Proton City</option>
                        <option value="Taman Bahtera" {{ ($preference->preferred_area ?? '') == 'Taman Bahtera' ? 'selected' : '' }}>Taman Bahtera</option>
                        <option value="Taman Universiti" {{ ($preference->preferred_area ?? '') == 'Taman Universiti' ? 'selected' : '' }}>Taman Universiti</option>
                        <option value="Taman Bernam" {{ ($preference->preferred_area ?? '') == 'Taman Bernam' ? 'selected' : '' }}>Taman Bernam</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1.5">Gender Preference</label>
                <select name="gender_preference" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    <option value="any" {{ ($preference->gender_preference ?? '') == 'any' ? 'selected' : '' }}>Any Gender</option>
                    <option value="male" {{ ($preference->gender_preference ?? '') == 'male' ? 'selected' : '' }}>Male Only</option>
                    <option value="female" {{ ($preference->gender_preference ?? '') == 'female' ? 'selected' : '' }}>Female Only</option>
                </select>
            </div>

            <div class="pt-3 flex gap-3">
                @if ($preference)
                    <button type="button" onclick="switchToViewMode()"
                        class="px-5 py-3 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 font-bold rounded-xl text-sm transition">
                        Cancel
                    </button>
                @endif
                <button type="submit" class="flex-1 bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 px-6 rounded-xl text-sm shadow-sm transition">
                    Save My Preferences
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function switchToEditMode() {
        document.getElementById('view-mode').classList.add('hidden');
        document.getElementById('edit-mode').classList.remove('hidden');
    }

    function switchToViewMode() {
    document.getElementById('edit-mode').classList.add('hidden');
    document.getElementById('view-mode').classList.remove('hidden');
    }
</script>

@endsection
