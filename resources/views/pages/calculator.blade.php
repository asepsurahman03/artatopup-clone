@extends('layouts.app')

@php
    $titles = [
        'win-rate' => [
            'title' => 'Kalkulator Win Rate',
            'desc' => 'Digunakan untuk menghitung total jumlah match yang harus ditempuh untuk mencapai target win rate yang diinginkan.',
        ],
        'magic-wheel' => [
            'title' => 'Kalkulator Magic Wheel',
            'desc' => 'Digunakan untuk mengetahui total maksimal diamond yang dibutuhkan untuk mendapatkan skin Legends.',
        ],
        'zodiac' => [
            'title' => 'Kalkulator Zodiac',
            'desc' => 'Digunakan untuk mengetahui total diamond maksimal yang dibutuhkan untuk mendapatkan skin Zodiacs.',
        ],
    ];
    $meta = $titles[$type];
    $loc = $currentLocale ?? 'id';
    $bgSub = $siteSettings['bg_subpage'] ?? 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:gigames/p/fcb71eecd50ed7644b65e461653497b8_11zon.png';
@endphp

@section('title', $meta['title'] . ' | ' . ($siteSettings['judul'] ?? 'Artatopup'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 pt-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <div class="lg:col-span-8 space-y-5">
            {{-- Green Anime Header Banner --}}
            <div class="relative rounded-2xl overflow-hidden bg-[#1a222c] border border-[#313c4c6b] min-h-[160px] p-6 sm:p-8 flex flex-col justify-center">
                <img src="{{ $bgSub }}" alt="" class="absolute inset-0 w-full h-full object-cover object-right opacity-85 pointer-events-none">
                <div class="absolute inset-0 bg-gradient-to-r from-[#13161c] via-[#13161c]/80 to-transparent pointer-events-none"></div>
                <div class="relative z-10 max-w-xl space-y-1.5">
                    <h1 class="text-xl sm:text-2xl font-extrabold text-white">{{ $meta['title'] }}</h1>
                    <p class="text-xs sm:text-sm text-gray-200 leading-relaxed">{{ $meta['desc'] }}</p>
                </div>
            </div>

            {{-- Calculator Card --}}
            @if($type === 'win-rate')
                <div
                    class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-5 sm:p-6 space-y-4"
                    x-data="{
                        totalMatch: 0,
                        currentWr: 0,
                        targetWr: 0,
                        resultText() {
                            const t = Number(this.totalMatch) || 0;
                            const c = Number(this.currentWr) || 0;
                            const target = Number(this.targetWr) || 0;
                            if (t <= 0 || target <= 0) return 'Kamu butuh sekitar 0 win tanpa lose untuk dapat WR 0%';
                            if (target >= 100) return 'Target Win Rate tidak boleh 100% atau lebih!';
                            if (c > 100 || c < 0) return 'Win Rate saat ini harus di antara 0% - 100%';
                            if (target <= c) return 'Win Rate kamu saat ini sudah mencapai ' + c + '%!';
                            const currentWins = t * (c / 100);
                            const needed = Math.ceil((t * target - 100 * currentWins) / (100 - target));
                            return 'Kamu butuh sekitar ' + Math.max(0, needed) + ' win tanpa lose untuk dapat WR ' + target + '%';
                        }
                    }"
                >
                    <div>
                        <label class="block text-xs font-semibold text-gray-200 mb-1.5">Total Pertandingan Kamu Saat Ini</label>
                        <input type="number" min="0" x-model="totalMatch" class="w-full h-11 rounded-xl bg-[#13161c] border border-[#313c4c] px-4 text-xs sm:text-sm text-white focus:outline-none focus:border-[#2979FF]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-200 mb-1.5">Total Win Rate Kamu Saat Ini</label>
                        <input type="number" min="0" max="100" step="0.1" x-model="currentWr" class="w-full h-11 rounded-xl bg-[#13161c] border border-[#313c4c] px-4 text-xs sm:text-sm text-white focus:outline-none focus:border-[#2979FF]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-200 mb-1.5">Win Rate Total yang Kamu Inginkan</label>
                        <input type="number" min="0" max="99.9" step="0.1" x-model="targetWr" class="w-full h-11 rounded-xl bg-[#13161c] border border-[#313c4c] px-4 text-xs sm:text-sm text-white focus:outline-none focus:border-[#2979FF]">
                    </div>

                    <div class="rounded-xl bg-[#393e47]/70 p-4 text-xs sm:text-sm font-bold text-white" x-text="resultText()"></div>

                    <a href="{{ url('/' . $loc . '/beli/mobile-legends') }}" class="block w-full py-2.5 rounded-xl border border-[#2979FF]/70 hover:bg-[#2979FF]/10 text-center text-[#2979FF] text-xs font-bold transition">
                        Top Up Mobile Legends
                    </a>
                </div>

            @elseif($type === 'magic-wheel')
                <div
                    class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-5 sm:p-6 space-y-5"
                    x-data="{
                        points: 0,
                        maxDiamonds() {
                            const rem = Math.max(0, 200 - (Number(this.points) || 0));
                            const fiveSpins = Math.floor(rem / 5) * 270;
                            const singleSpins = (rem % 5) * 60;
                            return (fiveSpins + singleSpins).toLocaleString('en-US');
                        }
                    }"
                >
                    <div class="space-y-3">
                        <label class="block text-xs sm:text-sm font-bold text-white">Geser sesuai dengan Titik Magic Wheel Kamu</label>
                        <input type="range" min="0" max="199" x-model="points" class="w-full arta-slider">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs sm:text-sm">
                        <div class="rounded-xl bg-[#13161c] border border-[#313c4c] p-4">
                            <span class="text-gray-400">Poin Bintang Kamu : </span>
                            <strong class="text-white" x-text="points"></strong>
                        </div>
                        <div class="rounded-xl bg-[#13161c] border border-[#313c4c] p-4">
                            <span class="text-gray-400">Membutuhkan Maksimal : </span>
                            <strong class="text-[#2979FF]" x-text="maxDiamonds() + ' Diamonds'"></strong>
                        </div>
                    </div>

                    <a href="{{ url('/' . $loc . '/beli/mobile-legends') }}" class="block w-full py-2.5 rounded-xl border border-[#2979FF]/70 hover:bg-[#2979FF]/10 text-center text-[#2979FF] text-xs font-bold transition">
                        Top Up Mobile Legends
                    </a>
                </div>

            @elseif($type === 'zodiac')
                <div
                    class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-5 sm:p-6 space-y-5"
                    x-data="{
                        points: 0,
                        maxDiamonds() {
                            const p = Number(this.points) || 0;
                            const rem = Math.max(0, 100 - p);
                            const needed = p < 90 ? Math.ceil(rem * 17) : rem * 20;
                            return needed.toLocaleString('en-US');
                        }
                    }"
                >
                    <div class="space-y-3">
                        <label class="block text-xs sm:text-sm font-bold text-white">Geser sesuai dengan Titik Zodiac Kamu</label>
                        <input type="range" min="0" max="99" x-model="points" class="w-full arta-slider">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs sm:text-sm">
                        <div class="rounded-xl bg-[#13161c] border border-[#313c4c] p-4">
                            <span class="text-gray-400">Poin Bintang Kamu : </span>
                            <strong class="text-white" x-text="points"></strong>
                        </div>
                        <div class="rounded-xl bg-[#13161c] border border-[#313c4c] p-4">
                            <span class="text-gray-400">Membutuhkan Maksimal : </span>
                            <strong class="text-[#2979FF]" x-text="maxDiamonds() + ' Diamonds'"></strong>
                        </div>
                    </div>

                    <a href="{{ url('/' . $loc . '/beli/mobile-legends') }}" class="block w-full py-2.5 rounded-xl border border-[#2979FF]/70 hover:bg-[#2979FF]/10 text-center text-[#2979FF] text-xs font-bold transition">
                        Top Up Mobile Legends
                    </a>
                </div>
            @endif
        </div>

        <aside class="lg:col-span-4 space-y-5">
            @include('partials.auth-cta-card')
            @include('partials.social-card')
        </aside>
    </div>
</div>
@endsection
