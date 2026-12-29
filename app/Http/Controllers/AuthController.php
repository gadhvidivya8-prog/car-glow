<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // LOGIN PAGE
    public function loginShow()
    {
        return view('login');
    }

    // REGISTRATION PAGE
    public function registrationShow()
    {
        return view('registration');
    }

    // REGISTER USER
    public function create(Request $req)
    {
        $req->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => [
                'required',
                'string',
                'regex:/^(?=.*[A-Za-z])(?=.*[0-9]).{5,}$/'
            ],
            'cpassword' => 'required|same:password'
        ], [
            'name.required' => 'Please enter your name.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'Please enter your password.',
            'password.regex' => 'Password must contain minimum 5 characters, 1 letter and 1 number.',
            'cpassword.required' => 'Please confirm your password.',
            'cpassword.same' => 'Confirm password does not match your password.'
        ]);

        User::create([
            'name' => $req->name,
            'email' => $req->email,
            'password' => Hash::make($req->password),
        ]);

        return redirect()->route('login')
            ->with('success', 'Registration successful! Please login.');
    }

    // CUSTOMER LOGIN CHECK
    public function check(Request $req)
    {
        $credentials = $req->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {

            $req->session()->regenerate();

            // Admin goes to admin dashboard
            if (Auth::user()->is_admin) {
                return redirect()->route('admin.dashboard');
            }

            // Customer goes to the page they requested
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email or password is incorrect.',
        ])->onlyInput('email');
    }

    // ADMIN LOGIN PAGE
    public function adminLoginShow()
    {
        return view('admin-login');
    }

    // ADMIN LOGIN CHECK
    public function adminLoginCheck(Request $req)
    {
        $credentials = $req->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials['is_admin'] = true;

        if (Auth::attempt($credentials)) {

            $req->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid admin email or password.',
        ])->onlyInput('email');
    }

    // LOGOUT
    public function logout(Request $req)
    {
        Auth::logout();

        $req->session()->invalidate();
        $req->session()->regenerateToken();

        return redirect()->route('login');
    }
}
