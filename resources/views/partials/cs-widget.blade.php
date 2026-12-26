@php
    $csPhone = preg_replace('/\D/', '', $siteSettings['cs_phone'] ?? '6285351221602');
    $isOrderPage = request()->is('*/beli/*');
@endphp

<div
    class="fixed right-4 sm:right-6 z-50 {{ $isOrderPage ? 'bottom-24' : 'bottom-5' }}"
    x-data="{
        csOpen: false,
        topic: 'Pesan Sistem / Website Top Up',
        csName: @js(auth()->check() ? auth()->user()->name : ''),
        csNote: '',
        topics: [
            'Pesan Sistem / Website Top Up',
            'Bantuan Top Up Game',
            'Gabung Reseller VIP',
            'Kendala Transaksi / Faktur'
        ],
        waUrl() {
            const msg = [
                'Halo Admin Artatopup / Codetech.id 👋',
                'Topik: *' + this.topic + '*',
                this.csName.trim() ? 'Nama: ' + this.csName.trim() : null,
                this.csNote.trim() ? 'Pesan: ' + this.csNote.trim() : 'Saya ingin konsultasi / melakukan pemesanan melalui admin.'
            ].filter(Boolean).join('\n');
            return 'https://wa.me/{{ $csPhone }}?text=' + encodeURIComponent(msg);
        }
    }"
    @keydown.escape.window="csOpen = false"
>
    {{-- Popup Chat / Pemesanan via WA Admin --}}
    <div
        x-cloak
        x-show="csOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-3 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-3 scale-95"
        class="mb-3 w-80 sm:w-96 rounded-2xl bg-[#1a222c]/98 backdrop-blur-xl border border-[#313c4c] shadow-2xl overflow-hidden"
    >
        {{-- Header --}}
        <div class="bg-gradient-to-r from-[#2979FF] to-blue-600 px-4 py-3.5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="relative w-10 h-10 rounded-full bg-white/15 border border-white/25 flex items-center justify-center text-white shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 12a8 8 0 0116 0v5a2 2 0 01-2 2h-2v-6h4M4 12v5a2 2 0 002 2h2v-6H4"/>
                    </svg>
                    <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full bg-emerald-400 border-2 border-[#2979FF]"></span>
                </div>
                <div>
                    <div class="text-sm font-extrabold text-white leading-tight">CS Admin Artatopup</div>
                    <div class="text-[11px] text-blue-100">Online 24/7 &bull; +62 853-5122-1602</div>
                </div>
            </div>
            <button type="button" @click="csOpen = false" class="w-7 h-7 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-sm cursor-pointer">&times;</button>
        </div>

        {{-- Body --}}
        <div class="p-4 space-y-3.5 text-xs">
            <div class="rounded-xl bg-[#13161c] border border-[#313c4c6b] p-3 text-gray-300 leading-relaxed">
                Halo! Ada yang bisa dibantu? Pilih topik di bawah untuk langsung chat atau pesan sistem via <strong class="text-white">WhatsApp Admin</strong>.
            </div>

            <div class="space-y-1.5">
                <div class="text-[11px] font-bold text-gray-300">Pilih Keperluan:</div>
                <div class="flex flex-wrap gap-1.5">
                    <template x-for="t in topics" :key="t">
                        <button
                            type="button"
                            @click="topic = t"
                            class="px-2.5 py-1 rounded-lg border text-[11px] font-semibold transition cursor-pointer"
                            :class="topic === t ? 'bg-[#2979FF]/20 border-[#2979FF] text-[#2979FF]' : 'bg-[#13161c] border-[#313c4c] text-gray-300 hover:border-gray-500'"
                            x-text="t"
                        ></button>
                    </template>
                </div>
            </div>

            <div class="space-y-2.5">
                <input
                    type="text"
                    x-model="csName"
                    placeholder="Nama Anda (Opsional)"
                    class="w-full h-9 rounded-xl bg-[#13161c] border border-[#313c4c] px-3 text-xs text-white placeholder-gray-500 focus:outline-none focus:border-[#2979FF]"
                >
                <textarea
                    rows="2"
                    x-model="csNote"
                    placeholder="Tulis pesan / detail pesanan (misal: Pesan sistem top up atau bantuan order)..."
                    class="w-full rounded-xl bg-[#13161c] border border-[#313c4c] p-3 text-xs text-white placeholder-gray-500 focus:outline-none focus:border-[#2979FF]"
                ></textarea>
            </div>

            <a
                :href="waUrl()"
                target="_blank"
                rel="noopener"
                class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-extrabold flex items-center justify-center gap-2 shadow-lg shadow-emerald-600/25 transition"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 20l1.65-4.95A9 9 0 1112 21a8.96 8.96 0 01-4.35-1.12L3 20z"/>
                </svg>
                <span>Chat WA Admin Sekarang</span>
            </a>
        </div>
    </div>

    {{-- Floating CS Trigger Button --}}
    <button
        type="button"
        @click="csOpen = !csOpen"
        aria-label="Customer Service WhatsApp"
        class="ml-auto group flex items-center gap-2.5 h-12 px-3.5 sm:px-4 rounded-full bg-[#1a222c] hover:bg-[#2979FF] border border-[#2979FF]/70 text-white shadow-2xl shadow-[#2979FF]/25 transition-all duration-300 cursor-pointer"
    >
        <span class="relative flex items-center justify-center w-7 h-7 rounded-full bg-[#2979FF] group-hover:bg-white/20 text-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 12a8 8 0 0116 0v5a2 2 0 01-2 2h-2v-6h4M4 12v5a2 2 0 002 2h2v-6H4"/>
            </svg>
            <span class="absolute -top-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-emerald-400 border-2 border-[#1a222c] animate-pulse"></span>
        </span>
        <span class="hidden sm:inline text-xs font-extrabold tracking-wide">CS Admin</span>
    </button>
</div>
