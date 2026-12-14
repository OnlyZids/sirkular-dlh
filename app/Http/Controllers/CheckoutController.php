<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    /** Aturan jumlah: bahan baku boleh desimal (Kg), produk jadi bilangan bulat (Pcs). */
    private function quantityRules(Product $product): array
    {
        if (($product->type ?? 'produk_jadi') === 'bahan_baku') {
            return ['required', 'numeric', 'min:0.1', 'max:' . (float) $product->stock];
        }

        return ['required', 'integer', 'min:1', 'max:' . (int) $product->stock];
    }

    public function show(Request $request, Product $product)
    {
        $validator = Validator::make($request->query(), ['quantity' => $this->quantityRules($product)]);

        if ($validator->fails()) {
            return redirect('/produk/' . $product->id)->with('error', $validator->errors()->first('quantity'));
        }

        $user = auth()->user();
        $qty = $validator->validated()['quantity'];

        return view('checkout', compact('product', 'user', 'qty'));
    }

    public function store(Request $request, Product $product, MidtransService $midtrans)
    {
        $user = auth()->user();

        $data = $request->validate([
            'quantity' => $this->quantityRules($product),
            'recipient_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'payment_method' => 'required|in:midtrans,cod',
        ]);

        if ((int) $product->user_id === (int) $user->id) {
            return back()->withInput()->with('error', 'Kamu tidak bisa membeli produk milikmu sendiri.');
        }

        $isMidtrans = $data['payment_method'] === 'midtrans';

        try {
            $order = DB::transaction(function () use ($product, $user, $data, $request, $isMidtrans) {
                // Kunci baris produk: dua pembeli tidak bisa merebut stok terakhir bersamaan
                $locked = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();

                $qty = (float) $data['quantity'];
                if ($qty > (float) $locked->stock) {
                    throw ValidationException::withMessages(['quantity' => 'Stok tidak mencukupi. Sisa stok: ' . $locked->stock]);
                }

                // Harga SELALU dihitung ulang di server dari database
                $subtotal = (int) round($locked->price * $qty);
                $donation = $request->filled('donasi') ? Order::DONATION : 0;

                $locked->decrement('stock', $qty);

                return Order::create([
                    'user_id' => $user->id,
                    'product_id' => $locked->id,
                    'quantity' => $qty,
                    'total_price' => $subtotal + $donation,
                    'donation' => $donation,
                    'status' => $isMidtrans ? 'pending' : 'cod',
                    'recipient_name' => $data['recipient_name'],
                    'phone' => $data['phone'],
                    'address' => $data['address'],
                    'payment_method' => $data['payment_method'],
                ]);
            });
        } catch (ValidationException $e) {
            return back()->withInput()->withErrors($e->errors());
        }

        if (! $isMidtrans) {
            return redirect('/profil')->with('success', 'Pesanan COD berhasil! Siapkan uang pas saat barang datang.');
        }

        try {
            $snapToken = $midtrans->createSnapToken($order, $product);
        } catch (\Throwable $e) {
            report($e);
            $order->cancelAndRestock();
            return redirect('/produk/' . $product->id)->with('error', 'Gagal membuka pembayaran online. Silakan coba lagi.');
        }

        return view('payment', compact('snapToken', 'order', 'product'));
    }
}
