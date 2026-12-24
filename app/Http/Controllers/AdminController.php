<?php

namespace App\Http\Controllers;

use App\Models\Inspection;
use App\Models\Listing;
use App\Models\User;
use App\Notifications\ListingStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // 2. Admin Dashboard (KPIs, Area Overview, Distance Filter, Monthly Registrations)
    public function dashboard(Request $request)
    {
        $totalStudents    = User::where('role', 'student')->count();
        $totalLandlords   = User::where('role', 'landlord')->count();
        $approvedListings = Listing::where('status', 'approved')->count();
        $pendingListings  = Listing::where('status', 'pending')->count();

        // Filters
        $distanceFilter = $request->input('distance', 'all'); // all | walking | bus_route
        $selectedYear   = (int) $request->input('year', now()->year);

        // Listings query for Map & Area Overview
        $listingsQuery = Listing::query();

        if ($distanceFilter === 'walking') {
            $listingsQuery->where(function ($q) {
                $q->where('distance_to_campus', '<=', 1.5)
                  ->orWhere('location', 'like', '%walking%')
                  ->orWhere('address', 'like', '%Taman Universiti%');
            });
        } elseif ($distanceFilter === 'bus_route') {
            $listingsQuery->where(function ($q) {
                $q->where('is_bus_route', true)
                  ->orWhere('address', 'like', '%Proton City%')
                  ->orWhere('address', 'like', '%Behrang%')
                  ->orWhere('address', 'like', '%Taman Universiti%');
            });
        }

        $filteredListings = $listingsQuery->get();

        // Group Property Distribution by Area (Tanjong Malim zones)
        $areas = ['Taman Universiti', 'Proton City', 'Behrang', 'Tanjong Malim Town', 'Other'];
        $areaStats = collect($areas)->map(function ($area) use ($filteredListings) {
            $matched = $filteredListings->filter(function ($listing) use ($area) {
                $text = strtolower(($listing->area ?? '') . ' ' . ($listing->address ?? '') . ' ' . ($listing->location ?? ''));
                if ($area === 'Other') {
                    return !str_contains($text, 'taman universiti')
                        && !str_contains($text, 'proton city')
                        && !str_contains($text, 'behrang')
                        && !str_contains($text, 'tanjong malim');
                }
                if ($area === 'Tanjong Malim Town') {
                    return str_contains($text, 'tanjong malim')
                        && !str_contains($text, 'taman universiti')
                        && !str_contains($text, 'proton city')
                        && !str_contains($text, 'behrang');
                }
                return str_contains($text, strtolower($area));
            });

            return [
                'area'     => $area,
                'count'    => $matched->count(),
                'avg_rent' => $matched->count() > 0 ? round($matched->avg('price') ?? $matched->avg('rent') ?? 0, 2) : 0,
            ];
        })->filter(fn ($row) => $row['count'] > 0 || in_array($row['area'], ['Taman Universiti', 'Proton City', 'Behrang']))
          ->values();

        // Map markers (uses DB lat/lng if present, otherwise area center coordinates around Tanjong Malim)
        $areaCoords = [
            'taman universiti' => [3.6852, 101.5240],
            'proton city'      => [3.7025, 101.5476],
            'behrang'          => [3.7478, 101.4494],
            'tanjong malim'    => [3.6815, 101.5210],
        ];

        $mapMarkers = $filteredListings->map(function ($listing) use ($areaCoords) {
            $lat = $listing->latitude ?? null;
            $lng = $listing->longitude ?? null;

            if (!$lat || !$lng) {
                $text = strtolower(($listing->area ?? '') . ' ' . ($listing->address ?? ''));
                $coords = [3.6815, 101.5210];
                foreach ($areaCoords as $key => $value) {
                    if (str_contains($text, $key)) {
                        $coords = $value;
                        break;
                    }
                }
                // Slight offset so markers in the same area don't stack on one pixel
                $lat = $coords[0] + (($listing->id % 7) - 3) * 0.0022;
                $lng = $coords[1] + (($listing->id % 5) - 2) * 0.0025;
            }

            return [
                'title'  => $listing->title,
                'area'   => $listing->area ?? $listing->address ?? 'Tanjong Malim',
                'price'  => $listing->price ?? $listing->rent ?? 0,
                'status' => ucfirst($listing->status),
                'lat'    => $lat,
                'lng'    => $lng,
            ];
        })->values();

        // Available years for dropdown
        $availableYears = User::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->filter()
            ->values();

        if ($availableYears->isEmpty()) {
            $availableYears = collect([now()->year]);
        }

        // Monthly registrations for selected year (Jan - Dec)
        $rawMonthly = User::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', $selectedYear)
            ->groupByRaw('MONTH(created_at)')
            ->pluck('total', 'month');

        $monthlyLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $monthlyData = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyData[] = (int) ($rawMonthly[$m] ?? 0);
        }

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalLandlords',
            'approvedListings',
            'pendingListings',
            'areaStats',
            'mapMarkers',
            'distanceFilter',
            'selectedYear',
            'availableYears',
            'monthlyLabels',
            'monthlyData'
        ));
    }

    // 2. Export Monthly Registrations & Area Summary as CSV
    public function exportAnalytics(Request $request)
    {
        $selectedYear = (int) $request->input('year', now()->year);

        $rawMonthly = User::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', $selectedYear)
            ->groupByRaw('MONTH(created_at)')
            ->pluck('total', 'month');

        $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        $filename = "upsi-rental-registrations-{$selectedYear}.csv";

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($months, $rawMonthly, $selectedYear) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Year', 'Month', 'New Registrations']);

            foreach ($months as $index => $monthName) {
                $m = $index + 1;
                fputcsv($handle, [$selectedYear, $monthName, (int) ($rawMonthly[$m] ?? 0)]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    // 1. Admin Profile (View)
    public function profile()
    {
        $user = Auth::user();
        return view('profile', compact('user'));
    }

    // 1. Admin Profile (Edit Form)
    public function editProfile()
    {
        $user = Auth::user();
        return view('profile-edits', compact('user'));
    }

    // 1. Admin Profile (Save Update)
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'identity_no'     => $user->role === 'student'
                ? 'required|string|max:15'
                : 'required|string|size:14',
            'email'           => 'required|email|unique:users,email,' . $user->id,
            'phone'           => 'required|string|min:9|max:10',
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'password'        => 'nullable|string|min:6|confirmed',
        ]);

        if ($request->hasFile('profile_picture')) {
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }
            $user->profile_picture = $request->file('profile_picture')->store('profile-pictures', 'public');
        }

        $user->name        = strtoupper($validated['name']);
        $user->identity_no = $validated['identity_no'];
        $user->email       = $validated['email'];
        $user->phone       = $validated['phone'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.profile')->with('success', 'Profile updated successfully!');
    }

    // 3. Pending Listings Page
    public function pendingListings()
    {
        $listings = Listing::with(['landlord', 'inspection'])
            ->whereIn('status', ['pending', 'in_review'])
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

        $listing->landlord?->notify(new ListingStatusNotification(
            'Listing Approved',
            "Your listing \"{$listing->title}\" has been approved by UKLK.",
            route('landlord.listings.show', $listing->id)
        ));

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

        $title = match ($validated['result']) {
            'Passed'          => 'Inspection Passed',
            'Needs Minor Fix' => 'Listing Needs Minor Fix',
            default           => 'Inspection Failed',
        };

        $listing->landlord?->notify(new ListingStatusNotification(
            $title,
            "Inspection update for \"{$listing->title}\": {$validated['result']}. {$validated['remarks']}",
            route('landlord.listings.show', $listing->id)
        ));

        return redirect()->route('admin.listings.pending')
            ->with('success', 'Inspection submitted! You can now view the result or approve the listing.');
    }

    // 4. View Inspection Result Page
    public function showInspection(Listing $listing)
    {
        $listing->load(['landlord', 'inspection.admin']);

        if (!$listing->inspection) {
            return redirect()->route('admin.inspection.create', $listing->id)
                ->with('error', 'No inspection record found yet. Please submit the form first.');
        }

        return view('admin.inspection-shows', compact('listing'));
    }

    // Separate Inspections List Page
    public function inspections()
    {
        $listings = Listing::with(['landlord', 'inspection'])
            ->whereIn('status', ['pending', 'in_review'])
            ->latest()
            ->get();

        return view('admin.inspection-shows', compact('listings'));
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

    public function inspectionShow(Listing $listing)
    {
        $listing->load(['property', 'user', 'inspection']);
        return view('admin.inspection-create', compact('listing'));
    }

    public function inspectionStore(Request $request, Listing $listing)
    {
        $validated = $request->validate([
            'inspection_date' => 'required|date',
            'result'          => 'required|in:passed,failed,needs_revision',
            'safety_passed'   => 'nullable|boolean',
            'notes'           => 'nullable|string|max:2000',
            'photo'           => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'decision'        => 'nullable|in:approve,reject',
        ]);

        $photoPath = $listing->inspection->photo_path ?? null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('inspections', 'public');
        }

        Inspection::updateOrCreate(
            ['listing_id' => $listing->id],
            [
                'admin_id'        => auth()->id(),
                'inspection_date' => $validated['inspection_date'],
                'result'          => $validated['result'],
                'safety_passed'   => $request->boolean('safety_passed', $validated['result'] === 'passed'),
                'notes'           => $validated['notes'] ?? null,
                'photo_path'      => $photoPath,
            ]
        );

        // Update listing status if Approve / Reject button was clicked
        if (!empty($validated['decision'])) {
            $newStatus = $validated['decision'] === 'approve' ? 'approved' : 'rejected';
            $listing->update(['status' => $newStatus]);

            $listing->landlord?->notify(new ListingStatusNotification(
                $newStatus === 'approved' ? 'Listing Approved' : 'Listing Rejected',
                "Your listing \"{$listing->title}\" has been {$newStatus} by UKLK.",
                route('landlord.listings.show', $listing->id)
            ));

            return redirect()->route('admin.approvals.records')
                ->with('success', 'Inspection saved and listing ' . $validated['decision'] . 'd.');
        }

        $title = match ($validated['result']) {
            'passed'         => 'Inspection Passed',
            'needs_revision' => 'Listing Needs Minor Fix',
            default          => 'Inspection Failed',
        };

        $listing->landlord?->notify(new ListingStatusNotification(
            $title,
            "Inspection update for \"{$listing->title}\": " . ucfirst(str_replace('_', ' ', $validated['result'])) . ($validated['notes'] ? ". {$validated['notes']}" : ''),
            route('landlord.listings.show', $listing->id)
        ));

        return redirect()->route('admin.inspection-shows')
            ->with('success', 'Inspection result saved successfully.');
    }

    public function approvalRecords()
    {
        $records = Listing::with(['landlord', 'inspection'])
            ->whereIn('status', ['approved', 'rejected'])
            ->latest('updated_at')
            ->get();

        return view('admin.approval-records', compact('records'));
    }
}