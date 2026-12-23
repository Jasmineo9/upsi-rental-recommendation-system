<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Favorite;
use App\Models\StudentPreference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    // 1. student dashboard
    public function dashboard(Request $request)
    {
        $query = Listing::with('landlord')->where('status', 'approved');

        // if click on "Apply My Preferences"，automotic apply student's preferences
        if ($request->has('use_preferences')) {
            $pref = StudentPreference::where('student_id', Auth::id())->first();
            if ($pref) {
                if ($pref->max_budget) $query->where('price', '<=', $pref->max_budget);
                if ($pref->preferred_area) $query->where('area', $pref->preferred_area);
                if ($pref->gender_preference && $pref->gender_preference !== 'any') {
                    $query->where('gender_preference', $pref->gender_preference);
                }
            }
        } else {
            // filter options
            if ($request->filled('keyword')) {
                $keyword = $request->keyword;
                $query->where(function ($q) use ($keyword) {
                    $q->where('title', 'like', '%' . $keyword . '%')
                      ->orWhere('address', 'like', '%' . $keyword . '%')
                      ->orWhere('area', 'like', '%' . $keyword . '%');
                });
            }
            if ($request->filled('max_budget')) {
                $query->where('price', '<=', $request->max_budget);
            }
            if ($request->filled('area')) {
                $query->where('area', $request->area);
            }
            if ($request->filled('gender') && $request->gender !== 'any') {
                $query->where('gender_preference', $request->gender);
            }
        }

        $listings = $query->latest()->get();
        $favoriteIds = Favorite::where('student_id', Auth::id())->pluck('listing_id')->toArray();

        //merge the preset and custom area in database
        $presetAreas = ['Proton City', 'Taman Bahtera', 'Taman Universiti', 'Taman Bernam'];
        $dbAreas = Listing::where('status', 'approved')
            ->whereNotNull('area')
            ->distinct()
            ->pluck('area')
            ->toArray();
        $areas = collect(array_merge($presetAreas, $dbAreas))->unique()->sort()->values();

        return view('student.dashboard', compact('listings', 'favoriteIds', 'areas'));
    }

    // 2. view listing details
    public function show(Listing $listing)
    {
        $listing->load('landlord');
        $isFavorited = Favorite::where('student_id', Auth::id())
            ->where('listing_id', $listing->id)
            ->exists();

        return view('student.property_details', compact('listing', 'isFavorited'));
    }

    // 3. favorite page
    public function favorites()
    {
        $favorites = Favorite::with('listing.landlord')
            ->where('student_id', Auth::id())
            ->latest()
            ->get();

        return view('student.favorites', compact('favorites'));
    }

    // 4. add or delete favorite listings
    public function toggleFavorite(Listing $listing)
    {
        $existing = Favorite::where('student_id', Auth::id())
            ->where('listing_id', $listing->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Removed from your favorites.');
        }

        Favorite::create([
            'student_id' => Auth::id(),
            'listing_id' => $listing->id,
        ]);

        return back()->with('success', 'Added to your favorites!');
    }

    // 5. show the page My Preferences
    public function preferences()
    {
        $preference = StudentPreference::where('student_id', Auth::id())->first();

        $presetAreas = ['Proton City', 'Taman Bahtera', 'Taman Universiti', 'Taman Bernam'];
        $dbAreas = Listing::where('status', 'approved')
            ->whereNotNull('area')
            ->distinct()
            ->pluck('area')
            ->toArray();
        $areas = collect(array_merge($presetAreas, $dbAreas))->unique()->sort()->values();

        return view('student.preferences', compact('preference', 'areas'));
    }

    // 6. save preference listing
    public function savePreferences(Request $request)
    {
        $validated = $request->validate([
            'max_budget' => ['nullable', 'numeric', 'min:0'],
            'preferred_area' => ['nullable', 'string'],
            'gender_preference' => ['nullable', 'in:male,female,any'],
        ]);

        StudentPreference::updateOrCreate(
            ['student_id' => Auth::id()],
            $validated
        );

        return back()->with('success', 'Your rental preferences have been saved!');
    }
}
