@extends('layouts.app')

@section('content')
    @php
        $presetAreas = ['Proton City', 'Taman Bahtera', 'Taman Universiti', 'Taman Bernam'];
        $currentArea = old('area', $listing->area);
        $isCustomArea = !in_array($currentArea, $presetAreas) && !empty($currentArea);
        $selectedAreaOption = $isCustomArea ? 'Other' : $currentArea;
        $customAreaValue = old('custom_area', $isCustomArea ? $currentArea : '');

        $presetAmenities = ['WiFi', 'Washing Machine', 'Refrigerator', 'Fully Furnished', 'Cooking Allowed', 'Water Heater', 'Air Conditioning', 'Parking Space'];
        $savedAmenities = old('amenities', $listing->amenities ?? []);
        $customAmenities = array_diff($savedAmenities, $presetAmenities);

        $registeredPhone = Auth::user()->phone ?? '';
        $listingPhone = $listing->contact_phone ?: $registeredPhone;
        $isCustomPhone = !empty($listingPhone) && $listingPhone !== $registeredPhone;
        $selectedContactOption = old('contact_option', $isCustomPhone ? 'other' : 'default');
        $customPhoneValue = old('custom_phone', $isCustomPhone ? $listingPhone : '');
    @endphp

    <div class="max-w-3xl mx-auto bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-gray-200">
        <div class="flex justify-between items-center mb-6 pb-4 border-b border-gray-100">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit Property Listing</h1>
                <p class="text-sm text-gray-500">Update rental price, available slots, or property photo</p>
            </div>
            <a href="{{ route('landlord.dashboard') }}" class="text-sm font-semibold text-blue-700 hover:underline">← Back</a>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm mb-6">
                @foreach ($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('landlord.listings.update', $listing->id) }}" method="POST" enctype="multipart/form-data" onsubmit="addCustomAmenity()" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Property Title<span class="text-red-600">*</span></label>
                <input type="text" name="title" value="{{ old('title', $listing->title) }}" required
                    class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Area / Taman<span class="text-red-600">*</span></label>
                <select id="area-select" name="area" onchange="toggleCustomArea()" required
                    class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
                    @foreach ($presetAreas as $areaOption)
                        <option value="{{ $areaOption }}" {{ $selectedAreaOption == $areaOption ? 'selected' : '' }}>{{ $areaOption }}</option>
                    @endforeach
                    <option value="Other" {{ $selectedAreaOption == 'Other' ? 'selected' : '' }}>Other (Specify below)</option>
                </select>

                <!-- custom area -->
                <div id="custom-area-box" class="mt-2 {{ $selectedAreaOption == 'Other' ? '' : 'hidden' }}">
                    <input type="text" id="custom-area-input" name="custom_area" value="{{ $customAreaValue }}"
                        placeholder="Enter Taman / Area name (e.g. Taman Slim Permai)"
                        class="w-full px-3.5 py-2 bg-blue-50/50 border border-blue-300 rounded-xl text-sm focus:bg-white focus:outline-none">
                </div>
            </div>


            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Full House Address<span class="text-red-600">*</span></label>
                <textarea name="address" rows="2" required class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">{{ old('address', $listing->address) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Monthly Rent (RM)<span class="text-red-600">*</span></label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $listing->price) }}" required
                        class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Total Slots<span class="text-red-600">*</span></label>
                    <input type="number" name="total_slots" value="{{ old('total_slots', $listing->total_slots) }}" min="1" required
                        class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Available Slots</label>
                    <input type="number" name="available_slots" value="{{ old('available_slots', $listing->available_slots) }}" min="0" required
                        class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Gender Preference</label>
                    <select name="gender_preference" required class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
                        <option value="any" {{ old('gender_preference', $listing->gender_preference) == 'any' ? 'selected' : '' }}>Any Gender</option>
                        <option value="male" {{ old('gender_preference', $listing->gender_preference) == 'male' ? 'selected' : '' }}>Male Only</option>
                        <option value="female" {{ old('gender_preference', $listing->gender_preference) == 'female' ? 'selected' : '' }}>Female Only</option>
                    </select>
                </div>
            </div>

            <!-- preset + custom amenities -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Provided Amenities</label>
                <!-- preset amenities-->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 text-sm">
                    @foreach ($presetAmenities as $item)
                        <label class="flex items-center gap-2 p-2.5 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50">
                            <input type="checkbox" name="amenities[]" value="{{ $item }}" {{ in_array($item, $savedAmenities) ? 'checked' : '' }} class="rounded text-blue-700">
                            <span>{{ $item }}</span>
                        </label>
                    @endforeach
                </div>

                <!-- custom amenities-->
                <div id="custom-amenities-list" class="flex flex-wrap gap-2 mb-2.5 mt-3 mb-3">
                    @foreach ($customAmenities as $customItem)
                        <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold px-3 py-1.5 rounded-lg">
                            <input type="hidden" name="custom_amenities[]" value="{{ $customItem }}">
                            <span>{{ $customItem }}</span>
                            <button type="button" onclick="this.parentElement.remove()" class="text-blue-500 hover:text-red-600 font-bold">&times;</button>
                        </span>
                    @endforeach
                </div>
   
                <div class="flex gap-2">
                    <input type="text" id="new-amenity-input" placeholder="Add other amenity (e.g. Study Table, CCTV, Drying Rack)"
                        onkeydown="if(event.key === 'Enter'){ event.preventDefault(); addCustomAmenity(); }"
                        class="flex-1 px-3.5 py-2 border border-gray-300 rounded-xl text-sm">
                    <button type="button" onclick="addCustomAmenity()"
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold rounded-xl text-xs border border-gray-300 transition">
                        + Add Amenity
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Description & House Rules</label>
                <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">{{ old('description', $listing->description) }}</textarea>
            </div>

            <!-- double confirm contact number -->
            <div class="bg-slate-50 p-4 rounded-xl border border-gray-200">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    WhatsApp Contact Number for Students <span class="text-red-600">*</span>
                </label>

                <div class="space-y-2 text-sm">
                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input type="radio" name="contact_option" value="default"
                            {{ old('contact_option', 'default') === 'default' ? 'checked' : '' }}
                            onchange="toggleCustomPhone()" class="text-blue-700">
                        <span>
                            Use my registered number:
                            <strong class="text-blue-700">{{ Auth::user()->phone ?? 'Not set' }}</strong>
                        </span>
                    </label>

                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input type="radio" name="contact_option" value="other"
                            {{ old('contact_option') === 'other' ? 'checked' : '' }}
                            onchange="toggleCustomPhone()" class="text-blue-700">
                        <span>Use another contact number</span>
                    </label>
                </div>

                <!-- placeholder show when choose Use another contact number -->
                <div id="custom-phone-box" class="mt-3 {{ old('contact_option') === 'other' ? '' : 'hidden' }}">
                    <input type="text" id="custom-phone-input" name="custom_phone" value="{{ old('custom_phone') }}"
                        placeholder="e.g. 0123456789 (Enter active WhatsApp number)"
                        class="w-full px-3.5 py-2 bg-white border border-blue-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Property Cover Photo <span class="text-red-600">*</span>
                </label>
                @if ($listing->image_path)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $listing->image_path) }}" alt="Current Photo" class="h-32 rounded-xl object-cover border border-gray-200">
                        <span class="text-xs text-gray-500 block mt-1">Current photo uploaded. Choose a new file below only if you want to replace it.</span>
                    </div>
                @else
                    <p class="text-xs text-amber-600 font-semibold mb-1.5">⚠ No photo uploaded yet. You must upload a photo to save changes.</p>
                @endif

                <input type="file" id="image-input" name="image" accept="image/*" {{ $listing->image_path ? '' : 'required' }}
                    class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm bg-gray-50">
                <span class="text-xs text-gray-400">Required • Accepted formats: JPG, PNG, WEBP (Max 2MB)</span>
            </div>

            <div class="pt-3 flex justify-end gap-3">
                <a href="{{ route('landlord.dashboard') }}" class="px-5 py-2.5 border border-gray-300 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-xl text-sm shadow-sm transition">
                    Save Changes
                </button>
            </div>
        </form>
    </div>

    <script>
        function toggleCustomArea() {
            const select = document.getElementById('area-select');
            const box = document.getElementById('custom-area-box');
            const input = document.getElementById('custom-area-input');
            if (select.value === 'Other') {
                box.classList.remove('hidden');
                input.required = true;
            } else {
                box.classList.add('hidden');
                input.required = false;
            }
        }

        function addCustomAmenity() {
            const input = document.getElementById('new-amenity-input');
            const value = input.value.trim();
            if (!value) return;

            const container = document.getElementById('custom-amenities-list');
            const tag = document.createElement('span');
            tag.className = 'inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold px-3 py-1.5 rounded-lg';

            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'custom_amenities[]';
            hiddenInput.value = value;

            const textSpan = document.createElement('span');
            textSpan.textContent = value;

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'text-blue-500 hover:text-red-600 font-bold';
            removeBtn.innerHTML = '×';
            removeBtn.onclick = function() { tag.remove(); };

            tag.appendChild(hiddenInput);
            tag.appendChild(textSpan);
            tag.appendChild(removeBtn);
            container.appendChild(tag);

            input.value = '';
        }

        document.addEventListener('DOMContentLoaded', toggleCustomArea);

        // auto compress the picture if >800 KB
        document.getElementById('image-input')?.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (!file || !file.type.startsWith('image/')) return;

            const reader = new FileReader();
            reader.onload = function(e) {
                const img = new Image();
                img.onload = function() {
                    const canvas = document.createElement('canvas');
                    const maxWidth = 1200;
                    let width = img.width;
                    let height = img.height;

                    if (width > maxWidth) {
                        height = Math.round((height * maxWidth) / width);
                        width = maxWidth;
                    }

                    canvas.width = width;
                    canvas.height = height;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, width, height);

                    canvas.toBlob(function(blob) {
                        const compressedFile = new File([blob], file.name.replace(/\.[^/.]+$/, "") + ".jpg", {
                            type: 'image/jpeg',
                            lastModified: Date.now()
                        });
                        const dataTransfer = new DataTransfer();
                        dataTransfer.items.add(compressedFile);
                        event.target.files = dataTransfer.files;
                    }, 'image/jpeg', 0.8);
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });

        function toggleCustomPhone() {
            const selected = document.querySelector('input[name="contact_option"]:checked')?.value;
            const box = document.getElementById('custom-phone-box');
            const input = document.getElementById('custom-phone-input');

            if (selected === 'other') {
                box.classList.remove('hidden');
                input.required = true;
            } else {
                box.classList.add('hidden');
                input.required = false;
            }
        }

        document.addEventListener('DOMContentLoaded', toggleCustomPhone);

    </script>

@endsection
