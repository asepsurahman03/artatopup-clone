@php
    $loc = $currentLocale ?? 'id';
    $badges = is_array($game->service_badges) ? $game->service_badges : [];
@endphp

<a
    href="{{ url('/' . $loc . '/beli/' . $game->slug) }}"
    class="group relative rounded-2xl overflow-hidden bg-[#1a222c] border border-[#313c4c6b] hover:border-[#2979FF] transition-all duration-300 flex flex-col shadow-md hover:shadow-[#2979FF]/20 hover:-translate-y-0.5"
>
    <div class="aspect-[3/4] relative overflow-hidden bg-[#222936]">
        <img
            src="{{ $game->thumbnail }}"
            alt="{{ $game->name }}"
            loading="lazy"
            class="absolute inset-0 w-full h-full object-cover duration-500 ease-in-out group-hover:scale-105"
        >

        {{-- Top-Left Glass Service Badges (exact Artatopup pill chips) --}}
        @if(!empty($badges) && empty($hideBadges))
            <div class="absolute top-2 left-2 right-2 z-10 flex flex-wrap gap-1 pointer-events-none">
                @foreach(array_slice($badges, 0, 4) as $badge)
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-black/70 backdrop-blur-xs border border-white/10 text-[9px] sm:text-[10px] font-medium text-white leading-tight">
                        @if(!empty($badge['icon']))
                            <img src="{{ $badge['icon'] }}" alt="{{ $badge['name'] }}" class="w-3 h-3 object-contain shrink-0">
                        @endif
                        <span class="truncate max-w-[90px]">{{ $badge['name'] }}</span>
                    </span>
                @endforeach
            </div>
        @endif

        {{-- Hover Dark Overlay + Artatopup "A" App Badge --}}
        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/15 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-end p-2.5">
            @if($game->app_icon)
                <img src="{{ $game->app_icon }}" alt="Artatopup" class="w-7 h-7 rounded-lg shadow-lg border border-white/15">
            @endif
        </div>
    </div>

    <div class="py-3 px-2.5 text-center bg-[#1a222c] flex-1 flex items-center justify-center">
        <h3 class="text-xs sm:text-[13px] font-semibold text-white group-hover:text-[#2979FF] transition-colors line-clamp-2 leading-snug">
            {{ $game->name }}
        </h3>
    </div>
</a>
