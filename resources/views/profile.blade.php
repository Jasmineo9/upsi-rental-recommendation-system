@extends('layouts.app')

@section('content')
@php
    $isIcRole = in_array($user->role, ['landlord', 'admin']);
    $identityLabel = $isIcRole ? 'IC Number' : 'Matric No';
    $identityMax = $isIcRole ? 14 : 15;
    $identityPlaceholder = $isIcRole ? 'e.g. 850101-08-5566' : 'e.g. D20231100001';
    $identityHint = $isIcRole
        ? 'Must be exactly 14 characters (including hyphens, e.g. 850101-08-5566)'
        : 'Maximum 15 characters';

    $emailHint = $user->role === 'student'
        ? 'Must use @siswa.upsi.edu.my email'
        : ($user->role === 'admin' ? 'Must use a upsi.edu.my email' : 'Use a valid email address');

    $roleDisplay = $user->role === 'admin' ? 'UKLK Staff' : ucfirst($user->role);

    // Strip +60 / leading 0 if stored with prefix in DB
    $cleanPhone = preg_replace('/^(\+?60|0)/', '', $user->phone ?? '');
@endphp

<div class="max-w-3xl mx-auto">
    <!-- Top Banner -->
    <div class="bg-gradient-to-r from-blue-700 via-blue-600 to-indigo-700 rounded-2xl p-6 sm:p-8 text-white shadow-lg mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div class="flex items-center gap-4">
            @if(!empty($user->profile_picture))
                <img src="{{ asset('storage/' . $user->profile_picture) }}"
                     alt="{{ $user->name }}"
                     class="w-16 h-16 rounded-2xl object-cover border-2 border-white/40 bg-white/20 shrink-0">
            @else
                <div class="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-2xl font-extrabold text-white shrink-0">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif
            <div>
                <span class="inline-block bg-white/20 text-white text-xs font-bold px-3 py-0.5 rounded-full uppercase tracking-wider mb-1">
                    {{ $roleDisplay }}
                </span>
                <h1 class="text-2xl font-extrabold tracking-tight">{{ $user->name }}</h1>
                <p class="text-blue-100 text-xs sm:text-sm">{{ $user->email }}</p>
            </div>
        </div>
    </div>

    <!-- Success Message -->
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-xl text-sm mb-6 flex items-center gap-2 font-semibold shadow-sm">
            <span class="w-5 h-5 rounded-full bg-emerald-600 text-white flex items-center justify-center text-xs">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3.5 rounded-xl text-sm mb-6">
            @foreach ($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- Condition 1: Read own personal info -->
    <div id="view-mode" class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-gray-200 {{ $errors->any() ? 'hidden' : '' }}">
        <div class="flex justify-between items-center pb-4 mb-6 border-b border-gray-100">
            <div>
                <h2 class="text-lg font-bold text-gray-900">Account Information</h2>
                <p class="text-xs text-gray-500">Your personal and contact details registered in the system</p>
            </div>
            <button type="button" onclick="switchToEditMode()"
                class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 rounded-xl text-xs font-bold transition">
                <span>✎</span> Edit Profile
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="bg-slate-50 p-4 rounded-xl border border-gray-100">
                <span class="text-xs font-semibold text-gray-500 block mb-1">Full Name</span>
                <span class="text-base font-bold text-gray-900">{{ $user->name }}</span>
            </div>

            <div class="bg-slate-50 p-4 rounded-xl border border-gray-100">
                <span class="text-xs font-semibold text-gray-500 block mb-1">Account Role</span>
                <span class="inline-block text-xs font-bold px-2.5 py-1 rounded-md bg-blue-100 text-blue-800 uppercase">
                    {{ $roleDisplay }}
                </span>
            </div>

            <div class="bg-slate-50 p-4 rounded-xl border border-gray-100">
                <span class="text-xs font-semibold text-gray-500 block mb-1">{{ $identityLabel }}</span>
                <span class="text-base font-bold text-gray-900">{{ $user->identity_no }}</span>
            </div>

            <div class="bg-slate-50 p-4 rounded-xl border border-gray-100">
                <span class="text-xs font-semibold text-gray-500 block mb-1">Email Address</span>
                <span class="text-base font-bold text-gray-900">{{ $user->email }}</span>
            </div>

            <div class="bg-slate-50 p-4 rounded-xl border border-gray-100 sm:col-span-2">
                <span class="text-xs font-semibold text-gray-500 block mb-1">Phone Number</span>
                <span class="text-base font-bold text-gray-900">{{ $cleanPhone ? '+60 ' . $cleanPhone : 'Not provided' }}</span>
            </div>
        </div>
    </div>

    <!-- Condition 2: Edit own profile -->
    <div id="edit-mode" class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-gray-200 {{ $errors->any() ? '' : 'hidden' }}">
        <div class="flex justify-between items-center pb-4 mb-6 border-b border-gray-100">
            <div>
                <h2 class="text-lg font-bold text-gray-900">Edit Profile Details</h2>
                <p class="text-xs text-gray-500">Update your profile picture, personal info, or password</p>
            </div>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Profile Picture Upload -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 pb-5 border-b border-gray-100">
                @if(!empty($user->profile_picture))
                    <img src="{{ asset('storage/' . $user->profile_picture) }}"
                         alt="Profile Preview"
                         id="avatarPreview"
                         class="w-20 h-20 rounded-2xl object-cover border border-gray-200 bg-gray-50 shrink-0">
                @else
                    <div id="avatarFallback"
                         class="w-20 h-20 rounded-2xl bg-blue-100 text-blue-700 border border-blue-200 flex items-center justify-center text-2xl font-extrabold shrink-0">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <img src="" alt="Profile Preview" id="avatarPreview"
                         class="w-20 h-20 rounded-2xl object-cover border border-gray-200 bg-gray-50 shrink-0 hidden">
                @endif

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Profile Picture</label>
                    <p class="text-xs text-gray-500 mb-2">JPG, PNG, or WebP · Max 2 MB</p>
                    <label for="profile_picture"
                           class="inline-flex items-center px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-gray-800 border border-gray-300 rounded-lg text-xs font-bold cursor-pointer transition">
                        Choose Photo
                    </label>
                    <input type="file" id="profile_picture" name="profile_picture"
                           accept="image/jpeg,image/png,image/webp" class="hidden">
                    @error('profile_picture')
                        <span class="block text-xs text-red-600 mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-bold text-gray-700 mb-1.5">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                        placeholder="e.g. AHMAD BIN ALI"
                        style="text-transform: uppercase;"
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    @error('name')
                        <span class="block text-xs text-red-600 mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Account Role (Read-only)</label>
                    <input type="text" value="{{ $roleDisplay }}" disabled
                        class="w-full px-4 py-2.5 bg-gray-100 border border-gray-200 rounded-xl text-sm text-gray-500 cursor-not-allowed">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="identity_no" class="block text-sm font-bold text-gray-700 mb-1.5">{{ $identityLabel }}</label>
                    <input type="text" id="identity_no" name="identity_no"
                        value="{{ old('identity_no', $user->identity_no) }}"
                        placeholder="{{ $identityPlaceholder }}"
                        maxlength="{{ $identityMax }}"
                        required
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    <small class="block text-xs text-gray-500 mt-1">{{ $identityHint }}</small>
                    @error('identity_no')
                        <span class="block text-xs text-red-600 mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-bold text-gray-700 mb-1.5">Phone Number</label>
                    <div class="flex items-center border border-gray-300 rounded-xl overflow-hidden bg-gray-50 focus-within:bg-white focus-within:ring-2 focus-within:ring-blue-500 transition">
                        <span class="inline-flex items-center gap-1.5 px-3 py-2.5 bg-gray-100 border-r border-gray-300 text-sm font-semibold text-gray-700 whitespace-nowrap">
                            <img src="https://flagcdn.com/w20/my.png" alt="MY" class="w-5 h-auto rounded-sm">
                            +60
                        </span>
                        <input type="text" id="phone" name="phone"
                            value="{{ old('phone', $cleanPhone) }}"
                            placeholder="e.g. 123456789"
                            maxlength="10"
                            inputmode="numeric"
                            required
                            class="flex-1 w-full px-3 py-2.5 bg-transparent text-sm focus:outline-none">
                    </div>
                    @error('phone')
                        <span class="block text-xs text-red-600 mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div>
                <label for="email" class="block text-sm font-bold text-gray-700 mb-1.5">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                <small class="block text-xs text-gray-500 mt-1">{{ $emailHint }}</small>
                @error('email')
                    <span class="block text-xs text-red-600 mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Optional Change Password -->
            <div class="pt-4 border-t border-gray-100">
                <h3 class="text-sm font-bold text-gray-800 mb-1">Change Password <span class="text-xs font-normal text-gray-400">(Optional)</span></h3>
                <p class="text-xs text-gray-500 mb-3">Leave blank if you want to keep your current password.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-xs font-semibold text-gray-600 mb-1">New Password (Min 6 chars)</label>
                        <div class="relative flex items-center">
                            <input type="password" id="password" name="password" placeholder="Enter new password"
                                class="w-full px-4 pr-10 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                            <button type="button" class="toggle-password-btn absolute right-3 text-gray-500 hover:text-gray-800" data-target="password" aria-label="Toggle password visibility">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="eye-open"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="eye-closed hidden"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                            </button>
                        </div>
                        <div id="strength-wrap" class="mt-2 hidden">
                            <div class="w-full h-1.5 bg-gray-200 rounded overflow-hidden">
                                <div id="strength-bar" class="h-full w-0 rounded transition-all duration-200"></div>
                            </div>
                            <small id="strength-text" class="block text-xs font-semibold mt-1"></small>
                        </div>
                        @error('password')
                            <span class="block text-xs text-red-600 mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-gray-600 mb-1">Confirm New Password</label>
                        <div class="relative flex items-center">
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Re-enter new password"
                                class="w-full px-4 pr-10 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                            <button type="button" class="toggle-password-btn absolute right-3 text-gray-500 hover:text-gray-800" data-target="password_confirmation" aria-label="Toggle confirm password visibility">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="eye-open"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="eye-closed hidden"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                            </button>
                        </div>
                        <small id="confirm-match-text" class="block text-xs font-semibold mt-1 hidden"></small>
                    </div>
                </div>
            </div>

            <div class="pt-3 flex justify-end gap-3">
                <button type="button" onclick="switchToViewMode()"
                    class="px-5 py-2.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 font-bold rounded-xl text-sm transition">
                    Cancel
                </button>
                <button type="submit" class="px-6 py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-bold rounded-xl text-sm shadow-sm transition">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function switchToEditMode() {
        document.getElementById('view-mode').classList.add('hidden');
        document.getElementById('edit-mode').classList.remove('hidden');
    }

    function switchToViewMode() {
        document.getElementById('edit-mode').classList.add('hidden');
        document.getElementById('view-mode').classList.remove('hidden');
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Live profile picture preview
        const picInput = document.getElementById('profile_picture');
        const preview = document.getElementById('avatarPreview');
        const fallback = document.getElementById('avatarFallback');
        if (picInput) {
            picInput.addEventListener('change', function () {
                if (this.files && this.files[0]) {
                    preview.src = URL.createObjectURL(this.files[0]);
                    preview.classList.remove('hidden');
                    if (fallback) fallback.classList.add('hidden');
                }
            });
        }

        // Auto uppercase Full Name
        const nameInput = document.getElementById('name');
        nameInput.addEventListener('input', function () {
            this.value = this.value.toUpperCase();
        });

        // Phone formatting (no leading 0, 9-10 digits)
        const phoneInput = document.getElementById('phone');
        phoneInput.addEventListener('input', function () {
            let val = this.value.replace(/\D/g, '');
            if (val.startsWith('0')) val = val.substring(1);
            this.value = val.slice(0, val.startsWith('11') ? 10 : 9);
        });

        // Password strength bar
        const passwordInput = document.getElementById('password');
        const strengthWrap = document.getElementById('strength-wrap');
        const strengthBar = document.getElementById('strength-bar');
        const strengthText = document.getElementById('strength-text');

        passwordInput.addEventListener('input', function () {
            const val = this.value;
            if (!val) {
                strengthWrap.classList.add('hidden');
                return;
            }
            strengthWrap.classList.remove('hidden');

            let score = 0;
            if (val.length >= 6) score++;
            if (val.length >= 10) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            if (score <= 2 || val.length < 6) {
                strengthBar.style.width = '33%';
                strengthBar.style.backgroundColor = '#dc2626';
                strengthText.style.color = '#dc2626';
                strengthText.innerText = 'Weak — add uppercase, numbers, or symbols';
            } else if (score <= 4) {
                strengthBar.style.width = '66%';
                strengthBar.style.backgroundColor = '#f59e0b';
                strengthText.style.color = '#d97706';
                strengthText.innerText = 'Medium — add symbols or more characters to strengthen';
            } else {
                strengthBar.style.width = '100%';
                strengthBar.style.backgroundColor = '#16a34a';
                strengthText.style.color = '#16a34a';
                strengthText.innerText = 'Strong password';
            }
        });

        // Confirm password match
        const confirmInput = document.getElementById('password_confirmation');
        const matchText = document.getElementById('confirm-match-text');
        function checkPasswordMatch() {
            if (!confirmInput.value) {
                matchText.classList.add('hidden');
                confirmInput.classList.remove('border-red-500');
                return;
            }
            matchText.classList.remove('hidden');
            if (passwordInput.value === confirmInput.value) {
                matchText.style.color = '#16a34a';
                matchText.innerText = 'Passwords match';
                confirmInput.classList.remove('border-red-500');
            } else {
                matchText.style.color = '#dc2626';
                matchText.innerText = 'Passwords do not match';
                confirmInput.classList.add('border-red-500');
            }
        }
        passwordInput.addEventListener('input', checkPasswordMatch);
        confirmInput.addEventListener('input', checkPasswordMatch);

        // Toggle password visibility
        document.querySelectorAll('.toggle-password-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const input = document.getElementById(this.dataset.target);
                const eyeOpen = this.querySelector('.eye-open');
                const eyeClosed = this.querySelector('.eye-closed');
                if (input.type === 'password') {
                    input.type = 'text';
                    eyeOpen.classList.add('hidden');
                    eyeClosed.classList.remove('hidden');
                } else {
                    input.type = 'password';
                    eyeOpen.classList.remove('hidden');
                    eyeClosed.classList.add('hidden');
                }
            });
        });
    });
</script>
@endsection