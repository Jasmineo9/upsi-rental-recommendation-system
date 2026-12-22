@extends('layouts.app')

@section('content')
<div style="max-width: 1140px; margin: 0 auto; padding: 24px 16px;">
    <h3 style="font-size: 20px; font-weight: 700; color: #1f2937; margin-bottom: 16px;">
        Admin Dashboard
    </h3>

    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px;">
        <!-- Total Students -->
        <div style="background: #ffffff; border: 1px solid #e5e7eb; border-left: 4px solid #2563eb; border-radius: 8px; padding: 16px 20px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
            <div style="font-size: 13px; color: #6b7280; margin-bottom: 6px;">Total Students</div>
            <div style="font-size: 24px; font-weight: 700; color: #111827;">{{ $totalStudents }}</div>
        </div>

        <!-- Total Landlords -->
        <div style="background: #ffffff; border: 1px solid #e5e7eb; border-left: 4px solid #06b6d4; border-radius: 8px; padding: 16px 20px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
            <div style="font-size: 13px; color: #6b7280; margin-bottom: 6px;">Total Landlords</div>
            <div style="font-size: 24px; font-weight: 700; color: #111827;">{{ $totalLandlords }}</div>
        </div>

        <!-- Approved Listings -->
        <div style="background: #ffffff; border: 1px solid #e5e7eb; border-left: 4px solid #16a34a; border-radius: 8px; padding: 16px 20px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
            <div style="font-size: 13px; color: #6b7280; margin-bottom: 6px;">Approved Listings</div>
            <div style="font-size: 24px; font-weight: 700; color: #111827;">{{ $approvedListings }}</div>
        </div>

        <!-- Pending Listings -->
        <div style="background: #ffffff; border: 1px solid #e5e7eb; border-left: 4px solid #eab308; border-radius: 8px; padding: 16px 20px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
            <div style="font-size: 13px; color: #6b7280; margin-bottom: 6px;">Pending Listings</div>
            <div style="font-size: 24px; font-weight: 700; color: #111827;">{{ $pendingListings }}</div>
        </div>
    </div>
</div>
@endsection