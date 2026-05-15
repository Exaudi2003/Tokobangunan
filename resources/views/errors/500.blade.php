@extends('layouts.app')

@section('title', '500 - Terjadi Kesalahan - ' . config('app.name'))

@section('content')
<div class="min-h-[60vh] flex items-center justify-center px-4">
    <div class="text-center">
        <h1 class="text-7xl font-bold text-gray-200 mb-4">500</h1>
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Terjadi Kesalahan</h2>
        <p class="text-gray-500 mb-6">Maaf, terjadi kesalahan pada server. Silakan coba beberapa saat lagi.</p>
        <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-bold text-white bg-primary">Kembali ke Beranda</a>
    </div>
</div>
@endsection
