@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">Detail Pesanan #{{ $transaction->id }}</h2>
        <div class="flex items-center gap-2">
            <a href="{{ route('transactions.invoice', $transaction) }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-bold text-white bg-blue-500">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                Cetak Invoice
            </a>
            <a href="{{ route('transactions.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-bold border-2 border-gray-300 text-gray-600 hover:bg-gray-100 transition-colors">Kembali</a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm mb-4">{{ session('error') }}</div>
    @endif

    {{-- Tracking Timeline --}}
    <div class="bg-white rounded-xl shadow-sm mb-4">
        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
            <h5 class="text-lg font-semibold">Tracking Pesanan</h5>
        </div>
        <div class="p-6">
            @php
                $steps = ['pending', 'processed', 'shipped', 'delivered', 'completed'];
                $statusIdx = array_search($transaction->order_status, $steps);
                if ($transaction->order_status === 'cancelled') $statusIdx = -1;
            @endphp
            @if($transaction->order_status === 'cancelled')
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm text-center">Pesanan ini telah dibatalkan.</div>
            @else
                <div class="flex items-center justify-center gap-2">
                    @foreach($steps as $i => $step)
                        @php
                            $isCompleted = $i < $statusIdx;
                            $isActive = $i === $statusIdx;
                        @endphp
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold {{ $isCompleted ? 'bg-green-500 text-white' : ($isActive ? 'bg-primary text-white' : 'bg-gray-200 text-gray-500') }}">
                                @if($isCompleted) &#10003; @elseif($isActive) &#9679; @else {{ $i + 1 }} @endif
                            </div>
                            <span class="text-xs font-semibold mt-1 {{ $isCompleted ? 'text-green-600' : ($isActive ? 'text-primary' : 'text-gray-400') }}">{{ ucfirst($step) }}</span>
                        </div>
                        @if(!$loop->last)
                            <div class="flex-1 h-0.5 {{ $i < $statusIdx ? 'bg-green-500' : 'bg-gray-200' }}"></div>
                        @endif
                    @endforeach
                </div>
            @endif
            @if($transaction->tracking_number)
                <div class="text-center mt-4 p-4 bg-gray-50 rounded-lg">
                    <strong class="text-sm">No. Resi:</strong> <span class="text-sm">{{ $transaction->tracking_number }}</span>
                </div>
            @endif
        </div>
    </div>

    {{-- Two column info --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Transaction Info --}}
        <div class="bg-white rounded-xl shadow-sm mb-4">
            <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                <h5 class="text-lg font-semibold">Informasi Transaksi</h5>
            </div>
            <div class="p-6">
                <table class="w-full text-sm">
                    <tr>
                        <td class="py-2 pr-4 font-semibold text-gray-500 align-top" style="width:140px;">ID Pesanan</td>
                        <td class="py-2 font-semibold">#{{ $transaction->id }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-4 font-semibold text-gray-500 align-top">Tanggal</td>
                        <td class="py-2">{{ $transaction->created_at->format('d/m/Y H:i:s') }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-4 font-semibold text-gray-500 align-top">Status</td>
                        <td class="py-2">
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
                    </tr>
                    <tr>
                        <td class="py-2 pr-4 font-semibold text-gray-500 align-top">Pembeli</td>
                        <td class="py-2">{{ $transaction->user->name }}<br><small class="text-gray-500">{{ $transaction->user->email }}</small></td>
                    </tr>
                    @if($transaction->recipient_name)
                    <tr>
                        <td class="py-2 pr-4 font-semibold text-gray-500 align-top">Penerima</td>
                        <td class="py-2">{{ $transaction->recipient_name }}@if($transaction->recipient_phone) ({{ $transaction->recipient_phone }})@endif</td>
                    </tr>
                    @endif
                    <tr>
                        <td class="py-2 pr-4 font-semibold text-gray-500 align-top">Alamat Kirim</td>
                        <td class="py-2">{{ $transaction->shipping_address ?? '-' }}</td>
                    </tr>
                    @if($transaction->notes)
                    <tr>
                        <td class="py-2 pr-4 font-semibold text-gray-500 align-top">Catatan</td>
                        <td class="py-2">{{ $transaction->notes }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td class="py-2 pr-4 font-semibold text-gray-500 align-top">Bukti Bayar</td>
                        <td class="py-2">
                            @if($transaction->payment_proof)
                                <div class="flex items-center gap-2">
                                    <a href="{{ asset($transaction->payment_proof) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-green-500">Lihat Bukti</a>
                                    @if($transaction->paid_at)
                                        <span class="text-gray-500 text-xs">(Dibayar {{ $transaction->paid_at->format('d/m/Y H:i') }})</span>
                                    @endif
                                </div>
                            @else
                                <span class="text-gray-500 text-sm">Belum diupload</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Payment Upload --}}
        <div>
            @if(!$transaction->payment_proof && $transaction->order_status != 'cancelled')
                <div class="bg-white rounded-xl shadow-sm mb-4">
                    <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                        <h5 class="text-lg font-semibold">Upload Bukti Pembayaran</h5>
                    </div>
                    <div class="p-6">
                        <div class="bg-gray-50 rounded-lg p-4 mb-4 text-sm">
                            <strong>Transfer ke rekening:</strong><br>
                            Bank BCA 1234567890 a/n Toko Bangunan
                        </div>
                        <form action="{{ route('transactions.payment', $transaction) }}" method="POST" enctype="multipart/form-data">
                            @csrf @method('PUT')
                            <div class="mb-4">
                                <label class="font-semibold text-sm block mb-1.5">Upload Bukti Transfer</label>
                                <input type="file" name="payment_proof" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-white @error('payment_proof') border-red-300 @enderror" accept="image/*" required>
                                @error('payment_proof') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                                <small class="text-gray-500 text-xs mt-1 block">Format: jpeg, png, jpg. Maks 2MB</small>
                            </div>
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg text-sm font-bold text-white bg-primary">Upload Bukti Pembayaran</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Product Details --}}
    <div class="bg-white rounded-xl shadow-sm">
        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
            <h5 class="text-lg font-semibold">Detail Produk</h5>
        </div>
        <div class="p-0">
            <div class="overflow-x-auto">
                <table class="w-full text-sm mb-0">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left">Produk</th>
                            <th class="px-4 py-3 text-center">Harga Satuan</th>
                            <th class="px-4 py-3 text-center">Jumlah</th>
                            <th class="px-4 py-3 text-center">Subtotal</th>
                            @if($transaction->order_status == 'delivered' || $transaction->order_status == 'completed')
                                <th class="px-4 py-3 text-center">Review</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($transaction->details as $detail)
                            <tr>
                                <td class="px-4 py-3 font-semibold">{{ $detail->product->name }}</td>
                                <td class="px-4 py-3 text-center">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-center">{{ $detail->quantity }}</td>
                                <td class="px-4 py-3 text-center font-bold text-primary">Rp {{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}</td>
                                @if($transaction->order_status == 'delivered' || $transaction->order_status == 'completed')
                                    <td class="px-4 py-3 text-center">
                                        @php $rv = $detail->product->reviews->where('user_id', auth()->id())->where('transaction_id', $transaction->id)->first(); @endphp
                                        @if(!$rv)
                                            <button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold border-2 border-yellow-300 text-yellow-600 hover:bg-yellow-50" data-toggle="modal" data-target="#reviewModal{{ $detail->product_id }}">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                                Review
                                            </button>
                                            <div class="modal fade" id="reviewModal{{ $detail->product_id }}" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content border-0 shadow-lg">
                                                        <form action="{{ route('reviews.store') }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="transaction_id" value="{{ $transaction->id }}">
                                                            <input type="hidden" name="product_id" value="{{ $detail->product_id }}">
                                                            <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                                                                <h5 class="text-lg font-semibold">Review {{ $detail->product->name }}</h5>
                                                                <button type="button" class="text-gray-400 hover:text-gray-600 text-2xl leading-none bg-transparent border-0" data-dismiss="modal">&times;</button>
                                                            </div>
                                                            <div class="p-6">
                                                                <div class="mb-4">
                                                                    <label class="font-semibold text-sm block mb-1.5">Rating</label>
                                                                    <div class="flex items-center justify-center gap-2">
                                                                        @for($i = 5; $i >= 1; $i--)
                                                                            <label class="flex items-center gap-1 cursor-pointer">
                                                                                <input type="radio" name="rating" id="star{{ $i }}_{{ $detail->product_id }}" value="{{ $i }}" {{ $i == 5 ? 'checked' : '' }} class="text-primary focus:ring-primary">
                                                                                <span>{{ $i }} &#9733;</span>
                                                                            </label>
                                                                        @endfor
                                                                    </div>
                                                                </div>
                                                                <div class="mb-4">
                                                                    <label class="font-semibold text-sm block mb-1.5">Komentar</label>
                                                                    <textarea name="comment" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none" rows="3" placeholder="Bagaimana pendapat Anda tentang produk ini?"></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="flex items-center justify-end gap-2 px-4 py-3 border-t border-gray-100">
                                                                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-bold text-white bg-yellow-500">Kirim Review</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-green-600 font-semibold inline-flex items-center gap-1">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                                Sudah review
                                            </span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-3 text-right" colspan="3">Total</th>
                            <th class="px-4 py-3 text-center text-primary text-lg">Rp {{ number_format($transaction->total, 0, ',', '.') }}</th>
                            @if($transaction->order_status == 'delivered' || $transaction->order_status == 'completed')
                                <th class="px-4 py-3"></th>
                            @endif
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
