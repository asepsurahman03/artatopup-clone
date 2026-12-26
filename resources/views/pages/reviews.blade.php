@extends('layouts.app')

@section('title', 'Semua Ulasan | ' . ($siteSettings['judul'] ?? 'Artatopup'))

@section('content')
@php
    $loc = $currentLocale ?? 'id';
    $bgSub = $siteSettings['bg_subpage'] ?? 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:gigames/p/fcb71eecd50ed7644b65e461653497b8_11zon.png';
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 pt-6 space-y-5">
    {{-- Top 2-Column Header --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        <div class="lg:col-span-8 relative rounded-2xl overflow-hidden bg-[#1a222c] border border-[#313c4c6b] min-h-[185px] p-6 sm:p-8 flex flex-col justify-center">
            <img src="{{ $bgSub }}" alt="" class="absolute inset-0 w-full h-full object-cover object-right opacity-90 pointer-events-none">
            <div class="absolute inset-0 bg-gradient-to-r from-[#13161c] via-[#13161c]/80 to-transparent pointer-events-none"></div>
            <div class="relative z-10 max-w-xl space-y-2">
                <h1 class="text-xl sm:text-2xl font-extrabold text-white">Semua Ulasan</h1>
                <p class="text-xs sm:text-sm text-gray-200 leading-relaxed">
                    Terima kasih telah bertransaksi di Artatopup, Kami tunggu transaksimu selanjutnya!
                </p>
            </div>
        </div>
        <div class="lg:col-span-4">
            @include('partials.social-card')
        </div>
    </div>

    {{-- Game Filter Pills + Reviews Container --}}
    <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-5 space-y-5">
        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            @foreach($games as $g)
                @php $isActive = $activeGame && $activeGame->id === $g->id; @endphp
                <a
                    href="{{ url('/' . $loc . '/reviews?game=' . $g->slug) }}"
                    class="px-4 py-1.5 rounded-lg text-xs font-bold shrink-0 transition {{ $isActive ? 'bg-[#2979FF] text-white' : 'bg-[#393e47]/70 text-gray-200 hover:bg-[#393e47]' }}"
                >
                    {{ $g->name }}
                </a>
            @endforeach
        </div>

        <div class="divide-y divide-[#313c4c6b]">
            @forelse($reviews as $rev)
                <div class="py-4 first:pt-1 last:pb-1 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-1.5">
                        <div class="flex items-center gap-3">
                            <img src="{{ $rev->avatar }}" alt="User" class="w-9 h-9 rounded-full object-cover bg-[#2b303a]">
                            <div>
                                <div class="text-xs text-gray-200">{{ $rev->masked_phone }}</div>
                                <div class="text-xs font-bold text-white">{{ $rev->product_name }}</div>
                            </div>
                        </div>
                        @if(!empty($rev->comment))
                            <p class="text-xs italic font-bold text-white pl-1">"{{ $rev->comment }}"</p>
                        @endif
                    </div>

                    <div class="sm:text-right space-y-1">
                        <div class="text-[11px] text-gray-400">{{ $rev->reviewed_label ?? $rev->created_at?->format('d M Y, H:i:s') }}</div>
                        <div class="flex sm:justify-end items-center gap-0.5 text-yellow-400">
                            @for($i = 0; $i < $rev->rating; $i++)
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            @endfor
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-12 text-center space-y-3">
                    <img src="{{ $siteSettings['empty_box_gif'] ?? '' }}" alt="Empty" onerror="this.style.display='none'" class="w-24 h-24 mx-auto object-contain">
                    <p class="text-xs font-semibold text-gray-400">Tidak ada hasil ditemukan</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
