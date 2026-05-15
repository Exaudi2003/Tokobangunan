@extends('layouts.app')

@section('title', $category->name . ' - ' . config('app.name'))

@section('meta')
<meta name="description" content="Kategori {{ $category->name }} - Temukan berbagai produk bahan bangunan di {{ config('app.name') }}.">
<meta name="keywords" content="{{ $category->name }}, bahan bangunan, {{ config('app.name') }}">
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <nav class="breadcrumb">
        <div class="breadcrumb-item">
            <a href="{{ url('/') }}" class="breadcrumb-link">Beranda</a>
        </div>
        <div class="breadcrumb-item">
            <svg class="breadcrumb-sep" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <a href="{{ url('/') }}" class="breadcrumb-link">Kategori</a>
        </div>
        <div class="breadcrumb-item">
            <svg class="breadcrumb-sep" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            <span class="breadcrumb-current">{{ $category->name }}</span>
        </div>
    </nav>

    <div class="flex items-center justify-between mb-4">
        <h2 class="text-2xl font-extrabold text-secondary">{{ $category->name }}</h2>
        <button class="btn btn-sm btn-secondary" onclick="navigator.clipboard?.writeText(window.location.href)">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
            Bagikan Halaman
        </button>
    </div>

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
        <p class="text-gray-400 text-sm mb-0">
            Menampilkan {{ $products->firstItem() }}&ndash;{{ $products->lastItem() }} dari {{ $products->total() }} produk dari "{{ $category->name }}"
        </p>
        <form action="{{ route('categories.show', $category->slug) }}" method="GET" class="w-full sm:w-auto">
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
            <p class="text-gray-400">Belum ada produk di kategori ini.</p>
        </div>
    @else
        <div class="flex flex-wrap -mx-3">
            @forelse($products as $product)
                <div class="w-full sm:w-1/2 md:w-1/3 px-3 mb-4">
                    @include('products._card', ['product' => $product])
                </div>
            @empty
                <div class="w-full px-3">
                    <div class="text-center py-12">
                        <div class="text-gray-300 mb-3">
                            <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="inline-block"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                        </div>
                        <h5 class="font-bold text-gray-600 mb-1">Produk Tidak Ditemukan</h5>
                        <p class="text-gray-400">Belum ada produk di kategori ini.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="pagination-wrap">
            {{ $products->links() }}
        </div>
    @endif

    @if($navCategories->count() > 1)
        <div class="mt-8">
            <h4 class="font-bold text-gray-800 text-lg mb-4">Kategori Lainnya</h4>
            <div class="flex flex-wrap -mx-3">
                @foreach($navCategories as $cat)
                    <div class="w-1/2 md:w-1/4 px-3 mb-3">
                        <a href="{{ route('categories.show', $cat->slug) }}" class="card-base card-elevate h-full p-4 text-center {{ $cat->id === $category->id ? 'ring-2 ring-primary' : '' }}">
                            <div class="text-gray-400 mb-2">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="inline-block"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                            </div>
                            <h6 class="font-semibold text-gray-800 mb-1">{{ $cat->name }}</h6>
                            <small class="text-gray-400">{{ $cat->products_count }} produk</small>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if($category->description)
        <div class="page-card mt-8">
            <div class="card-body-base">
                <h5 class="font-bold text-gray-800 mb-3">Tentang {{ $category->name }}</h5>
                <div class="text-gray-500 leading-relaxed text-sm">
                    {{ $category->description }}
                </div>
            </div>
        </div>
    @endif

    <div class="page-card mt-4">
        <div class="card-body-base">
            <h5 class="font-bold text-gray-800 mb-3">Pertanyaan Yang Sering Ditanyakan</h5>
            <div class="accordion" id="faqAccordion">
                <div class="mb-2 border border-gray-200 rounded-lg overflow-hidden">
                    <div class="cursor-pointer bg-white px-4 py-3 flex items-center justify-between" id="faq1" data-toggle="collapse" data-target="#faqCollapse1">
                        <h6 class="font-semibold text-gray-800 mb-0">Bagaimana cara membeli produk ini?</h6>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                    </div>
                    <div id="faqCollapse1" class="collapse" data-parent="#faqAccordion">
                        <div class="px-4 py-3 text-gray-500 text-sm border-t border-gray-100">
                            Tambahkan produk ke keranjang, lalu lanjutkan ke checkout. Isi data pengiriman dan lakukan pembayaran. Setelah pembayaran dikonfirmasi, pesanan akan diproses.
                        </div>
                    </div>
                </div>
                <div class="mb-2 border border-gray-200 rounded-lg overflow-hidden">
                    <div class="cursor-pointer bg-white px-4 py-3 flex items-center justify-between" id="faq2" data-toggle="collapse" data-target="#faqCollapse2">
                        <h6 class="font-semibold text-gray-800 mb-0">Apakah tersedia pengiriman ke seluruh Indonesia?</h6>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                    </div>
                    <div id="faqCollapse2" class="collapse" data-parent="#faqAccordion">
                        <div class="px-4 py-3 text-gray-500 text-sm border-t border-gray-100">
                            Ya, kami melayani pengiriman ke seluruh wilayah Indonesia. Biaya pengiriman tergantung pada lokasi tujuan dan berat produk.
                        </div>
                    </div>
                </div>
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    <div class="cursor-pointer bg-white px-4 py-3 flex items-center justify-between" id="faq3" data-toggle="collapse" data-target="#faqCollapse3">
                        <h6 class="font-semibold text-gray-800 mb-0">Apakah harga sudah termasuk PPN?</h6>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                    </div>
                    <div id="faqCollapse3" class="collapse" data-parent="#faqAccordion">
                        <div class="px-4 py-3 text-gray-500 text-sm border-t border-gray-100">
                            Untuk produk yang memiliki label "Sudah Termasuk PPN", harga yang tertera sudah termasuk Pajak Pertambahan Nilai (PPN).
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
