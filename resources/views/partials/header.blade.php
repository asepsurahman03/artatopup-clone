@php
    $loc = $currentLocale ?? 'id';
    $flagMap = [
        'id' => ['short' => 'ID', 'flag' => 'https://flagcdn.com/w40/id.png'],
        'en' => ['short' => 'EN', 'flag' => 'https://flagcdn.com/w40/us.png'],
        'my' => ['short' => 'MY', 'flag' => 'https://flagcdn.com/w40/my.png'],
        'sg' => ['short' => 'SG', 'flag' => 'https://flagcdn.com/w40/sg.png'],
        'th' => ['short' => 'TH', 'flag' => 'https://flagcdn.com/w40/th.png'],
        'vi' => ['short' => 'VI', 'flag' => 'https://flagcdn.com/w40/vn.png'],
        'ph' => ['short' => 'PH', 'flag' => 'https://flagcdn.com/w40/ph.png'],
        'jp' => ['short' => 'JP', 'flag' => 'https://flagcdn.com/w40/jp.png'],
    ];
    $activeFlag = $flagMap[$loc] ?? $flagMap['id'];
    $isHome = request()->is($loc) || request()->is('/');
    $isCheckTrx = request()->is('*/check-transaction*') || request()->is('check-transaction*');
    $isCalc = request()->is('*/calculator*');
@endphp

<header class="sticky top-0 z-40 bg-[#1a222c]/90 backdrop-blur-md border-b border-[#313c4c6b]">
    {{-- Row 1: Brand Logo + Action Buttons --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
        <a href="{{ url('/' . $loc) }}" class="flex items-center gap-2 shrink-0">
            <img
                src="{{ $siteSettings['logo'] ?? 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:artatopup/p/1767596360_e2cfd1d9.webp' }}"
                alt="Artatopup"
                class="h-7 sm:h-8 w-auto object-contain"
            >
        </a>

        <div class="flex items-center gap-2 sm:gap-2.5">
            {{-- Change Language Button --}}
            <button
                type="button"
                @click="langModalOpen = true"
                title="Change Language"
                class="h-9 px-2.5 sm:px-3 rounded-xl bg-[#13161c]/80 border border-[#313c4c6b] hover:border-[#2979FF] flex items-center gap-2 text-xs font-bold text-white transition cursor-pointer"
            >
                <img src="{{ $activeFlag['flag'] }}" alt="{{ $activeFlag['short'] }}" class="w-5 h-3.5 object-cover rounded-[2px]">
                <span>{{ $activeFlag['short'] }}</span>
            </button>

            {{-- Open Search Modal Button --}}
            <button
                type="button"
                @click="searchModalOpen = true; $nextTick(() => $refs.globalSearchInput?.focus())"
                title="Open Search"
                class="w-9 h-9 rounded-xl bg-[#13161c]/80 border border-[#313c4c6b] hover:border-[#2979FF] flex items-center justify-center text-[#2979FF] transition cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </button>

            {{-- 3x3 Apps Grid Drawer Button --}}
            <button
                type="button"
                @click="appsModalOpen = true"
                title="Menu Aplikasi"
                class="w-9 h-9 rounded-xl bg-[#13161c]/80 border border-[#313c4c6b] hover:border-[#2979FF] flex items-center justify-center text-[#2979FF] transition cursor-pointer"
            >
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <circle cx="5" cy="5" r="2"/><circle cx="12" cy="5" r="2"/><circle cx="19" cy="5" r="2"/>
                    <circle cx="5" cy="12" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="19" cy="12" r="2"/>
                    <circle cx="5" cy="19" r="2"/><circle cx="12" cy="19" r="2"/><circle cx="19" cy="19" r="2"/>
                </svg>
            </button>

            {{-- Masuk / User Account Pill --}}
            @auth
                <div class="flex items-center gap-2">
                    @if(auth()->user()->isAdmin())
                        <a href="{{ url('/' . $loc . '/admin') }}" class="hidden md:inline-flex items-center gap-1.5 h-9 px-3 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-bold hover:bg-amber-500/25 transition">
                            <span>Admin</span>
                        </a>
                    @endif
                    <a
                        href="{{ url('/' . $loc . '/dashboard') }}"
                        class="h-9 px-3.5 sm:px-4 rounded-full bg-[#2979FF] hover:bg-blue-500 text-white text-xs font-bold flex items-center gap-2 shadow-lg shadow-[#2979FF]/25 transition"
                    >
                        <span class="truncate max-w-[100px]">{{ auth()->user()->name }}</span>
                        <span class="hidden sm:inline px-1.5 py-0.5 rounded bg-black/25 text-[10px] uppercase">{{ auth()->user()->tier }}</span>
                    </a>
                </div>
            @else
                <a
                    href="{{ url('/' . $loc . '/auth/login') }}"
                    class="h-9 px-4 sm:px-5 rounded-full bg-[#2979FF] hover:bg-blue-500 text-white text-xs sm:text-sm font-semibold flex items-center gap-2 shadow-lg shadow-[#2979FF]/25 transition"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/>
                    </svg>
                    <span>Masuk</span>
                </a>
            @endauth
        </div>
    </div>

    {{-- Row 2: Horizontal Navigation Tabs --}}
    <div class="border-t border-[#313c4c6b]/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex items-center gap-6 relative">
            <a
                href="{{ url('/' . $loc) }}"
                class="flex items-center gap-2 py-2.5 pb-3 text-xs sm:text-sm font-medium border-b-2 transition {{ $isHome ? 'border-[#2979FF] text-[#2979FF]' : 'border-transparent text-gray-300 hover:text-white' }}"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/>
                </svg>
                <span>Beranda</span>
            </a>

            <a
                href="{{ url('/' . $loc . '/check-transaction') }}"
                class="flex items-center gap-2 py-2.5 pb-3 text-xs sm:text-sm font-medium border-b-2 transition {{ $isCheckTrx ? 'border-[#2979FF] text-[#2979FF]' : 'border-transparent text-gray-300 hover:text-white' }}"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 14l2 2 4-4m-7 8l-3 1V4a1 1 0 011-1h12a1 1 0 011 1v17l-3-1-3 1-3-1-3 1z"/>
                </svg>
                <span>Cek Transaksi</span>
            </a>

            {{-- Kalkulator Dropdown Popover --}}
            <div class="relative" @click.outside="calcPopoverOpen = false">
                <button
                    type="button"
                    @click="calcPopoverOpen = !calcPopoverOpen"
                    class="flex items-center gap-2 py-2.5 pb-3 text-xs sm:text-sm font-medium border-b-2 transition cursor-pointer {{ $isCalc ? 'border-[#2979FF] text-[#2979FF]' : 'border-transparent text-gray-300 hover:text-white' }}"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <rect x="4" y="3" width="16" height="18" rx="2"/>
                        <path stroke-linecap="round" d="M8 7h8M8 11h2m4 0h2M8 15h2m4 0h2"/>
                    </svg>
                    <span>Kalkulator</span>
                </button>

                <div
                    x-cloak
                    x-show="calcPopoverOpen"
                    x-transition.opacity.duration.150ms
                    class="absolute left-0 top-full mt-2 w-80 sm:w-96 rounded-2xl bg-[#1a222c]/98 backdrop-blur-xl border border-[#313c4c] shadow-2xl p-3 z-50 space-y-1"
                >
                    <a href="{{ url('/' . $loc . '/calculator/win-rate') }}" class="flex items-start gap-3 p-3 rounded-xl hover:bg-white/5 transition">
                        <span class="mt-0.5 text-white font-bold text-base w-5 text-center">%</span>
                        <div>
                            <div class="text-sm font-bold text-white">Kalkulator Win Rate</div>
                            <p class="text-xs text-gray-300 leading-relaxed mt-0.5">Digunakan untuk menghitung total jumlah match yang harus ditempuh untuk mencapai target win rate yang diinginkan.</p>
                        </div>
                    </a>
                    <a href="{{ url('/' . $loc . '/calculator/magic-wheel') }}" class="flex items-start gap-3 p-3 rounded-xl hover:bg-white/5 transition">
                        <span class="mt-0.5 text-white w-5 flex justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/><path d="M12 3v6m0 6v6M3 12h6m6 0h6"/></svg>
                        </span>
                        <div>
                            <div class="text-sm font-bold text-white">Kalkulator Magic Wheel</div>
                            <p class="text-xs text-gray-300 leading-relaxed mt-0.5">Digunakan untuk mengetahui total maksimal diamond yang dibutuhkan untuk mendapatkan skin Legends.</p>
                        </div>
                    </a>
                    <a href="{{ url('/' . $loc . '/calculator/zodiac') }}" class="flex items-start gap-3 p-3 rounded-xl hover:bg-white/5 transition">
                        <span class="mt-0.5 text-white w-5 flex justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3l2 4 4 2-4 2-2 4-2-4-4-2 4-2 2-4zm12 6l1.5 3 3 1.5-3 1.5L17 18l-1.5-3-3-1.5 3-1.5L17 9z"/></svg>
                        </span>
                        <div>
                            <div class="text-sm font-bold text-white">Kalkulator Zodiac</div>
                            <p class="text-xs text-gray-300 leading-relaxed mt-0.5">Digunakan untuk mengetahui total diamond maksimal yang dibutuhkan untuk mendapatkan skin Zodiacs.</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
