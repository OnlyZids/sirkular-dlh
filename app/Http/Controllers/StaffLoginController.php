<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffLoginController extends Controller
{
    public function show()
    {
        return view('login-petugas');
    }

    public function scan(Request $request)
    {
        // WAJIB terisi: tanpa ini, where('qr_token', null) akan cocok dengan user yang qr_token-nya kosong
        $data = $request->validate([
            'qr_token' => ['required', 'string', 'min:8', 'max:255'],
        ]);

        $user = User::whereNotNull('qr_token')->where('qr_token', $data['qr_token'])->first();

        if (! $user || ! in_array($user->role, ['admin', 'admin_bank_sampah', 'admin_dlh'], true)) {
            return back()->with('error', 'QR Code tidak terdaftar atau akses ditolak.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/admin');
    }
}
