@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-6 px-4">
    <div class="flex justify-between items-center mb-5 gap-3">
        <div class="flex items-center gap-2.5">
            <h3 class="text-2xl font-bold text-gray-800 m-0">
                Notifications
            </h3>
            @if(($unreadCount ?? 0) > 0)
                <span class="inline-flex items-center justify-center min-w-[22px] h-[22px] px-2 text-xs font-bold text-white bg-red-600 rounded-full">
                    {{ $unreadCount }}
                </span>
            @endif
        </div>

        @if(($unreadCount ?? 0) > 0)
            <form action="{{ route('notifications.markAllAsRead') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="text-xs font-semibold text-blue-600 bg-blue-50 hover:bg-blue-100 border border-blue-200 px-3.5 py-2 rounded-lg cursor-pointer transition">
                    Mark all as read
                </button>
            </form>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm mb-4 font-semibold">
            ✓ {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-col gap-3">
        @forelse($notifications as $notification)
            @php
                $isUnread = is_null($notification->read_at);
                $title = $notification->data['title'] ?? 'Notification';
                $message = $notification->data['message'] ?? '';
                $link = $notification->data['link'] ?? null;
                $isLandlord = Auth::check() && Auth::user()->role === 'landlord';
                $isClickable = $isLandlord || ($link && $link !== '#') || $isUnread;
            @endphp

            @if($isClickable)
                <a href="{{ route('notifications.read', $notification->id) }}"
                    class="block rounded-xl p-4 sm:p-5 border border-l-4 transition duration-200 cursor-pointer group no-underline
                    {{ $isUnread
                        ? 'bg-blue-50/70 border-blue-200 border-l-red-600 shadow-sm hover:bg-blue-100/80 hover:border-blue-400 hover:shadow-md'
                        : 'bg-white border-gray-200 border-l-blue-600 shadow-sm hover:bg-slate-50 hover:border-blue-300 hover:shadow-md' }}">

                    <div class="flex justify-between items-center gap-4">
                        <div class="flex items-start gap-2.5">
                            @if($isUnread)
                                <span class="w-2.5 h-2.5 bg-red-600 rounded-full mt-1.5 shrink-0"></span>
                            @endif
                            <div>
                                <div class="text-[15px] font-bold text-gray-900 group-hover:text-blue-700 mb-1 transition">
                                    {{ $title }}
                                </div>
                                <div class="text-sm text-gray-600">
                                    {{ $message }}
                                </div>
                            </div>
                        </div>

                        <div class="text-right shrink-0">
                            <div class="text-xs text-gray-500 mb-1.5">
                                {{ $notification->created_at->diffForHumans() }}
                            </div>
                            <span class="inline-block text-xs font-semibold text-blue-600 group-hover:translate-x-1 transition-transform">
                                {{ ($isLandlord || ($link && $link !== '#')) ? 'View →' : 'Mark as read' }}
                            </span>
                        </div>
                    </div>
                </a>
            @else
                <div class="bg-white border border-gray-200 border-l-4 border-l-blue-600 rounded-xl p-4 sm:p-5 shadow-sm flex justify-between items-center gap-4">
                    <div>
                        <div class="text-[15px] font-bold text-gray-900 mb-1">{{ $title }}</div>
                        <div class="text-sm text-gray-600">{{ $message }}</div>
                    </div>
                    <div class="text-xs text-gray-500 shrink-0">
                        {{ $notification->created_at->diffForHumans() }}
                    </div>
                </div>
            @endif
        @empty
            <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-500 text-sm">
                No notifications right now.
            </div>
        @endforelse
    </div>
</div>
@endsection
