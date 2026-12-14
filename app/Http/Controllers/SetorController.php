<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\WasteBank;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SetorController extends Controller
{
    private const MAX_PENDING_TICKETS = 3;

    public function index()
    {
        $banks = WasteBank::all();
        return view('setor', compact('banks'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'waste_bank_id' => 'required|exists:waste_banks,id',
        ]);

        $pending = Transaction::where('user_id', $user->id)->where('status', 'pending')->count();
        if ($pending >= self::MAX_PENDING_TICKETS) {
            return back()->with('error', 'Kamu masih punya ' . $pending . ' tiket yang belum disetor. Selesaikan dulu sebelum membuat tiket baru.');
        }

        do {
            $code = 'TRX-' . date('Ymd') . '-' . strtoupper(Str::random(5));
        } while (Transaction::where('transaction_code', $code)->exists());

        Transaction::create([
            'transaction_code' => $code,
            'user_id' => $user->id,
            'waste_bank_id' => $data['waste_bank_id'],
            'total_weight' => 0,   // ditimbang petugas
            'total_value' => 0,
            'status' => 'pending',
        ]);

        return redirect('/profil')->with('success', 'Tiket setor berhasil dibuat! Tunjukkan kode ' . $code . ' ke petugas.');
    }
}
