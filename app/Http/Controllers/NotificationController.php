<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Notifications\ListingStatusNotification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // For Admin: auto-remind if any pending listing has no inspection after 3 days
        if ($user->role === 'admin') {
            $overdueListings = Listing::whereIn('status', ['pending', 'in_review'])
                ->whereDoesntHave('inspection')
                ->where('created_at', '<=', now()->subDays(3))
                ->get();

            foreach ($overdueListings as $listing) {
                $reminderKey = "inspection_reminder_{$listing->id}";

                // Only send one reminder per listing per 3-day period (avoid spamming on every refresh)
                $alreadyRemindedRecently = $user->notifications()
                    ->where('created_at', '>=', now()->subDays(3))
                    ->where('data->reminder_key', $reminderKey)
                    ->exists();

                if (!$alreadyRemindedRecently) {
                    $user->notify(new ListingStatusNotification(
                        'Inspection Reminder (Overdue 3+ Days)',
                        "\"{$listing->title}\" has been waiting for inspection for more than 3 days.",
                        route('admin.inspection.create', $listing->id),
                        $reminderKey
                    ));
                }
            }
        }

        // Always fetch real Laravel DatabaseNotification objects
        $notifications = $user->notifications()->latest()->get();
        $unreadCount = $user->unreadNotifications()->count();

        return view('notifications.index', compact('notifications', 'unreadCount'));
    }

    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();

        return back()->with('success', 'All notifications marked as read.');
    }

    public function markAsRead($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        $link = $notification->data['link'] ?? null;

        return $link ? redirect($link) : back();
    }
}