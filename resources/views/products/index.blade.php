@extends('layouts.app')

@section('title', 'Semua Produk - ' . config('app.name'))

@section('meta')
<meta name="description" content="Katalog lengkap produk bahan bangunan. Temukan semen, pasir, batu bata, besi, cat, dan berbagai material konstruksi lainnya.">
<meta name="keywords" content="bahan bangunan, material konstruksi, katalog bangunan, toko bangunan online">
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">Semua Produk</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
        <aside class="md:col-span-3">
            <div class="bg-white rounded-xl shadow-sm p-4">
                <h5 class="font-bold text-gray-800 mb-3">Kategori</h5>
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('products.index') }}" class="flex items-center justify-between px-3 py-2 rounded-lg text-sm @if(!request('category')) bg-primary text-white @else text-gray-600 hover:bg-gray-100 @endif transition-colors">
                            <span>Semua Produk</span>
                            <span class="text-xs font-semibold">{{ $products->total() }}</span>
                        </a>
                    </li>
                    @foreach($categories as $cat)
                        <li>
                            <a href="{{ route('products.index', ['category' => $cat->id] + request()->except('category')) }}" class="flex items-center justify-between px-3 py-2 rounded-lg text-sm @if(request('category') == $cat->id) bg-primary text-white @else text-gray-600 hover:bg-gray-100 @endif transition-colors">
                                <span>{{ $cat->name }}</span>
                                <span class="text-xs font-semibold">{{ $cat->products_count }}</span>
                            </a>
                        </li>
                        @foreach($cat->children as $child)
                            <li>
                                <a href="{{ route('products.index', ['category' => $child->id] + request()->except('category')) }}" class="flex items-center justify-between px-3 py-2 rounded-lg text-sm pl-8 @if(request('category') == $child->id) bg-primary text-white @else text-gray-600 hover:bg-gray-100 @endif transition-colors">
                                    <span>{{ $child->name }}</span>
                                    <span class="text-xs font-semibold">{{ $child->products_count ?? 0 }}</span>
                                </a>
                            </li>
                        @endforeach
                    @endforeach
                </ul>
            </div>
        </aside>

        <div class="md:col-span-9">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
                <p class="text-gray-400 text-sm mb-0">
                    Menampilkan {{ $products->firstItem() }}&ndash;{{ $products->lastItem() }} dari {{ $products->total() }} produk
                    @if(request('search'))
                        untuk "{{ request('search') }}"
                    @endif
                </p>
                <form method="GET" class="flex items-center gap-2 w-full sm:w-auto">
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <select name="sort" class="form-select w-full sm:w-auto" onchange="this.form.submit()">
                        <option value="">Urutkan: Terbaru</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama (A-Z)</option>
                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Nama (Z-A)</option>
                    </select>
                </form>
            </div>

            @if($products->isEmpty())
                <div class="text-center py-12">
                    <div class="text-gray-300 mb-3">
                        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="inline-block"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    </div>
                    <h5 class="font-bold text-gray-600 mb-1">Produk Tidak Ditemukan</h5>
                    <p class="text-gray-400">Coba kata kunci atau kategori lain.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                    @foreach($products as $product)
                        @include('products._card')
                    @endforeach
                </div>

                <div class="pagination-wrap mt-6">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection