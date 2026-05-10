<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;

    /**
     * Menampilkan form untuk merequest link reset password.
     * Secara default Laravel akan mencari view 'auth.passwords.email'.
     *
     * @return \Illuminate\View\View
     */
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    /**
     * Override proses pengiriman email.
     * Alih-alih mengirim email, ubah password secara otomatis.
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Cari pengguna berdasarkan email
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            // Jika email tidak ada di database
            return back()->withErrors(['email' => trans('passwords.user')])->withInput();
        }

        // Ubah password otomatis menjadi password123
        $user->password = Hash::make('password123');
        $user->save();

        // Kembalikan status berhasil tanpa mengirim email
        return back()->with('status', 'Berhasil! Password akun Anda telah otomatis diubah menjadi: password123');
    }
}
