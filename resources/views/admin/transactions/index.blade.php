@extends('layouts.admin')

@section('page-title', 'Kelola Pesanan')
@section('breadcrumb', 'Pesanan')

@section('content')
<div class="card">
    <div class="card-header"><h5 class="card-title mb-0">Daftar Pesanan</h5></div>
    <div class="card-body">
        <div class="btn-group mb-3 flex-wrap" role="group">
            <a href="{{ route('admin.transactions.index') }}"
               class="btn btn-sm @if(!request('status')) btn-primary @else btn-outline-secondary @endif">
                Semua
            </a>
            @foreach(['pending' => 'Pending', 'processed' => 'Diproses', 'shipped' => 'Dikirim', 'delivered' => 'Diterima', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $val => $label)
                <a href="{{ route('admin.transactions.index', ['status' => $val]) }}"
                   class="btn btn-sm @if(request('status') == $val) btn-primary @else btn-outline-secondary @endif">
                    {{ $label }}
                </a>
            @endforeach
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pembeli</th>
                        <th class="text-end">Total</th>
                        <th class="text-center">Status</th>
                        <th>Tanggal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $statusBadge = ['pending' => 'warning', 'processed' => 'info', 'shipped' => 'primary', 'delivered' => 'success', 'completed' => 'success', 'cancelled' => 'danger']; @endphp
                    @forelse($transactions as $t)
                        <tr>
                            <td class="fw-bold">#{{ $t->id }}</td>
                            <td>{{ $t->user->name }}</td>
                            <td class="fw-semibold text-end">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                            <td class="text-center"><span class="badge bg-{{ $statusBadge[$t->order_status] ?? 'secondary' }}">{{ ucfirst($t->order_status) }}</span></td>
                            <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.transactions.show', $t) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i> Kelola
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $transactions->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
