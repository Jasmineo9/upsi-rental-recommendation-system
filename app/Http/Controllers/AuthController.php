<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $role = Auth::user()->role;

            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($role === 'landlord') {
                return redirect()->route('landlord.dashboard');
            } else {
                return redirect()->route('student.dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $role = $request->input('role', 'student');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'identity_no' => ['required', 'string', 'unique:users'],
            'phone' => ['required', 'regex:/^(11\d{8}|1[02-9]\d{7})$/'],
            'role' => ['required', 'in:student,landlord,admin'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ];

        $messages = [
            'phone.regex' => 'Invalid Malaysian phone number. Use 7 digits after 010/012-019, or 8 digits after 011.',
            'identity_no.unique' => 'This Matric No / IC Number is already registered.',
            'email.unique' => 'This email address is already registered.',
        ];

        if ($role === 'student') {
            $rules['email'][] = 'ends_with:@siswa.upsi.edu.my';
            $rules['identity_no'][] = 'max:15';
            $messages['email.ends_with'] = 'Students must register using an @siswa.upsi.edu.my email address.';
            $messages['identity_no.max'] = 'Matric No must not exceed 15 characters.';
        } elseif ($role === 'admin') {
            $rules['email'][] = 'ends_with:upsi.edu.my';
            $rules['identity_no'][] = 'size:14';
            $messages['email.ends_with'] = 'UKLK Staff must register using a upsi.edu.my email address.';
            $messages['identity_no.size'] = 'IC Number must be exactly 14 characters (e.g. 850101-08-5566).';
        } else {
            // landlord
            $rules['identity_no'][] = 'size:14';
            $messages['identity_no.size'] = 'IC Number must be exactly 14 characters (e.g. 850101-08-5566).';
        }

        $validated = $request->validate($rules, $messages);

        $isSiswaStudent = $validated['role'] === 'student'
            && str_ends_with(strtolower($validated['email']), '@siswa.upsi.edu.my');

        User::create([
            'name' => strtoupper($validated['name']),
            'email' => $validated['email'],
            'identity_no' => $validated['identity_no'],
            'phone' => '+60' . ltrim($validated['phone'], '0'),
            'role' => $validated['role'],
            'status' => $isSiswaStudent ? 'verified' : 'pending',
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('login')->with('success', 'Registration successful! Please login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('welcome');
    }

}