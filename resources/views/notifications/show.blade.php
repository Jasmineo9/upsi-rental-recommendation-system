@extends('layouts.app')

@section('content')
    @php
        $title   = $notification->data['title'] ?? 'Notification Update';
        $message = $notification->data['message'] ?? '';
        $checkText = strtolower($title . ' ' . $message);

        // 1. check whether is inspection result or not
        $isInspection = str_contains($checkText, 'inspection')
        || str_contains($checkText, 'pass')
        || str_contains($checkText, 'minor')
        || str_contains($checkText, 'fix')
        || str_contains($checkText, 'fail');

        // 2. display admin remarks (only for inspection results)
        $displayRemark = '';
        if ($isInspection) {
            if (preg_match('/(?:remarks|reason|note)\s*:\s*(.+)$/i', $message, $matches)) {
                $displayRemark = trim($matches[1]);
            } elseif ($listing && $listing->inspections()->exists()) {
                // check the remarks based on created time
                $matchedInsp = $listing->inspections()
                    ->where('created_at', '<=', $notification->created_at->addSeconds(5))
                    ->latest()
                    ->first();
                $displayRemark = $matchedInsp->remarks ?? $message;
            } else {
                $displayRemark = $message;
            }
        }

        // 3. check whether there is need of edit button or not
        $needsEdit = str_contains($checkText, 'minor') || str_contains($checkText, 'fix') || str_contains($checkText, 'fail');

        // 4. change the banner colour depends on the inspection results
        if (str_contains($checkText, 'pass') || str_contains($checkText, 'approv')) {
            $bannerStyle = 'bg-emerald-50 border-emerald-300 text-emerald-900';
            $badgeStyle  = 'bg-emerald-600 text-white';
            $icon        = '✓';
        } elseif (str_contains($checkText, 'minor') || str_contains($checkText, 'fix')) {
            $bannerStyle = 'bg-amber-50 border-amber-300 text-amber-900';
            $badgeStyle  = 'bg-amber-500 text-white';
            $icon        = '⚠';
        } elseif (str_contains($checkText, 'pending') || str_contains($checkText, 'submit')) {
            $bannerStyle = 'bg-blue-50 border-blue-300 text-blue-900';
            $badgeStyle  = 'bg-blue-600 text-white';
            $icon        = '⏳';
        } else {
            $bannerStyle = 'bg-red-50 border-red-300 text-red-900';
            $badgeStyle  = 'bg-red-600 text-white';
            $icon        = '✕';
        }
    @endphp

    <div class="max-w-3xl mx-auto">
        <!-- back to notification list -->
        <div class="mb-5">
            <a href="{{ route('notifications.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-blue-700 hover:underline">
                &larr; Back to Notifications
            </a>
        </div>

        <!-- 1. top banner -->
        <div class="border {{ $bannerStyle }} rounded-2xl p-5 sm:p-6 mb-6 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-full {{ $badgeStyle }} flex items-center justify-center text-sm font-bold shrink-0">
                        {{ $icon }}
                    </span>
                    <h2 class="font-bold text-lg">{{ $title }}</h2>
                </div>
                <span class="text-xs opacity-75 shrink-0">{{ $notification->created_at->format('d M Y, h:i A') }}</span>
            </div>

            @if ($isInspection && !empty($displayRemark))
                <div class="mt-3 sm:pl-11">
                    <div class="bg-white/80 rounded-xl p-4 border border-black/5 text-sm leading-relaxed">
                        <span class="block text-[11px] font-bold uppercase tracking-wider opacity-70 mb-1">
                            UKLK Staff Remarks
                        </span>
                        <p class="font-medium text-gray-900">{{ $displayRemark }}</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- 2. connection to the detail cards and edit button -->
        @if ($listing)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6 flex flex-col sm:flex-row gap-5 items-start">
                    <div class="w-full sm:w-44 h-36 bg-slate-100 rounded-xl overflow-hidden shrink-0">
                        @if ($listing->image_path)
                            <img src="{{ asset('storage/' . $listing->image_path) }}" alt="{{ $listing->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">No Photo</div>
                        @endif
                    </div>

                    <div class="flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-blue-600 uppercase">{{ $listing->area }}</span>
                            <span class="text-xs font-bold px-2.5 py-0.5 rounded-full
                                {{ $listing->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($listing->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                Current Status: {{ ucfirst($listing->status) }}
                            </span>
                        </div>

                        <h3 class="text-xl font-bold text-gray-900 mt-1">{{ $listing->title }}</h3>
                        <p class="text-sm text-gray-500 mt-1">{{ $listing->address }}</p>

                        <div class="mt-3 flex flex-wrap gap-3 text-xs font-semibold">
                            <span class="bg-blue-50 text-blue-700 px-2.5 py-1 rounded-lg">RM {{ number_format($listing->price, 0) }} / month</span>
                            <span class="bg-slate-100 text-gray-700 px-2.5 py-1 rounded-lg">Slots: {{ $listing->available_slots }}/{{ $listing->total_slots }}</span>
                            <span class="bg-slate-100 text-gray-700 px-2.5 py-1 rounded-lg capitalize">Gender: {{ $listing->gender_preference }}</span>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex flex-wrap justify-end gap-3">
                    <a href="{{ route('landlord.listings.show', $listing->id) }}"
                        class="px-4 py-2 bg-white hover:bg-gray-100 text-gray-700 border border-gray-300 text-xs font-bold rounded-xl transition">
                        View Full Property Page
                    </a>

                    <!-- only show edit button if the inspection is fail or need fix -->
                    @if ($needsEdit)
                        <a href="{{ route('landlord.listings.edit', $listing->id) }}"
                            class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
                            ✎ Edit Property Details
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection
