@extends('layouts.app')

@section('content')
<div style="max-width: 900px; margin: 0 auto; padding: 24px 16px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 12px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <h3 style="font-size: 22px; font-weight: 700; color: #1f2937; margin: 0;">
                Notifications
            </h3>
            @if(($unreadCount ?? 0) > 0)
                <span style="display: inline-flex; align-items: center; justify-content: center; min-width: 22px; height: 22px; padding: 0 7px; font-size: 12px; font-weight: 700; color: #ffffff; background: #dc2626; border-radius: 9999px;">
                    {{ $unreadCount }}
                </span>
            @endif
        </div>

        @if(($unreadCount ?? 0) > 0)
            <form action="{{ route('notifications.markAllAsRead') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" style="font-size: 13px; font-weight: 600; color: #2563eb; background: #eff6ff; border: 1px solid #bfdbfe; padding: 6px 12px; border-radius: 6px; cursor: pointer;">
                    Mark all as read
                </button>
            </form>
        @endif
    </div>

    @if(session('success'))
        <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 16px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="display: flex; flex-direction: column; gap: 12px;">
        @forelse($notifications as $notification)
            @php
                $isUnread = is_null($notification->read_at);
                $title = $notification->data['title'] ?? 'Notification';
                $message = $notification->data['message'] ?? '';
                $link = $notification->data['link'] ?? null;
            @endphp

            <div style="background: {{ $isUnread ? '#eff6ff' : '#ffffff' }}; border: 1px solid {{ $isUnread ? '#bfdbfe' : '#e5e7eb' }}; border-left: 4px solid {{ $isUnread ? '#dc2626' : '#2563eb' }}; border-radius: 8px; padding: 16px 20px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; gap: 16px;">
                <div style="display: flex; align-items: flex-start; gap: 10px;">
                    @if($isUnread)
                        <span style="width: 10px; height: 10px; background: #dc2626; border-radius: 9999px; margin-top: 6px; flex-shrink: 0;"></span>
                    @endif
                    <div>
                        <div style="font-size: 15px; font-weight: 700; color: #111827; margin-bottom: 4px;">
                            {{ $title }}
                        </div>
                        <div style="font-size: 14px; color: #4b5563;">
                            {{ $message }}
                        </div>
                    </div>
                </div>

                <div style="text-align: right; flex-shrink: 0;">
                    <div style="font-size: 12px; color: #6b7280; margin-bottom: 6px;">
                        {{ $notification->created_at->diffForHumans() }}
                    </div>
                    @if($link && $link !== '#')
                        <a href="{{ route('notifications.read', $notification->id) }}" style="font-size: 13px; color: #2563eb; font-weight: 600; text-decoration: none;">
                            View &rarr;
                        </a>
                    @elseif($isUnread)
                        <a href="{{ route('notifications.read', $notification->id) }}" style="font-size: 12px; color: #6b7280; font-weight: 600; text-decoration: none;">
                            Mark as read
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 32px; text-align: center; color: #6b7280;">
                No notifications right now.
            </div>
        @endforelse
    </div>
</div>
@endsection