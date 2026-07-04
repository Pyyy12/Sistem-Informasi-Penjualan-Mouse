<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index() {
        $products = Product::all();
        return view('admin.dashboard', compact('products'));
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
        ]);

        Product::create($request->all());
        return redirect()->back()->with('success', 'Mouse baru berhasil ditambahkan!');
    }

    public function updateStock(Request $request, Product $product) {
        $request->validate([
            'stock' => 'required|numeric|min:0',
        ]);

        $product->update([
            'stock' => $request->stock
        ]);

        return redirect()->back()->with('success', 'Stok berhasil diperbarui!');
    }
}