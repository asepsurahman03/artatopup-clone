<!DOCTYPE html>
<html lang="{{ $currentLocale ?? 'id' }}" style="color-scheme: dark;">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($siteSettings['judul'] ?? 'Artatopup') . ' | ' . ($siteSettings['sub_judul'] ?? 'Top Up Game Termurah dan Teraman'))</title>
    <meta name="description" content="@yield('meta_description', $siteSettings['deskripsi_meta'] ?? '')">
    <link rel="icon" href="{{ $siteSettings['favicon'] ?? '' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
</head>
<body
    class="min-h-screen bg-[#13161c] text-white antialiased selection:bg-[#2979FF] selection:text-white flex flex-col"
    x-data="{
        langModalOpen: false,
        searchModalOpen: false,
        appsModalOpen: false,
        calcPopoverOpen: false,
        globalSearchQuery: '',
        toastMessage: @js(session('success') ?? session('error') ?? ''),
        toastType: @js(session('error') ? 'error' : 'success'),
        showToast(msg, type = 'success') {
            this.toastMessage = msg;
            this.toastType = type;
            setTimeout(() => { if (this.toastMessage === msg) this.toastMessage = ''; }, 4000);
        }
    }"
    @keydown.escape.window="langModalOpen = false; searchModalOpen = false; appsModalOpen = false; calcPopoverOpen = false"
>
    {{-- Toast Notification --}}
    <div
        x-cloak
        x-show="toastMessage"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="fixed top-5 right-5 z-[100] max-w-sm px-4 py-3 rounded-xl shadow-2xl border flex items-center gap-3 backdrop-blur-md"
        :class="toastType === 'error' ? 'bg-red-950/90 border-red-500/50 text-red-100' : 'bg-[#1a222c]/95 border-[#2979FF]/50 text-white'"
    >
        <span class="w-2.5 h-2.5 rounded-full shrink-0" :class="toastType === 'error' ? 'bg-red-400' : 'bg-[#2979FF]'"></span>
        <span class="text-sm font-medium" x-text="toastMessage"></span>
        <button @click="toastMessage = ''" class="ml-auto text-gray-400 hover:text-white">&times;</button>
    </div>

    @if(empty($hideHeader))
        @include('partials.header')
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.cs-widget')

    {{-- 1. MODAL PILIH BAHASA (8 Languages 2-Column Grid) --}}
    @php
        $languages = [
            ['code' => 'id', 'label' => 'Indonesia', 'short' => 'ID', 'flag' => 'https://flagcdn.com/w40/id.png'],
            ['code' => 'en', 'label' => 'English', 'short' => 'EN', 'flag' => 'https://flagcdn.com/w40/us.png'],
            ['code' => 'my', 'label' => 'Malaysia', 'short' => 'MY', 'flag' => 'https://flagcdn.com/w40/my.png'],
            ['code' => 'sg', 'label' => 'English (Singapore)', 'short' => 'SG', 'flag' => 'https://flagcdn.com/w40/sg.png'],
            ['code' => 'th', 'label' => 'ไทย', 'short' => 'TH', 'flag' => 'https://flagcdn.com/w40/th.png'],
            ['code' => 'vi', 'label' => 'Tiếng Việt', 'short' => 'VI', 'flag' => 'https://flagcdn.com/w40/vn.png'],
            ['code' => 'ph', 'label' => 'Filipino', 'short' => 'PH', 'flag' => 'https://flagcdn.com/w40/ph.png'],
            ['code' => 'jp', 'label' => '日本語', 'short' => 'JP', 'flag' => 'https://flagcdn.com/w40/jp.png'],
        ];
    @endphp
    <div
        x-cloak
        x-show="langModalOpen"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-xs"
        @click.self="langModalOpen = false"
    >
        <div
            x-show="langModalOpen"
            x-transition.scale.origin.center.duration.150ms
            class="w-full max-w-md rounded-2xl bg-[#13161c] border border-[#313c4c6b] p-5 shadow-2xl"
        >
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-white">Pilih Bahasa</h2>
                <button @click="langModalOpen = false" class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-400 hover:text-white hover:bg-white/5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                @foreach($languages as $lang)
                    @php $isActiveLang = ($currentLocale ?? 'id') === $lang['code']; @endphp
                    <a
                        href="{{ url('/' . $lang['code']) }}"
                        class="flex items-center justify-between px-3.5 py-2.5 rounded-xl border text-xs font-medium transition {{ $isActiveLang ? 'bg-[#1a222c] border-[#2979FF] text-white' : 'bg-[#1a222c]/60 border-[#313c4c6b] text-gray-300 hover:border-[#2979FF]/60 hover:text-white' }}"
                    >
                        <span class="flex items-center gap-2.5 truncate">
                            <img src="{{ $lang['flag'] }}" alt="{{ $lang['short'] }}" class="w-5 h-3.5 object-cover rounded-[2px] shrink-0">
                            <span class="truncate">{{ $lang['label'] }}</span>
                        </span>
                        @if($isActiveLang)
                            <svg class="w-4 h-4 text-[#2979FF] shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- 2. MODAL CARI (Live Search 6-Column Game Card Grid) --}}
    <div
        x-cloak
        x-show="searchModalOpen"
        class="fixed inset-0 z-50 flex items-start justify-center pt-14 px-4 pb-8 bg-black/75 backdrop-blur-xs overflow-y-auto"
        @click.self="searchModalOpen = false"
    >
        <div
            x-show="searchModalOpen"
            x-transition.scale.origin.top.duration.150ms
            class="w-full max-w-4xl rounded-2xl bg-[#13161c] border border-[#313c4c6b] p-5 sm:p-6 shadow-2xl"
        >
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-white">Cari</h2>
                <button @click="searchModalOpen = false" class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-400 hover:text-white hover:bg-white/5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="relative mb-5">
                <input
                    x-ref="globalSearchInput"
                    x-model="globalSearchQuery"
                    type="text"
                    placeholder="Cari produk, voucher, atau layanan"
                    class="w-full h-11 rounded-full bg-white text-gray-900 placeholder-gray-500 px-5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#2979FF]"
                >
                <button
                    x-show="globalSearchQuery.length > 0"
                    @click="globalSearchQuery = ''"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700 text-sm font-bold"
                >&times;</button>
            </div>

            <div x-show="globalSearchQuery.trim() === ''" class="text-center py-6 text-xs text-gray-400">
                <p class="mb-4 text-gray-400">Mulai mengetik untuk mencari atau pilih game populer di bawah:</p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-3 max-h-[60vh] overflow-y-auto pr-1">
                @foreach($globalSearchGames as $sg)
                    <a
                        href="{{ url('/' . ($currentLocale ?? 'id') . '/beli/' . $sg->slug) }}"
                        x-show="globalSearchQuery.trim() === '' ? {{ $loop->index < 12 ? 'true' : 'false' }} : @js(strtolower($sg->name . ' ' . $sg->sub_name)).includes(globalSearchQuery.toLowerCase().trim())"
                        class="group rounded-xl overflow-hidden bg-[#1a222c] border border-[#313c4c6b] hover:border-[#2979FF] transition flex flex-col"
                    >
                        <div class="aspect-[3/4] relative overflow-hidden bg-[#242b38]">
                            <img src="{{ $sg->thumbnail }}" alt="{{ $sg->name }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @if($sg->app_icon)
                                <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition flex items-end justify-end p-2">
                                    <img src="{{ $sg->app_icon }}" alt="App logo" class="w-6 h-6 rounded-md shadow">
                                </div>
                            @endif
                        </div>
                        <div class="p-2.5 text-center flex-1 flex items-center justify-center">
                            <span class="text-xs font-semibold text-white group-hover:text-[#2979FF] line-clamp-2 leading-tight">{{ $sg->name }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- 3. MODAL 3x3 APPS GRID DRAWER (MENU & INFORMASI + Daftar/Masuk) --}}
    <div
        x-cloak
        x-show="appsModalOpen"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-xs"
        @click.self="appsModalOpen = false"
    >
        <div
            x-show="appsModalOpen"
            x-transition.scale.origin.center.duration.150ms
            class="w-full max-w-3xl rounded-2xl bg-[#13161c] border border-[#313c4c6b] shadow-2xl overflow-hidden flex flex-col max-h-[85vh]"
        >
            <div class="flex items-center justify-end px-5 pt-4">
                <button @click="appsModalOpen = false" class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-400 hover:text-white hover:bg-white/5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="px-6 pb-5 overflow-y-auto space-y-6">
                <div>
                    <h3 class="text-xs font-bold tracking-wider uppercase text-white mb-3">MENU</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @php
                            $loc = $currentLocale ?? 'id';
                            $drawerMenus = [
                                ['label' => 'Cek Transaksi', 'url' => "/$loc/check-transaction", 'icon' => 'refresh'],
                                ['label' => 'Semua Ulasan', 'url' => "/$loc/reviews", 'icon' => 'star'],
                                ['label' => 'Daftar Layanan', 'url' => "/$loc/services", 'icon' => 'list'],
                                ['label' => 'Cek Region Mobile Legend', 'url' => "/$loc/check-region-ml", 'icon' => 'search'],
                                ['label' => 'Kalkulator Win Rate', 'url' => "/$loc/calculator/win-rate", 'icon' => 'calc'],
                                ['label' => 'Kalkulator Magic Wheel', 'url' => "/$loc/calculator/magic-wheel", 'icon' => 'calc'],
                                ['label' => 'Kalkulator Zodiac', 'url' => "/$loc/calculator/zodiac", 'icon' => 'calc'],
                            ];
                        @endphp
                        @foreach($drawerMenus as $dm)
                            <a href="{{ url($dm['url']) }}" class="rounded-xl bg-[#1a222c] border border-[#313c4c6b] hover:border-[#2979FF] p-4 flex flex-col items-center justify-center text-center gap-2.5 transition group">
                                <span class="text-[#2979FF] group-hover:scale-110 transition">
                                    @if($dm['icon'] === 'refresh')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    @elseif($dm['icon'] === 'star')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                    @elseif($dm['icon'] === 'list')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                                    @elseif($dm['icon'] === 'search')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    @else
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"/><path stroke-linecap="round" d="M8 7h8M8 11h2m4 0h2M8 15h2m4 0h2"/></svg>
                                    @endif
                                </span>
                                <span class="text-xs font-semibold text-white leading-snug">{{ $dm['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h3 class="text-xs font-bold tracking-wider uppercase text-white mb-3">INFORMASI</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @php
                            $drawerInfos = [
                                ['label' => 'Tentang Kami', 'url' => "/$loc/about", 'badge' => null],
                                ['label' => 'Kebijakan Privasi', 'url' => "/$loc/privacy-policy", 'badge' => null],
                                ['label' => 'Syarat & Ketentuan', 'url' => "/$loc/terms-and-conditions", 'badge' => null],
                                ['label' => 'Pertanyaan Umum', 'url' => "/$loc/support/faq", 'badge' => null],
                                ['label' => 'Dukungan Pelanggan', 'url' => "/$loc/support", 'badge' => null],
                                ['label' => 'Berita & Informasi', 'url' => "/$loc/news", 'badge' => null],
                                ['label' => 'Mini Games', 'url' => "/$loc/minigames", 'badge' => 'Soon'],
                                ['label' => 'API', 'url' => "/$loc/api-docs", 'badge' => null],
                            ];
                        @endphp
                        @foreach($drawerInfos as $di)
                            <a href="{{ url($di['url']) }}" class="relative rounded-xl bg-[#1a222c] border border-[#313c4c6b] hover:border-[#2979FF] p-4 flex flex-col items-center justify-center text-center gap-2.5 transition group">
                                @if($di['badge'])
                                    <span class="absolute top-2 right-2 px-1.5 py-0.5 rounded bg-[#2979FF]/20 text-[#2979FF] text-[9px] font-bold">{{ $di['badge'] }}</span>
                                @endif
                                <span class="text-[#2979FF] group-hover:scale-110 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-4m0-4h.01"/></svg>
                                </span>
                                <span class="text-xs font-semibold text-white leading-snug">{{ $di['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="p-4 bg-[#13161c] border-t border-[#313c4c6b] grid grid-cols-2 gap-3">
                @auth
                    <a href="{{ url('/' . $loc . '/dashboard') }}" class="py-2.5 rounded-xl border border-[#2979FF] text-[#2979FF] hover:bg-[#2979FF]/10 text-xs font-bold text-center transition">
                        Dashboard Akun
                    </a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ url('/' . $loc . '/admin') }}" class="py-2.5 rounded-xl bg-[#2979FF] hover:bg-blue-500 text-white text-xs font-bold text-center transition">
                            Panel Admin
                        </a>
                    @else
                        <form method="POST" action="{{ route('auth.logout', ['locale' => $loc]) }}">
                            @csrf
                            <button type="submit" class="w-full py-2.5 rounded-xl bg-red-600/90 hover:bg-red-600 text-white text-xs font-bold text-center transition">
                                Keluar
                            </button>
                        </form>
                    @endif
                @else
                    <a href="{{ url('/' . $loc . '/auth/register') }}" class="py-2.5 rounded-xl border border-[#2979FF]/60 text-[#2979FF] hover:bg-[#2979FF]/10 text-xs font-bold text-center transition">
                        Daftar
                    </a>
                    <a href="{{ url('/' . $loc . '/auth/login') }}" class="py-2.5 rounded-xl bg-[#2979FF] hover:bg-blue-500 text-white text-xs font-bold text-center transition">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
