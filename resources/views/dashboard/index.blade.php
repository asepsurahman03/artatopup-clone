@extends('layouts.app')

@section('title', 'Dashboard Akun | ' . ($siteSettings['judul'] ?? 'Artatopup'))

@section('content')
@php $loc = $currentLocale ?? 'id'; @endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 pt-7 space-y-6">
    {{-- Top Account Profile & Saldo Banner --}}
    <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <img src="https://is3.cloudhost.id/nextopupcdn/p/1694875834.gif" alt="{{ $user->name }}" class="w-14 h-14 rounded-2xl object-cover border border-[#2979FF]/40">
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-lg sm:text-xl font-extrabold text-white">{{ $user->name }}</h1>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#2979FF]/20 border border-[#2979FF]/50 text-[10px] font-extrabold uppercase text-[#2979FF]">
                        {{ $user->tier }}
                    </span>
                </div>
                <div class="text-xs text-gray-400 mt-0.5">{{ $user->phone }} &bull; {{ $user->email }}</div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            @if($user->isAdmin())
                <a href="{{ url('/' . $loc . '/admin') }}" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-gray-950 text-xs font-extrabold transition">
                    Buka Panel Admin CMS
                </a>
            @endif
            <form method="POST" action="{{ route('auth.logout', ['locale' => $loc]) }}">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-xl border border-red-500/40 text-red-300 hover:bg-red-500/15 text-xs font-bold transition cursor-pointer">
                    Keluar Akun
                </button>
            </form>
        </div>
    </div>

    {{-- Stats + Deposit Saldo + Reseller Tier Switcher --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-5 space-y-3">
            <div class="text-xs text-gray-400">Saldo Artatopup Anda</div>
            <div class="text-2xl font-extrabold text-[#2979FF]">Rp. {{ number_format($user->balance, 0, ',', '.') }}</div>
            <div class="text-xs text-amber-300 font-semibold">🪙 Reward Point: {{ $user->points }} Coin</div>
        </div>

        <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-5 space-y-3">
            <h2 class="text-sm font-bold text-white">Isi Ulang Saldo (Demo Instan)</h2>
            <form method="POST" action="{{ route('dashboard.topup', ['locale' => $loc]) }}" class="flex gap-2">
                @csrf
                <select name="amount" class="flex-1 h-10 rounded-xl bg-[#13161c] border border-[#313c4c] px-3 text-xs text-white focus:outline-none focus:border-[#2979FF]">
                    <option value="50000">Rp. 50.000</option>
                    <option value="100000">Rp. 100.000</option>
                    <option value="250000">Rp. 250.000</option>
                    <option value="500000">Rp. 500.000</option>
                </select>
                <button type="submit" class="px-4 h-10 rounded-xl bg-[#2979FF] hover:bg-blue-500 text-white text-xs font-bold cursor-pointer">
                    + Top Up
                </button>
            </form>
            <p class="text-[11px] text-gray-400">Gunakan Saldo untuk checkout instan tanpa biaya admin.</p>
        </div>

        <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-5 space-y-3">
            <h2 class="text-sm font-bold text-white">Level Harga Reseller</h2>
            @if($user->isAdmin())
                <p class="text-xs text-amber-300">Akun Admin otomatis mendapatkan level harga tertinggi (PRO).</p>
            @else
                <form method="POST" action="{{ route('dashboard.tier', ['locale' => $loc]) }}" class="flex gap-2">
                    @csrf
                    <select name="tier" class="flex-1 h-10 rounded-xl bg-[#13161c] border border-[#313c4c] px-3 text-xs text-white focus:outline-none focus:border-[#2979FF]">
                        <option value="member" @selected($user->tier === 'member')>Harga Member</option>
                        <option value="silver" @selected($user->tier === 'silver')>Harga Silver</option>
                        <option value="gold" @selected($user->tier === 'gold')>Harga Gold</option>
                        <option value="pro" @selected($user->tier === 'pro')>Harga Pro (Termurah)</option>
                    </select>
                    <button type="submit" class="px-4 h-10 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold cursor-pointer">
                        Terapkan
                    </button>
                </form>
            @endif
            <p class="text-[11px] text-gray-400">Bandingkan 4 level harga di menu <a href="{{ url('/' . $loc . '/services') }}" class="text-[#2979FF] underline">Daftar Layanan</a>.</p>
        </div>
    </div>

    {{-- Reseller H2H API Key Card --}}
    <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="space-y-1">
            <div class="flex items-center gap-2">
                <h2 class="text-sm font-bold text-white">API Key Reseller H2H</h2>
                <a href="{{ url('/' . $loc . '/api-docs') }}" class="text-[11px] text-[#2979FF] hover:underline">Lihat Dokumentasi API &rarr;</a>
            </div>
            <div class="flex items-center gap-2 pt-1">
                <code class="px-3 py-1.5 rounded-lg bg-[#13161c] border border-[#313c4c] text-xs font-mono text-emerald-300 select-all">{{ $user->api_key }}</code>
                <button type="button" @click="navigator.clipboard.writeText('{{ $user->api_key }}'); showToast('API Key disalin!')" class="px-3 py-1.5 rounded-lg bg-[#313c4c] hover:bg-[#2979FF] text-white text-xs font-bold cursor-pointer">Salin</button>
            </div>
        </div>
        <form method="POST" action="{{ route('dashboard.apikey.regenerate', ['locale' => $loc]) }}">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-xl border border-[#2979FF]/60 hover:bg-[#2979FF]/15 text-[#2979FF] text-xs font-bold cursor-pointer">
                ↻ Generate API Key Baru
            </button>
        </form>
    </div>

    {{-- User Order History Table --}}
    <div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] overflow-hidden">
        <div class="px-5 py-4 border-b border-[#313c4c6b] flex items-center justify-between">
            <h2 class="text-sm sm:text-base font-bold text-white">Riwayat Transaksi Saya</h2>
            <a href="{{ url('/' . $loc) }}" class="text-xs font-bold text-[#2979FF] hover:underline">+ Transaksi Baru</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#13161c] text-gray-300 border-b border-[#313c4c6b]">
                    <tr>
                        <th class="py-3.5 px-4">Faktur</th>
                        <th class="py-3.5 px-4">Game</th>
                        <th class="py-3.5 px-4">Item</th>
                        <th class="py-3.5 px-4">Tujuan</th>
                        <th class="py-3.5 px-4">Total</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#313c4c6b]/60">
                    @forelse($myOrders as $ord)
                        <tr class="hover:bg-white/[0.02]">
                            <td class="py-3.5 px-4 font-mono text-white">{{ $ord->invoice_number }}</td>
                            <td class="py-3.5 px-4 text-gray-200">{{ $ord->game->name ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-gray-300">{{ $ord->product->name ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-gray-300">{{ $ord->target_user_id }}</td>
                            <td class="py-3.5 px-4 font-bold text-[#2979FF]">Rp. {{ number_format($ord->total_amount, 0, ',', '.') }}</td>
                            <td class="py-3.5 px-4 font-bold">{{ $ord->status_label }}</td>
                            <td class="py-3.5 px-4">
                                <a href="{{ url('/' . $loc . '/invoice/' . $ord->invoice_number) }}" class="px-3 py-1 rounded-lg bg-[#2979FF] text-white font-bold">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-gray-400">Belum ada riwayat pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
