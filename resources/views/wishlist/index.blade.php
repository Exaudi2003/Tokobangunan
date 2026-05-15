@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="page-header">
        <h2>Wishlist Saya</h2>
        <div class="page-actions">
            <a href="{{ route('home') }}" class="btn btn-outline-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:4px"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Belanja
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($wishlists->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">
                <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
            </div>
            <h5>Wishlist Kosong</h5>
            <p>Simpan produk favorit Anda di sini!</p>
            <a href="{{ route('home') }}" class="btn btn-primary">Jelajahi Produk</a>
        </div>
    @else
        <div class="row">
            @foreach($wishlists as $wish)
                <div class="col-md-4 mb-4">
                    <div class="card product-card h-100">
                        @if($wish->product->image)
                            <a href="{{ route('products.show', $wish->product) }}">
                                <img src="{{ asset($wish->product->image) }}" class="card-img-top product-img" alt="{{ $wish->product->name }}">
                            </a>
                        @else
                            <a href="{{ route('products.show', $wish->product) }}">
                                <div class="product-img-placeholder"><span>Tidak Ada Gambar</span></div>
                            </a>
                        @endif
                        @if($wish->product->has_discount)
                            <span class="badge badge-danger product-badge">DISKON</span>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <div class="product-category">{{ $wish->product->category->name ?? '-' }}</div>
                            <a href="{{ route('products.show', $wish->product) }}" class="product-name">{{ $wish->product->name }}</a>
                            <div class="mt-auto">
                                <div class="mb-2">
                                    @if($wish->product->has_discount)
                                        <span class="product-price-discount">Rp {{ number_format($wish->product->discount_price, 0, ',', '.') }}</span>
                                        <span class="product-price-old">Rp {{ number_format($wish->product->price, 0, ',', '.') }}</span>
                                    @else
                                        <span class="product-price">Rp {{ number_format($wish->product->price, 0, ',', '.') }}</span>
                                    @endif
                                </div>
                                <div class="d-flex">
                                    @if($wish->product->stock > 0)
                                        <form action="{{ route('cart.store') }}" method="POST" class="mr-2" style="flex:1;">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $wish->product->id }}">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="btn btn-success btn-sm btn-block">+ Keranjang</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('wishlist.destroy', $wish->product_id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                                        Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
