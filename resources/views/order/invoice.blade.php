@extends('layouts.app')

@section('title', 'Faktur ' . $order->invoice_number . ' | ' . ($siteSettings['judul'] ?? 'Artatopup'))

@section('content')
@php
    $loc = $currentLocale ?? 'id';
    $statusBadge = match($order->status) {
        'success' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40',
        'paid', 'processing' => 'bg-blue-500/20 text-blue-300 border-blue-500/40',
        'cancelled', 'refund' => 'bg-red-500/20 text-red-300 border-red-500/40',
        default => 'bg-amber-500/20 text-amber-300 border-amber-500/40',
    };
@endphp

<div class="max-w-5xl mx-auto px-4 sm:px-6 pt-8 space-y-6">
    {{-- Status Header Banner --}}
    <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <div class="text-xs text-gray-400">Nomor Faktur</div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-lg sm:text-xl font-extrabold text-white tracking-wide">{{ $order->invoice_number }}</h1>
                <button
                    type="button"
                    @click="navigator.clipboard.writeText('{{ $order->invoice_number }}'); showToast('Nomor faktur berhasil disalin!')"
                    class="px-2.5 py-1 rounded-lg bg-[#313c4c] hover:bg-[#2979FF] text-[11px] font-semibold text-white transition cursor-pointer"
                >Salin</button>
            </div>
            <div class="text-xs text-gray-400">Dibuat pada {{ $order->created_at?->format('d M Y, H:i:s') }} WIB</div>
        </div>

        <div class="flex items-center gap-3">
            <span class="px-4 py-1.5 rounded-full border text-xs font-bold {{ $statusBadge }}">
                {{ $order->status_label }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Left: Detail Pembelian --}}
        <div class="lg:col-span-7 space-y-5">
            <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-6 space-y-4">
                <div class="flex items-center gap-4 pb-4 border-b border-[#313c4c6b]">
                    <img src="{{ $order->game->thumbnail }}" alt="{{ $order->game->name }}" class="w-16 h-20 rounded-xl object-cover shrink-0">
                    <div>
                        <h2 class="text-base font-bold text-white">{{ $order->game->name }}</h2>
                        <div class="text-sm font-semibold text-[#2979FF]">{{ $order->product->name ?? '-' }}</div>
                        <div class="text-xs text-gray-400 mt-0.5">Metode: {{ $order->paymentMethod->name ?? '-' }}</div>
                    </div>
                </div>

                <div class="space-y-2.5 text-xs sm:text-[13px]">
                    <div class="flex justify-between">
                        <span class="text-gray-400">User ID / Tujuan</span>
                        <span class="font-bold text-white">
                            {{ $order->target_user_id }}
                            @if($order->target_zone_id) ({{ $order->target_zone_id }}) @endif
                        </span>
                    </div>
                    @if($order->target_nickname)
                        <div class="flex justify-between">
                            <span class="text-gray-400">Nickname</span>
                            <span class="font-bold text-emerald-400">{{ $order->target_nickname }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-gray-400">Nomor WhatsApp</span>
                        <span class="font-semibold text-gray-200">{{ $order->whatsapp }}</span>
                    </div>
                    @if($order->sn)
                        <div class="flex justify-between">
                            <span class="text-gray-400">Serial Number (SN)</span>
                            <span class="font-mono font-bold text-emerald-300">{{ $order->sn }}</span>
                        </div>
                    @endif
                </div>

                <div class="border-t border-[#313c4c6b] pt-4 space-y-2 text-xs sm:text-[13px]">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Harga Produk</span>
                        <span class="text-white">Rp. {{ number_format($order->price, 0, ',', '.') }}</span>
                    </div>
                    @if($order->discount > 0)
                        <div class="flex justify-between text-emerald-400">
                            <span>Diskon Promo ({{ $order->promo_code }})</span>
                            <span>- Rp. {{ number_format($order->discount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-gray-400">Biaya Layanan</span>
                        <span class="text-white">Rp. {{ number_format($order->fee, 0, ',', '.') }}</span>
                    </div>
                    @if($order->unique_code > 0)
                        <div class="flex justify-between">
                            <span class="text-gray-400">Kode Unik</span>
                            <span class="text-white">Rp. {{ number_format($order->unique_code, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="border-t border-[#313c4c6b] pt-3 flex justify-between items-center text-sm sm:text-base">
                        <span class="font-bold text-white">Total Pembayaran</span>
                        <div class="flex items-center gap-2">
                            <span class="font-extrabold text-[#2979FF]">Rp. {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                            <button
                                type="button"
                                @click="navigator.clipboard.writeText('{{ $order->total_amount }}'); showToast('Nominal pembayaran disalin!')"
                                class="px-2 py-0.5 rounded bg-[#313c4c] text-[10px] text-white hover:bg-[#2979FF] cursor-pointer"
                            >Salin</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Review Form once Completed --}}
            @if($order->status === 'success')
                <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-6">
                    @if($existingReview)
                        <div class="text-xs text-emerald-400 font-semibold">
                            ✓ Terima kasih! Ulasan Anda ({{ $existingReview->rating }} ★) sudah tampil di halaman produk.
                        </div>
                    @else
                        <h3 class="text-sm font-bold text-white mb-3">Beri Ulasan Transaksi Ini</h3>
                        <form method="POST" action="{{ route('order.review', ['locale' => $loc, 'invoice' => $order->invoice_number]) }}" class="space-y-3" x-data="{ rating: 5 }">
                            @csrf
                            <input type="hidden" name="rating" :value="rating">
                            <div class="flex items-center gap-1.5">
                                <template x-for="star in [1,2,3,4,5]" :key="star">
                                    <button type="button" @click="rating = star" class="cursor-pointer">
                                        <svg class="w-7 h-7 transition" :class="star <= rating ? 'text-yellow-400 fill-yellow-400' : 'text-gray-600'" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    </button>
                                </template>
                            </div>
                            <textarea
                                name="comment"
                                rows="2"
                                placeholder="Tulis pengalaman top up kamu di Artatopup..."
                                class="w-full rounded-xl bg-[#13161c] border border-[#313c4c] p-3 text-xs text-white placeholder-gray-500 focus:outline-none focus:border-[#2979FF]"
                            ></textarea>
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#2979FF] hover:bg-blue-500 text-white text-xs font-bold cursor-pointer">
                                Kirim Ulasan
                            </button>
                        </form>
                    @endif
                </div>
            @endif
        </div>

        {{-- Right: Instruksi Pembayaran / QRIS / VA --}}
        <div class="lg:col-span-5">
            <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-6 text-center space-y-4">
                @if($order->status === 'success')
                    <img src="{{ $siteSettings['success_gif'] ?? '' }}" alt="Sukses" onerror="this.style.display='none'" class="w-28 h-28 mx-auto object-contain">
                    <h3 class="text-base font-extrabold text-emerald-400">Transaksi Berhasil!</h3>
                    <p class="text-xs text-gray-300 leading-relaxed">
                        Pesanan <strong>{{ $order->product->name ?? '' }}</strong> telah dikirim otomatis ke akun <strong>{{ $order->target_user_id }}</strong>.
                    </p>
                    <a href="{{ url('/' . $loc . '/beli/' . $order->game->slug) }}" class="inline-block w-full py-2.5 rounded-xl bg-[#2979FF] hover:bg-blue-500 text-white text-xs font-bold transition">
                        Beli Lagi
                    </a>
                @else
                    <div class="flex items-center justify-center gap-2">
                        <img src="{{ $order->paymentMethod->logo }}" alt="{{ $order->paymentMethod->name }}" class="h-7 w-auto object-contain">
                        <span class="text-sm font-bold text-white">{{ $order->paymentMethod->name }}</span>
                    </div>

                    @if($order->paymentMethod->code === 'QRIS')
                        <div class="bg-white p-4 rounded-2xl inline-block mx-auto shadow-lg">
                            <img
                                src="https://api.qrserver.com/v1/create-qr-code/?size=210x210&data={{ urlencode($order->payment_reference ?: $order->invoice_number) }}"
                                alt="QRIS Artatopup"
                                class="w-48 h-48 mx-auto"
                            >
                            <div class="text-[11px] font-bold text-gray-800 mt-2">NMID: ID2026ARTATOPUP</div>
                        </div>
                        <p class="text-xs text-gray-400">Scan kode QRIS di atas melalui aplikasi M-Banking atau E-Wallet (GoPay, DANA, OVO, ShopeePay).</p>
                    @else
                        <div class="rounded-xl bg-[#13161c] border border-[#313c4c] p-4 space-y-1.5">
                            <div class="text-[11px] text-gray-400">Kode Pembayaran / Nomor Virtual Account</div>
                            <div class="text-lg font-mono font-extrabold text-[#2979FF] tracking-wider">{{ $order->payment_reference }}</div>
                            <button
                                type="button"
                                @click="navigator.clipboard.writeText('{{ $order->payment_reference }}'); showToast('Kode pembayaran disalin!')"
                                class="px-3 py-1 rounded-lg bg-[#313c4c] hover:bg-[#2979FF] text-[11px] font-bold text-white cursor-pointer"
                            >Salin Kode</button>
                        </div>
                    @endif

                    <div class="text-[11px] text-amber-300 bg-amber-500/10 border border-amber-500/25 rounded-xl p-3">
                        Selesaikan pembayaran sebelum <strong>{{ $order->expires_at?->format('d M Y H:i') }} WIB</strong>
                    </div>

                    {{-- Local Payment Gateway Simulator Button --}}
                    <form method="POST" action="{{ route('order.simulate-pay', ['locale' => $loc, 'invoice' => $order->invoice_number]) }}" class="pt-2">
                        @csrf
                        <button
                            type="submit"
                            class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-lg shadow-emerald-600/25 transition cursor-pointer"
                        >
                            ✓ Simulasikan Pembayaran Berhasil (Demo Lokal)
                        </button>
                    </form>
                    <a
                        href="https://wa.me/{{ preg_replace('/\D/', '', $siteSettings['cs_phone'] ?? '6285351221602') }}?text={{ urlencode('Halo Admin, saya ingin konfirmasi pembayaran faktur ' . $order->invoice_number . ' (' . $order->game->name . ' - ' . ($order->product->name ?? '') . ') sebesar Rp. ' . number_format($order->total_amount, 0, ',', '.')) }}"
                        target="_blank"
                        rel="noopener"
                        class="block w-full py-2.5 rounded-xl border border-[#2979FF]/60 hover:bg-[#2979FF]/15 text-[#2979FF] text-xs font-bold transition"
                    >
                        💬 Konfirmasi / Chat WA Admin
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
