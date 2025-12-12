@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.gudang')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 style="color: #1e40af; font-weight: bold;">
            <i class="bi bi-bag"></i> Daftar Produk
        </h1>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Produk
            </a>
        @endif
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Satuan</th>
                        <th class="text-center">Stok</th>
                        <th class="text-end">Harga</th>
                        <th>Keterangan</th>
                        @if(auth()->user()->role === 'admin')<th class="text-center">Aksi</th>@endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $p)
                    <tr>
                        <td><span class="badge bg-secondary">{{ $p->id }}</span></td>
                        <td><strong>{{ $p->nama_produk }}</strong></td>
                        <td>{{ $p->kategori ?? '-' }}</td>
                        <td>{{ $p->satuan ?? '-' }}</td>
                        <td class="text-center">
                            <span class="badge @if($p->stok > 50) bg-success @elseif($p->stok > 20) bg-warning @else bg-danger @endif">
                                {{ $p->stok }}
                            </span>
                        </td>
                        <td class="text-end">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td><small class="text-muted">{{ $p->keterangan ?? '-' }}</small></td>
                        @if(auth()->user()->role === 'admin')
                        <td class="text-center">
                            <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('products.destroy', $p) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="bi bi-inbox"></i> Belum ada produk
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
