@extends('layouts.app')

@section('title', $product->name . ' - ' . config('app.name'))

@section('meta')
<meta name="description" content="{{ Str::limit(strip_tags($product->description), 160) }}">
<meta name="keywords" content="{{ $product->name }}, {{ $product->category->name ?? '' }}, bahan bangunan, {{ config('app.name') }}">
<meta property="og:title" content="{{ $product->name }}">
<meta property="og:description" content="{{ Str::limit(strip_tags($product->description), 160) }}">
@if($product->image)
<meta property="og:image" content="{{ asset($product->image) }}">
@endif
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="flex items-center text-sm text-gray-500 space-x-2">
            <li><a href="{{ route('home') }}" class="text-gray-500 hover:text-primary">Produk</a></li>
            <li class="flex items-center">
                <svg class="mx-2 text-gray-300" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                <span class="text-gray-800 font-medium">{{ $product->name }}</span>
            </li>
        </ol>
    </nav>

    @if(session('success'))
        <div class="px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm mb-4">{{ session('error') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-sm mb-4">
        <div class="p-4">
            <div class="flex flex-wrap -mx-3">
                <div class="w-full md:w-5/12 px-3 mb-4 md:mb-0">
                    @if($product->image)
                        <img src="{{ asset($product->image) }}" class="w-full rounded-xl" alt="{{ $product->name }}" style="max-height:400px; object-fit:cover;">
                    @else
                        <div class="bg-gray-100 flex items-center justify-center rounded-xl" style="height: 400px;">
                            <span class="text-lg text-gray-400 font-semibold">Tidak Ada Gambar</span>
                        </div>
                    @endif
                </div>
                <div class="w-full md:w-7/12 px-3">
                    <p class="text-gray-400 mb-1 text-xs font-semibold tracking-wider uppercase">{{ $product->category->name ?? '-' }}</p>
                    <h2 class="font-extrabold text-2xl text-secondary">{{ $product->name }}</h2>

                    <div class="mb-3">
                        @if($product->has_discount)
                            <span class="text-2xl font-extrabold text-red-500">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</span>
                            <span class="text-base text-gray-400 line-through ml-2">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            <span class="inline-flex items-center px-2 py-0.5 text-xs font-semibold rounded-full bg-red-100 text-red-600 ml-2">DISKON</span>
                        @else
                            <span class="text-2xl font-extrabold text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        @endif
                    </div>

                    <div class="mb-3">
                        @if($product->stock > 0)
                            <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="mr-1"><polyline points="20 6 9 17 4 12"/></svg>
                                Stok Tersedia: {{ $product->stock }}
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-600">Stok Habis</span>
                        @endif
                    </div>

                    @if($product->reviews_avg_rating)
                        <div class="mb-3 flex items-center">
                            <span class="star-rating">
                                @for($i = 1; $i <= 5; $i++)
                                    <span class="star {{ $i <= round($product->reviews_avg_rating) ? 'filled' : '' }}">★</span>
                                @endfor
                            </span>
                            <span class="text-gray-400 ml-1 text-sm">({{ $product->reviews_count }} ulasan)</span>
                        </div>
                    @endif

                    <div class="mb-4">
                        <h5 class="font-bold text-gray-800 mb-2">Deskripsi</h5>
                        <p class="text-gray-500 leading-relaxed">{{ $product->description ?? 'Tidak ada deskripsi.' }}</p>
                    </div>

                    @if($product->stock > 0)
                        @auth
                            @unless(Auth::user()->isAdmin())
                            <form action="{{ route('cart.store') }}" method="POST" class="mb-2">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <div class="flex items-center gap-2">
                                    <div class="w-20">
                                        <input type="number" name="quantity" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none" value="1" min="1" max="{{ $product->stock }}">
                                    </div>
                                    <button type="submit" class="flex-1 flex items-center justify-center gap-2 px-6 py-2.5 text-sm font-bold text-white bg-gradient-to-r from-green-500 to-green-600 rounded-lg hover:from-green-600 hover:to-green-700 transition-all shadow-sm hover:shadow-md active:scale-[0.98]">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                                        Tambah ke Keranjang
                                    </button>
                                </div>
                            </form>
                            @endunless
                        @else
                        <a href="{{ route('login') }}" class="flex items-center justify-center gap-2 px-6 py-2.5 text-sm font-bold text-white bg-gradient-to-r from-green-500 to-green-600 rounded-lg hover:from-green-600 hover:to-green-700 transition-all shadow-sm hover:shadow-md mb-2">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                            Login untuk Membeli
                        </a>
                        @endauth
                    @endif

                    @auth
                        @unless(Auth::user()->isAdmin())
                        <form action="{{ route('wishlist.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2 text-sm font-bold text-red-500 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition-all">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                Simpan ke Wishlist
                            </button>
                        </form>
                        @endunless
                    @else
                    <a href="{{ route('login') }}" class="w-full flex items-center justify-center gap-2 px-4 py-2 text-sm font-bold text-red-500 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition-all">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                        Login untuk Simpan
                    </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm mb-4">
        <div class="px-4 py-3 border-b border-gray-100">
            <h5 class="font-bold text-gray-800 mb-0">Ulasan Produk ({{ $product->reviews_count }})</h5>
        </div>
        <div class="p-4">
            @forelse($product->reviews as $review)
                <div class="mb-3 pb-3 border-b border-gray-100">
                    <div class="flex justify-between items-center mb-1">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs text-gray-500" style="background:linear-gradient(135deg,#e9ecef,#dee2e6);">
                                {{ strtoupper(substr($review->user->name, 0, 1)) }}
                            </div>
                            <strong class="text-sm">{{ $review->user->name }}</strong>
                            <span class="text-gray-400 text-xs">{{ $review->created_at->format('d/m/Y') }}</span>
                        </div>
                        <div class="star-rating">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="star {{ $i <= $review->rating ? 'filled' : '' }}" style="font-size:0.9rem;">★</span>
                            @endfor
                        </div>
                    </div>
                    @if($review->comment)
                        <p class="mb-0 text-gray-500 text-sm ml-10">{{ $review->comment }}</p>
                    @endif
                </div>
            @empty
                <div class="py-3">
                    <p class="text-gray-400 mb-0">Belum ada ulasan untuk produk ini.</p>
                </div>
            @endforelse
        </div>
    </div>

    @if($relatedProducts->isNotEmpty())
        <h4 class="font-bold text-gray-800 text-lg mb-4">Produk Terkait</h4>
        <div class="flex flex-wrap -mx-3">
            @foreach($relatedProducts as $related)
                <div class="w-full md:w-1/4 px-3 mb-4">
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden h-full">
                        @if($related->image)
                            <a href="{{ route('products.show', $related) }}">
                                <img src="{{ asset($related->image) }}" alt="{{ $related->name }}" class="w-full" style="height:150px;object-fit:cover;">
                            </a>
                        @else
                            <a href="{{ route('products.show', $related) }}">
                                <div class="bg-gray-100 flex items-center justify-center text-gray-400 text-sm" style="height:150px;">No Image</div>
                            </a>
                        @endif
                        <div class="p-3">
                            <a href="{{ route('products.show', $related) }}" class="text-sm font-semibold text-gray-800 hover:text-primary no-underline">{{ $related->name }}</a>
                            <div class="mt-2">
                                @if($related->has_discount)
                                    <span class="text-base font-bold text-red-500">Rp {{ number_format($related->discount_price, 0, ',', '.') }}</span>
                                    <span class="text-xs text-gray-400 line-through ml-1">Rp {{ number_format($related->price, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-base font-bold text-primary">Rp {{ number_format($related->price, 0, ',', '.') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
