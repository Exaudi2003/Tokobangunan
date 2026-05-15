<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Toko Bangunan'))</title>
    @hasSection('meta')
        @yield('meta')
    @else
        <meta name="description" content="Toko Bangunan - Supplier terpercaya bahan bangunan. Kualitas terbaik, harga bersaing, pengiriman cepat ke seluruh Indonesia.">
        <meta name="keywords" content="bahan bangunan, material, konstruksi, toko bangunan, semen, pasir, batu bata, besi">
    @endif
    <script src="{{ asset('js/app.js') }}" defer></script>
    <link href="{{ asset('css/tailwind.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-50 text-secondary-500 text-[0.95rem] leading-relaxed">
    <div id="app" class="min-h-screen flex flex-col">
        <nav class="navbar-root">
            <div class="navbar-inner">
                <div class="navbar-flex">
                    <a href="{{ url('/') }}" class="navbar-logo">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 22L12 2l10 20H2z"/><path d="M12 2v20"/></svg>
                        <span>{{ config('app.name', 'Toko Bangunan') }}</span>
                    </a>

                    <div class="navbar-links">
                        <a href="{{ route('products.index') }}" class="nav-link">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="nav-link-icon"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                            Produk
                        </a>
                        <div class="dropdown">
                            <button class="dropdown-toggle nav-link" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="nav-link-icon"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                                Kategori
                            </button>
                            <div class="dropdown-menu border border-gray-100 rounded-xl shadow-lg py-1.5 mt-2" style="min-width:220px">
                                @foreach($navCategories as $navCat)
                                    <a class="dropdown-item flex items-center justify-between px-4 py-2 text-sm text-gray-600 hover:text-primary hover:bg-gray-50 transition-colors" href="{{ route('categories.show', $navCat->slug) }}">
                                        {{ $navCat->name }}
                                        <span class="badge badge-gray">{{ $navCat->products_count }}</span>
                                    </a>
                                @endforeach
                                @if($navCategories->isEmpty())
                                    <span class="dropdown-item text-gray-400 px-4 py-2 text-sm block">Belum ada kategori</span>
                                @endif
                            </div>
                        </div>

                        @auth
                            @if(Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="nav-link">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="nav-link-icon"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                                    Admin Panel
                                </a>
                                <a href="{{ route('admin.products.index') }}" class="nav-link">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="nav-link-icon"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                                    Produk
                                </a>
                                <a href="{{ route('admin.transactions.index') }}" class="nav-link">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="nav-link-icon"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                    Pesanan
                                    @if($pendingOrders > 0)
                                        <span class="nav-notif-badge ml-1.5">{{ $pendingOrders }}</span>
                                    @endif
                                </a>
                            @else
                                <a href="{{ route('transactions.index') }}" class="nav-link">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="nav-link-icon"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                    Pesanan Saya
                                </a>
                                <a href="{{ route('wishlist.index') }}" class="nav-link">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="nav-link-icon"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                    Wishlist
                                </a>
                            @endif
                        @endauth
                    </div>

                    <div class="nav-right">
                        @guest
                            <a href="{{ route('login') }}" class="btn btn-sm btn-secondary hidden sm:inline-flex">{{ __('Login') }}</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-sm btn-primary hidden sm:inline-flex">{{ __('Register') }}</a>
                            @endif
                        @else
                            @if(!Auth::user()->isAdmin())
                                <a href="{{ route('cart.index') }}" class="nav-cart-btn" title="Keranjang">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                                </a>
                            @endif
                            <div class="dropdown">
                                <button class="dropdown-toggle nav-link" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span class="nav-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                                    <span class="hidden sm:inline ml-1.5">{{ Auth::user()->name }}</span>
                                </button>
                                <div class="dropdown-menu border border-gray-100 rounded-xl shadow-lg py-1.5 mt-2" style="min-width:220px">
                                    <div class="px-4 py-2 text-xs text-gray-400 uppercase tracking-wider font-semibold">{{ Auth::user()->email }}</div>
                                    @if(!Auth::user()->isAdmin())
                                        <a class="dropdown-item flex items-center px-4 py-2 text-sm text-gray-600 hover:text-primary hover:bg-gray-50 transition-colors" href="{{ route('profile.edit') }}">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 flex-shrink-0"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                            Profil Saya
                                        </a>
                                        <a class="dropdown-item flex items-center px-4 py-2 text-sm text-gray-600 hover:text-primary hover:bg-gray-50 transition-colors" href="{{ route('transactions.index') }}">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 flex-shrink-0"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                            Pesanan Saya
                                        </a>
                                        <a class="dropdown-item flex items-center px-4 py-2 text-sm text-gray-600 hover:text-primary hover:bg-gray-50 transition-colors" href="{{ route('wishlist.index') }}">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 flex-shrink-0"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                            Wishlist
                                        </a>
                                        <div class="border-t border-gray-100 my-1"></div>
                                        <a class="dropdown-item flex items-center px-4 py-2 text-sm text-gray-600 hover:text-primary hover:bg-gray-50 transition-colors" href="{{ route('cart.index') }}">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 flex-shrink-0"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                                            Keranjang Belanja
                                        </a>
                                    @endif
                                    @if(Auth::user()->isAdmin())
                                        <div class="px-4 py-2 text-xs text-gray-400 uppercase tracking-wider font-semibold">Admin</div>
                                        <a class="dropdown-item flex items-center px-4 py-2 text-sm text-gray-600 hover:text-primary hover:bg-gray-50 transition-colors" href="{{ route('admin.dashboard') }}">Dashboard</a>
                                        <a class="dropdown-item flex items-center px-4 py-2 text-sm text-gray-600 hover:text-primary hover:bg-gray-50 transition-colors" href="{{ route('admin.categories.index') }}">Kategori</a>
                                        <a class="dropdown-item flex items-center px-4 py-2 text-sm text-gray-600 hover:text-primary hover:bg-gray-50 transition-colors" href="{{ route('admin.products.index') }}">Produk</a>
                                        <a class="dropdown-item flex items-center px-4 py-2 text-sm text-gray-600 hover:text-primary hover:bg-gray-50 transition-colors" href="{{ route('admin.transactions.index') }}">Pesanan
                                            @if($pendingOrders > 0)
                                                <span class="nav-notif-badge ml-auto">{{ $pendingOrders }}</span>
                                            @endif
                                        </a>
                                        <a class="dropdown-item flex items-center px-4 py-2 text-sm text-gray-600 hover:text-primary hover:bg-gray-50 transition-colors" href="{{ route('admin.reports.index') }}">Laporan</a>
                                        <div class="border-t border-gray-100 my-1"></div>
                                    @endif
                                    <a class="dropdown-item flex items-center px-4 py-2 text-sm text-red-500 hover:bg-red-50 transition-colors" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 flex-shrink-0"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                        {{ __('Logout') }}
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                                </div>
                            </div>
                        @endguest
                        <button class="nav-mobile-toggle" type="button" data-toggle="collapse" data-target="#mobileMenu">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="collapse nav-mobile-menu" id="mobileMenu">
                <div class="nav-mobile-inner">
                    <div class="dropdown">
                        <button class="dropdown-toggle nav-mobile-link" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                            Kategori
                        </button>
                        <div class="dropdown-menu border border-gray-100 rounded-xl shadow-lg py-1.5 mt-1 relative" style="min-width:200px">
                            @foreach($navCategories as $mobCat)
                                <a class="dropdown-item flex items-center justify-between px-4 py-2 text-sm text-gray-600 hover:text-primary hover:bg-gray-50" href="{{ route('categories.show', $mobCat->slug) }}">
                                    {{ $mobCat->name }}
                                    <span class="badge badge-gray">{{ $mobCat->products_count }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="nav-mobile-link">Admin Panel</a>
                            <a href="{{ route('admin.products.index') }}" class="nav-mobile-link">Produk</a>
                            <a href="{{ route('admin.transactions.index') }}" class="nav-mobile-link">Pesanan
                                @if($pendingOrders > 0)
                                    <span class="nav-notif-badge ml-2">{{ $pendingOrders }}</span>
                                @endif
                            </a>
                        @else
                            <a href="{{ route('transactions.index') }}" class="nav-mobile-link">Pesanan Saya</a>
                            <a href="{{ route('wishlist.index') }}" class="nav-mobile-link">Wishlist</a>
                            <a href="{{ route('cart.index') }}" class="nav-mobile-link">Keranjang</a>
                        @endif
                        <hr class="my-2 border-gray-100">
                        <a href="{{ route('profile.edit') }}" class="nav-mobile-link">Profil Saya</a>
                        <a href="{{ route('logout') }}" class="nav-mobile-link text-red-500 hover:bg-red-50"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                    @else
                        <hr class="my-2 border-gray-100">
                        <a href="{{ route('login') }}" class="nav-mobile-link font-semibold">{{ __('Login') }}</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="nav-mobile-link font-semibold text-primary">{{ __('Register') }}</a>
                        @endif
                    @endauth
                </div>
            </div>
        </nav>

        <main class="flex-1 animate-fade-in">
            @yield('content')
        </main>

        <footer class="footer-root">
            <div class="footer-accent"></div>
            <div class="footer-inner">
                <div class="footer-grid">
                    <div class="footer-col-full">
                        <div class="flex items-center space-x-2 text-lg font-extrabold text-white mb-4">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 22L12 2l10 20H2z"/><path d="M12 2v20"/></svg>
                            <span>{{ config('app.name', 'Toko Bangunan') }}</span>
                        </div>
                        <p class="footer-text mb-5">Supplier terpercaya untuk segala kebutuhan bahan bangunan Anda. Kualitas terbaik, harga bersaing, pengiriman cepat ke seluruh Indonesia.</p>
                        <div class="footer-social">
                            <a href="#" title="WhatsApp">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </a>
                            <a href="#" title="Facebook">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                            </a>
                            <a href="#" title="Instagram">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                            </a>
                            <a href="#" title="Email">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            </a>
                        </div>
                    </div>
                    <div>
                        <h6 class="footer-heading">Perusahaan</h6>
                        <ul class="footer-link-list">
                            <li><a href="{{ url('/') }}" class="footer-link">Beranda</a></li>
                            <li><a href="{{ url('/') }}" class="footer-link">Tentang Kami</a></li>
                            <li><a href="{{ url('/') }}" class="footer-link">Cara Belanja</a></li>
                            <li><a href="{{ url('/') }}" class="footer-link">Kebijakan Privasi</a></li>
                            <li><a href="{{ url('/') }}" class="footer-link">Syarat & Ketentuan</a></li>
                        </ul>
                    </div>
                    <div>
                        <h6 class="footer-heading">Layanan</h6>
                        <ul class="footer-link-list">
                            <li><a href="{{ url('/') }}" class="footer-link">Bantuan</a></li>
                            <li><a href="{{ url('/') }}" class="footer-link">Pengiriman</a></li>
                            <li><a href="{{ url('/') }}" class="footer-link">Retur Produk</a></li>
                            <li><a href="{{ url('/') }}" class="footer-link">Keluhan</a></li>
                        </ul>
                    </div>
                    <div>
                        <h6 class="footer-heading">Kontak</h6>
                        <ul class="footer-link-list">
                            <li class="flex items-start space-x-2.5 text-sm text-gray-400">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 text-primary flex-shrink-0"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <span>Jl. Contoh No. 123, Kota Anda</span>
                            </li>
                            <li class="flex items-start space-x-2.5 text-sm text-gray-400">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 text-primary flex-shrink-0"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                <span>(021) 1234-5678</span>
                            </li>
                            <li class="flex items-start space-x-2.5 text-sm text-gray-400">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 text-primary flex-shrink-0"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                <span>info@tokobangunan.com</span>
                            </li>
                            <li class="flex items-start space-x-2.5 text-sm text-gray-400">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 text-primary flex-shrink-0"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                <span>Sen–Sab, 08:00–17:00</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="footer-bottom">
                    <div class="footer-copyright">&copy; {{ date('Y') }} {{ config('app.name', 'Toko Bangunan') }}. All rights reserved.</div>
                    <div class="footer-payment">
                        <span class="footer-payment-item">BCA</span>
                        <span class="footer-payment-item">Mandiri</span>
                        <span class="footer-payment-item">BNI</span>
                        <span class="footer-payment-item">BRI</span>
                        <span class="footer-payment-item">GoPay</span>
                        <span class="footer-payment-item">OVO</span>
                        <span class="footer-payment-item">Dana</span>
                    </div>
                </div>
            </div>
        </footer>
    </div>
    @include('partials.ai-assistant')
    @stack('scripts')
</body>
</html>
