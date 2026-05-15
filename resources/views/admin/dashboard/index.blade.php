@extends('layouts.admin')

@section('page-title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $totalCategories }}</h3>
                <p>Kategori</p>
            </div>
            <div class="icon"><i class="fas fa-tags"></i></div>
            <a href="{{ route('admin.categories.index') }}" class="small-box-footer">Lihat <i class="fas fa-arrow-circle-right ms-1"></i></a>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $totalProducts }}</h3>
                <p>Produk</p>
            </div>
            <div class="icon"><i class="fas fa-box"></i></div>
            <a href="{{ route('admin.products.index') }}" class="small-box-footer">Lihat <i class="fas fa-arrow-circle-right ms-1"></i></a>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $totalTransactions }}</h3>
                <p>Transaksi</p>
            </div>
            <div class="icon"><i class="fas fa-receipt"></i></div>
            <a href="{{ route('admin.transactions.index') }}" class="small-box-footer">Lihat <i class="fas fa-arrow-circle-right ms-1"></i></a>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</h3>
                <p>Pendapatan Bulan Ini</p>
            </div>
            <div class="icon"><i class="fas fa-chart-line"></i></div>
            <a href="{{ route('admin.reports.index') }}" class="small-box-footer">Laporan <i class="fas fa-arrow-circle-right ms-1"></i></a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Menu Admin</h5></div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <tbody>
                        <tr><td><a href="{{ route('admin.categories.index') }}" class="d-block py-1 text-decoration-none"><i class="fas fa-tags text-info me-2"></i>Kelola Kategori</a></td></tr>
                        <tr><td><a href="{{ route('admin.products.index') }}" class="d-block py-1 text-decoration-none"><i class="fas fa-box text-success me-2"></i>Kelola Produk</a></td></tr>
                        <tr><td><a href="{{ route('admin.transactions.index') }}" class="d-block py-1 text-decoration-none"><i class="fas fa-receipt text-warning me-2"></i>Kelola Pesanan</a></td></tr>
                        <tr><td><a href="{{ route('admin.reports.index') }}" class="d-block py-1 text-decoration-none"><i class="fas fa-chart-bar text-danger me-2"></i>Laporan Transaksi</a></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0"><i class="fas fa-exclamation-triangle text-warning me-1"></i> Stok Kritis</h5>
                <span class="badge bg-danger">{{ $lowStockProducts->count() }}</span>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr><th>Produk</th><th class="text-center">Stok</th></tr>
                    </thead>
                    <tbody>
                        @forelse($lowStockProducts as $p)
                            <tr><td>{{ $p->name }}</td><td class="text-center"><span class="badge bg-danger">{{ $p->stock }}</span></td></tr>
                        @empty
                            <tr><td colspan="2" class="text-center text-muted py-3">Semua stok aman.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header"><h5 class="card-title mb-0">Transaksi Terbaru</h5></div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr><th>ID</th><th>User</th><th class="text-end">Total</th><th class="text-center">Status</th></tr>
                    </thead>
                    <tbody>
                        @php $statusBadge = ['pending' => 'warning', 'processed' => 'info', 'shipped' => 'primary', 'delivered' => 'success', 'completed' => 'success', 'cancelled' => 'danger']; @endphp
                        @forelse($recentTransactions as $t)
                            <tr>
                                <td class="fw-bold">#{{ $t->id }}</td>
                                <td>{{ $t->user->name }}</td>
                                <td class="text-end fw-semibold">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                                <td class="text-center"><span class="badge bg-{{ $statusBadge[$t->order_status] ?? 'secondary' }}">{{ ucfirst($t->order_status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Produk Terlaris</h5>
                <span class="badge bg-success">Top 5</span>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr><th>Produk</th><th class="text-end">Terjual</th></tr>
                    </thead>
                    <tbody>
                        @forelse($bestSellers as $p)
                            <tr><td>{{ $p->name }}</td><td class="text-end fw-bold">{{ $p->total_sold ?? 0 }}</td></tr>
                        @empty
                            <tr><td colspan="2" class="text-center text-muted py-3">Belum ada penjualan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
