@extends('layouts.app')

@section('title', 'Panel Admin Artatopup')

@section('content')
@php $loc = $currentLocale ?? 'id'; @endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 pt-7 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-white">Panel Admin Artatopup</h1>
            <p class="text-xs text-gray-400">Kelola Flash Sale Beranda, Kode Promo, dan Status Pesanan Pelanggan.</p>
        </div>
        <form method="POST" action="{{ route('admin.flash-sale', ['locale' => $loc]) }}">
            @csrf
            <button
                type="submit"
                class="px-5 py-2.5 rounded-xl text-xs font-extrabold transition cursor-pointer {{ $flashSaleEnabled ? 'bg-rose-600 hover:bg-rose-500 text-white' : 'bg-[#2979FF] hover:bg-blue-500 text-white' }}"
            >
                {{ $flashSaleEnabled ? '⚡ Nonaktifkan Flash Sale Beranda' : '⚡ Aktifkan Flash Sale Beranda' }}
            </button>
        </form>
    </div>

    {{-- Summary Metrics --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-4">
            <div class="text-[11px] text-gray-400">Total Omzet Sukses</div>
            <div class="text-lg font-extrabold text-emerald-400 mt-1">Rp. {{ number_format($stats['revenue'], 0, ',', '.') }}</div>
        </div>
        <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-4">
            <div class="text-[11px] text-gray-400">Total Transaksi</div>
            <div class="text-lg font-extrabold text-white mt-1">{{ $stats['orders_count'] }}</div>
        </div>
        <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-4">
            <div class="text-[11px] text-gray-400">Katalog Game</div>
            <div class="text-lg font-extrabold text-[#2979FF] mt-1">{{ $stats['games_count'] }}</div>
        </div>
        <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-4">
            <div class="text-[11px] text-gray-400">Produk Nominal</div>
            <div class="text-lg font-extrabold text-white mt-1">{{ $stats['products_count'] }}</div>
        </div>
        <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-4">
            <div class="text-[11px] text-gray-400">Pengguna Terdaftar</div>
            <div class="text-lg font-extrabold text-amber-300 mt-1">{{ $stats['users_count'] }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Orders Management --}}
        <div class="lg:col-span-8 rounded-2xl bg-[#1a222c] border border-[#313c4c6b] overflow-hidden">
            <div class="px-5 py-4 border-b border-[#313c4c6b]">
                <h2 class="text-sm font-bold text-white">15 Pesanan Terbaru</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#13161c] text-gray-300 border-b border-[#313c4c6b]">
                        <tr>
                            <th class="py-3 px-4">Faktur</th>
                            <th class="py-3 px-4">Layanan</th>
                            <th class="py-3 px-4">Total</th>
                            <th class="py-3 px-4">Ubah Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#313c4c6b]/60">
                        @foreach($orders as $ord)
                            <tr>
                                <td class="py-3 px-4 font-mono">
                                    <a href="{{ url('/' . $loc . '/invoice/' . $ord->invoice_number) }}" class="text-[#2979FF] hover:underline">{{ $ord->invoice_number }}</a>
                                </td>
                                <td class="py-3 px-4 text-gray-200">{{ $ord->game->name ?? '-' }} &bull; {{ $ord->product->name ?? '-' }}</td>
                                <td class="py-3 px-4 font-bold text-white">Rp. {{ number_format($ord->total_amount, 0, ',', '.') }}</td>
                                <td class="py-3 px-4">
                                    <form method="POST" action="{{ route('admin.order.status', ['locale' => $loc, 'order' => $ord->id]) }}" class="flex items-center gap-1.5">
                                        @csrf
                                        <select name="status" onchange="this.form.submit()" class="h-8 rounded-lg bg-[#13161c] border border-[#313c4c] px-2 text-[11px] text-white">
                                            @foreach(['pending' => 'Tertunda', 'paid' => 'Dibayar', 'processing' => 'Diproses', 'success' => 'Sukses', 'cancelled' => 'Batal'] as $stKey => $stVal)
                                                <option value="{{ $stKey }}" @selected($ord->status === $stKey)>{{ $stVal }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Promo Code Creator --}}
        <div class="lg:col-span-4 rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-5 space-y-4">
            <h2 class="text-sm font-bold text-white">Tambah Kode Promo</h2>
            <form method="POST" action="{{ route('admin.promo.store', ['locale' => $loc]) }}" class="space-y-3 text-xs">
                @csrf
                <input type="text" name="code" required placeholder="KODE (Contoh: ARTA50)" class="w-full h-10 rounded-xl bg-[#13161c] border border-[#313c4c] px-3.5 text-white uppercase">
                <input type="text" name="title" required placeholder="Judul Promo" class="w-full h-10 rounded-xl bg-[#13161c] border border-[#313c4c] px-3.5 text-white">
                <div class="grid grid-cols-2 gap-2">
                    <select name="discount_type" class="h-10 rounded-xl bg-[#13161c] border border-[#313c4c] px-3 text-white">
                        <option value="flat">Potongan Rp</option>
                        <option value="percent">Persen (%)</option>
                    </select>
                    <input type="number" name="discount_value" required placeholder="Nilai" class="h-10 rounded-xl bg-[#13161c] border border-[#313c4c] px-3 text-white">
                </div>
                <input type="number" name="min_purchase" value="10000" required placeholder="Minimal Belanja" class="w-full h-10 rounded-xl bg-[#13161c] border border-[#313c4c] px-3.5 text-white">
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#2979FF] hover:bg-blue-500 text-white font-bold cursor-pointer">
                    Simpan Kode Promo
                </button>
            </form>

            <div class="pt-3 border-t border-[#313c4c6b] space-y-2">
                <div class="text-xs font-bold text-gray-300">Promo Aktif:</div>
                @foreach($promos as $pr)
                    <div class="flex items-center justify-between text-xs bg-[#13161c] rounded-lg px-3 py-2">
                        <span class="font-bold text-[#2979FF]">{{ $pr->code }}</span>
                        <span class="text-gray-300">{{ $pr->discount_type === 'percent' ? $pr->discount_value . '%' : 'Rp. ' . number_format($pr->discount_value, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    {{-- API Key & Provider Integration Settings --}}
    <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-6 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#313c4c6b] pb-4">
            <div>
                <h2 class="text-base font-extrabold text-white">Integrasi API Key Provider (Digiflazz, Tripay, Fonnte)</h2>
                <p class="text-xs text-gray-400 mt-0.5">Kosongkan untuk mode Simulasi Lokal. Isi kredensial merchant Anda untuk langsung aktif ke mode Live/Sandbox.</p>
            </div>
            <div class="flex flex-wrap gap-2 text-[11px] font-bold">
                <span class="px-2.5 py-1 rounded-full {{ !empty($apiSettings['digiflazz_api_key']) ? 'bg-emerald-500/20 text-emerald-300' : 'bg-[#313c4c] text-gray-300' }}">
                    Digiflazz: {{ !empty($apiSettings['digiflazz_api_key']) ? strtoupper($apiSettings['digiflazz_mode']) : 'Simulasi Lokal' }}
                </span>
                <span class="px-2.5 py-1 rounded-full {{ !empty($apiSettings['tripay_api_key']) ? 'bg-emerald-500/20 text-emerald-300' : 'bg-[#313c4c] text-gray-300' }}">
                    Tripay: {{ !empty($apiSettings['tripay_api_key']) ? strtoupper($apiSettings['tripay_mode']) : 'Simulasi Lokal' }}
                </span>
                <span class="px-2.5 py-1 rounded-full {{ !empty($apiSettings['fonnte_token']) ? 'bg-emerald-500/20 text-emerald-300' : 'bg-[#313c4c] text-gray-300' }}">
                    Fonnte WA: {{ !empty($apiSettings['fonnte_token']) ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.api-settings', ['locale' => $loc]) }}" class="space-y-5 text-xs">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                {{-- 1. Digiflazz --}}
                <div class="rounded-xl bg-[#13161c] border border-[#313c4c6b] p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="font-extrabold text-[#2979FF]">1. Digiflazz (Supplier H2H)</span>
                        <select name="digiflazz_mode" class="h-7 rounded-lg bg-[#1a222c] border border-[#313c4c] px-2 text-[11px] text-white">
                            <option value="sandbox" @selected($apiSettings['digiflazz_mode'] === 'sandbox')>Sandbox</option>
                            <option value="live" @selected($apiSettings['digiflazz_mode'] === 'live')>Live</option>
                        </select>
                    </div>
                    <input type="text" name="digiflazz_username" value="{{ $apiSettings['digiflazz_username'] }}" placeholder="Username Digiflazz" class="w-full h-9 rounded-lg bg-[#1a222c] border border-[#313c4c] px-3 text-white">
                    <input type="text" name="digiflazz_api_key" value="{{ $apiSettings['digiflazz_api_key'] }}" placeholder="API Key (Dev / Production)" class="w-full h-9 rounded-lg bg-[#1a222c] border border-[#313c4c] px-3 text-white">
                    <input type="text" name="digiflazz_webhook_secret" value="{{ $apiSettings['digiflazz_webhook_secret'] }}" placeholder="Webhook Secret (Opsional)" class="w-full h-9 rounded-lg bg-[#1a222c] border border-[#313c4c] px-3 text-white">
                    <div class="text-[10px] text-gray-400 break-all">Webhook URL: <code class="text-gray-200">{{ url('/api/webhook/digiflazz') }}</code></div>
                </div>

                {{-- 2. Tripay --}}
                <div class="rounded-xl bg-[#13161c] border border-[#313c4c6b] p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="font-extrabold text-emerald-400">2. Tripay (Payment Gateway)</span>
                        <select name="tripay_mode" class="h-7 rounded-lg bg-[#1a222c] border border-[#313c4c] px-2 text-[11px] text-white">
                            <option value="sandbox" @selected($apiSettings['tripay_mode'] === 'sandbox')>Sandbox</option>
                            <option value="live" @selected($apiSettings['tripay_mode'] === 'live')>Live</option>
                        </select>
                    </div>
                    <input type="text" name="tripay_merchant_code" value="{{ $apiSettings['tripay_merchant_code'] }}" placeholder="Kode Merchant (Contoh: T12345)" class="w-full h-9 rounded-lg bg-[#1a222c] border border-[#313c4c] px-3 text-white">
                    <input type="text" name="tripay_api_key" value="{{ $apiSettings['tripay_api_key'] }}" placeholder="API Key Tripay" class="w-full h-9 rounded-lg bg-[#1a222c] border border-[#313c4c] px-3 text-white">
                    <input type="text" name="tripay_private_key" value="{{ $apiSettings['tripay_private_key'] }}" placeholder="Private Key Tripay" class="w-full h-9 rounded-lg bg-[#1a222c] border border-[#313c4c] px-3 text-white">
                    <div class="text-[10px] text-gray-400 break-all">Callback URL: <code class="text-gray-200">{{ url('/api/webhook/tripay') }}</code></div>
                </div>

                {{-- 3. Fonnte --}}
                <div class="rounded-xl bg-[#13161c] border border-[#313c4c6b] p-4 space-y-3 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="font-extrabold text-amber-300">3. Fonnte (WhatsApp Otomatis)</div>
                        <input type="text" name="fonnte_token" value="{{ $apiSettings['fonnte_token'] }}" placeholder="Token Device Fonnte" class="w-full h-9 rounded-lg bg-[#1a222c] border border-[#313c4c] px-3 text-white">
                        <p class="text-[11px] text-gray-400 leading-relaxed">Mengirim notifikasi faktur &amp; SN sukses otomatis ke nomor WhatsApp pembeli saat checkout maupun webhook.</p>
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#2979FF] hover:bg-blue-500 text-white font-bold cursor-pointer">
                        Simpan Konfigurasi API Key
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
