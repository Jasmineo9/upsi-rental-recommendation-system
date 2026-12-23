<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LandlordController extends Controller
{
    // 1. landlord dashboard
    public function dashboard()
    {
        $listings = Listing::where('landlord_id', Auth::id())
            ->latest()
            ->get();

        return view('landlord.dashboard', compact('listings'));
    }

    // 2. show create listing page
    public function create()
    {
        return view('landlord.create_property');
    }

    // 3. save the listing details to database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'address' => ['required', 'string'],
            'area' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'total_slots' => ['required', 'integer', 'min:1'],
            'available_slots' => ['required', 'integer', 'min:0', 'lte:total_slots'],
            'gender_preference' => ['required', 'in:male,female,any'],
            'amenities' => ['nullable', 'array'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('listings', 'public');
        }

        Listing::create([
            'landlord_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'address' => $validated['address'],
            'area' => $validated['area'],
            'price' => $validated['price'],
            'total_slots' => $validated['total_slots'],
            'available_slots' => $validated['available_slots'],
            'gender_preference' => $validated['gender_preference'],
            'amenities' => $validated['amenities'] ?? [],
            'image_path' => $imagePath,
            'status' => 'pending', 
        ]);

        return redirect()->route('landlord.dashboard')
            ->with('success', 'New property listing submitted! Waiting for UKLK staff approval.');
    }

    // 4. show listing details
    public function show(Listing $listing)
    {
        abort_if($listing->landlord_id !== Auth::id(), 403);
        return view('landlord.property_details', compact('listing'));
    }

    // 5. edit listings
    public function edit(Listing $listing)
    {
        abort_if($listing->landlord_id !== Auth::id(), 403);
        return view('landlord.edit_property', compact('listing'));
    }

    // 6. update listings information
    public function update(Request $request, Listing $listing)
    {
        abort_if($listing->landlord_id !== Auth::id(), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'address' => ['required', 'string'],
            'area' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'total_slots' => ['required', 'integer', 'min:1'],
            'available_slots' => ['required', 'integer', 'min:0', 'lte:total_slots'],
            'gender_preference' => ['required', 'in:male,female,any'],
            'amenities' => ['nullable', 'array'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($listing->image_path) {
                Storage::disk('public')->delete($listing->image_path);
            }
            $listing->image_path = $request->file('image')->store('listings', 'public');
        }

        $listing->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'address' => $validated['address'],
            'area' => $validated['area'],
            'price' => $validated['price'],
            'total_slots' => $validated['total_slots'],
            'available_slots' => $validated['available_slots'],
            'gender_preference' => $validated['gender_preference'],
            'amenities' => $validated['amenities'] ?? [],
            'image_path' => $listing->image_path,
        ]);

        return redirect()->route('landlord.dashboard')
            ->with('success', 'Property listing updated successfully!');
    }

    // 7. delete listings
    public function destroy(Listing $listing)
    {
        abort_if($listing->landlord_id !== Auth::id(), 403);

        if ($listing->image_path) {
            Storage::disk('public')->delete($listing->image_path);
        }
        $listing->delete();

        return redirect()->route('landlord.dashboard')
            ->with('success', 'Property listing deleted.');
    }
}
