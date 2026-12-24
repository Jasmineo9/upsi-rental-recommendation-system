@extends('layouts.app')

@section('content')
    @php
        $presetAreas = ['Proton City', 'Taman Bahtera', 'Taman Universiti', 'Taman Bernam'];
        $presetAmenities = ['WiFi', 'Washing Machine', 'Refrigerator', 'Fully Furnished', 'Cooking Allowed', 'Water Heater', 'Air Conditioning', 'Parking Space'];
        $oldAmenities = old('amenities', []);
        $customAmenities = array_diff($oldAmenities, $presetAmenities);

        // Clean landlord registered phone for WhatsApp link
        $rawPhone = Auth::user()->phone ?? '';
        $digitsOnly = preg_replace('/\D/', '', $rawPhone);
        if (str_starts_with($digitsOnly, '0')) {
            $waRegistered = '60' . substr($digitsOnly, 1);
        } elseif (str_starts_with($digitsOnly, '60')) {
            $waRegistered = $digitsOnly;
        } else {
            $waRegistered = $digitsOnly ? '60' . $digitsOnly : '';
        }
    @endphp
    
    <div class="max-w-3xl mx-auto bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-gray-200">
        <div class="flex justify-between items-center mb-6 pb-4 border-b border-gray-100">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Add New Property Listing</h1>
                <p class="text-sm text-gray-500">Submit your rental house details for UKLK verification</p>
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

        <form action="{{ route('landlord.listings.store') }}" method="POST" enctype="multipart/form-data" onsubmit="addCustomAmenity(); combineFullAddress();" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Property Title<span class="text-red-600">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Double Storey Terrace House @ Taman Bahtera" required
                    class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Area / Taman<span class="text-red-600">*</span></label>
                <select id="area-select" name="area" onchange="toggleCustomArea()" required
                    class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
                    @foreach ($presetAreas as $areaOption)
                        <option value="{{ $areaOption }}" {{ old('area') == $areaOption ? 'selected' : '' }}>{{ $areaOption }}</option>
                    @endforeach
                    <option value="Other" {{ old('area') == 'Other' ? 'selected' : '' }}>Other (Specify below)</option>
                </select>

                <!-- custom area -->
                <div id="custom-area-box" class="mt-2 {{ old('area') == 'Other' ? '' : 'hidden' }}">
                    <input type="text" id="custom-area-input" name="custom_area" value="{{ old('custom_area') }}"
                        placeholder="Enter Taman / Area name (e.g. Taman Slim Permai)"
                        class="w-full px-3.5 py-2 bg-blue-50/50 border border-blue-300 rounded-xl text-sm focus:bg-white focus:outline-none">
                </div>
            </div>

            <!-- Structured Address with Malaysia Postcode Auto-Lookup -->
            <div class="bg-slate-50 p-4 rounded-xl border border-gray-200 space-y-3">
                <div class="text-sm font-semibold text-gray-800">Full House Address</div>

                <!-- Hidden combined address so your existing controller still receives 'address' -->
                <input type="hidden" id="combined-address" name="address" value="{{ old('address') }}">

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Address Line 1 <span class="text-red-600">*</span></label>
                    <input type="text" id="address_line1" name="address_line1" value="{{ old('address_line1') }}"
                        placeholder="e.g. No. 12, Jalan Bahtera 3" required
                        class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-xl text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Address Line 2 <span class="text-gray-400 font-normal">(Optional)</span></label>
                    <input type="text" id="address_line2" name="address_line2" value="{{ old('address_line2') }}"
                        placeholder="e.g. Taman Bahtera"
                        class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-xl text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Postcode (Poskod) <span class="text-red-600">*</span></label>
                        <input type="text" id="postcode" name="postcode" value="{{ old('postcode') }}"
                            placeholder="e.g. 35900" maxlength="5" inputmode="numeric" required
                            class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-xl text-sm">
                        <small id="postcode-status" class="block text-[11px] text-gray-500 mt-1">Auto-fills City &amp; State</small>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">City / Bandar <span class="text-red-600">*</span></label>
                        <input type="text" id="city" name="city" value="{{ old('city') }}"
                            placeholder="e.g. Tanjong Malim" required
                            class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-xl text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">State / Negeri <span class="text-red-600">*</span></label>
                        <input type="text" id="state" name="state" value="{{ old('state') }}"
                            placeholder="e.g. Perak" required
                            class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-xl text-sm">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Monthly Rent (RM)<span class="text-red-600">*</span></label>
                    <input type="number" step="0.01" name="price" value="{{ old('price') }}" placeholder="250" required
                        class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Total Slots<span class="text-red-600">*</span></label>
                    <input type="number" name="total_slots" value="{{ old('total_slots', 6) }}" min="1" required
                        class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Available Slots<span class="text-red-600">*</span></label>
                    <input type="number" name="available_slots" value="{{ old('available_slots', 6) }}" min="0" required
                        class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Gender Preference</label>
                    <select name="gender_preference" required class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">
                        <option value="any">Any Gender</option>
                        <option value="male">Male Only</option>
                        <option value="female">Female Only</option>
                    </select>
                </div>
            </div>

            <!-- preset + custom amenities -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Provided Amenities</label>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 text-sm">
                    @foreach ($presetAmenities as $item)
                        <label class="flex items-center gap-2 p-2.5 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50">
                            <input type="checkbox" name="amenities[]" value="{{ $item }}" {{ in_array($item, $oldAmenities) ? 'checked' : '' }} class="rounded text-blue-700">
                            <span>{{ $item }}</span>
                        </label>
                    @endforeach
                </div>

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
                <textarea name="description" rows="3" placeholder="Describe room setup, deposit details, distance to bus stop, etc."
                    class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm">{{ old('description') }}</textarea>
            </div>

            <!-- double confirm the contact number with WhatsApp redirect -->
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
                            @if ($waRegistered)
                                <a href="https://wa.me/{{ $waRegistered }}" target="_blank" rel="noopener noreferrer"
                                   class="font-bold text-emerald-700 hover:text-emerald-800 underline">
                                    {{ Auth::user()->phone }}
                                </a>
                                <span class="text-xs text-gray-400">(tap to open WhatsApp)</span>
                            @else
                                <strong class="text-gray-500">Not set</strong>
                            @endif
                        </span>
                    </label>

                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input type="radio" name="contact_option" value="other"
                            {{ old('contact_option') === 'other' ? 'checked' : '' }}
                            onchange="toggleCustomPhone()" class="text-blue-700">
                        <span>Use another contact number</span>
                    </label>
                </div>

                <!-- shown if choose Use another contact number -->
                <div id="custom-phone-box" class="mt-3 {{ old('contact_option') === 'other' ? '' : 'hidden' }}">
                    <input type="text" id="custom-phone-input" name="custom_phone" value="{{ old('custom_phone') }}"
                        placeholder="e.g. 0123456789 (Enter active WhatsApp number)"
                        class="w-full px-3.5 py-2 bg-white border border-blue-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <div id="custom-wa-preview" class="mt-1.5 hidden text-xs">
                        Preview:
                        <a id="custom-wa-link" href="#" target="_blank" rel="noopener noreferrer"
                           class="font-semibold text-emerald-700 hover:underline">
                            Open in WhatsApp →
                        </a>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Property Cover Photo <span class="text-red-600">*</span>
                </label>
                <input type="file" id="image-input" name="image" accept="image/*" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm bg-gray-50">
                <span class="text-xs text-gray-400">Required • Large photos are automatically compressed before upload</span>
            </div>

            <div class="pt-3 flex justify-end gap-3">
                <a href="{{ route('landlord.dashboard') }}" class="px-5 py-2.5 border border-gray-300 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-xl text-sm shadow-sm transition">
                    Submit Listing
                </button>
            </div>
        </form>
    </div>

    <script>
        // Common Malaysia postcodes lookup (especially Tanjong Malim / Perak / Selangor / KL)
        const MY_POSTCODES = {
            '35900': { city: 'Tanjong Malim', state: 'Perak' },
            '35910': { city: 'Tanjong Malim', state: 'Perak' },
            '35950': { city: 'Behrang Stesen', state: 'Perak' },
            '35800': { city: 'Slim River', state: 'Perak' },
            '35820': { city: 'Slim Village', state: 'Perak' },
            '35600': { city: 'Sungkai', state: 'Perak' },
            '35500': { city: 'Bidor', state: 'Perak' },
            '35000': { city: 'Tapah', state: 'Perak' },
            '30000': { city: 'Ipoh', state: 'Perak' },
            '44000': { city: 'Kuala Kubu Bharu', state: 'Selangor' },
            '44100': { city: 'Kerling', state: 'Selangor' },
            '44200': { city: 'Rasa', state: 'Selangor' },
            '44300': { city: 'Batang Kali', state: 'Selangor' },
            '48000': { city: 'Rawang', state: 'Selangor' },
            '48300': { city: 'Rawang', state: 'Selangor' },
            '40000': { city: 'Shah Alam', state: 'Selangor' },
            '40100': { city: 'Shah Alam', state: 'Selangor' },
            '40150': { city: 'Shah Alam', state: 'Selangor' },
            '43000': { city: 'Kajang', state: 'Selangor' },
            '43650': { city: 'Bandar Baru Bangi', state: 'Selangor' },
            '47500': { city: 'Subang Jaya', state: 'Selangor' },
            '47600': { city: 'Subang Jaya', state: 'Selangor' },
            '46000': { city: 'Petaling Jaya', state: 'Selangor' },
            '50000': { city: 'Kuala Lumpur', state: 'Wilayah Persekutuan Kuala Lumpur' },
            '50450': { city: 'Kuala Lumpur', state: 'Wilayah Persekutuan Kuala Lumpur' },
            '53100': { city: 'Kuala Lumpur', state: 'Wilayah Persekutuan Kuala Lumpur' },
            '62000': { city: 'Putrajaya', state: 'Wilayah Persekutuan Putrajaya' },
            '63000': { city: 'Cyberjaya', state: 'Selangor' },
            '08000': { city: 'Sungai Petani', state: 'Kedah' },
            '10000': { city: 'George Town', state: 'Pulau Pinang' },
            '75000': { city: 'Melaka', state: 'Melaka' },
            '80000': { city: 'Johor Bahru', state: 'Johor' }
        };

        // Fallback Malaysia state detection by postcode prefix (first 2 digits)
        function guessStateByPrefix(code) {
            const p = parseInt(code.substring(0, 2), 10);
            if (p >= 1 && p <= 2) return 'Perlis';
            if (p >= 5 && p <= 9) return 'Kedah';
            if (p >= 10 && p <= 14) return 'Pulau Pinang';
            if (p >= 15 && p <= 18) return 'Kelantan';
            if (p >= 20 && p <= 24) return 'Terengganu';
            if (p >= 25 && p <= 28) return 'Pahang';
            if (p >= 30 && p <= 36) return 'Perak';
            if (p >= 40 && p <= 48) return 'Selangor';
            if (p >= 50 && p <= 60) return 'Wilayah Persekutuan Kuala Lumpur';
            if (p === 62) return 'Wilayah Persekutuan Putrajaya';
            if (p >= 63 && p <= 68) return 'Selangor';
            if (p >= 70 && p <= 73) return 'Negeri Sembilan';
            if (p >= 75 && p <= 78) return 'Melaka';
            if (p >= 79 && p <= 86) return 'Johor';
            if (p === 87) return 'Wilayah Persekutuan Labuan';
            if (p >= 88 && p <= 91) return 'Sabah';
            if (p >= 93 && p <= 98) return 'Sarawak';
            return '';
        }

        function lookupPostcode() {
            const pcInput = document.getElementById('postcode');
            const cityInput = document.getElementById('city');
            const stateInput = document.getElementById('state');
            const status = document.getElementById('postcode-status');

            const val = pcInput.value.replace(/\D/g, '').slice(0, 5);
            pcInput.value = val;

            if (val.length < 5) {
                status.textContent = 'Enter 5-digit postcode';
                status.className = 'block text-[11px] text-gray-500 mt-1';
                return;
            }

            if (MY_POSTCODES[val]) {
                cityInput.value = MY_POSTCODES[val].city;
                stateInput.value = MY_POSTCODES[val].state;
                status.textContent = 'City & State auto-filled';
                status.className = 'block text-[11px] text-emerald-600 font-semibold mt-1';
            } else {
                const state = guessStateByPrefix(val);
                if (state) {
                    stateInput.value = state;
                    status.textContent = 'State detected — please verify city';
                    status.className = 'block text-[11px] text-amber-600 font-semibold mt-1';
                } else {
                    status.textContent = 'Postcode not found — fill manually';
                    status.className = 'block text-[11px] text-red-600 mt-1';
                }
            }
            combineFullAddress();
        }

        function combineFullAddress() {
            const line1 = document.getElementById('address_line1').value.trim();
            const line2 = document.getElementById('address_line2').value.trim();
            const postcode = document.getElementById('postcode').value.trim();
            const city = document.getElementById('city').value.trim();
            const state = document.getElementById('state').value.trim();

            const parts = [line1, line2, [postcode, city].filter(Boolean).join(' '), state].filter(Boolean);
            document.getElementById('combined-address').value = parts.join(', ');
        }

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

        function updateCustomWhatsAppLink() {
            const input = document.getElementById('custom-phone-input');
            const preview = document.getElementById('custom-wa-preview');
            const link = document.getElementById('custom-wa-link');
            let digits = input.value.replace(/\D/g, '');
            if (digits.startsWith('0')) digits = '60' + digits.substring(1);
            else if (digits && !digits.startsWith('60')) digits = '60' + digits;

            if (digits.length >= 10) {
                link.href = 'https://wa.me/' + digits;
                preview.classList.remove('hidden');
            } else {
                preview.classList.add('hidden');
            }
        }

        function toggleCustomPhone() {
            const selected = document.querySelector('input[name="contact_option"]:checked')?.value;
            const box = document.getElementById('custom-phone-box');
            const input = document.getElementById('custom-phone-input');

            if (selected === 'other') {
                box.classList.remove('hidden');
                input.required = true;
                updateCustomWhatsAppLink();
            } else {
                box.classList.add('hidden');
                input.required = false;
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            toggleCustomArea();
            toggleCustomPhone();

            document.getElementById('postcode').addEventListener('input', lookupPostcode);
            ['address_line1', 'address_line2', 'city', 'state'].forEach(id => {
                document.getElementById(id).addEventListener('input', combineFullAddress);
            });
            document.getElementById('custom-phone-input').addEventListener('input', updateCustomWhatsAppLink);
        });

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
    </script>
@endsection