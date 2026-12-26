@php $loc = $currentLocale ?? 'id'; @endphp

@auth
    <div class="relative rounded-2xl bg-[#1e2229] border border-[#313c4c6b] overflow-hidden p-5 min-h-[210px] flex flex-col justify-end">
        <img
            src="{{ $siteSettings['card_login_image'] ?? 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:gigames/p/babaji.png' }}"
            alt="Komunitas Artatopup"
            class="absolute right-0 bottom-0 h-full w-auto max-w-[58%] object-contain object-right-bottom pointer-events-none select-none opacity-95"
        >
        <div class="relative z-10 max-w-[70%] space-y-2">
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#2979FF]/20 border border-[#2979FF]/40 text-[10px] font-bold text-[#2979FF]">
                Saldo: Rp. {{ number_format(auth()->user()->balance, 0, ',', '.') }}
            </div>
            <h2 class="text-base sm:text-lg font-bold text-white leading-tight">Gabung Komunitas!</h2>
            <p class="text-xs text-gray-300 leading-relaxed">Dapatkan info promo &amp; flash sale terbaru Artatopup di WhatsApp.</p>
            <div class="pt-1 flex flex-wrap gap-2">
                <a
                    href="{{ url('/' . $loc . '/dashboard') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#2979FF] hover:bg-blue-500 text-white text-xs font-bold shadow-lg shadow-[#2979FF]/25 transition"
                >
                    <span>Dashboard</span>
                </a>
            </div>
        </div>
    </div>
@else
    <div class="relative rounded-2xl bg-[#1e2229] border border-[#313c4c6b] overflow-hidden p-5 sm:p-6 min-h-[220px] h-full flex flex-col justify-end">
        <img
            src="{{ $siteSettings['card_ff_image'] ?? 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:gigames/p/cardFF.png' }}"
            alt="Masuk untuk mulai top up"
            class="absolute right-0 bottom-0 h-[96%] w-auto object-contain object-right-bottom pointer-events-none select-none"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-[#1e2229] via-[#1e2229]/80 to-transparent pointer-events-none"></div>
        <div class="relative z-10 max-w-[74%] space-y-2.5">
            <h2 class="text-lg sm:text-xl font-bold text-white leading-snug">Masuk untuk mulai top up!</h2>
            <p class="text-xs text-gray-300 leading-relaxed">Akses akunmu dan nikmati layanan top up cepat, aman, dan terpercaya.</p>
            <div class="pt-1">
                <a
                    href="{{ url('/' . $loc . '/auth/login') }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-[#2979FF] hover:bg-blue-500 text-white text-xs font-semibold shadow-lg shadow-[#2979FF]/30 transition"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/>
                    </svg>
                    <span>Login/Daftar</span>
                </a>
            </div>
        </div>
    </div>
@endauth
