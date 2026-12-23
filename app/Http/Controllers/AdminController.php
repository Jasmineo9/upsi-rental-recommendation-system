<?php

namespace App\Http\Controllers;

use App\Models\Inspection;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // 2. Admin Dashboard
    public function dashboard()
    {
        $totalStudents    = User::where('role', 'student')->count();
        $totalLandlords   = User::where('role', 'landlord')->count();
        $approvedListings = Listing::where('status', 'approved')->count();
        $pendingListings  = Listing::where('status', 'pending')->count();

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalLandlords',
            'approvedListings',
            'pendingListings'
        ));
    }

    // 1. Admin Profile (View)
    public function profile()
    {
        $admin = Auth::user();
        return view('admin.profile', compact('admin'));
    }

    // 1. Admin Profile (Edit Form)
    public function editProfile()
    {
        $admin = Auth::user();
        return view('admin.profile-edit', compact('admin'));
    }

    // 1. Admin Profile (Save Update)
    public function updateProfile(Request $request)
    {
        $admin = Auth::user();

        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'ic_number'    => 'required|string|max:20',
            'email'        => 'required|email|unique:users,email,' . $admin->id,
            'phone_number' => 'required|string|max:20',
            'password'     => 'nullable|string|min:8|confirmed',
        ]);

        $admin->name         = $validated['name'];
        $admin->ic_number    = $validated['ic_number'];
        $admin->email        = $validated['email'];
        $admin->phone_number = $validated['phone_number'];

        if (!empty($validated['password'])) {
            $admin->password = Hash::make($validated['password']);
        }

        $admin->save();

        return redirect()->route('admin.profile')->with('success', 'Profile updated successfully!');
    }

    // 3. Pending Listings Page
    public function pendingListings()
    {
        $listings = Listing::with(['landlord', 'inspection'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('admin.listings-pending', compact('listings'));
    }

    // 3. Approve Listing (ONLY allowed after inspection is submitted)
    public function approveListing(Listing $listing)
    {
        if (!$listing->inspection) {
            return back()->with('error', 'Please complete and submit the inspection form before approving this listing.');
        }

        $listing->update(['status' => 'approved']);

        return redirect()->route('admin.listings.pending')
            ->with('success', "Listing \"{$listing->title}\" has been approved!");
    }

    // 4. Inspection Form Page
    public function createInspection(Listing $listing)
    {
        return view('admin.inspection-create', compact('listing'));
    }

    // 4. Submit Inspection Form
    public function storeInspection(Request $request, Listing $listing)
    {
        $validated = $request->validate([
            'inspection_date' => 'required|date',
            'image'           => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'result'          => 'required|in:Passed,Needs Minor Fix,Failed',
            'remarks'         => 'required|string',
        ]);

        $imagePath = $request->file('image')->store('inspections', 'public');

        Inspection::updateOrCreate(
            ['listing_id' => $listing->id],
            [
                'admin_id'        => Auth::id(),
                'inspection_date' => $validated['inspection_date'],
                'image_path'      => $imagePath,
                'result'          => $validated['result'],
                'remarks'         => $validated['remarks'],
            ]
        );

        return redirect()->route('admin.listings.pending')
            ->with('success', 'Inspection submitted! You can now view the result or approve the listing.');
    }

    // 4. View Inspection Result Page
    public function showInspection(Listing $listing)
    {
        $listing->load(['landlord', 'inspection.admin']);

        if (!$listing->inspection) {
            return redirect()->route('admin.inspections.create', $listing->id)
                ->with('error', 'No inspection record found yet. Please submit the form first.');
        }

        return view('admin.inspection-show', compact('listing'));
    }

    // 5. User Profiles List (All Profiles with search & filters)
    public function userProfiles(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('user_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && $request->role !== 'all') {
            $query->where('role', $request->role);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $totalCount = $query->count();
        $users = $query->orderBy('id', 'asc')->paginate(10)->withQueryString();

        return view('admin.users', compact('users', 'totalCount'));
    }

    // 5. Update User Status (Verify / In Review / Suspend)
    public function updateStatus(Request $request, User $user)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:verified,pending,suspended,in_review'],
        ]);

        $user->update(['status' => $validated['status']]);

        return back()->with(
            'success',
            "{$user->name}'s status updated to " . ucfirst(str_replace('_', ' ', $validated['status'])) . '.'
        );
    }
}