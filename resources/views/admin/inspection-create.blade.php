@extends('layouts.app')
@section('title', 'Inspection Form')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h3 class="text-2xl font-bold text-gray-900">Property Inspection Form</h3>
            <p class="text-sm text-gray-500 mt-0.5">Record your on-site verification and upload proof photo</p>
        </div>
        <a href="{{ route('admin.listings.pending') }}"
           class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition">
            &larr; Back to Pending Listings
        </a>
    </div>

    <!-- Property Info Card -->
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5 mb-6">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div>
                <h5 class="text-base font-bold text-gray-900">{{ $listing->title }}</h5>
                <p class="text-sm text-gray-500 mt-0.5">{{ $listing->address }}</p>
            </div>
        </div>
    </div>

    <!-- Inspection Form Card -->
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 sm:p-8">
        <form action="{{ route('admin.inspections.store', $listing->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Inspection Date -->
                <div>
                    <label for="inspection_date" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Inspection Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date"
                           id="inspection_date"
                           name="inspection_date"
                           value="{{ old('inspection_date', date('Y-m-d')) }}"
                           required
                           class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition {{ $errors->has('inspection_date') ? 'border-red-500' : 'border-gray-300' }}">
                    @error('inspection_date')
                        <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Inspection Result -->
                <div>
                    <label for="result" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Inspection Result <span class="text-red-500">*</span>
                    </label>
                    <select id="result"
                            name="result"
                            required
                            class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition {{ $errors->has('result') ? 'border-red-500' : 'border-gray-300' }}">
                        <option value="">-- Select Result --</option>
                        <option value="Passed" {{ old('result') == 'Passed' ? 'selected' : '' }}>Passed</option>
                        <option value="Needs Minor Fix" {{ old('result') == 'Needs Minor Fix' ? 'selected' : '' }}>Needs Minor Fix</option>
                        <option value="Failed" {{ old('result') == 'Failed' ? 'selected' : '' }}>Failed</option>
                    </select>
                    @error('result')
                        <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Inspection Image (Proof) -->
            <div>
                <label for="image" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Inspection Image (Proof) <span class="text-red-500">*</span>
                </label>
                <input type="file"
                       id="image"
                       name="image"
                       accept="image/*"
                       required
                       onchange="previewInspectionImage(event)"
                       class="w-full text-sm text-gray-600 bg-gray-50 border rounded-xl cursor-pointer file:mr-4 file:py-2.5 file:px-4 file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition {{ $errors->has('image') ? 'border-red-500' : 'border-gray-300' }}">
                @error('image')
                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror

                <div id="image-preview-wrap" class="hidden mt-3">
                    <img id="image-preview" src="#" alt="Inspection preview" class="h-44 rounded-xl border border-gray-200 object-cover shadow-sm">
                </div>
            </div>

            <!-- Remarks / Notes -->
            <div>
                <label for="remarks" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Remarks / Notes <span class="text-red-500">*</span>
                </label>
                <textarea id="remarks"
                          name="remarks"
                          rows="4"
                          required
                          placeholder="Enter property condition, safety checks, or notes..."
                          class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition {{ $errors->has('remarks') ? 'border-red-500' : 'border-gray-300' }}">{{ old('remarks') }}</textarea>
                @error('remarks')
                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="pt-2 flex justify-end gap-3">
                <a href="{{ route('admin.listings.pending') }}"
                   class="px-5 py-2.5 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-2.5 text-sm font-semibold text-white bg-blue-700 rounded-xl hover:bg-blue-800 shadow-sm transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    Submit Inspection
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewInspectionImage(event) {
        const file = event.target.files[0];
        const wrap = document.getElementById('image-preview-wrap');
        const img = document.getElementById('image-preview');

        if (file && file.type.startsWith('image/')) {
            img.src = URL.createObjectURL(file);
            wrap.classList.remove('hidden');
        } else {
            img.src = '#';
            wrap.classList.add('hidden');
        }
    }
</script>
@endsection