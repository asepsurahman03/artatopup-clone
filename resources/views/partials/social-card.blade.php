<div class="rounded-2xl bg-[#1a222c] border border-[#313c4c6b] overflow-hidden">
    <div class="h-36 sm:h-40 relative overflow-hidden bg-gradient-to-br from-indigo-600 via-blue-600 to-purple-700">
        <img
            src="https://artatopup.id/assets/images/socialmedia.png"
            alt="Ikuti sosial media kami!"
            onerror="this.style.display='none'"
            class="w-full h-full object-cover"
        >
    </div>
    <div class="p-4 space-y-2.5">
        <h3 class="text-sm font-bold text-white">Ikuti sosial media kami!</h3>
        <div class="flex items-center gap-2.5">
            <a href="{{ $siteSettings['instagram'] ?? 'https://instagram.com/codetech.id/' }}" target="_blank" rel="noopener" class="w-7 h-7 rounded-lg border border-white/25 hover:border-[#2979FF] hover:text-[#2979FF] flex items-center justify-center text-gray-200 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/></svg>
            </a>
            <a href="{{ $siteSettings['whatsapp'] ?? 'https://wa.me/6285351221602' }}" target="_blank" rel="noopener" class="w-7 h-7 rounded-lg border border-white/25 hover:border-[#2979FF] hover:text-[#2979FF] flex items-center justify-center text-gray-200 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 20l1.65-4.95A9 9 0 1112 21a8.96 8.96 0 01-4.35-1.12L3 20z"/></svg>
            </a>
            <a href="{{ $siteSettings['tiktok'] ?? 'https://tiktok.com/@codetech.id' }}" target="_blank" rel="noopener" class="w-7 h-7 rounded-lg border border-white/25 hover:border-[#2979FF] hover:text-[#2979FF] flex items-center justify-center text-gray-200 transition">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.32 6.32 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V9.05a8.16 8.16 0 004.77 1.52V7.12a4.85 4.85 0 01-1-.43z"/></svg>
            </a>
        </div>
    </div>
</div>
