@extends('layouts.app')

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
    .badge-updated { background: #dbeafe; color: #1d4ed8; }

    .remark-note {
        font-size: 12px;
        color: #475569;
        margin-top: 6px;
        line-height: 1.4;
        max-width: 260px;
    }
    .updated-note {
        font-size: 11px;
        color: #1d4ed8;
        font-weight: 600;
        margin-top: 4px;
    }

    .action-group {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: nowrap;
    }
    .btn-action {
        padding: 7px 13px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        transition: opacity 0.15s ease;
    }
    .btn-action:hover { opacity: 0.9; }
    .btn-inspect   { background: #2563eb; color: #ffffff; }
    .btn-reinspect { background: #f97316; color: #ffffff; }
    .btn-view      { background: #e0f2fe; color: #0369a1; }
    .btn-approve   { background: #16a34a; color: #ffffff; }
    .btn-disabled  { background: #e5e7eb; color: #9ca3af; cursor: not-allowed; }
    .empty-state {
        padding: 44px 20px;
        text-align: center;
        color: #6b7280;
        font-size: 14px;
    }
</style>

<div class="pending-wrapper">
    <div class="pending-header">
        <div>
            <h3 class="pending-title">Pending Rental Listings</h3>
            <p class="pending-subtitle">Review submitted listings and proceed to inspection or approval.</p>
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
                        <th>Monthly Rent</th>
                        <th>Inspection Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($listings as $listing)
                        @php
                            $inspection = $listing->inspection;
                            $res = optional($inspection)->result;
                            $remarks = optional($inspection)->remarks;
                            $needsFix = $inspection && $res !== 'Passed';
                            $landlordUpdated = $inspection && $listing->updated_at && $inspection->updated_at && $listing->updated_at->gt($inspection->updated_at);

                            $badgeClass = $res === 'Passed'
                                ? 'badge-passed'
                                : ($res === 'Failed' ? 'badge-failed' : ($res ? 'badge-warning' : 'badge-pending'));
                            $statusText = $res ?? 'Not Inspected';
                        @endphp
                        <tr>
                            <td>
                                <div style="font-weight: 600; color: #111827;">{{ $listing->title }}</div>
                                <div style="font-size: 12px; color: #6b7280; margin-top: 2px;">
                                    R-{{ str_pad($listing->id, 4, '0', STR_PAD_LEFT) }}
                                    @if(!empty($listing->address))
                                        &middot; {{ $listing->address }}
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div>{{ $listing->landlord->name ?? $listing->user->name ?? 'N/A' }}</div>
                                @if(!empty($listing->landlord->phone_number))
                                    <div style="font-size: 12px; color: #6b7280;">{{ $listing->landlord->phone_number }}</div>
                                @endif
                            </td>
                            <td style="font-weight: 600; white-space: nowrap;">
                                RM {{ number_format($listing->price ?? $listing->monthly_rent ?? 0, 2) }}
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                    <span class="status-badge {{ $badgeClass }}">{{ $statusText }}</span>
                                    @if($landlordUpdated && $needsFix)
                                        <span class="status-badge badge-updated">Landlord Updated</span>
                                    @endif
                                </div>

                                @if($landlordUpdated && $needsFix)
                                    <div class="updated-note">
                                        Updated on {{ $listing->updated_at->format('d M Y, h:i A') }} &mdash; please re-inspect.
                                    </div>
                                @endif

                                @if(!empty($remarks))
                                    <div class="remark-note">
                                        <strong>Remarks:</strong> {{ $remarks }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="action-group">
                                    @if($inspection)
                                        <a href="{{ route('admin.inspections.show', $listing->id) }}" class="btn-action btn-view">
                                            View Inspection
                                        </a>

                                        @if($needsFix)
                                            <a href="{{ route('admin.inspections.create', $listing->id) }}" class="btn-action btn-reinspect">
                                                {{ $landlordUpdated ? 'Re-inspect / Edit' : 'Edit Inspection' }}
                                            </a>
                                        @endif

                                        @if($res === 'Passed')
                                            <form action="{{ route('admin.listings.approve', $listing->id) }}" method="POST" style="margin: 0;">
                                                @csrf
                                                <button type="submit" class="btn-action btn-approve" onclick="return confirm('Approve this listing?')">
                                                    Approve
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn-action btn-disabled" disabled title="Listing must pass inspection before approval">
                                                Approve
                                            </button>
                                        @endif
                                    @else
                                        <a href="{{ route('admin.inspections.create', $listing->id) }}" class="btn-action btn-inspect">
                                            Inspect
                                        </a>
                                        <button type="button" class="btn-action btn-disabled" disabled title="Complete inspection first">
                                            Approve
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">No pending listings right now.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection