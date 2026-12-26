@extends('layouts.app')

@section('title', ($siteSettings['judul'] ?? 'Artatopup') . ' | ' . ($siteSettings['sub_judul'] ?? 'Top Up Game Termurah dan Teraman'))

@section('content')
@php $loc = $currentLocale ?? 'id'; @endphp

<div
    class="max-w-7xl mx-auto px-4 sm:px-6 pt-5 space-y-10"
    x-data="{
        activeSlide: 0,
        totalSlides: {{ max(1, $sliders->count()) }},
        activeTab: 'all',
        inlineSearch: '',
        expandedCats: {},
        init() {
            if (this.totalSlides > 1) {
                setInterval(() => {
                    this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
                }, 4500);
            }
        },
        matchesSearch(name, subName) {
            const q = this.inlineSearch.trim().toLowerCase();
            if (!q) return true;
            return (name + ' ' + subName).toLowerCase().includes(q);
        }
    }"
>
    {{-- 1. HERO SECTION: 72% 3:1 Banner Carousel + 28% Auth CTA Card --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">
        {{-- Left Carousel (col-span-9) --}}
        <div class="lg:col-span-9 flex flex-col">
            <div class="relative rounded-2xl overflow-hidden bg-[#1a222c] border border-[#313c4c6b] aspect-[3/1] w-full group shadow-xl">
                @foreach($sliders as $idx => $slide)
                    <a
                        href="{{ $slide->target_url ? (str_starts_with($slide->target_url, 'http') ? $slide->target_url : url($slide->target_url)) : '#' }}"
                        x-show="activeSlide === {{ $idx }}"
                        x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0 scale-[1.02]"
                        x-transition:enter-end="opacity-100 scale-100"
                        class="absolute inset-0 block"
                    >
                        <img
                            src="{{ $slide->image }}"
                            alt="{{ $slide->title ?? 'Banner Artatopup' }}"
                            class="w-full h-full object-cover"
                        >
                    </a>
                @endforeach

                {{-- Hover Prev / Next Controls --}}
                @if($sliders->count() > 1)
                    <button
                        type="button"
                        @click.prevent="activeSlide = (activeSlide - 1 + totalSlides) % totalSlides"
                        class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/50 hover:bg-[#2979FF] text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button
                        type="button"
                        @click.prevent="activeSlide = (activeSlide + 1) % totalSlides"
                        class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/50 hover:bg-[#2979FF] text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                @endif
            </div>

            {{-- Swiper-style Pagination Dots below Carousel --}}
            <div class="flex items-center justify-center gap-2 mt-3">
                @foreach($sliders as $idx => $slide)
                    <button
                        type="button"
                        @click="activeSlide = {{ $idx }}"
                        aria-label="Go to slide {{ $idx + 1 }}"
                        class="h-2 rounded-full transition-all duration-300 cursor-pointer"
                        :class="activeSlide === {{ $idx }} ? 'w-7 bg-[#2979FF]' : 'w-2 bg-[#393e47] hover:bg-gray-400'"
                    ></button>
                @endforeach
            </div>
        </div>

        {{-- Right Auth CTA Card (col-span-3) --}}
        <div class="lg:col-span-3">
            @include('partials.auth-cta-card')
        </div>
    </section>

    {{-- 2. OPTIONAL FLASH SALE SECTION (Enabled from Admin Panel) --}}
    @if($flashSaleEnabled && $flashSaleItems->isNotEmpty())
        <section
            class="rounded-2xl bg-gradient-to-r from-[#1a222c] via-[#1f293a] to-[#1a222c] border border-[#2979FF]/40 p-5 relative overflow-hidden"
            x-data="{
                remaining: Math.max(0, Math.floor((new Date(@js($flashSaleEndsAt)).getTime() - Date.now()) / 1000)),
                init() { setInterval(() => { if (this.remaining > 0) this.remaining--; }, 1000); },
                hrs() { return String(Math.floor(this.remaining / 3600)).padStart(2, '0'); },
                mins() { return String(Math.floor((this.remaining % 3600) / 60)).padStart(2, '0'); },
                secs() { return String(this.remaining % 60).padStart(2, '0'); }
            }"
        >
            <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                <div class="flex items-center gap-3">
                    <img src="{{ $siteSettings['flash_icon'] ?? '' }}" alt="Flash Sale" class="w-8 h-8 object-contain">
                    <div>
                        <h2 class="text-lg font-extrabold text-white tracking-wide">FLASH SALE</h2>
                        <p class="text-xs text-gray-300">Penawaran terbatas dengan harga super miring!</p>
                    </div>
                </div>
                <div class="flex items-center gap-1.5 text-xs font-bold">
                    <span class="px-2.5 py-1.5 rounded-lg bg-[#2979FF] text-white" x-text="hrs()">00</span>
                    <span class="text-[#2979FF]">:</span>
                    <span class="px-2.5 py-1.5 rounded-lg bg-[#2979FF] text-white" x-text="mins()">00</span>
                    <span class="text-[#2979FF]">:</span>
                    <span class="px-2.5 py-1.5 rounded-lg bg-[#2979FF] text-white" x-text="secs()">00</span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                @foreach($flashSaleItems as $fs)
                    <a href="{{ url('/' . $loc . '/beli/' . $fs->game->slug) }}" class="rounded-xl bg-[#13161c]/90 border border-[#313c4c6b] hover:border-[#2979FF] p-3.5 flex items-center gap-3.5 transition group">
                        <img src="{{ $fs->game->thumbnail }}" alt="{{ $fs->game->name }}" class="w-14 h-18 rounded-lg object-cover shrink-0">
                        <div class="flex-1 min-w-0">
                            <div class="text-[11px] text-gray-400 truncate">{{ $fs->game->name }}</div>
                            <div class="text-sm font-bold text-white truncate group-hover:text-[#2979FF] transition">{{ $fs->name }}</div>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-sm font-extrabold text-[#2979FF]">Rp. {{ number_format($fs->price_member, 0, ',', '.') }}</span>
                                @if($fs->original_price)
                                    <span class="text-[11px] text-gray-500 line-through">Rp. {{ number_format($fs->original_price, 0, ',', '.') }}</span>
                                @endif
                            </div>
                            @if($fs->flash_sale_stock)
                                @php $pct = min(100, round(($fs->flash_sale_sold / max(1, $fs->flash_sale_stock)) * 100)); @endphp
                                <div class="mt-2 h-1.5 w-full rounded-full bg-[#313c4c] overflow-hidden">
                                    <div class="h-full bg-[#2979FF] rounded-full" style="width: {{ $pct }}%"></div>
                                </div>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 3. PALING BANYAK DICARI! (Trending 6-Column Grid) --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg sm:text-xl font-bold text-white flex items-center gap-2">
                <span class="text-xl">🔥</span>
                <span>Paling Banyak Dicari!</span>
            </h2>
            <p class="text-xs sm:text-sm text-gray-400 mt-0.5">Beberapa produk yang paling populer saat ini.</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3.5">
            @foreach($popularGames->take(6) as $game)
                @include('partials.game-card', ['game' => $game, 'hideBadges' => true])
            @endforeach
        </div>
    </section>

    {{-- 4. BARU DIRILIS! (New Releases 6-Column Grid) --}}
    @if($newReleaseGames->isNotEmpty())
        <section>
            <div class="mb-4">
                <h2 class="text-lg sm:text-xl font-bold text-white flex items-center gap-2">
                    <span class="text-xl">🔑</span>
                    <span>Baru Dirilis!</span>
                </h2>
                <p class="text-xs sm:text-sm text-gray-400 mt-0.5">Jelajahi deretan game terbaru yang baru saja diluncurkan</p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3.5">
                @foreach($newReleaseGames as $game)
                    @include('partials.game-card', ['game' => $game])
                @endforeach
            </div>
        </section>
    @endif

    {{-- 5. TOP UP LANGSUNG: Filter Tabs + Inline Search + All Category Sections --}}
    <section class="space-y-8">
        <div class="space-y-4">
            <div>
                <h2 class="text-lg sm:text-xl font-bold text-white">Top Up Langsung</h2>
                <p class="text-xs sm:text-sm text-gray-400 mt-0.5">Isi ulang game favoritmu secara instan tanpa ribet. Proces cepat, aman, dan langsung masuk ke akunmu!</p>
            </div>

            {{-- Category Filter Pills + Inline Search Input --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3.5">
                <div class="flex items-center gap-2 overflow-x-auto pb-1">
                    <button
                        type="button"
                        @click="activeTab = 'all'"
                        class="px-4 py-1.5 rounded-full text-xs font-semibold transition shrink-0 cursor-pointer"
                        :class="activeTab === 'all' ? 'bg-[#2979FF] text-white shadow-md shadow-[#2979FF]/25' : 'bg-[#393e47]/70 text-gray-200 hover:bg-[#393e47]'"
                    >
                        Semua
                    </button>
                    @foreach($categories as $cat)
                        <button
                            type="button"
                            @click="activeTab = '{{ $cat->slug }}'"
                            class="px-4 py-1.5 rounded-full text-xs font-semibold transition shrink-0 cursor-pointer"
                            :class="activeTab === '{{ $cat->slug }}' ? 'bg-[#2979FF] text-white shadow-md shadow-[#2979FF]/25' : 'bg-[#393e47]/70 text-gray-200 hover:bg-[#393e47]'"
                        >
                            {{ $cat->name }}
                        </button>
                    @endforeach
                </div>

                {{-- Dark Pill Search Input with Blue Circle Button --}}
                <div class="relative flex items-center w-full md:w-80 h-10 rounded-full bg-[#1a222c] border border-[#313c4c] pl-4 pr-1.5 focus-within:border-[#2979FF] transition">
                    <input
                        x-model="inlineSearch"
                        type="text"
                        placeholder="Cari produk, voucher, atau layanan"
                        class="w-full bg-transparent text-xs text-white placeholder-gray-400 focus:outline-none"
                    >
                    <button
                        type="button"
                        @click="if (inlineSearch) inlineSearch = ''"
                        class="w-7 h-7 rounded-full bg-[#2979FF] hover:bg-blue-500 text-white flex items-center justify-center shrink-0 transition cursor-pointer"
                    >
                        <svg x-show="!inlineSearch" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <span x-cloak x-show="inlineSearch" class="text-xs font-bold leading-none">&times;</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Category Grids --}}
        <div class="space-y-9">
            @foreach($categories as $cat)
                <div
                    x-show="activeTab === 'all' || activeTab === '{{ $cat->slug }}'"
                    class="space-y-3.5"
                >
                    <div class="flex items-center justify-between">
                        <h3 class="text-base sm:text-lg font-bold text-white">{{ $cat->name }}</h3>
                        <a href="{{ url('/' . $loc . '/products?category=' . $cat->slug) }}" class="text-xs font-semibold text-white hover:text-[#2979FF] transition">
                            Selengkapnya
                        </a>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3.5">
                        @foreach($cat->games as $gIdx => $game)
                            <div
                                x-show="matchesSearch(@js($game->name), @js($game->sub_name)) && (inlineSearch.trim() !== '' || activeTab !== 'all' || {{ $gIdx < 12 ? 'true' : 'false' }} || expandedCats['{{ $cat->slug }}'])"
                            >
                                @include('partials.game-card', ['game' => $game])
                            </div>
                        @endforeach
                    </div>

                    @if($cat->games->count() > 12)
                        <div class="text-center pt-2" x-show="activeTab === 'all' && inlineSearch.trim() === ''">
                            <button
                                type="button"
                                @click="expandedCats['{{ $cat->slug }}'] = !expandedCats['{{ $cat->slug }}']"
                                class="text-xs font-semibold text-[#2979FF] hover:underline cursor-pointer"
                                x-text="expandedCats['{{ $cat->slug }}'] ? 'Sembunyikan' : 'Selengkapnya'"
                            >Selengkapnya</button>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    {{-- 6. VALUE PROPOSITION BANNER CARD --}}
    <section class="rounded-2xl bg-[#1a222c]/80 border border-[#313c4c6b] p-6 sm:p-8 relative overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center mb-6">
            <div class="lg:col-span-8 space-y-2">
                <h2 class="text-lg sm:text-xl font-bold text-white">Top Up Game Termurah dan Teraman</h2>
                <p class="text-xs sm:text-sm text-gray-300 leading-relaxed max-w-2xl">
                    Website Top Up Game Dan Voucher Termurah Yang Dikirim Secara Otomatis Dengan Berbagai Metode Pembayaran Yang Dijamin Aman.
                </p>
            </div>
            <div class="lg:col-span-4 hidden lg:flex justify-end">
                <img
                    src="{{ $siteSettings['about_image'] ?? 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:caren/p/aboutimage.png' }}"
                    alt="Artatopup"
                    loading="lazy"
                    onerror="this.style.display='none'"
                    class="h-28 w-auto object-contain opacity-95"
                >
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="rounded-xl bg-[#313c4c]/55 border border-[#313c4c] p-4 flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-[#2979FF]/15 text-[#2979FF] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M21.41 11.58l-9-9C12.05 2.22 11.55 2 11 2H4c-1.1 0-2 .9-2 2v7c0 .55.22 1.05.59 1.42l9 9c.36.36.86.58 1.41.58s1.05-.22 1.41-.59l7-7c.37-.36.59-.86.59-1.41s-.23-1.06-.59-1.42zM5.5 7C4.67 7 4 6.33 4 5.5S4.67 4 5.5 4 7 4.67 7 5.5 6.33 7 5.5 7z"/></svg>
                </div>
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-[#2979FF]">Harga Terbaik</h3>
                    <p class="text-xs text-gray-300 leading-snug mt-0.5">Banyak pilihan game dengan harga terbaik dan promo menarik untukmu!</p>
                </div>
            </div>

            <div class="rounded-xl bg-[#313c4c]/55 border border-[#313c4c] p-4 flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-[#2979FF]/15 text-[#2979FF] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
                </div>
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-[#2979FF]">Transaksi Aman</h3>
                    <p class="text-xs text-gray-300 leading-snug mt-0.5">Proteksi ekstra untuk keamanan data pribadi dan data pembayaranmu!</p>
                </div>
            </div>

            <div class="rounded-xl bg-[#313c4c]/55 border border-[#313c4c] p-4 flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-[#2979FF]/15 text-[#2979FF] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M7 2v11h3v9l7-12h-4l4-8z"/></svg>
                </div>
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-[#2979FF]">Pengiriman Cepat</h3>
                    <p class="text-xs text-gray-300 leading-snug mt-0.5">Setelah pembayaranmu selesai, kami akan kirim dalam hitungan detik!</p>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
