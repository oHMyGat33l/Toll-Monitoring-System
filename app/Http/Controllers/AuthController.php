<?php

namespace App\Http\Controllers;

use App\Helpers\ActivityLogger;
use App\Models\PasswordReset;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {

            if (Auth::user()->role == 'manager') {
                return redirect()->route('dashboard.manager');
            }

            return redirect()->route('dashboard.supervisor');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('username', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
            ActivityLogger::log('Login ke sistem');

            return Auth::user()->role === 'manager'
                ? redirect()->route('dashboard.manager')
                : redirect()->route('dashboard.supervisor');
        }

        return back()->withErrors(['login' => 'Username atau password salah.'])->withInput();
    }

    public function forgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function processForgotPassword(Request $request)
    {
        $request->validate(['username' => 'required']);

        $user = \App\Models\User::where('username', $request->username)->first();

        if (!$user) {
            return back()->withErrors(['username' => 'User tidak ditemukan.']);
        }

        \App\Models\PasswordReset::create([
            'user_id' => $user->id,
            'status' => 'pending',
            'token' => 'pending-request', // Berikan nilai default sementara
            'requested_at' => now(),             // Wajib diisi karena kolom ini ada di database
        ]);

        return back()->with('success', 'Permohonan reset password Anda telah dikirim ke Manager.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil logout!');
    }

    public function changePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ], [
            'old_password.required' => 'Password lama wajib diisi.',
            'new_password.min' => 'Password baru minimal harus 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        /** @var User $user */
        $user = Auth::user();

        if (!Hash::check($request->old_password, $user->password)) {
            return back()->withErrors(['old_password' => 'Password lama salah.']);
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return back()->with('success', 'Password berhasil diubah!');
    }
}