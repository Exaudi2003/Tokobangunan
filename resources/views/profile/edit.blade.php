@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">Profil Saya</h2>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm mb-4">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <div class="bg-white rounded-xl shadow-sm">
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                    <h5 class="text-lg font-semibold flex items-center gap-1.5">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        Edit Profil
                    </h5>
                </div>
                <div class="p-6">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf @method('PUT')
                        <div class="mb-4">
                            <label class="font-semibold text-sm block mb-1.5">Nama</label>
                            <input type="text" name="name" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none @error('name') border-red-300 @enderror" value="{{ old('name', auth()->user()->name) }}" required>
                            @error('name') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="font-semibold text-sm block mb-1.5">Email</label>
                            <input type="email" name="email" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none @error('email') border-red-300 @enderror" value="{{ old('email', auth()->user()->email) }}" required>
                            @error('email') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="font-semibold text-sm block mb-1.5">No. Telepon</label>
                            <input type="text" name="phone" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none @error('phone') border-red-300 @enderror" value="{{ old('phone', auth()->user()->phone) }}" placeholder="Nomor telepon (opsional)">
                            @error('phone') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                        </div>
                        <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-bold text-white bg-primary">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div>
            <div class="bg-white rounded-xl shadow-sm">
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                    <h5 class="text-lg font-semibold flex items-center gap-1.5">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        Ganti Password
                    </h5>
                </div>
                <div class="p-6">
                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf @method('PUT')
                        <div class="mb-4">
                            <label class="font-semibold text-sm block mb-1.5">Password Saat Ini</label>
                            <input type="password" name="current_password" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none @error('current_password') border-red-300 @enderror" placeholder="Password saat ini" required>
                            @error('current_password') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="font-semibold text-sm block mb-1.5">Password Baru</label>
                            <input type="password" name="password" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none @error('password') border-red-300 @enderror" placeholder="Password baru (min. 8 karakter)" required>
                            @error('password') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-4">
                            <input type="password" name="password_confirmation" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none" placeholder="Konfirmasi password baru" required>
                        </div>
                        <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-bold text-white bg-yellow-500">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            Update Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
