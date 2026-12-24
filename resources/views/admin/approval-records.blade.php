@extends('layouts.app')
@section('title', 'Approval Records')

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
        background: #dbeafe;
        color: #1d4ed8;
        font-size: 13px;
        font-weight: 600;
        padding: 6px 14px;
        border-radius: 999px;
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
    .property-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .property-thumb {
        width: 56px;
        height: 44px;
        border-radius: 8px;
        object-fit: cover;
        border: 1px solid #e5e7eb;
        background: #f8fafc;
        flex-shrink: 0;
    }
    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }
    .badge-approved {
        background: #dcfce7;
        color: #15803d;
    }
    .badge-rejected {
        background: #fee2e2;
        color: #b91c1c;
    }
    .btn-view {
        padding: 6px 14px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        background: #ffffff;
        color: #1e293b;
        border: 1px solid #cbd5e1;
        display: inline-flex;
        align-items: center;
        transition: background 0.15s ease;
    }
    .btn-view:hover {
        background: #f1f5f9;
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
        <div>
            <h3 class="pending-title">Approval Records</h3>
            <p class="pending-subtitle">View listings that have been approved or rejected after inspection.</p>
        </div>
        <span class="pending-count-badge">{{ $records->count() }} Records</span>
    </div>

    <div class="table-card">
        <div class="table-responsive">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Property</th>
                        <th>Monthly Rent</th>
                        <th>Submitted By</th>
                        <th>Status</th>
                        <th>Availability</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $record)
                        @php
                            $thumb = !empty($record->inspection->image_path)
                                ? asset('storage/' . $record->inspection->image_path)
                                : asset('images/default-house.jpg');
                            $isApproved = $record->status === 'approved';
                        @endphp
                        <tr>
                            <td>
                                <div class="property-cell">
                                    <img src="{{ $thumb }}" alt="{{ $record->title }}" class="property-thumb">
                                    <div>
                                        <div style="font-weight: 600; color: #111827;">{{ $record->title }}</div>
                                        @if(!empty($record->address))
                                            <div style="font-size: 12px; color: #6b7280;">{{ $record->address }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td style="font-weight: 600; white-space: nowrap;">
                                RM {{ number_format($record->price ?? $record->monthly_rent ?? 0, 2) }}
                            </td>
                            <td>
                                {{ $record->landlord->name ?? $record->user->name ?? 'N/A' }}
                            </td>
                            <td>
                                @if($isApproved)
                                    <span class="status-badge badge-approved">Approved</span>
                                @else
                                    <span class="status-badge badge-rejected">Rejected</span>
                                @endif
                            </td>
                            <td>
                                {{ ($record->is_available ?? $isApproved) ? 'Available' : 'Unavailable' }}
                            </td>
                            <td style="text-align: right;">
                                <a href="{{ route('admin.inspections.show', $record->id) }}" class="btn-view">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">No approved or rejected records found yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection