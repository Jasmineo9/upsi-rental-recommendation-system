@extends('layouts.app')

@section('content')
    <div class="auth-box">
        <h2>{{ session('success') ? 'Welcome!' : 'Welcome Back!' }}</h2>
        <p class="subtitle">Login to UPSI Off-Campus Rental System</p>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 8px; margin-top: 4px;">
                <input
                    type="checkbox"
                    id="remember"
                    name="remember"
                    value="1"
                    {{ old('remember') ? 'checked' : '' }}
                    style="width: auto; margin: 0; cursor: pointer;"
                >
                <label for="remember" style="margin: 0; font-weight: 400; font-size: 14px; cursor: pointer;">
                    Remember me
                </label>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; margin-top: 8px; font-size: 15px;">
                Login
            </button>

        </form>

        <div class="auth-footer">
            Don't have an account? <a href="{{ route('register') }}">Register here</a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const emailInput = document.getElementById('email');
            const rememberCheckbox = document.getElementById('remember');
            const form = emailInput.closest('form');

            const savedEmail = localStorage.getItem('remembered_email');
            if (savedEmail) {
                emailInput.value = savedEmail;
                rememberCheckbox.checked = true;
            }

            form.addEventListener('submit', function () {
                if (rememberCheckbox.checked) {
                    localStorage.setItem('remembered_email', emailInput.value);
                } else {
                    localStorage.removeItem('remembered_email');
                }
            });
        });
    </script>
@endsection
