@extends('layouts.app')
@section('title', 'Inspection Result')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Inspection Result</h3>
    <div>
        <a href="{{ route('admin.listings.pending') }}" class="btn btn-outline-secondary me-2">Back</a>
        @if ($listing->status === 'pending')
            <form action="{{ route('admin.listings.approve', $listing->id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-success" onclick="return confirm('Approve this rental listing?')">
                    <i class="bi bi-check-lg me-1"></i> Approve Listing
                </button>
            </form>
        @endif
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-5">
                <img src="{{ asset('storage/' . $listing->inspection->image_path) }}" alt="Inspection Image" class="img-fluid rounded-3 shadow-sm border">
            </div>
            <div class="col-md-7">
                <h4 class="fw-bold">{{ $listing->title }}</h4>
                <p class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $listing->address }}</p>
                <hr>
                <p><strong>Landlord:</strong> {{ $listing->landlord->name ?? 'N/A' }}</p>
                <p><strong>Inspection Date:</strong> {{ \Carbon\Carbon::parse($listing->inspection->inspection_date)->format('d M Y') }}</p>
                <p><strong>Inspected By:</strong> {{ $listing->inspection->admin->name ?? 'Admin' }}</p>
                <p>
                    <strong>Result:</strong>
                    <span class="badge bg-{{ $listing->inspection->result === 'Passed' ? 'success' : ($listing->inspection->result === 'Failed' ? 'danger' : 'warning text-dark') }} fs-6">
                        {{ $listing->inspection->result }}
                    </span>
                </p>
                <div class="bg-light p-3 rounded-3 mt-3">
                    <strong>Remarks:</strong>
                    <p class="mb-0 mt-1">{{ $listing->inspection->remarks }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection