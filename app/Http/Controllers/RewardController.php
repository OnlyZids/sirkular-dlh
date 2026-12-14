<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientBalance;
use App\Models\Reward;
use App\Models\RewardRedemption;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RewardController extends Controller
{
    public function index()
    {
        $rewards = Reward::all();
        return view('reward', compact('rewards'));
    }

    public function redeem(Request $request, WalletService $wallet)
    {
        $data = $request->validate(['reward_id' => 'required|exists:rewards,id']);

        $user = auth()->user();
        $reward = Reward::findOrFail($data['reward_id']);

        try {
            $redemption = DB::transaction(function () use ($wallet, $user, $reward) {
                $wallet->debit($user, (float) $reward->price_in_rupiah, 'Tukar reward: ' . $reward->name, $reward);

                do {
                    $code = 'RWD-' . strtoupper(Str::random(6));
                } while (RewardRedemption::where('code', $code)->exists());

                return RewardRedemption::create([
                    'user_id' => $user->id,
                    'reward_id' => $reward->id,
                    'reward_name' => $reward->name,
                    'amount' => $reward->price_in_rupiah,
                    'code' => $code,
                    'status' => 'pending',
                ]);
            });
        } catch (InsufficientBalance) {
            return back()->with('error', 'Saldo kamu belum cukup untuk menukar ' . $reward->name . '. Yuk nabung sampah lagi!');
        }

        return redirect('/profil')->with('success', 'Berhasil menukar saldo dengan ' . $reward->name . '! Tunjukkan kode ' . $redemption->code . ' ke petugas bank sampah untuk mengambilnya.');
    }
}
