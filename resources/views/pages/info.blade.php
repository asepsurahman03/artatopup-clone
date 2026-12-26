@extends('layouts.app')

@php
    $loc = $currentLocale ?? 'id';
    $bgSub = $siteSettings['bg_subpage'] ?? 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:gigames/p/fcb71eecd50ed7644b65e461653497b8_11zon.png';
    $pageMap = [
        'about' => ['title' => 'Tentang Kami', 'sub' => 'Profil resmi platform top up game Artatopup Indonesia'],
        'privacy-policy' => ['title' => 'Kebijakan Privasi', 'sub' => 'Komitmen perlindungan data dan privasi pelanggan Artatopup'],
        'terms-and-conditions' => ['title' => 'Syarat & Ketentuan', 'sub' => 'Ketentuan penggunaan layanan dan transaksi di Artatopup'],
        'support' => ['title' => 'Dukungan Pelanggan', 'sub' => 'Hubungi tim Customer Service Artatopup yang siap membantu 24/7'],
        'faq' => ['title' => 'Pertanyaan Umum (FAQ)', 'sub' => 'Jawaban atas pertanyaan yang sering diajukan seputar top up'],
        'news' => ['title' => 'Berita & Informasi', 'sub' => 'Update event game, patch terbaru, dan promo spesial Artatopup'],
        'minigames' => ['title' => 'Mini Games Artatopup', 'sub' => 'Mainkan Lucky Spin harian dan kumpulkan poin reward Artatopup!'],
        'api-docs' => ['title' => 'Dokumentasi API H2H Reseller', 'sub' => 'Integrasikan sistem top up otomatis Artatopup ke website/aplikasi Anda'],
    ];
    $info = $pageMap[$page] ?? $pageMap['about'];
@endphp

@section('title', $info['title'] . ' | ' . ($siteSettings['judul'] ?? 'Artatopup'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 pt-6 space-y-6">
    <div class="relative rounded-2xl overflow-hidden bg-[#1a222c] border border-[#313c4c6b] min-h-[160px] p-6 sm:p-8 flex flex-col justify-center">
        <img src="{{ $bgSub }}" alt="" class="absolute inset-0 w-full h-full object-cover object-right opacity-85 pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-r from-[#13161c] via-[#13161c]/80 to-transparent pointer-events-none"></div>
        <div class="relative z-10 max-w-2xl space-y-1.5">
            <h1 class="text-xl sm:text-2xl font-extrabold text-white">{{ $info['title'] }}</h1>
            <p class="text-xs sm:text-sm text-gray-200">{{ $info['sub'] }}</p>
        </div>
    </div>

    @if($page === 'about')
        <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-6 seo-prose">
            {!! $siteSettings['about_html'] ?? '' !!}
        </div>
    @elseif($page === 'terms-and-conditions' || $page === 'privacy-policy')
        <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-6 seo-prose">
            {!! $siteSettings['terms_html'] ?? '' !!}
        </div>
    @elseif($page === 'support')
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ $siteSettings['whatsapp'] ?? 'https://wa.me/6285351221602' }}" target="_blank" rel="noopener" class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] hover:border-[#2979FF] p-6 space-y-2 transition">
                <div class="text-sm font-bold text-emerald-400">WhatsApp CS Resmi (24/7)</div>
                <p class="text-xs text-gray-300">Respon tercepat untuk kendala pesanan atau pendaftaran Reseller VIP.</p>
                <div class="text-xs font-extrabold text-white pt-1">+62 853-5122-1602 &rarr;</div>
            </a>
            <a href="{{ $siteSettings['instagram'] ?? 'https://instagram.com/codetech.id/' }}" target="_blank" rel="noopener" class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] hover:border-[#2979FF] p-6 space-y-2 transition">
                <div class="text-sm font-bold text-[#2979FF]">Instagram Official</div>
                <p class="text-xs text-gray-300">Ikuti @codetech.id untuk info giveaway dan kode promo mingguan.</p>
                <div class="text-xs font-extrabold text-white pt-1">@codetech.id &rarr;</div>
            </a>
            <a href="{{ $siteSettings['community_wa'] ?? '#' }}" target="_blank" rel="noopener" class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] hover:border-[#2979FF] p-6 space-y-2 transition">
                <div class="text-sm font-bold text-amber-300">Grup Komunitas Gamer</div>
                <p class="text-xs text-gray-300">Gabung komunitas mabar dan flash sale eksklusif Artatopup.</p>
                <div class="text-xs font-extrabold text-white pt-1">Gabung Grup &rarr;</div>
            </a>
        </div>
    @elseif($page === 'faq')
        <div class="space-y-3" x-data="{ openFaq: 0 }">
            @php
                $faqs = [
                    ['q' => 'Berapa lama proses masuknya Diamond / Top Up di Artatopup?', 'a' => 'Seluruh transaksi diproses otomatis 24 jam nonstop dalam waktu 1 - 5 detik setelah pembayaran QRIS, Virtual Account, E-Wallet, atau Saldo terverifikasi.'],
                    ['q' => 'Bagaimana jika pembayaran sudah berhasil namun item belum masuk?', 'a' => 'Silakan cek status faktur Anda di halaman Cek Transaksi. Jika dalam 5 menit belum masuk, hubungi WhatsApp CS kami dengan melampirkan Nomor Faktur.'],
                    ['q' => 'Bagaimana cara mendapatkan Harga Reseller (Silver, Gold, Pro)?', 'a' => 'Daftarkan akun di halaman Daftar, lalu upgrade level akun Reseller Anda melalui Dashboard atau hubungi tim kemitraan WhatsApp Artatopup.'],
                    ['q' => 'Metode pembayaran apa saja yang didukung?', 'a' => 'Kami mendukung Saldo Akun, QRIS All Payment, OVO, DANA, ShopeePay, GoPay, Alfamart, Indomaret, serta Virtual Account berbagai Bank Nasional.'],
                ];
            @endphp
            @foreach($faqs as $idx => $f)
                <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] overflow-hidden">
                    <button type="button" @click="openFaq = (openFaq === {{ $idx }} ? -1 : {{ $idx }})" class="w-full px-5 py-4 flex items-center justify-between text-left text-xs sm:text-sm font-bold text-white cursor-pointer">
                        <span>{{ $f['q'] }}</span>
                        <span class="text-[#2979FF]" x-text="openFaq === {{ $idx }} ? '−' : '+'"></span>
                    </button>
                    <div x-show="openFaq === {{ $idx }}" class="px-5 pb-4 text-xs text-gray-300 leading-relaxed">
                        {{ $f['a'] }}
                    </div>
                </div>
            @endforeach
        </div>
    @elseif($page === 'news')
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach([
                ['title' => 'Promo Kolaborasi MLBB x Hunter x Hunter Hadir di Artatopup!', 'date' => '26 Dec 2026', 'img' => 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:artatopup/p/1736573115h_MLBB_x_HxH.webp', 'slug' => 'mobile-legends'],
                ['title' => 'Semua Kebutuhan Robux & Gamepass Roblox Kini Makin Murah', 'date' => '24 Dec 2026', 'img' => 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:artatopup/p/1764488668_6d71dbb3.webp', 'slug' => 'roblox-via-login'],
                ['title' => 'Program Reseller Pro Artatopup: Margin Lebih Besar & Proses Kilat', 'date' => '20 Dec 2026', 'img' => 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:artatopup/p/1764488653_56702e7a.webp', 'slug' => 'free-fire'],
            ] as $art)
                <a href="{{ url('/' . $loc . '/beli/' . $art['slug']) }}" class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] hover:border-[#2979FF] overflow-hidden flex flex-col transition group">
                    <img src="{{ $art['img'] }}" alt="{{ $art['title'] }}" class="h-40 w-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="p-4 space-y-1.5">
                        <div class="text-[11px] text-[#2979FF] font-semibold">{{ $art['date'] }}</div>
                        <h3 class="text-sm font-bold text-white group-hover:text-[#2979FF] transition">{{ $art['title'] }}</h3>
                    </div>
                </a>
            @endforeach
        </div>
    @elseif($page === 'minigames')
        <div
            class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-8 text-center space-y-4 max-w-xl mx-auto"
            x-data="{
                spinning: false,
                prize: '',
                spin() {
                    if (this.spinning) return;
                    this.spinning = true;
                    this.prize = '';
                    const prizes = ['Voucher Kode Promo: ARTAHEMAT (5%)', 'Voucher Diskon WDP: WDPDISKON', 'Voucher Pengguna Baru: NEWGAMER', '5 Coin Reward Artatopup!'];
                    setTimeout(() => {
                        this.prize = prizes[Math.floor(Math.random() * prizes.length)];
                        this.spinning = false;
                    }, 1000);
                }
            }"
        >
            <div class="inline-block px-3 py-1 rounded-full bg-[#2979FF]/20 text-[#2979FF] text-xs font-bold">Mini Games Preview</div>
            <h2 class="text-xl font-extrabold text-white">Lucky Mystery Box Artatopup</h2>
            <p class="text-xs text-gray-300">Buka kotak misteri harian untuk mendapatkan kode promo top up spesial!</p>
            <div class="py-3">
                <button
                    type="button"
                    @click="spin()"
                    class="px-8 py-3 rounded-full bg-[#2979FF] hover:bg-blue-500 text-white text-sm font-extrabold shadow-lg shadow-[#2979FF]/30 transition cursor-pointer"
                    x-text="spinning ? 'Membuka Mystery Box...' : '🎁 Buka Mystery Box Sekarang'"
                ></button>
            </div>
            <div x-show="prize" class="rounded-xl bg-emerald-500/15 border border-emerald-500/30 p-4 text-xs font-bold text-emerald-300" x-text="'Selamat! Kamu mendapatkan ' + prize"></div>
        </div>
    @elseif($page === 'api-docs')
        <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-6 space-y-5 text-xs">
            <div>
                <h2 class="text-base font-bold text-white">Dokumentasi API Reseller H2H v1 (Artatopup)</h2>
                <p class="text-gray-300 mt-1">Gunakan header <code class="text-[#2979FF]">X-API-Key: {API_KEY_ANDA}</code> (dapatkan di halaman <a href="{{ url('/' . $loc . '/dashboard') }}" class="text-[#2979FF] underline">Dashboard Akun</a>) untuk bertransaksi otomatis.</p>
            </div>
            <pre class="rounded-xl bg-[#13161c] border border-[#313c4c] p-4 text-emerald-300 overflow-x-auto leading-relaxed">1. Cek Profil &amp; Saldo Reseller
GET {{ url('/api/v1/profile') }}
Header: X-API-Key: arta_live_xxxx

2. Daftar Produk &amp; Harga Level Anda
GET {{ url('/api/v1/services') }}
Header: X-API-Key: arta_live_xxxx

3. Buat Pesanan Top Up Otomatis (Potong Saldo)
POST {{ url('/api/v1/order') }}
Header: X-API-Key: arta_live_xxxx
Body: { "pid": "MLID5", "target": "12345678", "zone": "1234", "whatsapp": "085351221602" }

4. Cek Status Transaksi &amp; Serial Number (SN)
POST {{ url('/api/v1/status') }}
Header: X-API-Key: arta_live_xxxx
Body: { "invoice": "H2H20261227XXXXXXX" }</pre>
        </div>
    @endif
</div>
@endsection
