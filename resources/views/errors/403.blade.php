@extends('layouts.app')

@section('title', '403 - Akses Ditolak - ' . config('app.name'))

@section('content')
<div class="min-h-[60vh] flex items-center justify-center px-4">
    <div class="text-center">
        <h1 class="text-7xl font-bold text-gray-200 mb-4">403</h1>
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Akses Ditolak</h2>
        <p class="text-gray-500 mb-6">Anda tidak memiliki izin untuk mengakses halaman ini.</p>
        <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-bold text-white bg-primary">Kembali ke Beranda</a>
    </div>
</div>
@endsection
