@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">My Favourite Listings</h1>
        <p class="text-sm text-gray-500">Houses you have saved for comparison</p>
    </div>
    <a href="{{ route('student.dashboard') }}" class="text-sm font-semibold text-blue-700 hover:underline">
        ← Back to Browse
    </a>
</div>

@if (session('success'))
    <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg text-sm mb-4">{{ session('success') }}</div>
@endif

@if ($favorites->isEmpty())
    <div class="bg-white p-10 rounded-xl text-center border border-gray-200 text-gray-500">
        You haven't saved any rental houses yet.
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($favorites as $fav)
            @if ($fav->listing)
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-lg text-gray-900 mb-1">{{ $fav->listing->title }}</h3>
                        <p class="text-xs text-gray-500 mb-3">{{ $fav->listing->area }} • {{ $fav->listing->campus }}</p>
                        <p class="text-xl font-extrabold text-blue-700 mb-4">RM {{ number_format($fav->listing->price, 0) }} <span class="text-xs font-normal text-gray-500">/ month</span></p>
                    </div>
                    <div class="flex justify-between items-center pt-3 border-t">
                        <a href="{{ route('student.listings.show', $fav->listing->id) }}" class="text-sm font-semibold text-blue-700 hover:underline">View Details</a>
                        <form action="{{ route('student.favorites.toggle', $fav->listing->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-xs text-red-600 font-semibold hover:underline">Remove</button>
                        </form>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
@endif
@endsection
