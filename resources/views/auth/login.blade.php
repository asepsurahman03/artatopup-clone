@extends('layouts.app')

@section('title', 'Masuk | ' . ($siteSettings['judul'] ?? 'Artatopup'))

@section('content')
@php
    $loc = $currentLocale ?? 'id';
    $bgAuth = $siteSettings['bg_auth'] ?? 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:caren/p/046a2deab87b24dfa8e1c8a4d3be2b87.png';
    $authArt = $siteSettings['auth_image'] ?? 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:caren/p/authimage.png';
@endphp

<div class="relative min-h-[82vh] flex items-center justify-center py-12 px-4 overflow-hidden">
    {{-- Full-Bleed Cosmic Background --}}
    <img src="{{ $bgAuth }}" alt="" class="absolute inset-0 w-full h-full object-cover pointer-events-none select-none">
    <div class="absolute inset-0 bg-[#13161c]/45 backdrop-blur-[2px] pointer-events-none"></div>

    {{-- Split-Screen Frosted Glass Container --}}
    <div class="relative z-10 w-full max-w-4xl rounded-3xl bg-[#1a222c]/75 backdrop-blur-xl border border-white/10 shadow-2xl p-5 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-7 items-center">
        {{-- Left MLBB Pharsa Artwork --}}
        <div class="lg:col-span-6 hidden lg:block">
            <div class="rounded-2xl overflow-hidden shadow-xl border border-white/10 aspect-[4/3]">
                <img src="{{ $authArt }}" alt="Artatopup Login" class="w-full h-full object-cover">
            </div>
        </div>

        {{-- Right Form --}}
        <div class="lg:col-span-6 space-y-5" x-data="{ showPass: false, identity: '{{ old('identity') }}', password: '' }">
            <div class="text-center space-y-2">
                <a href="{{ url('/' . $loc) }}" class="inline-block">
                    <img
                        src="{{ $siteSettings['logo'] ?? 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:artatopup/p/1767596360_e2cfd1d9.webp' }}"
                        alt="Artatopup"
                        class="h-8 mx-auto object-contain"
                    >
                </a>
                <h1 class="text-xl font-extrabold text-white pt-1">Selamat Datang Kembali</h1>
                <p class="text-xs text-gray-300">Top up game Anda di Artatopup</p>
            </div>

            <form method="POST" action="{{ route('auth.login.submit', ['locale' => $loc]) }}" class="space-y-3.5">
                @csrf
                <div class="flex items-center gap-3 h-11 rounded-xl bg-[#13161c]/85 border border-[#313c4c] px-3.5 focus-within:border-[#2979FF]">
                    <img src="https://flagcdn.com/w40/id.png" alt="ID" class="w-5 h-3.5 object-cover rounded-[2px] shrink-0">
                    <input
                        type="text"
                        name="identity"
                        x-model="identity"
                        required
                        placeholder="Masukkan nomor telepon atau email Anda"
                        class="w-full bg-transparent text-xs text-white placeholder-gray-400 focus:outline-none"
                    >
                </div>

                <div class="flex items-center gap-3 h-11 rounded-xl bg-[#13161c]/85 border border-[#313c4c] px-3.5 focus-within:border-[#2979FF]">
                    <span class="text-gray-400 text-xs font-mono shrink-0">|**</span>
                    <input
                        :type="showPass ? 'text' : 'password'"
                        name="password"
                        x-model="password"
                        required
                        placeholder="Masukkan password Anda"
                        class="w-full bg-transparent text-xs text-white placeholder-gray-400 focus:outline-none"
                    >
                    <button type="button" @click="showPass = !showPass" class="text-gray-400 hover:text-white cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </button>
                </div>

                <div class="flex items-center justify-between text-xs text-gray-300">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-gray-600 text-[#2979FF] focus:ring-0">
                        <span>Ingat Saya</span>
                    </label>
                    <a href="{{ url('/' . $loc . '/support') }}" class="text-[#2979FF] hover:underline">Lupa Password?</a>
                </div>

                <button
                    type="submit"
                    class="w-full h-11 rounded-xl bg-[#2979FF] hover:bg-blue-500 text-white text-xs sm:text-sm font-bold shadow-lg shadow-[#2979FF]/30 transition cursor-pointer"
                >
                    Masuk
                </button>
            </form>

            {{-- Quick Demo Credential Fillers --}}
            <div class="rounded-xl bg-[#13161c]/70 border border-white/10 p-3 space-y-2">
                <div class="text-[11px] text-gray-400 text-center">Akun Demo Instan (Klik untuk isi otomatis):</div>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" @click="identity = '085351221602'; password = 'password'" class="py-1.5 rounded-lg bg-[#1a222c] hover:border-[#2979FF] border border-[#313c4c] text-[11px] font-bold text-amber-300 cursor-pointer">Admin</button>
                    <button type="button" @click="identity = '081111111111'; password = 'password'" class="py-1.5 rounded-lg bg-[#1a222c] hover:border-[#2979FF] border border-[#313c4c] text-[11px] font-bold text-[#2979FF] cursor-pointer">Reseller Pro</button>
                    <button type="button" @click="identity = '082222222222'; password = 'password'" class="py-1.5 rounded-lg bg-[#1a222c] hover:border-[#2979FF] border border-[#313c4c] text-[11px] font-bold text-emerald-300 cursor-pointer">Member</button>
                </div>
            </div>

            <div class="text-center text-xs text-gray-300 space-y-2">
                <div>
                    Belum punya akun?
                    <a href="{{ url('/' . $loc . '/auth/register') }}" class="font-bold text-[#2979FF] hover:underline">Daftar</a>
                </div>
                <div>
                    <a href="{{ url('/' . $loc) }}" class="text-gray-400 hover:text-white">&larr; Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
