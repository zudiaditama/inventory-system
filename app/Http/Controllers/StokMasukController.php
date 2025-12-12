<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StokMasuk;
use Illuminate\Http\Request;

class StokMasukController extends Controller
{
    public function index()
    {
        $this->authorizeAdmin();
        $items = StokMasuk::with('produk','user')->latest()->paginate(20);
        return view('stok_masuk.index', compact('items'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        $products = Product::all();
        return view('stok_masuk.create', compact('products'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'produk_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $data['user_id'] = $request->user()->id;

        StokMasuk::create($data);

        $product = Product::findOrFail($data['produk_id']);
        $product->increment('stok', $data['jumlah']);

        return redirect()->route('stok_masuk.index')->with('success', 'Stok masuk dicatat');
    }

    protected function authorizeAdmin()
    {
        if (auth()->user()->role !== 'admin') abort(403);
    }
}
