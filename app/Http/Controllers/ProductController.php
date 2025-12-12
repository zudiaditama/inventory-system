<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(20);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $this->authorizeAction();
        return view('products.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAction();

        $data = $request->validate([
            'nama_produk' => 'required|string|unique:products,nama_produk',
            'kategori' => 'nullable|string',
            'satuan' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        Product::create($data);
        return redirect()->route('products.index')->with('success', 'Produk ditambahkan');
    }

    public function edit(Product $product)
    {
        $this->authorizeAction();
        return view('products.create', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorizeAction();

        $data = $request->validate([
            'nama_produk' => 'required|string|unique:products,nama_produk,' . $product->id,
            'kategori' => 'nullable|string',
            'satuan' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $product->update($data);
        return redirect()->route('products.index')->with('success', 'Produk diperbarui');
    }

    public function destroy(Product $product)
    {
        $this->authorizeAction();
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produk dihapus');
    }

    protected function authorizeAction()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
    }
}
