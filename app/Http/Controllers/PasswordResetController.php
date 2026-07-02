<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Helpers\ActivityLogger;

class PasswordResetController extends Controller
{
    // Supervisor mengirim permintaan reset password
    public function requestReset()
    {
        $cek = PasswordReset::pending()
            ->where('user_id', Auth::id())
            ->exists();

        if ($cek) {
            return back()->with(
                'error',
                'Anda masih memiliki request reset password yang belum diproses.'
            );
        }

        PasswordReset::create([
            'user_id' => Auth::id(),
            'token' => uniqid('RESET_'),
            'status' => 'pending',
            'requested_at' => now(),
        ]);

        ActivityLogger::log(
            'Mengajukan reset password'
        );

        return back()->with(
            'success',
            'Permintaan reset password berhasil dikirim.'
        );
    }

    // Manager mereset password user
    public function resetPassword(Request $request, $id)
    {
        if (Auth::user()->role !== 'manager') {
            abort(403);
        }

        $request->validate([
            'password' => 'required|min:6'
        ]);

        $resetRequest = PasswordReset::where('id', $id)
            ->where('status', 'pending')
            ->firstOrFail();

        $user = User::findOrFail(
            $resetRequest->user_id
        );

        $user->update([
            'password' => Hash::make(
                $request->password
            )
        ]);

        $resetRequest->update([
            'status' => 'completed'
        ]);

        ActivityLogger::log(
            'Reset password akun: ' .
            $user->username
        );

        return redirect()
            ->route('users.index')
            ->with(
                'success',
                'Password berhasil direset.'
            );
    }
    public function resetPasswordByManager(Request $request, $id)
    {
        $request->validate(['password' => 'required|min:6']);

        // Cari request reset-nya
        $resetRequest = \App\Models\PasswordReset::findOrFail($id);

        // Update password user
        $user = $resetRequest->user;
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // Ubah status request menjadi 'done'
        $resetRequest->update(['status' => 'done']);

        return back()->with('success', 'Password user berhasil di-reset!');
    }
}