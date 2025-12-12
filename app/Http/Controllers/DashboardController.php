<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StokMasuk;
use App\Models\StokKeluar;
use Illuminate\Http\Request;
use Carbon\Carbon;

use Illuminate\Support\Collection;
class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();

        $totalProducts = Product::count();
        $stokMasukToday = StokMasuk::where('tanggal', $today)->sum('jumlah');
        $stokKeluarToday = StokKeluar::where('tanggal', $today)->sum('jumlah');
        $today = Carbon::today();

        $totalProducts = Product::count();
        $stokMasukToday = StokMasuk::where('tanggal', $today->toDateString())->sum('jumlah');
        $stokKeluarToday = StokKeluar::where('tanggal', $today->toDateString())->sum('jumlah');

        // prepare last 7 days labels and datasets
        $labels = [];
        $masukData = [];
        $keluarData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            $labels[] = $date->format('d M');
            $masukData[] = StokMasuk::where('tanggal', $date->toDateString())->sum('jumlah');
            $keluarData[] = StokKeluar::where('tanggal', $date->toDateString())->sum('jumlah');
        }

        // recent activities (merge stok masuk & keluar)
        $masukRecent = StokMasuk::with('produk','user')->latest()->take(5)->get()->map(function($m){
            return [
                'type' => 'Masuk',
                'produk' => $m->produk->nama_produk ?? '-',
                'jumlah' => $m->jumlah,
                'user' => $m->user->name ?? '-',
                'tanggal' => $m->tanggal,
                'created_at' => $m->created_at,
            ];
        });

        $keluarRecent = StokKeluar::with('produk','user')->latest()->take(5)->get()->map(function($k){
            return [
                'type' => 'Keluar',
                'produk' => $k->produk->nama_produk ?? '-',
                'jumlah' => $k->jumlah,
                'user' => $k->user->name ?? '-',
                'tanggal' => $k->tanggal,
                'created_at' => $k->created_at,
            ];
        });

        $activities = collect()->merge($masukRecent)->merge($keluarRecent)
            ->sortByDesc('created_at')
            ->values()
            ->take(6);

        return view('dashboard', compact('totalProducts','stokMasukToday','stokKeluarToday','labels','masukData','keluarData','activities'));

        return view('dashboard', compact('totalProducts','stokMasukToday','stokKeluarToday'));
    }
}
