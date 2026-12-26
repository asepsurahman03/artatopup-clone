@extends('layouts.app')

@section('title', 'Daftar Layanan | ' . ($siteSettings['judul'] ?? 'Artatopup'))

@section('content')
@php
    $loc = $currentLocale ?? 'id';
    $bgSub = $siteSettings['bg_subpage'] ?? 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:gigames/p/fcb71eecd50ed7644b65e461653497b8_11zon.png';
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 pt-6 space-y-5">
    {{-- Top 2-Column Banner: Daftar Layanan + Ikuti Sosial Media --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        <div class="lg:col-span-8 relative rounded-2xl overflow-hidden bg-[#1a222c] border border-[#313c4c6b] min-h-[185px] p-6 sm:p-8 flex flex-col justify-center">
            <img src="{{ $bgSub }}" alt="" class="absolute inset-0 w-full h-full object-cover object-right opacity-90 pointer-events-none">
            <div class="absolute inset-0 bg-gradient-to-r from-[#13161c] via-[#13161c]/80 to-transparent pointer-events-none"></div>
            <div class="relative z-10 max-w-xl space-y-2">
                <h1 class="text-xl sm:text-2xl font-extrabold text-white">Daftar Layanan</h1>
                <p class="text-xs sm:text-sm text-gray-200 leading-relaxed">
                    Ini adalah halaman untuk melihat daftar harga semua produk kami. Silahkan pilih produk untuk melihat list harga
                </p>
            </div>
        </div>
        <div class="lg:col-span-4">
            @include('partials.social-card')
        </div>
    </div>

    {{-- Filter Controls: Kategori Select + White Pill Cari Produk --}}
    <form method="GET" action="{{ url('/' . $loc . '/services') }}" class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
        <select
            name="game"
            onchange="this.form.submit()"
            class="h-11 rounded-full bg-white text-gray-800 px-5 text-xs sm:text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#2979FF]"
        >
            <option value="">Semua Kategori Game &amp; Layanan</option>
            @foreach($games as $g)
                <option value="{{ $g->slug }}" @selected($gameSlug === $g->slug)>{{ $g->name }}</option>
            @endforeach
        </select>

        <div class="relative">
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Cari Produk (PID atau Nama Layanan)"
                class="w-full h-11 rounded-full bg-white text-gray-800 placeholder-gray-400 pl-5 pr-24 text-xs sm:text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#2979FF]"
            >
            <button type="submit" class="absolute right-1.5 top-1.5 h-8 px-4 rounded-full bg-[#2979FF] text-white text-xs font-bold cursor-pointer">
                Cari
            </button>
        </div>
    </form>

    {{-- Horizontal Game Thumbnail Quick-Filter Strip --}}
    <div class="flex items-center gap-3 overflow-x-auto pb-2">
        @foreach($games->take(12) as $g)
            <a
                href="{{ url('/' . $loc . '/services?game=' . ($gameSlug === $g->slug ? '' : $g->slug)) }}"
                class="w-28 sm:w-32 shrink-0 rounded-xl overflow-hidden border transition {{ $gameSlug === $g->slug ? 'border-[#2979FF] ring-2 ring-[#2979FF]' : 'border-[#313c4c6b] opacity-85 hover:opacity-100' }}"
            >
                <div class="aspect-[3/4] relative bg-[#1a222c]">
                    <img src="{{ $g->thumbnail }}" alt="{{ $g->name }}" loading="lazy" class="w-full h-full object-cover">
                </div>
            </a>
        @endforeach
    </div>

    {{-- 8-Column 4-Tier Reseller Price Table --}}
    <div class="rounded-2xl bg-[#13161c] border border-[#313c4c6b] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#1a222c] text-white border-b border-[#313c4c6b]">
                    <tr>
                        <th class="py-3.5 px-4 font-bold">PID</th>
                        <th class="py-3.5 px-4 font-bold">Kategori</th>
                        <th class="py-3.5 px-4 font-bold">Layanan</th>
                        <th class="py-3.5 px-4 font-bold">Harga</th>
                        <th class="py-3.5 px-4 font-bold">Harga Silver</th>
                        <th class="py-3.5 px-4 font-bold">Harga Gold</th>
                        <th class="py-3.5 px-4 font-bold">Harga Pro</th>
                        <th class="py-3.5 px-4 font-bold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#313c4c6b]/60">
                    @forelse($products as $prod)
                        <tr class="hover:bg-[#1a222c]/60 transition">
                            <td class="py-3.5 px-4 font-mono text-gray-200">{{ $prod->pid }}</td>
                            <td class="py-3.5 px-4 text-gray-200">{{ $prod->game->name ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-gray-200">{{ $prod->name }}</td>
                            <td class="py-3.5 px-4 text-gray-200">Rp. {{ number_format($prod->price_member, 0, ',', '.') }}</td>
                            <td class="py-3.5 px-4 text-gray-200">Rp. {{ number_format($prod->price_silver, 0, ',', '.') }}</td>
                            <td class="py-3.5 px-4 text-gray-200">Rp. {{ number_format($prod->price_gold, 0, ',', '.') }}</td>
                            <td class="py-3.5 px-4 text-gray-200">Rp. {{ number_format($prod->price_pro, 0, ',', '.') }}</td>
                            <td class="py-3.5 px-4">
                                @if($prod->is_active)
                                    <span class="inline-block px-3 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">Aktif</span>
                                @else
                                    <span class="inline-block px-3 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[11px] font-bold">Tidak Aktif</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-gray-400">Tidak ada produk yang cocok dengan pencarian Anda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Bottom Sebelumnnya / Selanjutnya Pagination --}}
    <div class="flex items-center gap-3 pt-1">
        @if($products->onFirstPage())
            <span class="px-4 py-2 rounded-lg bg-[#1a222c] text-gray-500 text-xs font-semibold cursor-not-allowed">Sebelumnya</span>
        @else
            <a href="{{ $products->previousPageUrl() }}" class="px-4 py-2 rounded-lg bg-[#1a222c] hover:bg-[#313c4c] text-gray-200 text-xs font-semibold transition">Sebelumnya</a>
        @endif

        @if($products->hasMorePages())
            <a href="{{ $products->nextPageUrl() }}" class="px-4 py-2 rounded-lg bg-[#2979FF] hover:bg-blue-500 text-white text-xs font-bold transition">Selanjutnya</a>
        @else
            <span class="px-4 py-2 rounded-lg bg-[#1a222c] text-gray-500 text-xs font-semibold cursor-not-allowed">Selanjutnya</span>
        @endif
    </div>
</div>
@endsection
