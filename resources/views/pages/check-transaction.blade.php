@extends('layouts.app')

@section('title', 'Cek Transaksi | ' . ($siteSettings['judul'] ?? 'Artatopup'))

@section('content')
@php
    $loc = $currentLocale ?? 'id';
    $bgSub = $siteSettings['bg_subpage'] ?? 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:gigames/p/fcb71eecd50ed7644b65e461653497b8_11zon.png';
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 pt-6 space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        {{-- Left Main Column --}}
        <div class="lg:col-span-8 space-y-5">
            {{-- Green Anime Header Banner --}}
            <div class="relative rounded-2xl overflow-hidden bg-[#1a222c] border border-[#313c4c6b] min-h-[160px] p-6 sm:p-8 flex flex-col justify-center">
                <img src="{{ $bgSub }}" alt="" class="absolute inset-0 w-full h-full object-cover object-right opacity-85 pointer-events-none">
                <div class="absolute inset-0 bg-gradient-to-r from-[#13161c] via-[#13161c]/80 to-transparent pointer-events-none"></div>
                <div class="relative z-10 max-w-lg space-y-1.5">
                    <h1 class="text-xl sm:text-2xl font-extrabold text-white">Cek Transaksi</h1>
                    <p class="text-xs sm:text-sm text-gray-200 leading-relaxed">
                        Lihat detail pembelian kamu menggunakan nomor faktur yang diterima saat melakukan pemesanan.
                    </p>
                </div>
            </div>

            {{-- Search Invoice Card --}}
            <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-5 sm:p-6 space-y-4">
                <form method="GET" action="{{ url('/' . $loc . '/check-transaction') }}" class="space-y-3">
                    <label class="block text-xs font-semibold text-gray-300">Nomor Faktur</label>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <input
                            type="text"
                            name="invoice"
                            value="{{ $invoiceQuery }}"
                            placeholder="Contoh: ORDER20261264OZR4L"
                            class="flex-1 h-11 rounded-xl bg-[#13161c] border border-[#313c4c] px-4 text-xs sm:text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#2979FF]"
                        >
                        <button
                            type="submit"
                            class="h-11 px-6 rounded-xl bg-[#2979FF] hover:bg-blue-500 text-white text-xs sm:text-sm font-bold flex items-center justify-center gap-2 shadow-lg shadow-[#2979FF]/25 transition cursor-pointer"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <span>Cari Transaksi</span>
                        </button>
                    </div>
                </form>

                @if($invoiceQuery !== '' && !$searchedOrder)
                    <div class="rounded-xl bg-red-500/10 border border-red-500/30 p-3.5 text-xs text-red-300">
                        Nomor faktur <strong>{{ $invoiceQuery }}</strong> tidak ditemukan. Pastikan format nomor faktur sudah benar.
                    </div>
                @elseif($searchedOrder)
                    <div class="rounded-xl bg-[#13161c] border border-[#2979FF]/60 p-4 flex flex-wrap items-center justify-between gap-4">
                        <div class="space-y-1 text-xs">
                            <div class="font-extrabold text-white text-sm">{{ $searchedOrder->invoice_number }}</div>
                            <div class="text-gray-300">{{ $searchedOrder->game->name }} — {{ $searchedOrder->product->name ?? '' }}</div>
                            <div class="text-[#2979FF] font-bold">Rp. {{ number_format($searchedOrder->total_amount, 0, ',', '.') }}</div>
                        </div>
                        <a href="{{ url('/' . $loc . '/invoice/' . $searchedOrder->invoice_number) }}" class="px-4 py-2 rounded-xl bg-[#2979FF] text-white text-xs font-bold">
                            Buka Detail Faktur
                        </a>
                    </div>
                @endif
            </div>

            {{-- Live 10 Recent Transactions Table --}}
            <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] overflow-hidden">
                <div class="px-5 py-4 border-b border-[#313c4c6b] flex items-center justify-between">
                    <h2 class="text-sm sm:text-base font-bold text-white">Menampilkan 10 Transaksi Terbaru</h2>
                    <span class="inline-flex items-center gap-1.5 text-[11px] text-emerald-400">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Real-time</span>
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#13161c]/80 text-gray-300 border-b border-[#313c4c6b]">
                            <tr>
                                <th class="py-3.5 px-4 font-bold">Faktur</th>
                                <th class="py-3.5 px-4 font-bold">Kategori</th>
                                <th class="py-3.5 px-4 font-bold">Layanan</th>
                                <th class="py-3.5 px-4 font-bold">Tanggal &amp; Waktu</th>
                                <th class="py-3.5 px-4 font-bold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#313c4c6b]/70">
                            @foreach($recentOrders as $ro)
                                @php
                                    $badge = match($ro->status) {
                                        'success' => 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30',
                                        'paid', 'processing' => 'bg-cyan-500/20 text-cyan-300 border border-cyan-500/30',
                                        default => 'bg-amber-500/20 text-amber-300 border border-amber-500/30',
                                    };
                                @endphp
                                <tr class="hover:bg-white/[0.02] transition">
                                    <td class="py-3.5 px-4 font-mono font-semibold text-gray-200">{{ $ro->masked_invoice }}</td>
                                    <td class="py-3.5 px-4 text-gray-200">{{ $ro->game->name ?? '-' }}</td>
                                    <td class="py-3.5 px-4 text-gray-300">{{ $ro->product->name ?? '-' }}</td>
                                    <td class="py-3.5 px-4 text-gray-400">{{ $ro->created_at?->format('Y-m-d H:i:s') }}</td>
                                    <td class="py-3.5 px-4">
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $badge }}">
                                            {{ $ro->status_label }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Right Sidebar --}}
        <aside class="lg:col-span-4 space-y-5">
            @include('partials.auth-cta-card')
            @include('partials.social-card')
        </aside>
    </div>
</div>
@endsection
