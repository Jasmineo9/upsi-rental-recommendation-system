@extends('layouts.app')

@section('content')
@php
    $isIcRole = in_array($user->role, ['landlord', 'admin']);
    $identityLabel = $isIcRole ? 'IC Number' : 'Matric No';
    $roleDisplay = $user->role === 'admin' ? 'UKLK Staff' : ucfirst($user->role);
@endphp

<div class="max-w-3xl mx-auto">
    <!-- top banner -->
    <div class="bg-gradient-to-r from-blue-700 via-blue-600 to-indigo-700 rounded-2xl p-6 sm:p-8 text-white shadow-lg mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-2xl font-extrabold text-white shrink-0">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <span class="inline-block bg-white/20 text-white text-xs font-bold px-3 py-0.5 rounded-full uppercase tracking-wider mb-1">
                    {{ $roleDisplay }}
                </span>
                <h1 class="text-2xl font-extrabold tracking-tight">{{ $user->name }}</h1>
                <p class="text-blue-100 text-xs sm:text-sm">{{ $user->email }}</p>
            </div>
        </div>
    </div>

    <!-- Message about save successfully -->
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-xl text-sm mb-6 flex items-center gap-2 font-semibold shadow-sm">
            <span class="w-5 h-5 rounded-full bg-emerald-600 text-white flex items-center justify-center text-xs">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- check the form -->
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3.5 rounded-xl text-sm mb-6">
            @foreach ($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- Condition 1：Read own personal info -->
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
                <span class="text-base font-bold text-gray-900">{{ $user->phone ?: 'Not provided' }}</span>
            </div>
        </div>
    </div>

    <!-- Condition 2：edit own profile -->
    <div id="edit-mode" class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-gray-200 {{ $errors->any() ? '' : 'hidden' }}">
        <div class="flex justify-between items-center pb-4 mb-6 border-b border-gray-100">
            <div>
                <h2 class="text-lg font-bold text-gray-900">Edit Profile Details</h2>
                <p class="text-xs text-gray-500">Update your personal info or change your password</p>
            </div>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Account Role (Read-only)</label>
                    <input type="text" value="{{ $roleDisplay }}" disabled
                        class="w-full px-4 py-2.5 bg-gray-100 border border-gray-200 rounded-xl text-sm text-gray-500 cursor-not-allowed">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">{{ $user->role === 'student' ? 'Matric No' : 'IC Number (MyKad)' }}</label>
                    <input type="text" name="identity_no" value="{{ old('identity_no', $user->identity_no) }}" required
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1.5">Email Address</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>

            <!-- 可选修改密码区块 -->
            <div class="pt-4 border-t border-gray-100">
                <h3 class="text-sm font-bold text-gray-800 mb-1">Change Password <span class="text-xs font-normal text-gray-400">(Optional)</span></h3>
                <p class="text-xs text-gray-500 mb-3">Leave blank if you want to keep your current password.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">New Password (Min 6 chars)</label>
                        <input type="password" name="password" placeholder="Enter new password"
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Confirm New Password</label>
                        <input type="password" name="password_confirmation" placeholder="Re-enter new password"
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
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
</script>

@endsection