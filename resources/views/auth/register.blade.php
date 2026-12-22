@extends('layouts.app')

@section('content')
    <div class="auth-box">
        <h2>Create New Account</h2>
        <p class="subtitle">Register as Student, Landlord, or UKLK Staff</p>

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="role">Register As</label>
                
                    <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
                    <option value="landlord" {{ old('role') == 'landlord' ? 'selected' : '' }}>Landlord</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>UKLK Staff</option>
                </select>
            </div>

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" placeholder="e.g. Ahmad Bin Ali" required>
            </div>

            <div class="form-group">
                Matric No</label>
                
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="example@siswa.upsi.edu.my" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number (WhatsApp)</label>
                <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="e.g. 0123456789" required>
            </div>

            <div class="form-group">
                <label for="password">Password (Min 6 characters)</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Create a password" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Re-enter your password" required>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; margin-top: 8px; font-size: 15px;">
                Register Account
            </button>
        </form>

        <div class="auth-footer">
            Already have an account? <a href="{{ route('login') }}">Login here</a>
        </div>
    </div>

    <script>
        function updateIdentityLabel() {
            const role = document.getElementById('role').value;
            const label = document.getElementById('identity_label');
            const input = document.getElementById('identity_no');

            if (role === 'landlord') {
                label.innerText = 'IC Number (MyKad)';
                input.placeholder = 'e.g. 850101-08-5566';
            } else if (role === 'admin') {
                label.innerText = 'Staff ID / Matric No';
                input.placeholder = 'e.g. UKLK-1024';
            } else {
                label.innerText = 'Matric No';
                input.placeholder = 'e.g. D20231100001';
            }
        }
        window.onload = updateIdentityLabel;
    </script>
@endsection
