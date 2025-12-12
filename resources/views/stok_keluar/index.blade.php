@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 style="color: #1e40af; font-weight: bold;">
            <i class="bi bi-arrow-up-square"></i> Stok Keluar
        </h1>
        <a href="{{ route('stok_keluar.create') }}" class="btn btn-danger">
            <i class="bi bi-plus-circle"></i> Tambah Stok Keluar
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Produk</th>
                        <th class="text-center">Jumlah</th>
                        <th>Tanggal</th>
                        <th>User</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $it)
                    <tr>
                        <td><span class="badge bg-secondary">{{ $it->id }}</span></td>
                        <td><strong>{{ $it->produk->nama_produk }}</strong></td>
                        <td class="text-center">
                            <span class="badge bg-danger">{{ $it->jumlah }}</span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($it->tanggal)->format('d M Y') }}</td>
                        <td>{{ $it->user->name }}</td>
                        <td><small class="text-muted">{{ $it->keterangan ?? '-' }}</small></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-inbox"></i> Belum ada data stok keluar
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $items->links() }}
    </div>
</div>
@endsection
