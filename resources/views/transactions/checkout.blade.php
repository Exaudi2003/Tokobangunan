@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">Checkout</h2>
    </div>

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm mb-4">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
        <div class="md:col-span-7">
            <div class="bg-white rounded-xl shadow-sm">
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                    <h5 class="text-lg font-semibold flex items-center gap-1.5">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        Alamat Pengiriman
                    </h5>
                </div>
                <div class="p-6">
                    <form action="{{ route('transactions.store') }}" method="POST" id="checkoutForm">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="font-semibold text-sm block mb-1.5">Nama Penerima</label>
                                <input type="text" name="recipient_name" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none @error('recipient_name') border-red-300 @enderror" value="{{ old('recipient_name', auth()->user()->name) }}" placeholder="Nama lengkap penerima" required>
                                @error('recipient_name') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="font-semibold text-sm block mb-1.5">No. Telepon</label>
                                <input type="tel" name="recipient_phone" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none @error('recipient_phone') border-red-300 @enderror" value="{{ old('recipient_phone', auth()->user()->phone) }}" placeholder="Nomor telepon penerima" required maxlength="13" oninput="this.value=this.value.replace(/\D/g,'')">
                                @error('recipient_phone') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="font-semibold text-sm block mb-1.5">Alamat Lengkap</label>
                            <textarea name="shipping_address" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none @error('shipping_address') border-red-300 @enderror" rows="4" placeholder="Masukkan alamat lengkap pengiriman (nama jalan, kota, provinsi, kode pos)" required>{{ old('shipping_address') }}</textarea>
                            @error('shipping_address') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                            <small class="text-gray-500 text-xs mt-1 block">Pastikan alamat yang dimasukkan sudah benar.</small>
                        </div>

                        <div class="mb-4">
                            <label class="font-semibold text-sm block mb-1.5">Catatan (opsional)</label>
                            <textarea name="notes" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none @error('notes') border-red-300 @enderror" rows="2" placeholder="Catatan untuk pesanan (misal: warna, ukuran, instruksi pengiriman)">{{ old('notes') }}</textarea>
                            @error('notes') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-6 py-3 rounded-lg text-base font-bold text-white bg-green-500">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            Konfirmasi Pesanan
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="md:col-span-5">
            <div class="bg-white rounded-xl shadow-sm">
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                    <h5 class="text-lg font-semibold">Ringkasan Pesanan</h5>
                </div>
                <div class="p-6">
                    <div class="max-h-72 overflow-y-auto">
                        @foreach($cartItems as $item)
                            <div class="flex items-center justify-between mb-2 pb-2 border-b border-gray-100">
                                <div>
                                    <span class="font-semibold text-sm">{{ $item->product->name }}</span>
                                    <span class="text-gray-500 block text-xs">x{{ $item->quantity }}</span>
                                </div>
                                <span class="font-semibold text-sm">Rp {{ number_format($item->product->effective_price * $item->quantity, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                    <hr class="my-4 border-gray-100">
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-bold">Total</span>
                        <span class="text-xl font-extrabold text-primary">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
