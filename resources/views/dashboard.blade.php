@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.gudang')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted mb-3"><i class="bi bi-bar-chart-line"></i> Aktivitas Mingguan</h6>
                    <canvas id="stokChart" height="100"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted mb-3"><i class="bi bi-lightning-fill"></i> Quick Actions</h6>
                    <div class="d-grid gap-2">
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('products.create') }}" class="btn btn-primary btn-lg"><i class="bi bi-plus-circle"></i> Tambah Produk</a>
                            <a href="{{ route('stok_masuk.create') }}" class="btn btn-success btn-lg"><i class="bi bi-arrow-down-square"></i> Stok Masuk</a>
                            <a href="{{ route('stok_keluar.create') }}" class="btn btn-danger btn-lg"><i class="bi bi-arrow-up-square"></i> Stok Keluar</a>
                        @else
                            <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-lg">Lihat Produk</a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body">
                    <h6 class="text-muted mb-3"><i class="bi bi-clock-history"></i> Recent Activities</h6>
                    <ul class="list-group list-group-flush">
                        @forelse($activities ?? [] as $act)
                            <li class="list-group-item d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-bold">{{ $act['type'] }} - {{ $act['produk'] }}</div>
                                    <small class="text-muted">by {{ $act['user'] }} · {{ \Carbon\Carbon::parse($act['created_at'])->diffForHumans() }}</small>
                                </div>
                                <span class="badge bg-{{ $act['type'] === 'Masuk' ? 'success' : 'danger' }} rounded-pill">{{ $act['jumlah'] }}</span>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">Belum ada aktivitas</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <!-- Total Produk Card -->
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="text-muted mb-1">Total Produk</h6>
                            <h2 class="mb-0" style="color: #2563eb;">{{ $totalProducts }}</h2>
                        </div>
                        <div style="font-size: 40px; color: #dbeafe;">
                            <i class="bi bi-bag"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stok Masuk Hari Ini Card -->
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="text-muted mb-1">Stok Masuk Hari Ini</h6>
                            <h2 class="mb-0" style="color: #059669;">{{ $stokMasukToday }}</h2>
                        </div>
                        <div style="font-size: 40px; color: #dcfce7;">
                            <i class="bi bi-arrow-down-square"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stok Keluar Hari Ini Card -->
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="text-muted mb-1">Stok Keluar Hari Ini</h6>
                            <h2 class="mb-0" style="color: #dc2626;">{{ $stokKeluarToday }}</h2>
                        </div>
                        <div style="font-size: 40px; color: #fee2e2;">
                            <i class="bi bi-arrow-up-square"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">

        </div>
    </div>
</div>
@endsection
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        (function(){
            const ctx = document.getElementById('stokChart');
            if (!ctx) return;

            const labels = @json($labels ?? []);
            const masuk = @json($masukData ?? []);
            const keluar = @json($keluarData ?? []);

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Stok Masuk',
                            data: masuk,
                            borderColor: '#059669',
                            backgroundColor: 'rgba(5,150,105,0.08)',
                            tension: 0.3,
                            fill: true,
                        },
                        {
                            label: 'Stok Keluar',
                            data: keluar,
                            borderColor: '#dc2626',
                            backgroundColor: 'rgba(220,38,38,0.08)',
                            tension: 0.3,
                            fill: true,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'top' }
                    },
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        })();
    </script>
    @endpush

