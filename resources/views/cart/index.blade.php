@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">Keranjang Belanja</h2>
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-bold border-2 border-primary text-primary hover:bg-primary hover:text-white transition-colors">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Lanjut Belanja
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm mb-4">{{ session('error') }}</div>
    @endif

    @if($cartItems->isEmpty())
        <div class="text-center py-12">
            <div class="text-gray-300 mb-4">
                <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
            </div>
            <h5 class="text-lg font-semibold mb-2">Keranjang Belanja Kosong</h5>
            <p class="text-gray-500 mb-4">Belum ada produk di keranjang Anda.</p>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-bold text-white bg-primary">Mulai Belanja</a>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm">
            <div class="p-0">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm mb-0">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 text-left" style="width:50%;">Produk</th>
                                <th class="px-4 py-3 text-center">Harga</th>
                                <th class="px-4 py-3 text-center">Jumlah</th>
                                <th class="px-4 py-3 text-center">Subtotal</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($cartItems as $item)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            @if($item->product->image)
                                                <img src="{{ asset($item->product->image) }}" width="56" height="56" class="object-cover rounded-lg flex-shrink-0">
                                            @endif
                                            <div>
                                                <a href="{{ route('products.show', $item->product) }}" class="font-semibold text-gray-900 hover:text-primary">{{ $item->product->name }}</a>
                                                <div class="text-gray-500 text-xs">{{ $item->product->category->name ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center align-middle font-semibold">
                                        Rp {{ number_format($item->product->effective_price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-center align-middle">
                                        <div class="flex items-center justify-center gap-1" data-update-url="{{ route('cart.update', $item) }}">
                                            <button type="button" class="w-7 h-7 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100 flex items-center justify-center text-sm font-bold" onclick="updateCartQty(this, '{{ $item->id }}', '{{ $item->product->effective_price }}', '{{ $item->product->stock }}', -1)">-</button>
                                            <span class="w-14 text-center text-sm font-semibold text-gray-800 py-1.5" id="qty-{{ $item->id }}">{{ $item->quantity }}</span>
                                            <button type="button" class="w-7 h-7 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100 flex items-center justify-center text-sm font-bold" onclick="updateCartQty(this, '{{ $item->id }}', '{{ $item->product->effective_price }}', '{{ $item->product->stock }}', 1)">+</button>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center align-middle font-bold text-primary" id="subtotal-{{ $item->id }}">
                                        Rp {{ number_format($item->product->effective_price * $item->quantity, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-center align-middle">
                                        <form action="{{ route('cart.destroy', $item) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center px-2 py-1 rounded-lg text-xs font-bold border border-red-300 text-red-500 hover:bg-red-50" onclick="return confirm('Hapus item ini?')">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="flex items-center justify-between px-4 py-3 border-t border-gray-100 bg-white">
                <div>
                    <span class="text-gray-500 text-sm">Total Belanja</span>
                    <span class="text-xl ml-2 font-extrabold text-primary" id="cart-total">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <a href="{{ route('transactions.checkout') }}" class="inline-flex items-center gap-1.5 px-6 py-3 rounded-lg text-base font-bold text-white bg-green-500">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    Checkout
                </a>
            </div>
        </div>
    @endif
</div>
@push('scripts')
<script>
function updateCartQty(btn, id, price, maxStock, delta) {
    var qtyEl = document.getElementById('qty-' + id);
    var currentQty = parseInt(qtyEl.textContent);
    var newQty = currentQty + delta;
    if (newQty < 1 || newQty > parseInt(maxStock)) return;

    qtyEl.textContent = newQty;

    fetch(btn.parentNode.getAttribute('data-update-url'), {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'X-HTTP-METHOD-OVERRIDE': 'PUT' },
        body: JSON.stringify({ quantity: newQty }),
    })
    .then(function(r) { return r.json(); })
    .then(function(json) {
        if (json.error) {
            qtyEl.textContent = currentQty;
            return;
        }
        var subtotalEl = document.getElementById('subtotal-' + id);
        if (subtotalEl) {
            var subtotal = newQty * parseInt(price);
            subtotalEl.textContent = 'Rp ' + numberFormat(subtotal);
        }
        if (json.total !== undefined) {
            document.getElementById('cart-total').textContent = 'Rp ' + numberFormat(json.total);
        }
    })
    .catch(function() {
        qtyEl.textContent = currentQty;
    });
}

function numberFormat(n) {
    return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}
</script>
@endpush
@endsection
