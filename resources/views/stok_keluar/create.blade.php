@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h1 style="color: #1e40af; font-weight: bold; margin-bottom: 30px;">
        <i class="bi bi-arrow-up-square"></i> Tambah Stok Keluar
    </h1>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle"></i> <strong>Terjadi Kesalahan</strong>
            <p class="mb-0">{{ $errors->first() }}</p>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('stok_keluar.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">Produk <span class="text-danger">*</span></label>
                            <select name="produk_id" class="form-select form-select-lg @error('produk_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Produk --</option>
                                @foreach($products as $p)
                                    <option value="{{ $p->id }}" @selected(old('produk_id') == $p->id)>
                                        {{ $p->nama_produk }} (Stok Tersedia: {{ $p->stok }})
                                    </option>
                                @endforeach
                            </select>
                            @error('produk_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Jumlah <span class="text-danger">*</span></label>
                            <input name="jumlah" type="number" min="1" class="form-control form-control-lg @error('jumlah') is-invalid @enderror" 
                                   value="{{ old('jumlah') }}" required />
                            @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal <span class="text-danger">*</span></label>
                            <input name="tanggal" type="date" class="form-control form-control-lg @error('tanggal') is-invalid @enderror" 
                                   value="{{ old('tanggal', date('Y-m-d')) }}" required />
                            @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3" placeholder="Misalnya: Penjualan atau pengembalian...">{{ old('keterangan') }}</textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-danger btn-lg">
                                <i class="bi bi-check-circle"></i> Simpan Stok Keluar
                            </button>
                            <a href="{{ route('stok_keluar.index') }}" class="btn btn-secondary btn-lg">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-danger bg-opacity-10">
                <div class="card-body">
                    <h6 class="text-danger mb-3"><i class="bi bi-info-circle"></i> Informasi</h6>
                    <ul class="small text-muted">
                        <li>Stok produk akan otomatis berkurang</li>
                        <li>Stok tidak boleh menjadi negatif</li>
                        <li>Jumlah harus angka positif</li>
                        <li>Pilih tanggal transaksi yang tepat</li>
                        <li>User yang login akan tercatat otomatis</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
