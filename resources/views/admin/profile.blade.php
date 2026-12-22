@extends('layouts.app')

@section('content')
<div style="max-width: 900px; margin: 0 auto; padding: 24px 16px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3 style="font-size: 22px; font-weight: 700; color: #1f2937; margin: 0;">Admin Profile</h3>
        <a href="{{ route('admin.profile.edit') }}" style="background: #2563eb; color: #ffffff; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; display: inline-flex; align-items: center; gap: 6px;">
            Edit Profile
        </a>
    </div>

    <div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
            <div>
                <div style="font-size: 13px; color: #6b7280; margin-bottom: 4px;">Full Name</div>
                <div style="font-size: 15px; font-weight: 600; color: #111827;">{{ $admin->name }}</div>
            </div>
            <div>
                <div style="font-size: 13px; color: #6b7280; margin-bottom: 4px;">IC Number</div>
                <div style="font-size: 15px; font-weight: 600; color: #111827;">{{ $admin->ic_number ?? '-' }}</div>
            </div>
            <div>
                <div style="font-size: 13px; color: #6b7280; margin-bottom: 4px;">Email Address</div>
                <div style="font-size: 15px; font-weight: 600; color: #111827;">{{ $admin->email }}</div>
            </div>
            <div>
                <div style="font-size: 13px; color: #6b7280; margin-bottom: 4px;">Phone Number</div>
                <div style="font-size: 15px; font-weight: 600; color: #111827;">{{ $admin->phone_number ?? '-' }}</div>
            </div>
            <div>
                <div style="font-size: 13px; color: #6b7280; margin-bottom: 4px;">Password</div>
                <div style="font-size: 15px; font-weight: 600; color: #111827;">••••••••••</div>
            </div>
        </div>
    </div>
</div>
@endsection