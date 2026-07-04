<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {
        $products = Product::all();
        return view('welcome', compact('products'));
    }

    public function buy(Product $product) {
        if ($product->stock > 0) {
            $product->decrement('stock', 1);
            return redirect()->back()->with('success', 'Berhasil membeli mouse ' . $product->name . '!');
        }
        return redirect()->back()->with('error', 'Maaf, stok mouse ini telah habis!');
    }
}