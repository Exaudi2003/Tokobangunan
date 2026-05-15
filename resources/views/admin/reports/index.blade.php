@extends('layouts.admin')

@section('page-title', 'Laporan Transaksi')
@section('breadcrumb', 'Laporan')

@section('content')
<div class="card">
    <div class="card-header"><h5 class="card-title mb-0"><i class="fas fa-download me-1"></i> Export Laporan</h5></div>
    <div class="card-body">
        <form action="{{ route('admin.reports.export') }}" method="GET">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="from" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="to" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending">Pending</option>
                        <option value="processed">Diproses</option>
                        <option value="shipped">Dikirim</option>
                        <option value="delivered">Terkirim</option>
                        <option value="completed">Selesai</option>
                        <option value="cancelled">Dibatalkan</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-success mt-3">
                <i class="fas fa-download me-1"></i> Download CSV
            </button>
        </form>
        <hr>
        <p class="text-muted small mb-0">Laporan akan di-download dalam format CSV yang bisa dibuka di Excel.</p>
    </div>
</div>
@endsection
