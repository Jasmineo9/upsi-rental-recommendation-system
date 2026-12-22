@extends('layouts.app')

@section('content')
<div style="max-width: 900px; margin: 0 auto; padding: 24px 16px;">
    <h3 style="font-size: 22px; font-weight: 700; color: #1f2937; margin-bottom: 20px;">
        Notifications
    </h3>

    <div style="display: flex; flex-direction: column; gap: 12px;">
        @forelse($notifications as $notification)
            <div style="background: #ffffff; border: 1px solid #e5e7eb; border-left: 4px solid #2563eb; border-radius: 8px; padding: 16px 20px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <div style="font-size: 15px; font-weight: 700; color: #111827; margin-bottom: 4px;">
                        {{ $notification['title'] }}
                    </div>
                    <div style="font-size: 14px; color: #4b5563;">
                        {{ $notification['message'] }}
                    </div>
                </div>
                <div style="text-align: right; flex-shrink: 0; margin-left: 16px;">
                    <div style="font-size: 12px; color: #6b7280; margin-bottom: 6px;">
                        {{ $notification['time'] }}
                    </div>
                    @if($notification['link'] !== '#')
                        <a href="{{ $notification['link'] }}" style="font-size: 13px; color: #2563eb; font-weight: 600; text-decoration: none;">
                            View &rarr;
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