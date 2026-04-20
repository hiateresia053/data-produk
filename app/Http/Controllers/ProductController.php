<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        // VALIDASI
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stok' => 'required|integer',
        ]);

        // SIMPAN DATA
        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'stok' => $request->stok,
        ]);

        return redirect()->route('products.index');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        // VALIDASI
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stok' => 'required|integer',
        ]);

        $product = Product::findOrFail($id);

        // UPDATE DATA
        $product->update([
            'name' => $request->name,
            'price' => $request->price,
            'stok' => $request->stok,
        ]);

        return redirect()->route('products.index');
    }

    public function destroy($id)
    {
        Product::destroy($id);
        return redirect()->route('products.index');
    }
}