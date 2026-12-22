@extends('layouts.app')

@section('content')
<style>
    .pending-wrapper {
        max-width: 1140px;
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
        font-size: 22px;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
    }
    .pending-count-badge {
        background: #dbeafe;
        color: #1d4ed8;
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
        border-radius: 12px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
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
        padding: 14px 18px;
        font-size: 12px;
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
    .badge-pending {
        background: #fef3c7;
        color: #b45309;
    }
    .badge-passed {
        background: #dcfce7;
        color: #15803d;
    }
    .badge-warning {
        background: #ffedd5;
        color: #c2410c;
    }
    .badge-failed {
        background: #fee2e2;
        color: #b91c1c;
    }
    .action-group {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: nowrap;
    }
    .btn-action {
        padding: 7px 12px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        transition: opacity 0.2s ease;
    }
    .btn-action:hover {
        opacity: 0.9;
    }
    .btn-inspect {
        background: #2563eb;
        color: #ffffff;
    }
    .btn-view {
        background: #e0f2fe;
        color: #0369a1;
    }
    .btn-approve {
        background: #16a34a;
        color: #ffffff;
    }
    .btn-disabled {
        background: #e5e7eb;
        color: #9ca3af;
        cursor: not-allowed;
    }
    .empty-state {
        padding: 44px 20px;
        text-align: center;
        color: #6b7280;
        font-size: 14px;
    }
</style>

<div class="pending-wrapper">
    <div class="pending-header">
        <h3 class="pending-title">Pending Rental Listings</h3>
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
                        <tr>
                            <td>
                                <div style="font-weight: 600; color: #111827;">{{ $listing->title }}</div>
                                @if(!empty($listing->address))
                                    <div style="font-size: 12px; color: #6b7280; margin-top: 2px;">{{ $listing->address }}</div>
                                @endif
                            </td>
                            <td>
                                <div>{{ $listing->landlord->name ?? 'N/A' }}</div>
                                @if(!empty($listing->landlord->phone_number))
                                    <div style="font-size: 12px; color: #6b7280;">{{ $listing->landlord->phone_number }}</div>
                                @endif
                            </td>
                            <td style="font-weight: 600; white-space: nowrap;">
                                RM {{ number_format($listing->price ?? $listing->monthly_rent ?? 0, 2) }}
                            </td>
                            <td>
                                @if($listing->inspection)
                                    @php
                                        $res = $listing->inspection->result;
                                        $badgeClass = $res === 'Passed' ? 'badge-passed' : ($res === 'Failed' ? 'badge-failed' : 'badge-warning');
                                    @endphp
                                    <span class="status-badge {{ $badgeClass }}">{{ $res }}</span>
                                @else
                                    <span class="status-badge badge-pending">Not Inspected</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-group">
                                    @if($listing->inspection)
                                        <a href="{{ route('admin.inspections.show', $listing->id) }}" class="btn-action btn-view">
                                            View Inspection
                                        </a>
                                        <form action="{{ route('admin.listings.approve', $listing->id) }}" method="POST" style="margin: 0;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-action btn-approve" onclick="return confirm('Approve this listing?')">
                                                Approve
                                            </button>
                                        </form>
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