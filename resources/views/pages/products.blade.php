@extends('layouts.app')

@section('title', 'Semua Layanan | ' . ($siteSettings['judul'] ?? 'Artatopup'))

@section('content')
@php
    $selectedCat = request('category', 'all');
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 pt-6 space-y-8" x-data="{ tab: '{{ $selectedCat }}', q: '' }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-white">Semua Layanan Artatopup</h1>
            <p class="text-xs sm:text-sm text-gray-400">Pilih game, voucher, atau operator pulsa favoritmu.</p>
        </div>
        <input
            type="text"
            x-model="q"
            placeholder="Cari layanan..."
            class="h-10 sm:w-72 rounded-full bg-[#1a222c] border border-[#313c4c] px-4 text-xs text-white placeholder-gray-400 focus:outline-none focus:border-[#2979FF]"
        >
    </div>

    @foreach($categories as $cat)
        <section x-show="tab === 'all' || tab === '{{ $cat->slug }}'" class="space-y-3.5">
            <h2 class="text-base sm:text-lg font-bold text-white">{{ $cat->name }}</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3.5">
                @foreach($cat->games as $game)
                    <div x-show="!q.trim() || @js(strtolower($game->name)).includes(q.toLowerCase().trim())">
                        @include('partials.game-card', ['game' => $game])
                    </div>
                @endforeach
            </div>
        </section>
    @endforeach
</div>
@endsection
