@php $loc = $currentLocale ?? 'id'; @endphp

<footer class="bg-[#13161c] border-t border-[#313c4c6b] pt-12 pb-6 mt-14 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-6 items-start">
            {{-- Col 1: Brand + Description + Payment Marquee --}}
            <div class="lg:col-span-4 space-y-4">
                <a href="{{ url('/' . $loc) }}" class="inline-block">
                    <img
                        src="{{ $siteSettings['logo'] ?? 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:artatopup/p/1767596360_e2cfd1d9.webp' }}"
                        alt="Artatopup"
                        class="h-8 w-auto object-contain"
                    >
                </a>
                <p class="text-xs sm:text-[13px] text-gray-300 leading-relaxed">
                    {{ $siteSettings['deskripsi_footer'] ?? '' }}
                </p>

                <div class="pt-2">
                    <h4 class="text-xs font-bold text-white mb-3">Metode Pembayaran</h4>
                    <div class="overflow-hidden w-full max-w-xs relative">
                        <div class="animate-marquee gap-4 items-center">
                            @foreach($footerPayments as $pm)
                                <img src="{{ $pm->logo }}" alt="{{ $pm->name }}" title="{{ $pm->name }}" class="h-6 w-auto object-contain opacity-90 hover:opacity-100 transition shrink-0">
                            @endforeach
                            @foreach($footerPayments as $pm)
                                <img src="{{ $pm->logo }}" alt="{{ $pm->name }}" title="{{ $pm->name }}" class="h-6 w-auto object-contain opacity-90 hover:opacity-100 transition shrink-0">
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Col 2: Peta Situs --}}
            <div class="lg:col-span-2">
                <h4 class="text-sm font-bold text-white mb-3.5">Peta Situs</h4>
                <ul class="space-y-2.5 text-xs sm:text-[13px] text-gray-300">
                    <li><a href="{{ url('/' . $loc . '/about') }}" class="hover:text-[#2979FF] transition">Tentang Kami</a></li>
                    <li><a href="{{ url('/' . $loc . '/privacy-policy') }}" class="hover:text-[#2979FF] transition">Kebijakan Privasi</a></li>
                    <li><a href="{{ url('/' . $loc . '/terms-and-conditions') }}" class="hover:text-[#2979FF] transition">Syarat &amp; Ketentuan</a></li>
                    <li><a href="{{ url('/' . $loc . '/support/faq') }}" class="hover:text-[#2979FF] transition">Pertanyaan Umum</a></li>
                    <li><a href="{{ url('/' . $loc . '/support') }}" class="hover:text-[#2979FF] transition">Dukungan Pelanggan</a></li>
                    <li><a href="{{ url('/' . $loc . '/news') }}" class="hover:text-[#2979FF] transition">Berita &amp; Informasi</a></li>
                    <li><a href="{{ url('/' . $loc . '/auth/register') }}" class="hover:text-[#2979FF] transition">Gabung Reseller</a></li>
                    <li><a href="{{ url('/' . $loc . '/api-docs') }}" class="hover:text-[#2979FF] transition">API</a></li>
                </ul>
            </div>

            {{-- Col 3: Akses Cepat --}}
            <div class="lg:col-span-2">
                <h4 class="text-sm font-bold text-white mb-3.5">Akses Cepat</h4>
                <ul class="space-y-2.5 text-xs sm:text-[13px] text-gray-300">
                    <li><a href="{{ url('/' . $loc . '/check-transaction') }}" class="hover:text-[#2979FF] transition">Cek Transaksi</a></li>
                    <li><a href="{{ url('/' . $loc . '/reviews') }}" class="hover:text-[#2979FF] transition">Semua Ulasan</a></li>
                    <li><a href="{{ url('/' . $loc . '/products') }}" class="hover:text-[#2979FF] transition">Semua Layanan</a></li>
                    <li><a href="{{ url('/' . $loc . '/check-region-ml') }}" class="hover:text-[#2979FF] transition">Cek Region Mobile Legend</a></li>
                </ul>
            </div>

            {{-- Col 4: Fitur & Dukungan Pelanggan --}}
            <div class="lg:col-span-2 space-y-5">
                <div>
                    <h4 class="text-sm font-bold text-white mb-3.5">Fitur</h4>
                    <ul class="space-y-2.5 text-xs sm:text-[13px] text-gray-300">
                        <li><a href="{{ url('/' . $loc . '/services') }}" class="hover:text-[#2979FF] transition">Daftar Layanan</a></li>
                        <li><a href="{{ url('/' . $loc . '/minigames') }}" class="hover:text-[#2979FF] transition">Mini Games</a></li>
                        <li><a href="{{ url('/' . $loc . '/auth/login') }}" class="hover:text-[#2979FF] transition">Login/Daftar</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold text-white mb-3 leading-snug">Dukungan Pelanggan Artatopup</h4>
                    <div class="flex items-center gap-2.5">
                        {{-- Instagram --}}
                        <a href="{{ $siteSettings['instagram'] ?? 'https://instagram.com/codetech.id/' }}" target="_blank" rel="noopener" aria-label="Instagram" class="w-8 h-8 rounded-lg border border-white/25 hover:border-[#2979FF] hover:text-[#2979FF] flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/></svg>
                        </a>
                        {{-- TikTok --}}
                        <a href="{{ $siteSettings['tiktok'] ?? 'https://tiktok.com/@codetech.id' }}" target="_blank" rel="noopener" aria-label="TikTok" class="w-8 h-8 rounded-lg border border-white/25 hover:border-[#2979FF] hover:text-[#2979FF] flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.32 6.32 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V9.05a8.16 8.16 0 004.77 1.52V7.12a4.85 4.85 0 01-1-.43z"/></svg>
                        </a>
                        {{-- WhatsApp --}}
                        <a href="{{ $siteSettings['whatsapp'] ?? 'https://wa.me/6285351221602' }}" target="_blank" rel="noopener" aria-label="WhatsApp" class="w-8 h-8 rounded-lg border border-white/25 hover:border-[#2979FF] hover:text-[#2979FF] flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 20l1.65-4.95A9 9 0 1112 21a8.96 8.96 0 01-4.35-1.12L3 20z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9.5 9.5c.3 1.8 2.2 3.7 4 4l1.3-1.3c.3-.3.7-.3 1-.1l1.7 1c.4.2.5.7.3 1.1-.5 1.1-1.6 1.8-2.8 1.8-3.9 0-7-3.1-7-7 0-1.2.7-2.3 1.8-2.8.4-.2.9-.1 1.1.3l1 1.7c.2.3.2.7-.1 1L9.5 9.5z"/></svg>
                        </a>
                        {{-- Email --}}
                        <a href="{{ $siteSettings['email_cs'] ?? 'mailto:support@codetech.id' }}" aria-label="Email" class="w-8 h-8 rounded-lg border border-white/25 hover:border-[#2979FF] hover:text-[#2979FF] flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Col 5: Footer Mascot Illustration --}}
            <div class="lg:col-span-2 flex justify-center lg:justify-end self-center">
                <img
                    src="{{ $siteSettings['footer_image'] ?? 'https://sin1.contabostorage.com/b1d79b8bbee7475eab6c15cd3d13cd4d:caren/p/footerimage.png' }}"
                    alt="Artatopup Mascot"
                    loading="lazy"
                    class="w-44 sm:w-52 lg:w-56 h-auto object-contain drop-shadow-2xl"
                >
            </div>
        </div>

        <div class="border-t border-[#313c4c6b]/60 mt-10 pt-5 text-xs text-gray-500">
            {{ $siteSettings['copyright'] ?? 'Copyright © Artatopup Top Up Termurah 2026' }}
        </div>
    </div>
</footer>
