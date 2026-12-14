<?php

namespace App\Http\Controllers;

use App\Models\Product;

class MarketplaceController extends Controller
{
    public function index()
    {
        $products = Product::with('user')->where('stock', '>', 0)->latest()->get();
        return view('marketplace', compact('products'));
    }

    public function show(Product $product)
    {
        $product->load('user');
        return view('detail-produk', compact('product'));
    }
}
