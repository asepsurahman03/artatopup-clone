@extends('layouts.app')

@section('title', 'Daftar Akun | ' . ($siteSettings['judul'] ?? 'Artatopup'))

@section('content')
@php
    $loc = $currentLocale ?? 'id';
    $bgAuth = $siteSettings['bg_auth'] ?? 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:caren/p/046a2deab87b24dfa8e1c8a4d3be2b87.png';
    $authArt = $siteSettings['auth_image'] ?? 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:caren/p/authimage.png';
@endphp

<div class="relative min-h-[85vh] flex items-center justify-center py-12 px-4 overflow-hidden">
    <img src="{{ $bgAuth }}" alt="" class="absolute inset-0 w-full h-full object-cover pointer-events-none select-none">
    <div class="absolute inset-0 bg-[#13161c]/45 backdrop-blur-[2px] pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-4xl rounded-3xl bg-[#1a222c]/75 backdrop-blur-xl border border-white/10 shadow-2xl p-5 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-7 items-center">
        {{-- Left MLBB Pharsa Artwork --}}
        <div class="lg:col-span-6 hidden lg:block">
            <div class="rounded-2xl overflow-hidden shadow-xl border border-white/10 aspect-[4/3]">
                <img src="{{ $authArt }}" alt="Artatopup Register" class="w-full h-full object-cover">
            </div>
        </div>

        {{-- Right Register Form (Exact 5 inputs matching Artatopup) --}}
        <div class="lg:col-span-6 space-y-5" x-data="{ showPass: false, showConfirm: false }">
            <div class="text-center space-y-1.5">
                <a href="{{ url('/' . $loc) }}" class="inline-block">
                    <img
                        src="{{ $siteSettings['logo'] ?? 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:artatopup/p/1767596360_e2cfd1d9.webp' }}"
                        alt="Artatopup"
                        class="h-8 mx-auto object-contain"
                    >
                </a>
                <h1 class="text-xl font-extrabold text-white pt-1">Nice Move!</h1>
                <p class="text-xs text-gray-200">Isi semua form dengan data yang benar</p>
            </div>

            @if($errors->any())
                <div class="rounded-xl bg-red-500/15 border border-red-500/30 p-3 text-xs text-red-200 space-y-1">
                    @foreach($errors->all() as $err)
                        <div>&bull; {{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('auth.register.submit', ['locale' => $loc]) }}" class="space-y-3">
                @csrf
                <div class="flex items-center gap-3 h-11 rounded-xl bg-[#13161c]/85 border border-[#313c4c] px-3.5 focus-within:border-[#2979FF]">
                    <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="2"/><circle cx="12" cy="10" r="3"/><path d="M7 18c1.2-2 3-3 5-3s3.8 1 5 3"/></svg>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Masukkan nama lengkap Anda" class="w-full bg-transparent text-xs text-white placeholder-gray-400 focus:outline-none">
                </div>

                <div class="flex items-center gap-3 h-11 rounded-xl bg-[#13161c]/85 border border-[#313c4c] px-3.5 focus-within:border-[#2979FF]">
                    <img src="https://flagcdn.com/w40/id.png" alt="ID" class="w-5 h-3.5 object-cover rounded-[2px] shrink-0">
                    <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="Masukkan nomor telepon Anda" class="w-full bg-transparent text-xs text-white placeholder-gray-400 focus:outline-none">
                </div>

                <div class="flex items-center gap-3 h-11 rounded-xl bg-[#13161c]/85 border border-[#313c4c] px-3.5 focus-within:border-[#2979FF]">
                    <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="Masukkan email Anda" class="w-full bg-transparent text-xs text-white placeholder-gray-400 focus:outline-none">
                </div>

                <div class="flex items-center gap-3 h-11 rounded-xl bg-[#13161c]/85 border border-[#313c4c] px-3.5 focus-within:border-[#2979FF]">
                    <span class="text-gray-400 text-xs font-mono shrink-0">|**</span>
                    <input :type="showPass ? 'text' : 'password'" name="password" required placeholder="Masukkan password Anda" class="w-full bg-transparent text-xs text-white placeholder-gray-400 focus:outline-none">
                    <button type="button" @click="showPass = !showPass" class="text-gray-400 hover:text-white cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </button>
                </div>

                <div class="flex items-center gap-3 h-11 rounded-xl bg-[#13161c]/85 border border-[#313c4c] px-3.5 focus-within:border-[#2979FF]">
                    <span class="text-gray-400 text-xs font-mono shrink-0">|**</span>
                    <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation" required placeholder="Masukkan konfirmasi password Anda" class="w-full bg-transparent text-xs text-white placeholder-gray-400 focus:outline-none">
                    <button type="button" @click="showConfirm = !showConfirm" class="text-gray-400 hover:text-white cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </button>
                </div>

                <button
                    type="submit"
                    class="w-full h-11 rounded-xl bg-[#2979FF] hover:bg-blue-500 text-white text-xs sm:text-sm font-bold shadow-lg shadow-[#2979FF]/30 transition mt-2 cursor-pointer"
                >
                    Daftar
                </button>
            </form>

            <div class="text-center text-xs text-gray-300">
                Sudah punya akun?
                <a href="{{ url('/' . $loc . '/auth/login') }}" class="font-bold text-[#2979FF] hover:underline">Masuk</a>
            </div>
        </div>
    </div>
</div>
@endsection
