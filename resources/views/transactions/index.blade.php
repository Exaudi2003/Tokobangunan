@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">Pesanan Saya</h2>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm mb-4">{{ session('success') }}</div>
    @endif

    <div class="flex flex-wrap items-center gap-2 mb-4">
        <a href="{{ route('transactions.index') }}"
           class="px-3 py-1.5 text-xs rounded-lg font-semibold transition-all inline-flex items-center gap-1 @if(!request('status')) bg-primary text-white @else bg-gray-100 text-gray-600 hover:bg-gray-200 @endif">
            Semua
        </a>
        @foreach(['pending' => 'Pending', 'processed' => 'Diproses', 'shipped' => 'Dikirim', 'delivered' => 'Diterima', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $val => $label)
            <a href="{{ route('transactions.index', ['status' => $val]) }}"
               class="px-3 py-1.5 text-xs rounded-lg font-semibold transition-all inline-flex items-center gap-1 @if(request('status') == $val) bg-primary text-white @else bg-gray-100 text-gray-600 hover:bg-gray-200 @endif">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-0">
            <div class="overflow-x-auto">
                <table class="w-full text-sm mb-0">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left">ID Pesanan</th>
                            <th class="px-4 py-3 text-left">Tanggal</th>
                            <th class="px-4 py-3 text-left">Total</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-left">Tracking</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($transactions as $transaction)
                            <tr>
                                <td class="px-4 py-3 font-semibold">#{{ $transaction->id }}</td>
                                <td class="px-4 py-3 text-sm">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 font-bold text-primary">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    @php
                                        $badge = ['pending' => 'warning', 'processed' => 'info', 'shipped' => 'primary', 'delivered' => 'success', 'completed' => 'success', 'cancelled' => 'danger'];
                                        $color = $badge[$transaction->order_status] ?? 'secondary';
                                    @endphp
                                    @if($color === 'warning')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ ucfirst($transaction->order_status) }}</span>
                                    @elseif($color === 'info')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">{{ ucfirst($transaction->order_status) }}</span>
                                    @elseif($color === 'primary')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-primary bg-opacity-10 text-primary">{{ ucfirst($transaction->order_status) }}</span>
                                    @elseif($color === 'success')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">{{ ucfirst($transaction->order_status) }}</span>
                                    @elseif($color === 'danger')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">{{ ucfirst($transaction->order_status) }}</span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">{{ ucfirst($transaction->order_status) }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if($transaction->tracking_number)
                                        <span class="text-sm">{{ $transaction->tracking_number }}</span>
                                    @else
                                        <span class="text-gray-500 text-sm">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('transactions.show', $transaction) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-blue-500">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-3">
                                    <div class="text-center py-8">
                                        <p class="text-gray-500 mb-0">Belum ada pesanan.</p>
                                        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-bold text-white bg-primary mt-3">Mulai Belanja</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="pagination-wrap">
        {{ $transactions->links() }}
    </div>
</div>
@endsection
