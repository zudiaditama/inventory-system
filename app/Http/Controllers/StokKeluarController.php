<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StokKeluar;
use Illuminate\Http\Request;

class StokKeluarController extends Controller
{
    public function index()
    {
        $this->authorizeAdmin();
        $items = StokKeluar::with('produk','user')->latest()->paginate(20);
        return view('stok_keluar.index', compact('items'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        $products = Product::all();
        return view('stok_keluar.create', compact('products'));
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

        $product = Product::findOrFail($data['produk_id']);

        if ($product->stok < $data['jumlah']) {
            return back()->withErrors(['jumlah' => 'Stok tidak cukup'])->withInput();
        }

        $data['user_id'] = $request->user()->id;
        StokKeluar::create($data);

        $product->decrement('stok', $data['jumlah']);

        return redirect()->route('stok_keluar.index')->with('success', 'Stok keluar dicatat');
    }

    protected function authorizeAdmin()
    {
        if (auth()->user()->role !== 'admin') abort(403);
    }
}
