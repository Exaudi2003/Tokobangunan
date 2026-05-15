@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-purple-500 via-purple-600 to-pink-500 relative overflow-hidden px-4 sm:px-6">
    <div class="w-full max-w-sm bg-white opacity-95 backdrop-blur-xl rounded-2xl shadow-2xl border border-white border-opacity-20 relative z-10 overflow-hidden">
        <div class="bg-gradient-to-r from-purple-500 to-pink-500 px-6 pt-8 pb-6 text-center">
            <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-white bg-opacity-20 backdrop-blur inline-flex items-center justify-center">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="align-middle"><path d="M2 22L12 2l10 20H2z"/><path d="M12 2v20"/></svg>
            </div>
            <h4 class="text-white text-lg font-extrabold mb-1">{{ config('app.name', 'Toko Bangunan') }}</h4>
            <p class="text-white text-opacity-70 text-sm">Masuk ke akun Anda</p>
        </div>

        <div class="p-6">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Alamat Email') }}</label>
                    <div class="relative">
                        <svg class="absolute left-3 inset-y-0 my-auto w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <input id="email" type="email" class="w-full pl-9 pr-3 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:bg-white focus:border-purple-400 focus:ring-2 focus:ring-purple-200 outline-none transition-all @error('email') border-red-300 bg-red-50 @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="admin@toko.com">
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">{{ __('Password') }}</label>
                    <div class="relative">
                        <svg class="absolute left-3 inset-y-0 my-auto w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input id="password" type="password" class="w-full pl-9 pr-3 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:bg-white focus:border-purple-400 focus:ring-2 focus:ring-purple-200 outline-none transition-all @error('password') border-red-300 bg-red-50 @enderror" name="password" required autocomplete="current-password" placeholder="Masukkan password">
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center mb-4">
                    <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded border-gray-300 text-purple-600 focus:ring-purple-400" {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember" class="ml-2 text-sm text-gray-500 cursor-pointer">{{ __('Ingat Saya') }}</label>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-purple-500 to-pink-500 text-white font-bold text-sm shadow-lg hover:shadow-xl hover:from-purple-600 hover:to-pink-600 transition-all active:scale-[0.98]">
                    {{ __('Masuk') }}
                </button>

                @if (Route::has('password.request'))
                    <div class="text-center mt-3">
                        <a href="{{ route('password.request') }}" class="text-xs text-gray-400 hover:text-purple-600 transition-colors">{{ __('Lupa Password?') }}</a>
                    </div>
                @endif

                @if (Route::has('register'))
                    <div class="text-center mt-4 pt-3 border-t border-gray-100">
                        <span class="text-sm text-gray-400">Belum punya akun?</span>
                        <a href="{{ route('register') }}" class="text-sm font-bold text-purple-600 hover:text-purple-700 ml-1 transition-colors">Daftar Sekarang</a>
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection
