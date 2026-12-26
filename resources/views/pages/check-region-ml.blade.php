@extends('layouts.app')

@section('title', 'Cek Region Mobile Legend | ' . ($siteSettings['judul'] ?? 'Artatopup'))

@section('content')
@php
    $loc = $currentLocale ?? 'id';
    $bgSub = $siteSettings['bg_subpage'] ?? 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:gigames/p/fcb71eecd50ed7644b65e461653497b8_11zon.png';
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 pt-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        {{-- Left Column --}}
        <div class="lg:col-span-8 space-y-5">
            <div class="relative rounded-2xl overflow-hidden bg-[#1a222c] border border-[#313c4c6b] min-h-[160px] p-6 sm:p-8 flex flex-col justify-center">
                <img src="{{ $bgSub }}" alt="" class="absolute inset-0 w-full h-full object-cover object-right opacity-85 pointer-events-none">
                <div class="absolute inset-0 bg-gradient-to-r from-[#13161c] via-[#13161c]/80 to-transparent pointer-events-none"></div>
                <div class="relative z-10 max-w-lg space-y-1.5">
                    <h1 class="text-xl sm:text-2xl font-extrabold text-white">Cek Region Mobile Legend</h1>
                    <p class="text-xs sm:text-sm text-gray-200">Digunakan Untuk Mengecek Informasi Akun Mobile Legends Berdasarkan ID</p>
                </div>
            </div>

            <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-5 sm:p-6 space-y-4">
                <form method="POST" action="{{ url('/' . $loc . '/check-region-ml') }}" class="space-y-3.5">
                    @csrf
                    <div>
                        <input
                            type="text"
                            name="user_id"
                            value="{{ request('user_id') }}"
                            required
                            placeholder="Masukkan ID Anda"
                            class="w-full h-11 rounded-xl bg-[#13161c] border border-[#313c4c] px-4 text-xs sm:text-sm text-white placeholder-gray-400 focus:outline-none focus:border-[#2979FF]"
                        >
                    </div>
                    <div>
                        <input
                            type="text"
                            name="server_id"
                            value="{{ request('server_id') }}"
                            required
                            placeholder="Masukkan Server ID Anda"
                            class="w-full h-11 rounded-xl bg-[#13161c] border border-[#313c4c] px-4 text-xs sm:text-sm text-white placeholder-gray-400 focus:outline-none focus:border-[#2979FF]"
                        >
                    </div>

                    <div class="space-y-2.5 pt-1">
                        <button type="submit" class="w-full h-11 rounded-xl bg-[#2979FF] hover:bg-blue-500 text-white text-xs sm:text-sm font-bold shadow-lg shadow-[#2979FF]/25 transition cursor-pointer">
                            Cek Region Akun
                        </button>
                        <a href="{{ url('/' . $loc . '/beli/mobile-legends') }}" class="block w-full py-2.5 rounded-xl border border-[#2979FF]/60 hover:bg-[#2979FF]/10 text-center text-[#2979FF] text-xs font-bold transition">
                            Top Up Mobile Legends
                        </a>
                    </div>
                </form>

                @if($result)
                    <div class="rounded-xl bg-[#13161c] border border-emerald-500/40 p-4 space-y-2 text-xs">
                        <div class="text-sm font-extrabold text-emerald-400 mb-2">✓ Data Akun Mobile Legends Ditemukan</div>
                        <div class="flex justify-between py-1 border-b border-[#313c4c6b]">
                            <span class="text-gray-400">Nickname</span>
                            <span class="font-bold text-white">{{ $result['nickname'] }}</span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-[#313c4c6b]">
                            <span class="text-gray-400">User ID (Server)</span>
                            <span class="font-bold text-white">{{ $result['user_id'] }} ({{ $result['server_id'] }})</span>
                        </div>
                        <div class="flex justify-between py-1">
                            <span class="text-gray-400">Negara / Region Pembuatan</span>
                            <span class="font-bold text-[#2979FF]">{{ $result['flag'] }} {{ $result['country'] }}</span>
                        </div>
                        <div class="pt-2">
                            <a href="{{ url('/' . $loc . '/beli/' . $result['recommended_slug']) }}" class="block w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-center">
                                Lanjut Top Up Sesuai Region Ini
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Right Sidebar --}}
        <aside class="lg:col-span-4 space-y-5">
            @include('partials.auth-cta-card')
            @include('partials.social-card')
        </aside>
    </div>
</div>
@endsection
