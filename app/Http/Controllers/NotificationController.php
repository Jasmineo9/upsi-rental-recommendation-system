<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $notifications = [];

        if ($user->role === 'admin') {
            // Admin sees pending listings that need inspection/approval
            $pendingListings = Listing::where('status', 'pending')->latest()->get();
            foreach ($pendingListings as $listing) {
                $notifications[] = [
                    'title'   => 'New Pending Listing',
                    'message' => "\"{$listing->title}\" is waiting for inspection and approval.",
                    'time'    => $listing->created_at->diffForHumans(),
                    'link'    => route('admin.listings.pending'),
                ];
            }
        } elseif ($user->role === 'landlord') {
            // Landlord sees updates on their own listings
            $myListings = Listing::where('landlord_id', $user->id)->latest()->get();
            foreach ($myListings as $listing) {
                $statusText = ucfirst($listing->status);
                $notifications[] = [
                    'title'   => "Listing {$statusText}",
                    'message' => "Your listing \"{$listing->title}\" is currently {$listing->status}.",
                    'time'    => $listing->updated_at->diffForHumans(),
                    'link'    => route('landlord.listings.show', $listing->id),
                ];
            }
        } elseif ($user->role === 'student') {
            // Student sees newly approved listings
            $approvedListings = Listing::where('status', 'approved')->latest()->take(5)->get();
            foreach ($approvedListings as $listing) {
                $notifications[] = [
                    'title'   => 'New Approved Rental',
                    'message' => "\"{$listing->title}\" is now available to view.",
                    'time'    => $listing->updated_at->diffForHumans(),
                    'link'    => route('student.listings.show', $listing->id),
                ];
            }
        }

        return view('notifications.index', compact('notifications'));
    }

    public function markAllAsRead()
    {
        return back()->with('success', 'All notifications marked as read.');
    }
}