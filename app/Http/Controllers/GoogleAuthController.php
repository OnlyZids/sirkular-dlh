<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            report($e);
            return redirect('/login')->with('error', 'Gagal login dengan Google. Silakan coba lagi.');
        }

        $user = User::where('google_id', $googleUser->getId())->first();

        if (! $user) {
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                // Akun petugas/admin tidak boleh ditautkan otomatis lewat email
                if ($user->role !== 'warga') {
                    return redirect('/login')->with('error', 'Akun ini tidak bisa masuk lewat Google. Gunakan login biasa.');
                }
                $user->update(['google_id' => $googleUser->getId()]);
            } else {
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'password' => bcrypt(Str::random(32)),
                    'role' => 'warga',
                    'wallet_balance' => 0,
                ]);
            }
        }

        Auth::login($user);
        request()->session()->regenerate();

        return redirect()->intended('/profil')->with('success', 'Berhasil masuk dengan akun Google!');
    }
}
