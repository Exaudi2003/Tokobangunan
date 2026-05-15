@extends('layouts.app')

@section('title', config('app.name') . ' - Supplier Bahan Bangunan Terpercaya')

@section('meta')
<meta name="description" content="Toko Bangunan - Supplier terpercaya bahan bangunan. Kualitas terbaik, harga bersaing, pengiriman cepat ke seluruh Indonesia.">
<meta name="keywords" content="bahan bangunan, material konstruksi, toko bangunan, semen, pasir, batu bata, besi, cat">
@endsection

@section('content')
<div class="hero-root">
    <div class="hero-bg-pattern" style="background:radial-gradient(circle at 20% 50%,rgba(255,255,255,0.05) 0%,transparent 50%),radial-gradient(circle at 80% 50%,rgba(211,84,0,0.1) 0%,transparent 50%)"></div>
    <div class="hero-fade"></div>
    <div class="hero-content">
        <div class="hero-badge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            Supplier Bahan Bangunan Terpercaya
        </div>
        <h1 class="hero-title">
            Bangun Impianmu<br>
            <span class="hero-title-highlight">dengan Material Berkualitas</span>
        </h1>
        <p class="hero-subtitle">Temukan berbagai kebutuhan bahan bangunan dengan harga terbaik dan pengiriman ke seluruh Indonesia</p>
        <form action="{{ route('home') }}" method="GET" class="hero-search">
            <input type="text" name="search" placeholder="Cari produk bangunan..." value="{{ request('search') }}" class="hero-search-input">
            <button type="submit" class="btn btn-md btn-primary">Cari Produk</button>
        </form>
        <div class="hero-stats">
            <div class="text-center">
                <div class="hero-stat-value">{{ number_format($homeStats['products_count']) }}+</div>
                <div class="hero-stat-label">Produk</div>
            </div>
            <div class="text-center">
                <div class="hero-stat-value">{{ number_format($homeStats['categories_count']) }}</div>
                <div class="hero-stat-label">Kategori</div>
            </div>
            <div class="text-center">
                <div class="hero-stat-value">{{ number_format($homeStats['transactions_count']) }}+</div>
                <div class="hero-stat-label">Pesanan</div>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20">
    <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3 sm:gap-4">
        @php
            $icons = ['🔨','🔧','⚙️','🏗️','🧱','🪚','📐','🛠️','🔩','🚧','🧰','🏠'];
            $colors = ['#e74c3c','#3498db','#2ecc71','#f39c12','#9b59b6','#1abc9c','#e67e22','#2980b9','#27ae60','#d35400','#8e44ad','#16a085'];
        @endphp
        @foreach($navCategories as $cat)
            @php $idx = $loop->index % count($icons); @endphp
            <a href="{{ route('categories.show', $cat->slug) }}" class="card-base card-elevate flex flex-col items-center gap-2 p-4 sm:p-5 relative overflow-hidden group">
                <div class="absolute top-0 left-0 right-0 h-0.5 bg-gradient-to-r from-primary to-orange-400 scale-x-0 group-hover:scale-x-100 transition-transform origin-left"></div>
                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl flex items-center justify-center text-xl sm:text-2xl transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-6" style="background:{{ $colors[$idx] }}15;color:{{ $colors[$idx] }};">
                    {{ $icons[$idx] }}
                </div>
                <div class="text-center">
                    <div class="text-xs sm:text-sm font-semibold text-gray-800">{{ $cat->name }}</div>
                    <div class="text-[10px] sm:text-xs text-gray-400 mt-0.5">{{ $cat->products_count }} produk</div>
                </div>
            </a>
        @endforeach
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="flex items-center gap-4 mb-6">
        <h3 class="flex items-center gap-1.5 text-xl font-extrabold text-gray-800 whitespace-nowrap">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            Produk Terbaru
        </h3>
        <div class="flex-1 h-0.5 bg-gradient-to-r from-gray-200 to-transparent"></div>
        <select name="sort" class="form-select w-auto" onchange="window.location='{{ route('home') }}?sort='+this.value">
            <option value="">Terbaru</option>
            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama A-Z</option>
            <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Nama Z-A</option>
        </select>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5">
        @forelse($products as $product)
            @include('products._card')
        @empty
            <div class="col-span-full text-center py-12">
                <div class="text-5xl mb-4 text-gray-300">
                    <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="mx-auto text-gray-300"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                </div>
                <h5 class="text-lg font-bold text-gray-700 mb-1">Produk Tidak Ditemukan</h5>
                <p class="text-sm text-gray-400">Coba kata kunci atau kategori lain.</p>
            </div>
        @endforelse
    </div>

    <div class="pagination-wrap">
        {{ $products->links() }}
    </div>
</div>
@endsection
