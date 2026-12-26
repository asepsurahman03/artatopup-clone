@extends('layouts.app')

@section('title', 'Top Up ' . $game->name . ' Murah - ' . $game->sub_name . ' | ' . ($siteSettings['judul'] ?? 'Artatopup'))

@section('content')
@php
    $loc = $currentLocale ?? 'id';
    $inputs = is_array($game->input_config) ? $game->input_config : [['name' => 'user_id', 'label' => 'User ID', 'placeholder' => 'User ID', 'type' => 'text']];
    $popup = $game->popup_notice;
@endphp

<div
    class="relative pb-24"
    x-data="{
        products: @js($productsForJs),
        payments: @js($paymentsForJs),
        noticeOpen: {{ !empty($popup) ? 'true' : 'false' }},
        guideOpen: false,
        howToOpen: false,
        paymentModalOpen: false,
        promoModalOpen: false,
        confirmModalOpen: false,
        descExpanded: false,
        seoExpanded: false,
        activeGroupFilter: 'all',
        expandedGroups: {},

        userId: '',
        zoneId: '',
        saveIdChecked: false,
        nickname: '',
        checkingNick: false,

        selectedProductId: null,
        selectedPaymentId: null,

        promoInput: '',
        appliedPromoCode: '',
        promoDiscount: 0,
        promoMessage: '',
        promoError: '',

        whatsapp: @js(auth()->check() ? auth()->user()->phone : ''),

        init() {
            const saved = localStorage.getItem('arta_saved_id_{{ $game->slug }}');
            if (saved) {
                try {
                    const parsed = JSON.parse(saved);
                    this.userId = parsed.userId || '';
                    this.zoneId = parsed.zoneId || '';
                    this.saveIdChecked = true;
                    if (this.userId) this.verifyNickname();
                } catch (e) {}
            }
        },
        toggleSaveId() {
            if (this.saveIdChecked && this.userId) {
                localStorage.setItem('arta_saved_id_{{ $game->slug }}', JSON.stringify({ userId: this.userId, zoneId: this.zoneId }));
                this.showToast('ID berhasil disimpan di perangkat ini!');
            } else {
                localStorage.removeItem('arta_saved_id_{{ $game->slug }}');
            }
        },
        async verifyNickname() {
            if (!{{ $game->check_id_enabled ? 'true' : 'false' }}) return;
            if (this.userId.trim().length < 4) { this.nickname = ''; return; }
            this.checkingNick = true;
            try {
                const res = await fetch('{{ route('api.check-nickname') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    },
                    body: JSON.stringify({ user_id: this.userId, zone_id: this.zoneId, game_slug: '{{ $game->slug }}' })
                });
                const data = await res.json();
                this.nickname = data.valid ? data.nickname : '';
            } catch (e) {
                this.nickname = '';
            } finally {
                this.checkingNick = false;
            }
            if (this.saveIdChecked) this.toggleSaveId();
        },
        selectedProduct() {
            return this.selectedProductId ? this.products[this.selectedProductId] : null;
        },
        selectedPayment() {
            return this.selectedPaymentId ? this.payments[this.selectedPaymentId] : null;
        },
        discountedBase() {
            const p = this.selectedProduct();
            if (!p) return 0;
            return Math.max(0, p.price - this.promoDiscount);
        },
        calcMethodTotal(pmId) {
            const p = this.selectedProduct();
            const pm = this.payments[pmId];
            if (!p || !pm) return 0;
            const base = this.discountedBase();
            const fee = Math.round(base * (pm.fee_percent / 100)) + pm.fee_flat;
            return base + fee;
        },
        currentFee() {
            const pm = this.selectedPayment();
            if (!pm || !this.selectedProduct()) return 0;
            const base = this.discountedBase();
            return Math.round(base * (pm.fee_percent / 100)) + pm.fee_flat;
        },
        grandTotal() {
            if (!this.selectedProduct() || !this.selectedPayment()) return 0;
            return this.discountedBase() + this.currentFee();
        },
        formatRp(n) {
            const v = Math.max(0, Math.round(Number(n) || 0));
            return 'Rp. ' + v.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        },
        selectProduct(id) {
            this.selectedProductId = id;
            if (this.appliedPromoCode) {
                this.applyPromoCode(this.appliedPromoCode);
            }
        },
        selectPayment(id) {
            const pm = this.payments[id];
            if (!pm || pm.is_maintenance) return;
            if (!this.selectedProduct()) {
                this.showToast('Pilih nominal produk terlebih dahulu!', 'error');
                return;
            }
            if (this.discountedBase() < pm.min_amount) {
                this.showToast('Minimal pembayaran metode ini ' + this.formatRp(pm.min_amount), 'error');
                return;
            }
            this.selectedPaymentId = id;
            this.paymentModalOpen = false;
        },
        async applyPromoCode(codeOverride = null) {
            const code = (codeOverride || this.promoInput).trim();
            this.promoError = '';
            this.promoMessage = '';
            if (!this.selectedProduct()) {
                this.promoError = 'Pilih nominal item terlebih dahulu sebelum memakai kode promo.';
                return;
            }
            if (!code) {
                this.promoError = 'Masukkan kode promo.';
                return;
            }
            try {
                const res = await fetch('{{ route('api.check-promo') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    },
                    body: JSON.stringify({ code: code, amount: this.selectedProduct().price })
                });
                const data = await res.json();
                if (data.valid) {
                    this.promoInput = data.code;
                    this.appliedPromoCode = data.code;
                    this.promoDiscount = data.discount;
                    this.promoMessage = data.message;
                    this.promoModalOpen = false;
                } else {
                    this.appliedPromoCode = '';
                    this.promoDiscount = 0;
                    this.promoError = data.message;
                }
            } catch (e) {
                this.promoError = 'Gagal memeriksa kode promo.';
            }
        },
        proceedConfirmation() {
            if (!this.userId.trim()) {
                this.showToast('Mohon lengkapi {{ $inputs[0]['label'] ?? 'User ID' }} terlebih dahulu!', 'error');
                document.getElementById('card-form-id')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
            @if(count($inputs) > 1)
            if (!this.zoneId.trim()) {
                this.showToast('Mohon lengkapi {{ $inputs[1]['label'] ?? 'Server' }} terlebih dahulu!', 'error');
                document.getElementById('card-form-id')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
            @endif
            if (!this.selectedProduct()) {
                this.showToast('Silakan pilih nominal produk terlebih dahulu!', 'error');
                return;
            }
            if (!this.selectedPayment()) {
                this.paymentModalOpen = true;
                this.showToast('Silakan pilih metode pembayaran!', 'error');
                return;
            }
            if (this.whatsapp.trim().length < 8) {
                this.showToast('Masukkan nomor telepon / WhatsApp yang aktif!', 'error');
                document.getElementById('card-whatsapp')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
            this.confirmModalOpen = true;
        }
    }"
>
    {{-- Top Subtle Blurred Ambient Backdrop --}}
    <div class="absolute inset-x-0 top-0 h-72 overflow-hidden pointer-events-none select-none opacity-20">
        <img src="{{ $game->banner ?: $game->thumbnail }}" alt="" class="w-full h-full object-cover blur-2xl scale-110">
        <div class="absolute inset-0 bg-gradient-to-b from-transparent to-[#13161c]"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 pt-6 space-y-6">
        {{-- 3-COLUMN DESKTOP LAYOUT --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

            {{-- LEFT SIDEBAR: Ulasan & Penilaian + Auth CTA Card --}}
            <aside class="lg:col-span-3 space-y-5 order-3 lg:order-1">
                <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-5">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-sm sm:text-base font-bold text-white">Ulasan &amp; Penilaian</h2>
                        <a href="{{ url('/' . $loc . '/reviews?game=' . $game->slug) }}" title="Lihat Semua Ulasan" class="text-gray-400 hover:text-[#2979FF] transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                        </a>
                    </div>

                    <div class="flex items-center gap-3 mb-1.5">
                        <svg class="w-10 h-10 text-yellow-400 fill-yellow-400" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        <span class="text-4xl font-extrabold text-white">{{ number_format($game->rating_avg, 0) }}</span>
                    </div>
                    <p class="text-xs text-gray-400 mb-5">Berdasarkan total {{ number_format($game->rating_count, 0, ',', '.') }} rating</p>

                    <h3 class="text-xs font-bold text-white mb-3">Ulasan Produk</h3>
                    <div class="divide-y divide-[#313c4c6b]">
                        @forelse($game->reviews as $rev)
                            <div class="py-3 first:pt-0 last:pb-0 space-y-1.5">
                                <div class="flex items-center gap-2.5">
                                    <img src="{{ $rev->avatar }}" alt="User" class="w-9 h-9 rounded-full object-cover shrink-0 bg-[#2b303a]">
                                    <div class="min-w-0">
                                        <div class="text-[11px] text-gray-400">{{ $rev->reviewed_label ?? $rev->created_at?->format('d M Y, H:i:s') }}</div>
                                        <div class="text-xs font-semibold text-gray-200 truncate">{{ $rev->masked_phone }}</div>
                                        <div class="flex items-center gap-0.5 text-yellow-400 mt-0.5">
                                            @for($i = 0; $i < $rev->rating; $i++)
                                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                            @endfor
                                        </div>
                                    </div>
                                </div>
                                @if(!empty($rev->comment))
                                    <p class="text-xs italic font-semibold text-white">"{{ $rev->comment }}"</p>
                                @endif
                            </div>
                        @empty
                            <p class="text-xs text-gray-400 py-3">Belum ada ulasan tertulis untuk produk ini.</p>
                        @endforelse
                    </div>
                </div>

                @include('partials.auth-cta-card')
            </aside>

            {{-- CENTER MAIN ORDER FORM COLUMN --}}
            <div class="lg:col-span-6 space-y-4 order-1 lg:order-2">

                {{-- Game Cover & Info Header Card --}}
                <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] overflow-hidden">
                    <div class="relative h-44 sm:h-56 bg-[#242b38]">
                        <img src="{{ $game->banner ?: $game->thumbnail }}" alt="{{ $game->name }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#1a222c] via-transparent to-transparent"></div>

                        {{-- Overlapping Bottom-Right 3:4 Game Thumbnail --}}
                        <div class="absolute right-5 -bottom-12 w-28 sm:w-32 aspect-[3/4] rounded-xl overflow-hidden shadow-2xl border border-white/15 bg-[#13161c] z-10">
                            <img src="{{ $game->thumbnail }}" alt="{{ $game->name }}" class="w-full h-full object-cover">
                        </div>
                    </div>

                    <div class="p-5 pt-4">
                        <div class="pr-32 sm:pr-36 min-h-[52px]">
                            <h1 class="text-lg sm:text-xl font-extrabold text-white">{{ $game->name }}</h1>
                            <p class="text-xs text-gray-300 mt-0.5">{{ $game->sub_name }}</p>
                        </div>

                        <div class="mt-3 text-xs sm:text-[13px] text-gray-300 leading-relaxed" :class="descExpanded ? '' : 'line-clamp-3'">
                            {!! $game->description !!}
                        </div>
                        <button
                            type="button"
                            @click="descExpanded = !descExpanded"
                            class="text-xs font-semibold text-[#2979FF] hover:underline mt-1 cursor-pointer"
                            x-text="descExpanded ? 'Sembunyikan' : 'Selengkapnya'"
                        >Selengkapnya</button>

                        {{-- 4 Feature Pills + Blue Cara Pembelian Button --}}
                        <div class="flex flex-wrap items-center gap-2 mt-4">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#313c4c]/70 text-[11px] font-medium text-gray-200">
                                <span>🎧</span><span>Layanan Pelanggan 24/7</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#313c4c]/70 text-[11px] font-medium text-gray-200">
                                <span>🛡️</span><span>Pembayaran yang Aman</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#313c4c]/70 text-[11px] font-medium text-gray-200">
                                <span>👍</span><span>Jaminan Layanan</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#313c4c]/70 text-[11px] font-medium text-gray-200">
                                <span>⚡</span><span>Pengiriman Instan</span>
                            </span>
                            <button
                                type="button"
                                @click="howToOpen = true"
                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#2979FF] hover:bg-blue-500 text-[11px] font-bold text-white transition cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 16v-4m0-4h.01"/></svg>
                                <span>Cara Pembelian</span>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- STEP 1: Detail Formulir Pemesanan --}}
                <div id="card-form-id" class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-5 space-y-3.5">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h2 class="text-sm font-bold text-white">Detail Formulir Pemesanan</h2>
                            <label class="inline-flex items-center gap-1.5 text-[11px] text-gray-400 mt-0.5 cursor-pointer select-none">
                                <span>Simpan ID dengan fitur ini</span>
                                <input type="checkbox" x-model="saveIdChecked" @change="toggleSaveId()" class="rounded border-gray-600 text-[#2979FF] focus:ring-0">
                                <span class="font-bold text-white hover:text-[#2979FF]">Save ID</span>
                            </label>
                        </div>
                        @if($game->guide_image)
                            <button
                                type="button"
                                @click="guideOpen = true"
                                title="Petunjuk Menemukan ID"
                                class="w-6 h-6 rounded-full border border-gray-400 text-gray-300 hover:border-[#2979FF] hover:text-[#2979FF] flex items-center justify-center text-xs font-bold transition cursor-pointer"
                            >?</button>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 {{ count($inputs) > 1 ? 'sm:grid-cols-2' : '' }} gap-3">
                        @foreach($inputs as $idx => $inp)
                            <div>
                                <label class="block text-xs font-medium text-gray-300 mb-1.5">{{ $inp['label'] }}</label>
                                @if(($inp['type'] ?? 'text') === 'select')
                                    <select
                                        x-model="{{ $idx === 0 ? 'userId' : 'zoneId' }}"
                                        @change="verifyNickname()"
                                        class="w-full h-10 rounded-xl bg-[#13161c] border border-[#313c4c] px-3.5 text-xs text-white focus:outline-none focus:border-[#2979FF]"
                                    >
                                        <option value="">{{ $inp['placeholder'] }}</option>
                                        @foreach(($inp['options'] ?? []) as $opt)
                                            <option value="{{ $opt }}">{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    <input
                                        type="{{ $inp['type'] ?? 'text' }}"
                                        x-model="{{ $idx === 0 ? 'userId' : 'zoneId' }}"
                                        @blur="verifyNickname()"
                                        placeholder="{{ $inp['placeholder'] }}"
                                        class="w-full h-10 rounded-xl bg-[#13161c] border border-[#313c4c] px-3.5 text-xs text-white placeholder-gray-500 focus:outline-none focus:border-[#2979FF] transition"
                                    >
                                @endif
                            </div>
                        @endforeach
                    </div>

                    {{-- Verified Nickname Pill --}}
                    <div x-cloak x-show="checkingNick || nickname" class="pt-0.5">
                        <div x-show="checkingNick" class="text-xs text-gray-400">Mengecek akun...</div>
                        <div x-show="!checkingNick && nickname" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs font-semibold">
                            <span>✓ Nickname:</span>
                            <strong class="text-white" x-text="nickname"></strong>
                        </div>
                    </div>

                    @if($game->info_form)
                        <p class="text-[11px] text-gray-400 leading-relaxed">{{ $game->info_form }}</p>
                    @endif
                </div>

                {{-- STEP 2: Pilih Nominal --}}
                <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-5 space-y-5">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <h2 class="text-sm font-bold text-white">Pilih Nominal</h2>
                            @auth
                                <span class="text-[11px] font-semibold text-[#2979FF]">Harga Level: {{ strtoupper(auth()->user()->tier) }}</span>
                            @endauth
                        </div>

                        {{-- Sub-Category Filter Pills --}}
                        @if($game->productGroups->count() > 1)
                            <div class="flex flex-wrap gap-2">
                                @foreach($game->productGroups as $grp)
                                    <button
                                        type="button"
                                        @click="activeGroupFilter = (activeGroupFilter === '{{ $grp->id }}' ? 'all' : '{{ $grp->id }}')"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border text-xs font-semibold transition cursor-pointer"
                                        :class="activeGroupFilter === '{{ $grp->id }}' ? 'bg-[#2979FF]/20 border-[#2979FF] text-[#2979FF]' : 'bg-[#313c4c]/50 border-[#313c4c] text-[#2979FF] hover:border-[#2979FF]/60'"
                                    >
                                        @if($grp->icon)
                                            <img src="{{ $grp->icon }}" alt="" class="w-4 h-4 object-contain">
                                        @endif
                                        <span>{{ $grp->name }}</span>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Product Groups & 3-Column Patterned Nominal Cards --}}
                    @foreach($game->productGroups as $grp)
                        <div x-show="activeGroupFilter === 'all' || activeGroupFilter === '{{ $grp->id }}'" class="space-y-3">
                            <h3 class="text-xs font-bold text-white">{{ $grp->name }}</h3>

                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                @foreach($grp->products as $pIdx => $prod)
                                    @php $displayPrice = $prod->priceForTier($userTier); @endphp
                                    <button
                                        type="button"
                                        x-show="{{ $pIdx < 9 ? 'true' : 'false' }} || expandedGroups['{{ $grp->id }}'] || activeGroupFilter === '{{ $grp->id }}'"
                                        @click="selectProduct({{ $prod->id }})"
                                        :class="selectedProductId === {{ $prod->id }} ? 'nominal-card-selected' : 'border-[#313c4c6b] hover:border-[#2979FF]/60'"
                                        class="nominal-card-pattern relative rounded-xl border overflow-hidden flex flex-col justify-between text-center transition-all duration-200 cursor-pointer min-h-[132px] group"
                                    >
                                        {{-- Reward Points Badge (e.g. Weekly Pass 1..5) --}}
                                        @if($prod->reward_points > 0)
                                            <span class="absolute top-2 left-2 px-1.5 py-0.5 rounded-md bg-black/55 border border-white/10 text-[10px] font-bold text-white flex items-center gap-1">
                                                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                                <span>{{ $prod->reward_points }}</span>
                                            </span>
                                        @endif

                                        {{-- Product Title & Center Icon --}}
                                        <div class="px-2.5 pt-3.5 pb-2 flex-1 flex flex-col items-center justify-between gap-2">
                                            <span class="text-[11px] sm:text-xs font-bold text-white leading-snug line-clamp-2">
                                                {{ $prod->name }}
                                            </span>
                                            @if($prod->icon)
                                                <img src="{{ $prod->icon }}" alt="{{ $prod->name }}" loading="lazy" class="w-9 h-9 object-contain group-hover:scale-110 transition-transform">
                                            @else
                                                <div class="h-4"></div>
                                            @endif
                                        </div>

                                        {{-- Bottom Price Strip --}}
                                        <div class="w-full py-2 px-2 bg-black/25 border-t border-white/5">
                                            <div class="text-xs font-extrabold text-white">
                                                Rp. {{ number_format($displayPrice, 0, ',', '.') }}
                                            </div>
                                            @if($prod->original_price && $prod->original_price > $displayPrice)
                                                <div class="text-[10px] text-gray-400 line-through">
                                                    Rp. {{ number_format($prod->original_price, 0, ',', '.') }}
                                                </div>
                                            @endif
                                        </div>
                                    </button>
                                @endforeach
                            </div>

                            @if($grp->products->count() > 9)
                                <div class="text-center pt-1" x-show="activeGroupFilter === 'all'">
                                    <button
                                        type="button"
                                        @click="expandedGroups['{{ $grp->id }}'] = !expandedGroups['{{ $grp->id }}']"
                                        class="text-xs font-semibold text-[#2979FF] hover:underline cursor-pointer"
                                        x-text="expandedGroups['{{ $grp->id }}'] ? 'Sembunyikan' : 'Selengkapnya'"
                                    >Selengkapnya</button>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                {{-- STEP 3: Metode Pembayaran --}}
                <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-5 space-y-3">
                    <h2 class="text-sm font-bold text-white">Metode Pembayaran</h2>
                    <button
                        type="button"
                        @click="paymentModalOpen = true"
                        class="w-full min-h-12 rounded-xl bg-[#13161c] border border-[#313c4c] hover:border-[#2979FF] px-4 py-2.5 flex items-center justify-between text-xs transition cursor-pointer"
                    >
                        <template x-if="!selectedPayment()">
                            <span class="text-gray-400 font-medium">Pilih Metode Pembayaran</span>
                        </template>
                        <template x-if="selectedPayment()">
                            <div class="flex items-center gap-3">
                                <img :src="selectedPayment().logo" :alt="selectedPayment().name" class="h-6 w-auto object-contain">
                                <div class="text-left">
                                    <div class="font-bold text-white" x-text="selectedPayment().name"></div>
                                    <div class="text-[10px] text-gray-400" x-text="selectedPayment().info"></div>
                                </div>
                            </div>
                        </template>

                        <div class="flex items-center gap-2">
                            <template x-if="selectedPayment() && selectedProduct()">
                                <span class="font-extrabold text-[#2979FF]" x-text="formatRp(grandTotal())"></span>
                            </template>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </button>
                </div>

                {{-- STEP 4: Kode Promo --}}
                <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-5 space-y-3">
                    <h2 class="text-sm font-bold text-white">Kode Promo</h2>
                    <div class="flex items-center gap-2 rounded-xl bg-[#13161c] border border-[#313c4c] p-1.5 pl-3.5 focus-within:border-[#2979FF]">
                        <input
                            type="text"
                            x-model="promoInput"
                            placeholder="Kode Promo"
                            class="w-full bg-transparent text-xs text-white placeholder-gray-500 focus:outline-none uppercase"
                        >
                        <button
                            type="button"
                            @click="applyPromoCode()"
                            class="px-3.5 py-2 rounded-lg bg-[#2979FF]/30 hover:bg-[#2979FF] text-white text-xs font-semibold transition shrink-0 cursor-pointer"
                        >
                            Cek Promo
                        </button>
                    </div>

                    <p x-show="promoMessage" x-text="promoMessage" class="text-xs font-semibold text-emerald-400"></p>
                    <p x-show="promoError" x-text="promoError" class="text-xs font-semibold text-red-400"></p>
                    <p class="text-[11px] text-gray-400">*Optional: Jika tidak mempunyai kode promo abaikan saja</p>

                    <button
                        type="button"
                        @click="promoModalOpen = true"
                        class="w-full py-2.5 rounded-xl border border-[#2979FF]/60 hover:bg-[#2979FF]/10 text-[#2979FF] text-xs font-bold transition cursor-pointer"
                    >
                        Pakai Promo Yang Tersedia
                    </button>
                </div>

                {{-- STEP 5: Selesaikan Pembayaran --}}
                <div id="card-whatsapp" class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-5 space-y-3">
                    <h2 class="text-sm font-bold text-white">Selesaikan Pembayaran <span class="text-red-500">*</span></h2>
                    <div class="flex items-center gap-2.5 h-11 rounded-xl bg-[#13161c] border border-[#313c4c] px-3.5 focus-within:border-[#2979FF]">
                        <img src="https://flagcdn.com/w40/id.png" alt="ID" class="w-5 h-3.5 object-cover rounded-[2px] shrink-0">
                        <input
                            type="tel"
                            x-model="whatsapp"
                            placeholder="Masukkan nomor telepon Anda"
                            class="w-full bg-transparent text-xs text-white placeholder-gray-500 focus:outline-none"
                        >
                    </div>
                    <p class="text-[11px] text-gray-400">
                        Dengan membeli otomatis saya menyetujui
                        <a href="{{ url('/' . $loc . '/terms-and-conditions') }}" class="underline text-gray-200 hover:text-[#2979FF]">Syarat &amp; Ketentuan</a>
                        dan
                        <a href="{{ url('/' . $loc . '/privacy-policy') }}" class="underline text-gray-200 hover:text-[#2979FF]">Kebijakan Privasi</a>
                    </p>
                </div>
            </div>

            {{-- RIGHT SIDEBAR: Rekomendasi --}}
            <aside class="lg:col-span-3 order-2 lg:order-3">
                <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-4 space-y-3">
                    <h2 class="text-sm sm:text-base font-bold text-white px-1">Rekomendasi</h2>
                    <div class="space-y-2.5">
                        @foreach($recommendations as $rec)
                            <a
                                href="{{ url('/' . $loc . '/beli/' . $rec->slug) }}"
                                class="flex items-center gap-3 p-2.5 rounded-xl bg-[#13161c]/70 border border-[#313c4c6b]/50 hover:border-[#2979FF] transition group"
                            >
                                <img src="{{ $rec->thumbnail }}" alt="{{ $rec->name }}" loading="lazy" class="w-12 h-12 rounded-xl object-cover shrink-0">
                                <div class="min-w-0">
                                    <div class="text-xs sm:text-sm font-semibold text-gray-100 group-hover:text-[#2979FF] truncate transition">{{ $rec->name }}</div>
                                    <div class="text-[11px] text-gray-400 truncate">{{ $rec->sub_name }}</div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>

        {{-- FULL-WIDTH COLLAPSIBLE SEO ARTICLE CARD --}}
        @if(!empty($game->seo_content))
            <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-6">
                <div class="seo-prose overflow-hidden transition-all" :class="seoExpanded ? '' : 'max-h-24'">
                    {!! $game->seo_content !!}
                </div>
                <button
                    type="button"
                    @click="seoExpanded = !seoExpanded"
                    class="text-xs font-semibold text-[#2979FF] hover:underline mt-2 cursor-pointer"
                    x-text="seoExpanded ? 'Sembunyikan' : 'Selengkapnya'"
                >Selengkapnya</button>
            </div>
        @endif
    </div>

    {{-- STICKY BOTTOM CHECKOUT BAR (Slides up when a product nominal is selected) --}}
    <div
        x-cloak
        x-show="selectedProduct() !== null"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="translate-y-full opacity-0"
        x-transition:enter-end="translate-y-0 opacity-100"
        class="fixed bottom-0 inset-x-0 z-40 bg-[#13161c]/95 backdrop-blur-md border-t border-[#313c4c6b] py-3 px-4 shadow-2xl"
    >
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
            <div>
                <div class="text-xs sm:text-sm font-bold text-gray-200" x-text="selectedProduct()?.name"></div>
                <div class="text-sm sm:text-base font-extrabold text-[#2979FF]" x-text="selectedPayment() ? formatRp(grandTotal()) : 'Rp. 0'"></div>
                <div class="flex items-center gap-1.5 text-[11px] text-gray-400 mt-0.5">
                    <span class="text-emerald-400">🛡️</span>
                    <span>Pembayaran Anda terjamin aman</span>
                </div>
            </div>

            <button
                type="button"
                @click="proceedConfirmation()"
                class="h-11 px-6 sm:px-8 rounded-full bg-[#2979FF] hover:bg-blue-500 text-white text-xs sm:text-sm font-bold flex items-center gap-2 shadow-lg shadow-[#2979FF]/30 transition cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2"/></svg>
                <span>Lanjutkan</span>
            </button>
        </div>
    </div>

    {{-- MODAL 1: ON-LOAD REGIONAL NOTICE ("MOHON DIBACA !!") --}}
    @if(!empty($popup))
        <div
            x-cloak
            x-show="noticeOpen"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-xs"
            @click.self="noticeOpen = false"
        >
            <div class="w-full max-w-lg rounded-2xl bg-[#13161c] border border-[#313c4c] p-6 shadow-2xl relative">
                <button @click="noticeOpen = false" class="absolute top-4 right-4 w-7 h-7 rounded-md border border-gray-500 text-gray-300 hover:text-white flex items-center justify-center text-sm cursor-pointer">&times;</button>
                <h3 class="text-base font-extrabold text-white mb-3">{{ $popup['title'] ?? 'MOHON DIBACA !!' }}</h3>
                <div class="text-xs sm:text-[13px] text-gray-200 space-y-2 leading-relaxed">
                    <p>{{ $popup['subtitle'] ?? '' }}</p>
                    @if(!empty($popup['region_check_url']))
                        <p>
                            {{ $popup['region_check_label'] ?? 'Cek Region : ' }}
                            <a href="{{ url($popup['region_check_url']) }}" class="underline font-bold text-white hover:text-[#2979FF]">{{ $popup['region_check_link_text'] ?? 'klik di sini' }}</a>
                        </p>
                    @endif
                    @if(!empty($popup['regions']))
                        <div class="pt-2 space-y-1.5">
                            @foreach($popup['regions'] as $reg)
                                <div>
                                    <span>{{ $reg['label'] }} : </span>
                                    <a href="{{ url('/' . $loc . '/beli/' . $reg['slug']) }}" class="underline font-semibold text-white hover:text-[#2979FF] break-all">
                                        {{ url('/' . $loc . '/beli/' . $reg['slug']) }}
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <p class="pt-3 italic text-gray-300">{{ $popup['footer'] ?? 'Terima Kasih' }}</p>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL 2: PILIH METODE PEMBAYARAN (Exact Artatopup Payment Dialog) --}}
    <div
        x-cloak
        x-show="paymentModalOpen"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-xs"
        @click.self="paymentModalOpen = false"
    >
        <div class="w-full max-w-lg rounded-2xl bg-[#13161c] border border-[#313c4c] shadow-2xl overflow-hidden flex flex-col max-h-[85vh]">
            <div class="flex items-center justify-between px-5 py-4 border-b border-[#313c4c6b]">
                <h3 class="text-base font-bold text-white">Pilih Metode Pembayaran</h3>
                <button @click="paymentModalOpen = false" class="text-gray-400 hover:text-white text-lg cursor-pointer">&times;</button>
            </div>

            <div class="overflow-y-auto divide-y divide-[#313c4c6b]">
                @foreach($paymentGroups as $groupName => $methods)
                    <div>
                        <div class="px-5 py-2.5 bg-[#1a222c] text-xs font-bold text-white">
                            {{ $groupName }}
                        </div>
                        <div class="divide-y divide-[#313c4c6b]/60">
                            @foreach($methods as $pm)
                                @if($pm->requires_login && !auth()->check())
                                    <div class="px-5 py-3.5 bg-[#313c4c]/40 flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-3.5">
                                            <img src="{{ $pm->logo }}" alt="{{ $pm->name }}" class="w-8 h-8 object-contain">
                                            <div>
                                                <div class="text-xs sm:text-sm font-bold text-white">{{ $pm->name }}</div>
                                                <div class="text-[11px] text-gray-300">{{ $pm->info }}</div>
                                            </div>
                                        </div>
                                        <a href="{{ url('/' . $loc . '/auth/login') }}" class="px-4 py-1.5 rounded-full bg-[#2979FF] hover:bg-blue-500 text-white text-xs font-bold transition">
                                            Masuk
                                        </a>
                                    </div>
                                @else
                                    <button
                                        type="button"
                                        @click="selectPayment({{ $pm->id }})"
                                        :disabled="{{ $pm->is_maintenance ? 'true' : 'false' }}"
                                        class="w-full px-5 py-3.5 flex items-center justify-between gap-3 text-left transition {{ $pm->is_maintenance ? 'opacity-50 cursor-not-allowed bg-[#13161c]' : 'hover:bg-[#1a222c] cursor-pointer' }}"
                                    >
                                        <div class="flex items-center gap-3.5">
                                            <img src="{{ $pm->logo }}" alt="{{ $pm->name }}" class="h-7 w-12 object-contain">
                                            <div>
                                                <div class="text-xs sm:text-sm font-bold text-white flex items-center gap-2">
                                                    <span>{{ $pm->name }}</span>
                                                    @if($pm->is_maintenance)
                                                        <span class="px-1.5 py-0.5 rounded bg-red-500/20 text-red-400 text-[10px] font-semibold">Gangguan</span>
                                                    @endif
                                                </div>
                                                <div class="text-[11px] text-gray-400">
                                                    {{ $pm->info }}
                                                    @if($pm->requires_login && auth()->check())
                                                        (Saldo Anda: Rp. {{ number_format(auth()->user()->balance, 0, ',', '.') }})
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="text-right shrink-0">
                                            <template x-if="selectedProduct() && discountedBase() >= {{ $pm->min_amount }}">
                                                <span class="text-xs sm:text-sm font-bold text-[#2979FF]" x-text="formatRp(calcMethodTotal({{ $pm->id }}))"></span>
                                            </template>
                                            <template x-if="!selectedProduct() || discountedBase() < {{ $pm->min_amount }}">
                                                <span class="text-[11px] text-gray-500">Min. Rp. {{ number_format($pm->min_amount, 0, ',', '.') }}</span>
                                            </template>
                                        </div>
                                    </button>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="px-5 py-3 border-t border-[#313c4c6b] flex justify-end bg-[#13161c]">
                <button
                    type="button"
                    @click="paymentModalOpen = false"
                    class="px-5 py-2 rounded-xl border border-[#2979FF]/70 text-[#2979FF] hover:bg-[#2979FF]/10 text-xs font-bold transition cursor-pointer"
                >Cancel</button>
            </div>
        </div>
    </div>

    {{-- MODAL 3: PROMO YANG TERSEDIA --}}
    <div
        x-cloak
        x-show="promoModalOpen"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-xs"
        @click.self="promoModalOpen = false"
    >
        <div class="w-full max-w-md rounded-2xl bg-[#13161c] border border-[#313c4c] p-5 shadow-2xl space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-white">Promo Yang Tersedia</h3>
                <button @click="promoModalOpen = false" class="text-gray-400 hover:text-white text-lg cursor-pointer">&times;</button>
            </div>

            <div class="space-y-3 max-h-[60vh] overflow-y-auto">
                @forelse($publicPromos as $pr)
                    <div class="rounded-xl bg-[#1a222c] border border-[#313c4c] p-3.5 flex items-center justify-between gap-3">
                        <div class="space-y-1">
                            <div class="inline-block px-2 py-0.5 rounded bg-[#2979FF]/20 text-[#2979FF] text-xs font-extrabold">{{ $pr->code }}</div>
                            <div class="text-xs font-bold text-white">{{ $pr->title }}</div>
                            <p class="text-[11px] text-gray-400">{{ $pr->description }}</p>
                        </div>
                        <button
                            type="button"
                            @click="applyPromoCode('{{ $pr->code }}')"
                            class="px-3.5 py-2 rounded-lg bg-[#2979FF] hover:bg-blue-500 text-white text-xs font-bold shrink-0 cursor-pointer"
                        >Pakai</button>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 text-center py-4">Belum ada promo publik saat ini.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- MODAL 4: KONFIRMASI DETAIL PESANAN --}}
    <div
        x-cloak
        x-show="confirmModalOpen"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-xs"
        @click.self="confirmModalOpen = false"
    >
        <form
            method="POST"
            action="{{ route('order.store', ['locale' => $loc]) }}"
            class="w-full max-w-md rounded-2xl bg-[#13161c] border border-[#313c4c] p-6 shadow-2xl space-y-4"
        >
            @csrf
            <input type="hidden" name="game_id" value="{{ $game->id }}">
            <input type="hidden" name="product_id" :value="selectedProductId">
            <input type="hidden" name="payment_method_id" :value="selectedPaymentId">
            <input type="hidden" name="target_user_id" :value="userId">
            <input type="hidden" name="target_zone_id" :value="zoneId">
            <input type="hidden" name="target_nickname" :value="nickname">
            <input type="hidden" name="promo_code" :value="appliedPromoCode">
            <input type="hidden" name="whatsapp" :value="whatsapp">

            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-white">Detail Pesanan</h3>
                <button type="button" @click="confirmModalOpen = false" class="text-gray-400 hover:text-white text-lg cursor-pointer">&times;</button>
            </div>
            <p class="text-xs text-gray-400">Pastikan seluruh data akun tujuan dan nominal pesanan sudah benar.</p>

            <div class="rounded-xl bg-[#1a222c] border border-[#313c4c6b] p-4 space-y-2.5 text-xs">
                <div class="flex justify-between gap-2">
                    <span class="text-gray-400">Layanan</span>
                    <span class="font-bold text-white">{{ $game->name }}</span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-gray-400">Nominal</span>
                    <span class="font-bold text-white" x-text="selectedProduct()?.name"></span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-gray-400">Tujuan ID</span>
                    <span class="font-bold text-white" x-text="zoneId ? (userId + ' (' + zoneId + ')') : userId"></span>
                </div>
                <template x-if="nickname">
                    <div class="flex justify-between gap-2">
                        <span class="text-gray-400">Nickname</span>
                        <span class="font-bold text-emerald-400" x-text="nickname"></span>
                    </div>
                </template>
                <div class="flex justify-between gap-2">
                    <span class="text-gray-400">Pembayaran</span>
                    <span class="font-bold text-white" x-text="selectedPayment()?.name"></span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-gray-400">Nomor Telepon</span>
                    <span class="font-bold text-white" x-text="whatsapp"></span>
                </div>
                <div class="border-t border-[#313c4c6b] pt-2.5 flex justify-between gap-2">
                    <span class="text-gray-400">Harga Produk</span>
                    <span class="text-white" x-text="formatRp(selectedProduct()?.price || 0)"></span>
                </div>
                <template x-if="promoDiscount > 0">
                    <div class="flex justify-between gap-2 text-emerald-400">
                        <span>Diskon Promo</span>
                        <span x-text="'- ' + formatRp(promoDiscount)"></span>
                    </div>
                </template>
                <div class="flex justify-between gap-2">
                    <span class="text-gray-400">Biaya Layanan</span>
                    <span class="text-white" x-text="formatRp(currentFee())"></span>
                </div>
                <div class="border-t border-[#313c4c6b] pt-2.5 flex justify-between gap-2 text-sm">
                    <span class="font-bold text-white">Total Bayar</span>
                    <span class="font-extrabold text-[#2979FF]" x-text="formatRp(grandTotal())"></span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-1">
                <button
                    type="button"
                    @click="confirmModalOpen = false"
                    class="py-2.5 rounded-xl border border-[#313c4c] text-gray-300 hover:text-white text-xs font-bold cursor-pointer"
                >Batal</button>
                <button
                    type="submit"
                    class="py-2.5 rounded-xl bg-[#2979FF] hover:bg-blue-500 text-white text-xs font-bold shadow-lg shadow-[#2979FF]/30 cursor-pointer"
                >Bayar Sekarang</button>
            </div>
            <a
                :href="'https://wa.me/{{ preg_replace('/\D/', '', $siteSettings['cs_phone'] ?? '6285351221602') }}?text=' + encodeURIComponent('Halo Admin, saya mau pesan {{ $game->name }}:\nItem: ' + (selectedProduct()?.name || '-') + '\nID Tujuan: ' + (zoneId ? (userId + ' (' + zoneId + ')') : userId) + '\nPembayaran: ' + (selectedPayment()?.name || '-') + '\nTotal: ' + formatRp(grandTotal()))"
                target="_blank"
                rel="noopener"
                class="w-full py-2.5 rounded-xl border border-emerald-500/50 bg-emerald-500/10 hover:bg-emerald-600 text-emerald-300 hover:text-white text-xs font-bold flex items-center justify-center gap-2 transition"
            >
                <span>💬 Pesan Langsung via WA Admin</span>
            </a>
        </form>
    </div>

    {{-- MODAL 5: GUIDE IMAGE & CARA PEMBELIAN --}}
    @if($game->guide_image)
        <div x-cloak x-show="guideOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-xs" @click.self="guideOpen = false">
            <div class="max-w-lg w-full rounded-2xl bg-[#13161c] border border-[#313c4c] p-4 shadow-2xl">
                <div class="flex justify-between items-center mb-3">
                    <h3 class="text-sm font-bold text-white">Petunjuk Menemukan ID</h3>
                    <button @click="guideOpen = false" class="text-gray-400 hover:text-white text-lg cursor-pointer">&times;</button>
                </div>
                <img src="{{ $game->guide_image }}" alt="Guide" class="w-full h-auto rounded-xl">
            </div>
        </div>
    @endif

    <div x-cloak x-show="howToOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-xs" @click.self="howToOpen = false">
        <div class="max-w-md w-full rounded-2xl bg-[#13161c] border border-[#313c4c] p-5 shadow-2xl space-y-3">
            <div class="flex justify-between items-center">
                <h3 class="text-base font-bold text-white">Cara Pembelian di Artatopup</h3>
                <button @click="howToOpen = false" class="text-gray-400 hover:text-white text-lg cursor-pointer">&times;</button>
            </div>
            <ol class="list-decimal pl-5 space-y-2 text-xs text-gray-300 leading-relaxed">
                <li>Masukkan <strong>User ID / Tujuan</strong> akun game Anda dengan benar.</li>
                <li>Pilih <strong>Nominal {{ $game->sub_name }}</strong> yang ingin dibeli.</li>
                <li>Klik <strong>Pilih Metode Pembayaran</strong> (QRIS, E-Wallet, Virtual Account, Retail, atau Saldo).</li>
                <li>Masukkan <strong>Kode Promo</strong> jika tersedia.</li>
                <li>Masukkan <strong>Nomor WhatsApp</strong> aktif untuk notifikasi faktur, lalu klik <strong>Lanjutkan</strong>.</li>
            </ol>
        </div>
    </div>
</div>
@endsection
