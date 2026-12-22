@extends('layouts.app')
@section('title', 'Inspection Form')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Property Inspection Form</h3>
    <a href="{{ route('admin.listings.pending') }}" class="btn btn-outline-secondary">Back to Pending Listings</a>
</div>

<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body">
        <h5 class="fw-bold mb-1">{{ $listing->title }}</h5>
        <p class="text-muted mb-0"><i class="bi bi-geo-alt me-1"></i>{{ $listing->address }}</p>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-4">
        <form action="{{ route('admin.inspections.store', $listing->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Inspection Date</label>
                    <input type="date" name="inspection_date" class="form-control @error('inspection_date') is-invalid @enderror" value="{{ old('inspection_date', date('Y-m-d')) }}" required>
                    @error('inspection_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Inspection Result</label>
                    <select name="result" class="form-select @error('result') is-invalid @enderror" required>
                        <option value="">-- Select Result --</option>
                        <option value="Passed" {{ old('result') == 'Passed' ? 'selected' : '' }}>Passed</option>
                        <option value="Needs Minor Fix" {{ old('result') == 'Needs Minor Fix' ? 'selected' : '' }}>Needs Minor Fix</option>
                        <option value="Failed" {{ old('result') == 'Failed' ? 'selected' : '' }}>Failed</option>
                    </select>
                    @error('result') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Inspection Image (Proof)</label>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*" required>
                    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Remarks / Notes</label>
                    <textarea name="remarks" rows="4" class="form-control @error('remarks') is-invalid @enderror" placeholder="Enter property condition, safety checks, or notes..." required>{{ old('remarks') }}</textarea>
                    @error('remarks') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-send-check me-1"></i> Submit Inspection
                </button>
            </div>
        </form>
    </div>
</div>
@endsection