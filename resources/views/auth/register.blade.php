@extends('layouts.app')

@section('content')
    <style>
        .phone-input-group {
            display: flex;
            align-items: center;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            overflow: hidden;
            background: #fff;
        }

        .phone-input-group:focus-within {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .phone-prefix {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 12px;
            background: #f3f4f6;
            border-right: 1px solid #d1d5db;
            font-weight: 600;
            color: #374151;
            font-size: 14px;
            white-space: nowrap;
        }

        .flag-icon {
            width: 20px;
            height: auto;
            border-radius: 2px;
        }

        .phone-input-group input {
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            flex: 1;
            padding: 10px 12px;
            width: 100%;
            font-size: 14px;
        }

        .field-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 4px;
            display: block;
        }

        .is-invalid {
            border-color: #dc2626 !important;
        }

        .password-strength-wrap {
            margin-top: 6px;
        }

        .strength-bar-bg {
            width: 100%;
            height: 6px;
            background: #e5e7eb;
            border-radius: 4px;
            overflow: hidden;
        }

        .strength-bar-fill {
            height: 100%;
            width: 0%;
            border-radius: 4px;
            transition: width 0.25s ease, background-color 0.25s ease;
        }

        .strength-text {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-top: 4px;
        }

        .password-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-input-wrap input {
            padding-right: 40px;
        }

        .toggle-password-btn {
            position: absolute;
            right: 10px;
            z-index: 2; /* ensures the button stays clickable above the input */
            background: none;
            border: none;
            cursor: pointer;
            color: #6b7280;
            padding: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .toggle-password-btn:hover {
            color: #111827;
        }

    </style>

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
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. AHMAD BIN ALI" style="text-transform: uppercase;" required>
                @error('name')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="identity_no" id="identity_label">Matric No</label>
                <input
                    type="text"
                    id="identity_no"
                    name="identity_no"
                    class="form-control @error('identity_no') is-invalid @enderror"
                    value="{{ old('identity_no') }}"
                    placeholder="e.g. D20231100001"
                    maxlength="15"
                    required
                >
                <small id="identity_hint" style="color:#6b7280; font-size:12px;">Maximum 15 characters</small>
                @error('identity_no')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    placeholder="example@siswa.upsi.edu.my"
                    required
                >
                <small id="email_hint" style="color:#6b7280; font-size:12px;">Must use @siswa.upsi.edu.my email</small>
                @error('email')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <div class="phone-input-group @error('phone') is-invalid @enderror">
                    <span class="phone-prefix">
                        <img src="https://flagcdn.com/w20/my.png" alt="MY" class="flag-icon">
                        +60
                    </span>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="e.g. 123456789"
                        maxlength="10"
                        inputmode="numeric"
                        required
                    >
                </div>
                @error('phone')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password (Min 6 characters)</label>
                <div class="password-input-wrap">
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Create a password" required>
                    <button type="button" class="toggle-password-btn" data-target="password" aria-label="Toggle password visibility">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="eye-open">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="eye-closed" style="display: none;">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                    </button>
                </div>
                <div class="password-strength-wrap" id="strength-wrap" style="display: none;">
                    <div class="strength-bar-bg">
                        <div class="strength-bar-fill" id="strength-bar"></div>
                    </div>
                    <small class="strength-text" id="strength-text"></small>
                </div>
                @error('password')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <div class="password-input-wrap">
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Re-enter your password" required>
                    <button type="button" class="toggle-password-btn" data-target="password_confirmation" aria-label="Toggle confirm password visibility">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="eye-open">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="eye-closed" style="display: none;">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                    </button>
                </div>
                <small class="strength-text" id="confirm-match-text" style="display: none;"></small>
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

            const idLabel = document.getElementById('identity_label');
            const idInput = document.getElementById('identity_no');
            const idHint = document.getElementById('identity_hint');

            const emailInput = document.getElementById('email');
            const emailHint = document.getElementById('email_hint');

            if (role === 'landlord') {
                idLabel.innerText = 'IC Number';
                idInput.placeholder = 'e.g. 850101-08-5566';
                idInput.maxLength = 14;
                idHint.innerText = 'Must be exactly 14 characters (including hyphens, e.g. 850101-08-5566)';

                emailInput.placeholder = 'example@gmail.com';
                emailHint.innerText = 'Use a valid email address';
            } else if (role === 'admin') {
                idLabel.innerText = 'IC Number';
                idInput.placeholder = 'e.g. 850101-08-5566';
                idInput.maxLength = 14;
                idHint.innerText = 'Must be exactly 14 characters (including hyphens, e.g. 850101-08-5566)';

                emailInput.placeholder = 'example@staff.upsi.edu.my';
                emailHint.innerText = 'Must use a upsi.edu.my email';
            } else {
                idLabel.innerText = 'Matric No';
                idInput.placeholder = 'e.g. D20231100001';
                idInput.maxLength = 15;
                idHint.innerText = 'Maximum 15 characters';

                emailInput.placeholder = 'example@siswa.upsi.edu.my';
                emailHint.innerText = 'Must use @siswa.upsi.edu.my email';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const currentRole = document.getElementById('role').value || 'student';
            selectRole(currentRole);

            const phoneInput = document.getElementById('phone');
            phoneInput.addEventListener('input', function () {
                let val = this.value.replace(/\D/g, '');
                if (val.startsWith('0')) {
                    val = val.substring(1);
                }
                const maxLen = val.startsWith('11') ? 10 : 9;
                this.value = val.slice(0, maxLen);
            });

            const passwordInput = document.getElementById('password');
            const strengthWrap = document.getElementById('strength-wrap');
            const strengthBar = document.getElementById('strength-bar');
            const strengthText = document.getElementById('strength-text');

            passwordInput.addEventListener('input', function () {
                const val = this.value;

                if (!val) {
                    strengthWrap.style.display = 'none';
                    return;
                }

                strengthWrap.style.display = 'block';

                let score = 0;
                if (val.length >= 6) score++;
                if (val.length >= 10) score++;
                if (/[A-Z]/.test(val)) score++;
                if (/[0-9]/.test(val)) score++;
                if (/[^A-Za-z0-9]/.test(val)) score++;

                if (score <= 2 || val.length < 6) {
                    strengthBar.style.width = '33%';
                    strengthBar.style.backgroundColor = '#dc2626'; // red
                    strengthText.style.color = '#dc2626';
                    strengthText.innerText = 'Weak — add uppercase, numbers, or symbols';
                } else if (score === 3 || score === 4) {
                    strengthBar.style.width = '66%';
                    strengthBar.style.backgroundColor = '#f59e0b'; // amber
                    strengthText.style.color = '#d97706';
                    strengthText.innerText = 'Medium — add symbols or more characters to strengthen';
                } else {
                    strengthBar.style.width = '100%';
                    strengthBar.style.backgroundColor = '#16a34a'; // green
                    strengthText.style.color = '#16a34a';
                    strengthText.innerText = 'Strong password';
                }
            });

            const confirmInput = document.getElementById('password_confirmation');
            const matchText = document.getElementById('confirm-match-text');

            function checkPasswordMatch() {
                const passVal = passwordInput.value;
                const confirmVal = confirmInput.value;

                if (!confirmVal) {
                    matchText.style.display = 'none';
                    confirmInput.classList.remove('is-invalid');
                    return;
                }

                matchText.style.display = 'block';

                if (passVal === confirmVal) {
                    matchText.style.color = '#16a34a'; // green
                    matchText.innerText = 'Passwords match';
                    confirmInput.classList.remove('is-invalid');
                } else {
                    matchText.style.color = '#dc2626'; // red
                    matchText.innerText = 'Passwords do not match';
                    confirmInput.classList.add('is-invalid');
                }
            }

            confirmInput.addEventListener('input', checkPasswordMatch);
            passwordInput.addEventListener('input', checkPasswordMatch);

            document.querySelectorAll('.toggle-password-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    const input = document.getElementById(this.dataset.target);
                    const eyeOpen = this.querySelector('.eye-open');
                    const eyeClosed = this.querySelector('.eye-closed');

                    if (input.type === 'password') {
                        input.type = 'text';
                        eyeOpen.style.display = 'none';
                        eyeClosed.style.display = 'block';
                    } else {
                        input.type = 'password';
                        eyeOpen.style.display = 'block';
                        eyeClosed.style.display = 'none';
                    }
                });
            });

            const nameInput = document.getElementById('name');
            nameInput.addEventListener('input', function () {
                this.value = this.value.toUpperCase();
            });

        });
    </script>
@endsection