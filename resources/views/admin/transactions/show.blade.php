@extends('layouts.admin')

@section('page-title', 'Kelola Pesanan #' . $transaction->id)
@section('breadcrumb', 'Pesanan')

@section('content')
<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Informasi Pesanan</h5>
                <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr><td class="fw-semibold text-secondary" style="width:120px;">ID</td><td class="fw-bold">#{{ $transaction->id }}</td></tr>
                    <tr><td class="fw-semibold text-secondary">Pembeli</td><td>{{ $transaction->user->name }}<br><small class="text-muted">{{ $transaction->user->email }}</small></td></tr>
                    @if($transaction->recipient_name)
                    <tr><td class="fw-semibold text-secondary">Penerima</td><td>{{ $transaction->recipient_name }}@if($transaction->recipient_phone) ({{ $transaction->recipient_phone }})@endif</td></tr>
                    @endif
                    <tr><td class="fw-semibold text-secondary">Tanggal</td><td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td></tr>
                    <tr><td class="fw-semibold text-secondary">Total</td><td class="fw-bold fs-4 text-primary">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td></tr>
                    <tr><td class="fw-semibold text-secondary">Alamat</td><td>{{ $transaction->shipping_address ?? '-' }}</td></tr>
                    @if($transaction->notes)
                    <tr><td class="fw-semibold text-secondary">Catatan</td><td>{{ $transaction->notes }}</td></tr>
                    @endif
                    <tr><td class="fw-semibold text-secondary">Bukti Bayar</td>
                        <td>
                            @if($transaction->payment_proof)
                                <a href="{{ asset($transaction->payment_proof) }}" target="_blank" class="btn btn-success btn-sm"><i class="fas fa-eye me-1"></i> Lihat Bukti</a>
                                @if($transaction->paid_at)
                                    <small class="text-muted ms-2">(Dikonfirmasi {{ $transaction->paid_at->format('d/m/Y H:i') }})</small>
                                @endif
                            @else
                                <span class="text-muted">Belum diupload</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Update Status Pesanan</h5></div>
            <div class="card-body">
                <form action="{{ route('admin.transactions.updateStatus', $transaction) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Status Pesanan</label>
                        <select name="order_status" class="form-select">
                            <option value="pending" {{ $transaction->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processed" {{ $transaction->order_status == 'processed' ? 'selected' : '' }}>Diproses</option>
                            <option value="shipped" {{ $transaction->order_status == 'shipped' ? 'selected' : '' }}>Dikirim</option>
                            <option value="delivered" {{ $transaction->order_status == 'delivered' ? 'selected' : '' }}>Terkirim</option>
                            <option value="completed" {{ $transaction->order_status == 'completed' ? 'selected' : '' }}>Selesai</option>
                            <option value="cancelled" {{ $transaction->order_status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. Resi / Tracking</label>
                        <input type="text" name="tracking_number" class="form-control" value="{{ $transaction->tracking_number }}" placeholder="Contoh: JNE123456789">
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-check me-1"></i> Update Status</button>
                </form>

                @if($transaction->payment_proof && !$transaction->paid_at)
                    <hr>
                    <form action="{{ route('admin.transactions.confirmPayment', $transaction) }}" method="POST">
                        @csrf @method('PUT')
                        <button type="submit" class="btn btn-success w-100" onclick="return confirm('Konfirmasi pembayaran ini?')">
                            <i class="fas fa-check-circle me-1"></i> Konfirmasi Pembayaran
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header"><h5 class="card-title mb-0">Detail Produk</h5></div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="text-center">Harga</th>
                    <th class="text-center">Jumlah</th>
                    <th class="text-center">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaction->details as $detail)
                    <tr>
                        <td class="fw-semibold">{{ $detail->product->name }}</td>
                        <td class="text-center">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                        <td class="text-center">{{ $detail->quantity }}</td>
                        <td class="text-center fw-bold">Rp {{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-active">
                    <th colspan="3" class="text-end">Total</th>
                    <th class="text-center fs-5 text-primary">Rp {{ number_format($transaction->total, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
