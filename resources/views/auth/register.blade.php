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

            <input type="hidden" id="role" name="role" value="{{ old('role', 'student') }}">
            <div class="form-group">
                <label for="role">Register As</label>
                
                <div class="role-buttons">
                    <button type="button" class="role-btn" id="btn-student" onclick="selectRole('student')">
                        Student
                    </button>
                    <button type="button" class="role-btn" id="btn-landlord" onclick="selectRole('landlord')">
                        Landlord
                    </button>
                    <button type="button" class="role-btn" id="btn-admin" onclick="selectRole('admin')">
                        UKLK Staff
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" placeholder="e.g. Ahmad Bin Ali" required>
            </div>

            <div class="form-group">
                <label for="matric no" id="identity_label">Matric No</label>
                <input type="text" id="identity_no" name="identity_no" class="form-control" value="{{ old('identity_no') }}" placeholder="e.g. D20231100001" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="example@siswa.upsi.edu.my" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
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
        function selectRole(role) {
            document.getElementById('role').value = role;

            document.querySelectorAll('.role-btn').forEach(btn => btn.classList.remove('active'));
            document.getElementById('btn-' + role).classList.add('active');

            const label = document.getElementById('identity_label');
            const input = document.getElementById('identity_no');

            if (role === 'landlord' || role === 'admin') {
                label.innerText = 'IC Number';
                input.placeholder = 'e.g. 850101-08-5566';
            } else {
                label.innerText = 'Matric No';
                input.placeholder = 'e.g. D20231100001';
            }
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            const currentRole = document.getElementById('role').value || 'student';
            selectRole(currentRole);
        });
    </script>
@endsection
