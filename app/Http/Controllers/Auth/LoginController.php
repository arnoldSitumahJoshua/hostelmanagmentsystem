<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    /**
     * Show student login form
     */
    public function showStudentLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Show admin login form
     */
    public function showAdminLoginForm()
    {
        return view('auth.admin-login');
    }

    /**
     * Handle student login
     */
    public function studentLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'registration_number' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password'));
        }

        // Attempt to find user by registration number and email
        $user = User::where('registration_number', $request->registration_number)
            ->where('email', $request->email)
            ->where('is_admin', false)
            ->first();

        if (!$user) {
            return redirect()->back()
                ->withErrors(['email' => 'These credentials do not match our records.'])
                ->withInput($request->except('password'));
        }

        // Attempt login
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $request->remember)) {
            $request->session()->regenerate();

            // Direct redirect to URL instead of route name to avoid middleware issues
            return redirect('/student/dashboard');
        }

        return redirect()->back()
            ->withErrors(['password' => 'The provided password is incorrect.'])
            ->withInput($request->except('password'));
    }

    /**
     * Handle admin login
     */
    public function adminLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password'));
        }

        // Attempt login with admin check
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password, 'is_admin' => true], $request->remember)) {
            $request->session()->regenerate();

            // Direct redirect to URL instead of route name
            return redirect('/admin/dashboard');
        }

        return redirect()->back()
            ->withErrors(['email' => 'These credentials do not match our admin records.'])
            ->withInput($request->except('password'));
    }

    /**
     * Show registration form
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle student registration
     */
    /**
     * Handle student registration
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'registration_number' => 'required|string|max:50|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'gender' => 'required|in:male,female,other', // Add this
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'registration_number' => $request->registration_number,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'gender' => $request->gender, // Add this
            'is_admin' => false,
        ]);

        return redirect()->route('login')->with('success', 'Registration successful! Please login to continue.');
    }
    

    /**
     * Show forgot password form
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Send password reset link
     */
    public function sendResetLinkEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        return redirect()->back()->with('status', 'Password reset link sent to your email!');
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'You have been logged out successfully.');
    }
}
