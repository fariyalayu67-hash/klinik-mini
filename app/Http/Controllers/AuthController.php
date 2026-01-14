<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
    // Login User - Form
    public function showLoginUser()
    {
        return view('auth.login_user');
    }

    // Login User - Process
    public function loginUser(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials) && Auth::user()->role === 'user') {
            $request->session()->regenerate();
            return redirect()->route('user.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah, atau Anda bukan user biasa.',
        ])->onlyInput('email');
    }

    // Login Admin - Form
    public function showLoginAdmin()
    {
        return view('auth.login_admin');
    }

    // Login Admin - Process
    public function loginAdmin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials) && Auth::user()->role === 'admin') {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah, atau Anda bukan admin.',
        ])->onlyInput('email');
    }



    // Register User - Form
    public function showRegisterUser()
    {
        return view('auth.register_user');
    }

    // Register User - Process
    public function registerUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        return redirect()->route('auth.login-user')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // Register Admin - Form
    public function showRegisterAdmin()
    {
        return view('auth.register_admin');
    }

    // Register Admin - Process
    public function registerAdmin(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'admin',
        ]);

        return redirect()->route('auth.login-admin')->with('success', 'Registrasi admin berhasil! Silakan login.');
    }

    // Forgot Password - Form
    public function showForgotPassword()
    {
        return view('auth.forgot_password');
    }

    // Forgot Password - Send Email
    public function sendResetLink(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.exists' => 'Email tidak ditemukan dalam sistem.',
            'password.required' => 'Password harus diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        // Find user by email
        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.'])->onlyInput('email');
        }

        // Update password
        $user->update(['password' => Hash::make($validated['password'])]);

        return redirect()->route('auth.login-user')->with('success', 'Password berhasil direset. Silakan login dengan password baru Anda.');
    }

    // Reset Password - Form
    public function showResetPassword($token)
    {
        return view('auth.reset_password', ['token' => $token]);
    }

    // Reset Password - Process
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('auth.login-user')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }

    // Forgot Password Admin - Form
    public function showForgotPasswordAdmin()
    {
        return view('auth.forgot_password_admin');
    }

    // Forgot Password Admin - Send Email
    public function sendResetLinkAdmin(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.exists' => 'Email tidak ditemukan dalam sistem.',
            'password.required' => 'Password harus diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        // Find user by email and check if admin
        $user = User::where('email', $validated['email'])->first();

        if (!$user || $user->role !== 'admin') {
            return back()->withErrors(['email' => 'Email admin tidak ditemukan atau user ini bukan admin.'])->onlyInput('email');
        }

        // Update password
        $user->update(['password' => Hash::make($validated['password'])]);

        return redirect()->route('auth.login-admin')->with('success', 'Password admin berhasil direset. Silakan login dengan password baru Anda.');
    }

    // Reset Password Admin - Form
    public function showResetPasswordAdmin($token)
    {
        return view('auth.reset_password_admin', ['token' => $token]);
    }

    // Reset Password Admin - Process
    public function resetPasswordAdmin(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('auth.login-admin')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('auth.login-user');
    }
}
