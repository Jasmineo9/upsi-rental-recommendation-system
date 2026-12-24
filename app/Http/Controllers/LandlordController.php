<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Notifications\ListingStatusNotification;
use App\Models\User;
use Illuminate\Support\Facades\Notification;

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
            'custom_area' => ['required_if:area,Other', 'nullable', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'total_slots' => ['required', 'integer', 'min:1'],
            'available_slots' => ['required', 'integer', 'min:0', 'lte:total_slots'],
            'gender_preference' => ['required', 'in:male,female,any'],
            'amenities' => ['nullable', 'array'],
            'custom_amenities' => ['nullable', 'array'],
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240'],
            'contact_option' => ['required', 'in:default,other'],
            'custom_phone' => ['required_if:contact_option,other', 'nullable', 'string', 'max:20'],
        ], [
            'image.required' => 'Please upload a cover photo for your property.',
            'custom_area.required_if' => 'Please enter the area / taman name.',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('listings', 'public');
        }

        $finalArea = $validated['area'] === 'Other' ? trim($validated['custom_area']) : $validated['area'];
        $customList = [];
        foreach ($validated['custom_amenities'] ?? [] as $item) {
            foreach (explode(',', $item) as $part) {
                if (trim($part) !== '') {
                    $customList[] = trim($part);
                }
            }
        }
        $mergedAmenities = array_merge($validated['amenities'] ?? [], $validated['custom_amenities'] ?? [], $customList);
        $amenities = array_values(array_unique(array_filter($mergedAmenities)));

        if ($validated['contact_option'] === 'other' && !empty($validated['custom_phone'])) {
            Auth::user()->update(['phone' => trim($validated['custom_phone'])]);
        }

        $finalPhone = ($validated['contact_option'] === 'other' && !empty($validated['custom_phone']))
            ? trim($validated['custom_phone'])
            : Auth::user()->phone;

        $listing = Listing::create([
            'landlord_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'address' => $validated['address'],
            'area' => $finalArea,
            'contact_phone' => $finalPhone,
            'price' => $validated['price'],
            'total_slots' => $validated['total_slots'],
            'available_slots' => $validated['available_slots'],
            'gender_preference' => $validated['gender_preference'],
            'amenities' => $amenities,
            'image_path' => $imagePath,
            'status' => 'pending',
        ]);

        // Notify landlord
        Auth::user()->notify(new ListingStatusNotification(
            'Listing Pending Review',
            "Your listing \"{$listing->title}\" has been submitted and is pending UKLK review.",
            route('landlord.listings.show', $listing->id)
        ));

        // Notify all admins about the new listing
        $admins = User::where('role', 'admin')->get();
        Notification::send($admins, new ListingStatusNotification(
            'New Pending Listing',
            "\"{$listing->title}\" in {$listing->area} was submitted and needs inspection.",
            route('admin.listings.pending')
        ));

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

        $imageRule = $listing->image_path
            ? ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048']
            : ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'];

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'address' => ['required', 'string'],
            'area' => ['required', 'string'],
            'custom_area' => ['required_if:area,Other', 'nullable', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'total_slots' => ['required', 'integer', 'min:1'],
            'available_slots' => ['required', 'integer', 'min:0', 'lte:total_slots'],
            'gender_preference' => ['required', 'in:male,female,any'],
            'amenities' => ['nullable', 'array'],
            'custom_amenities' => ['nullable', 'array'],
            'image' => $imageRule,
            'contact_option' => ['required', 'in:default,other'],
            'custom_phone' => ['required_if:contact_option,other', 'nullable', 'string', 'max:20'],
        ], [
            'image.required' => 'Property photo is required. Please upload a picture.',
            'custom_area.required_if' => 'Please enter the area / taman name.',
        ]);

        $finalArea = $validated['area'] === 'Other' ? trim($validated['custom_area']) : $validated['area'];
        $customList = [];
        foreach ($validated['custom_amenities'] ?? [] as $item) {
            foreach (explode(',', $item) as $part) {
                if (trim($part) !== '') {
                    $customList[] = trim($part);
                }
            }
        }
        $mergedAmenities = array_merge($validated['amenities'] ?? [], $validated['custom_amenities'] ?? [], $customList);
        $amenities = array_values(array_unique(array_filter($mergedAmenities)));

        if ($request->hasFile('image')) {
            if ($listing->image_path) {
                Storage::disk('public')->delete($listing->image_path);
            }
            $listing->image_path = $request->file('image')->store('listings', 'public');
        }

        if ($validated['contact_option'] === 'other' && !empty($validated['custom_phone'])) {
            Auth::user()->update(['phone' => trim($validated['custom_phone'])]);
        }

        $finalPhone = ($validated['contact_option'] === 'other' && !empty($validated['custom_phone']))
            ? trim($validated['custom_phone'])
            : Auth::user()->phone;

        $listing->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'address' => $validated['address'],
            'area' => $finalArea,
            'contact_phone' => $finalPhone,
            'price' => $validated['price'],
            'total_slots' => $validated['total_slots'],
            'available_slots' => $validated['available_slots'],
            'gender_preference' => $validated['gender_preference'],
            'amenities' => $amenities,
            'image_path' => $listing->image_path,
        ]);

        // Notify admins if the landlord updated a listing that previously needed fixes
        if ($listing->inspection && $listing->inspection->result !== 'Passed') {
            $admins = User::where('role', 'admin')->get();
            Notification::send($admins, new ListingStatusNotification(
                'Listing Updated After Fix Request',
                "\"{$listing->title}\" has been updated by the landlord and is ready for re-inspection.",
                route('admin.listings.pending')
            ));
        }

        return redirect()->route('landlord.listings.show', $listing->id)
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