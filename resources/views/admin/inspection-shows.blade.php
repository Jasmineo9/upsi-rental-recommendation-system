@extends('layouts.app')
@section('title', isset($listings) ? 'Inspections' : 'Inspection Result')

@section('content')
<style>
    .pending-wrapper {
        max-width: 1180px;
        margin: 0 auto;
        padding: 24px 16px;
    }
    .pending-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }
    .pending-title {
        font-size: 24px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }
    .pending-subtitle {
        font-size: 13px;
        color: #64748b;
        margin: 4px 0 0 0;
    }
    .pending-count-badge {
        background: #fef3c7;
        color: #92400e;
        font-size: 13px;
        font-weight: 600;
        padding: 6px 14px;
        border-radius: 999px;
    }
    .alert-box {
        padding: 12px 16px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 16px;
    }
    .alert-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }
    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }
    .table-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }
    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }
    .modern-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }
    .modern-table thead {
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
    }
    .modern-table th {
        padding: 13px 18px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        white-space: nowrap;
    }
    .modern-table td {
        padding: 14px 18px;
        font-size: 14px;
        color: #1f2937;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .modern-table tbody tr:last-child td {
        border-bottom: none;
    }
    .modern-table tbody tr:hover {
        background: #f8fafc;
    }
    .status-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }
    .badge-pending { background: #fef3c7; color: #b45309; }
    .badge-passed  { background: #dcfce7; color: #15803d; }
    .badge-warning { background: #ffedd5; color: #c2410c; }
    .badge-failed  { background: #fee2e2; color: #b91c1c; }

    .action-group {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: nowrap;
    }
    .btn-action {
        padding: 7px 13px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        transition: opacity 0.15s ease;
    }
    .btn-action:hover { opacity: 0.9; }
    .btn-inspect { background: #2563eb; color: #ffffff; }
    .btn-view    { background: #e0f2fe; color: #0369a1; }
    .btn-approve { background: #16a34a; color: #ffffff; }
    .btn-back    { background: #ffffff; color: #334155; border-color: #cbd5e1; }
    .empty-state {
        padding: 44px 20px;
        text-align: center;
        color: #6b7280;
        font-size: 14px;
    }

    /* Mode 2: Inspection Result Detail */
    .breadcrumb-text {
        font-size: 12px;
        color: #64748b;
        margin: 0 0 6px 0;
    }
    .breadcrumb-text a {
        color: #64748b;
        text-decoration: none;
    }
    .breadcrumb-text a:hover {
        color: #0f172a;
    }
    .detail-body {
        padding: 24px;
        display: grid;
        grid-template-columns: 1fr 1.35fr;
        gap: 24px;
        align-items: start;
    }
    @media (max-width: 768px) {
        .detail-body { grid-template-columns: 1fr; }
    }
    .detail-image {
        width: 100%;
        max-height: 360px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
    }
    .detail-placeholder {
        height: 260px;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-size: 13px;
    }
    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin: 16px 0;
    }
    .info-box {
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        border-radius: 10px;
        padding: 12px 14px;
    }
    .info-label {
        font-size: 11px;
        color: #64748b;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.04em;
        margin-bottom: 4px;
    }
    .info-value {
        font-size: 14px;
        font-weight: 600;
        color: #0f172a;
    }
    .result-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 14px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        margin-bottom: 12px;
    }
    .remarks-box {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 14px;
    }
</style>

<div class="pending-wrapper">

    {{-- MODE 1: INSPECTIONS LIST TABLE (when $listings is passed) --}}
    @if(isset($listings))
        <div class="pending-header">
            <div>
                <h3 class="pending-title">Inspections</h3>
                <p class="pending-subtitle">Record the outcome of physical property inspections.</p>
            </div>
            <span class="pending-count-badge">{{ $listings->count() }} Pending</span>
        </div>

        @if(session('success'))
            <div class="alert-box alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert-box alert-error">{{ session('error') }}</div>
        @endif

        <div class="table-card">
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>Property</th>
                            <th>Landlord</th>
                            <th>Submitted Date</th>
                            <th>Inspection Result</th>
                            <th style="text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($listings as $item)
                            @php
                                $res = optional($item->inspection)->result;
                                $badgeClass = $res === 'Passed' ? 'badge-passed' : ($res === 'Failed' ? 'badge-failed' : ($res ? 'badge-warning' : 'badge-pending'));
                                $statusText = $res ?? 'Not recorded';
                            @endphp
                            <tr>
                                <td>
                                    <div style="font-weight: 600; color: #111827;">{{ $item->title }}</div>
                                    <div style="font-size: 12px; color: #6b7280; margin-top: 2px;">
                                        R-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}
                                        @if(!empty($item->address))
                                            &middot; {{ $item->address }}
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div>{{ $item->landlord->name ?? $item->user->name ?? 'N/A' }}</div>
                                </td>
                                <td style="white-space: nowrap;">
                                    <div style="font-weight: 500; color: #111827;">
                                        {{ $item->created_at ? $item->created_at->format('d M Y') : 'N/A' }}
                                    </div>
                                    @if($item->created_at)
                                        <div style="font-size: 12px; color: #6b7280; margin-top: 2px;">
                                            {{ $item->created_at->format('h:i A') }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="status-badge {{ $badgeClass }}">{{ $statusText }}</span>
                                </td>
                                <td>
                                    <div class="action-group">
                                        @if($item->inspection)
                                            <a href="{{ route('admin.inspections.show', $item->id) }}" class="btn-action btn-view">
                                                View Inspection
                                            </a>
                                        @else
                                            <a href="{{ route('admin.inspections.create', $item->id) }}" class="btn-action btn-inspect">
                                                Record Inspection
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-state">No listings waiting for inspection.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    {{-- MODE 2: SINGLE INSPECTION RESULT DETAIL (when $listing is passed) --}}
    @else
        <div class="pending-header">
            <div>
                <p class="breadcrumb-text">
                    Admin Console &gt;
                    <a href="{{ route('admin.listings.pending') }}">Pending Listings</a>
                    &gt; <strong style="color: #0f172a;">Inspection Result</strong>
                </p>
                <h3 class="pending-title">Inspection Result &amp; Approval Details</h3>
                <p class="pending-subtitle">Review the physical inspection findings before finalizing this listing.</p>
            </div>
            <div style="display: flex; align-items: center; gap: 8px;">
                <a href="{{ route('admin.listings.pending') }}" class="btn-action btn-back">
                    &larr; Back
                </a>
                @if ($listing->status === 'pending')
                    <form action="{{ route('admin.listings.approve', $listing->id) }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn-action btn-approve" onclick="return confirm('Approve this rental listing?')">
                            &check; Approve Listing
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="table-card">
            <div class="detail-body">
                {{-- Left Column: Inspection Photo --}}
                <div>
                    @if(!empty($listing->inspection->image_path))
                        <img src="{{ asset('storage/' . $listing->inspection->image_path) }}"
                             alt="Inspection Image"
                             class="detail-image">
                    @else
                        <div class="detail-placeholder">
                            No inspection photo uploaded
                        </div>
                    @endif
                </div>

                {{-- Right Column: Property & Inspection Findings --}}
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px;">
                        <div>
                            <h4 style="margin: 0; font-size: 20px; font-weight: 700; color: #0f172a;">{{ $listing->title }}</h4>
                            <p style="margin: 4px 0 0 0; font-size: 13px; color: #64748b;">
                                {{ $listing->address ?? 'Tanjong Malim' }}
                            </p>
                        </div>
                        @php
                            $stClass = $listing->status === 'approved' ? 'badge-passed' : ($listing->status === 'rejected' ? 'badge-failed' : 'badge-pending');
                        @endphp
                        <span class="status-badge {{ $stClass }}">
                            {{ ucfirst($listing->status) }}
                        </span>
                    </div>

                    <div class="info-grid">
                        <div class="info-box">
                            <div class="info-label">Landlord</div>
                            <div class="info-value">{{ $listing->landlord->name ?? $listing->user->name ?? 'N/A' }}</div>
                        </div>
                        <div class="info-box">
                            <div class="info-label">Monthly Rent</div>
                            <div class="info-value">RM {{ number_format($listing->price ?? $listing->monthly_rent ?? 0, 2) }}</div>
                        </div>
                        <div class="info-box">
                            <div class="info-label">Submitted Date</div>
                            <div class="info-value">
                                {{ $listing->created_at ? $listing->created_at->format('d M Y, h:i A') : 'N/A' }}
                            </div>
                        </div>
                        <div class="info-box">
                            <div class="info-label">Inspection Date</div>
                            <div class="info-value">
                                {{ \Carbon\Carbon::parse($listing->inspection->inspection_date)->format('d M Y') }}
                            </div>
                        </div>
                        <div class="info-box" style="grid-column: span 2;">
                            <div class="info-label">Inspected By</div>
                            <div class="info-value">{{ $listing->inspection->admin->name ?? 'Admin' }}</div>
                        </div>
                    </div>

                    <div class="result-row">
                        <span style="font-size: 13px; font-weight: 600; color: #0f172a;">Inspection Result</span>
                        @php
                            $res = $listing->inspection->result;
                            $resClass = $res === 'Passed' ? 'badge-passed' : ($res === 'Failed' ? 'badge-failed' : 'badge-warning');
                        @endphp
                        <span class="status-badge {{ $resClass }}">{{ $res }}</span>
                    </div>

                    <div class="remarks-box">
                        <div class="info-label">Remarks / Findings</div>
                        <p style="margin: 0; font-size: 14px; color: #334155;">{{ $listing->inspection->remarks ?: 'No remarks recorded.' }}</p>
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection