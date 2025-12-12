@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.gudang')

@section('content')
<div class="container-fluid">
    <h1 style="color: #1e40af; font-weight: bold; margin-bottom: 30px;">
        <i class="bi bi-{{ isset($product) ? 'pencil' : 'plus-circle' }}"></i>
        {{ isset($product) ? 'Edit Produk' : 'Tambah Produk Baru' }}
    </h1>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle"></i> <strong>Terjadi Kesalahan</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ isset($product) ? route('products.update', $product) : route('products.store') }}">
                        @csrf
                        @if(isset($product)) @method('PUT') @endif

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Produk <span class="text-danger">*</span></label>
                            <input name="nama_produk" class="form-control form-control-lg @error('nama_produk') is-invalid @enderror" 
                                   value="{{ old('nama_produk', $product->nama_produk ?? '') }}" required />
                            @error('nama_produk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Kategori</label>
                                <input name="kategori" class="form-control" 
                                       value="{{ old('kategori', $product->kategori ?? '') }}" />
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Satuan</label>
                                <input name="satuan" class="form-control" 
                                       value="{{ old('satuan', $product->satuan ?? '') }}" />
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Stok <span class="text-danger">*</span></label>
                                <input name="stok" type="number" min="0" class="form-control @error('stok') is-invalid @enderror" 
                                       value="{{ old('stok', $product->stok ?? 0) }}" required />
                                @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Harga <span class="text-danger">*</span></label>
                                <input name="harga" type="number" step="0.01" class="form-control @error('harga') is-invalid @enderror" 
                                       value="{{ old('harga', $product->harga ?? 0) }}" required />
                                @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $product->keterangan ?? '') }}</textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle"></i> {{ isset($product) ? 'Perbarui' : 'Simpan' }}
                            </button>
                            <a href="{{ route('products.index') }}" class="btn btn-secondary btn-lg">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body">
                    <h6 class="text-muted mb-3"><i class="bi bi-info-circle"></i> Panduan</h6>
                    <ul class="small text-muted">
                        <li>Nama produk harus unik</li>
                        <li>Stok harus angka positif</li>
                        <li>Harga dapat berupa desimal</li>
                        <li>Keterangan bersifat opsional</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
