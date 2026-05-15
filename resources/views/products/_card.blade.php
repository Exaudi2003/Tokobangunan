<div class="card product-card-2 h-100">
    <div class="product-image-wrap">
        @if($product->image)
            <a href="{{ route('products.show', $product) }}">
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
            </a>
        @else
            <a href="{{ route('products.show', $product) }}">
                <div class="product-img-placeholder">Tidak Ada Gambar</div>
            </a>
        @endif
        <div class="product-badges">
            @if($product->has_discount)
                <span class="product-badge-modern" style="background:#dc3545;color:#fff;">DISKON</span>
            @endif
            @if($product->include_ppn)
                <span class="product-badge-modern" style="background:#17a2b8;color:#fff;">PPN</span>
            @endif
            @if($product->free_shipping)
                <span class="product-badge-modern" style="background:#28a745;color:#fff;">Gratis Ongkir</span>
            @endif
        </div>
        @auth
            <form action="{{ route('wishlist.store') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="submit" class="product-wishlist-btn-2" title="Simpan ke Wishlist">&#9825;</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="product-wishlist-btn-2" title="Login untuk simpan ke Wishlist">&#9825;</a>
        @endauth
    </div>
    <div class="card-body flex flex-col">
        @if($product->brand)
            <div class="product-brand-2">{{ $product->brand }}</div>
        @endif
        <div class="product-category-2">{{ $product->category->name ?? '-' }}</div>
        <a href="{{ route('products.show', $product) }}" class="product-name-2">{{ $product->name }}</a>
        <div class="mt-auto">
            <div class="product-price-row-2">
                @if($product->has_discount)
                    <span class="price-discount">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</span>
                    <span class="price-old">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                @else
                    <span class="price-current">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                @endif
            </div>
            <div class="flex items-center gap-1.5 mt-1">
                <span class="product-stock-2 {{ $product->stock > 5 ? 'stock-ok' : ($product->stock > 0 ? 'stock-low' : 'stock-out') }}">
                    @if($product->stock > 5)
                        &#10003; Stok {{ $product->stock }}
                    @elseif($product->stock > 0)
                        &#9888; Sisa {{ $product->stock }}
                    @else
                        &#10007; Stok Habis
                    @endif
                </span>
            </div>
            <div class="mt-3">
                @if($product->stock > 0)
                    @auth
                        @unless(Auth::user()->isAdmin())
                        <form action="{{ route('cart.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn btn-success btn-sm btn-block">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                                Tambah ke Keranjang
                            </button>
                        </form>
                        @endunless
                    @else
                    <a href="{{ route('login') }}" class="btn btn-success btn-sm btn-block">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                        Login untuk Membeli
                    </a>
                    @endauth
                @else
                    <button class="btn btn-sm btn-block" style="background:#f3f4f6;color:#9ca3af;cursor:not-allowed" disabled>Stok Habis</button>
                @endif
            </div>
        </div>
    </div>
</div>
