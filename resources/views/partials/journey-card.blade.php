<div class="interactive-card group dark:bg-[#161616]/95 bg-white/95 border dark:border-white/15 border-black/10 rounded-2xl p-3 sm:p-4 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]">
    <div class="flex flex-col sm:flex-row gap-4 items-stretch">
        <!-- Thumbnail -->
        <div class="w-full sm:w-36 h-40 sm:h-auto shrink-0 rounded-xl overflow-hidden dark:bg-[#0f0f0f] bg-zinc-200 relative border dark:border-[#262626] border-zinc-200">
            <img src="{{ $stop['image'] }}" alt="{{ $stop['title_en'] }}" loading="lazy" decoding="async" class="w-full h-full object-cover grayscale contrast-110 group-hover:grayscale-0 group-hover:scale-105 transition-all duration-500">
            <div class="absolute top-2 left-2 bg-black/80 backdrop-blur-sm border border-white/10 text-white font-mono text-[10px] px-2 py-0.5 rounded-md">
                {{ $stop['year'] }}
            </div>
        </div>

        <!-- Content -->
        <div class="flex flex-col justify-between grow py-1 pr-1">
            <div>
                <div class="font-mono text-[11px] font-semibold dark:text-emerald-400 text-emerald-600 tracking-wide uppercase mb-1">
                    <span class="lang-en">{{ $stop['tag_en'] }}</span>
                    <span class="lang-id">{{ $stop['tag_id'] }}</span>
                </div>
                <h3 class="text-lg sm:text-xl font-bold dark:text-white text-zinc-900 tracking-tight mb-2">
                    <span class="lang-en">{{ $stop['title_en'] }}</span>
                    <span class="lang-id">{{ $stop['title_id'] }}</span>
                </h3>
                <p class="text-xs sm:text-[13px] dark:text-zinc-400 text-zinc-600 leading-relaxed mb-4">
                    <span class="lang-en">{{ $stop['desc_en'] }}</span>
                    <span class="lang-id">{{ $stop['desc_id'] }}</span>
                </p>
            </div>

            <div class="pt-3 border-t dark:border-[#262626] border-zinc-200 flex items-center justify-between gap-2 text-xs">
                <span class="dark:text-zinc-500 text-zinc-500 font-mono text-[11px]">
                    <span class="lang-en">{{ $stop['badge_en'] }}</span>
                    <span class="lang-id">{{ $stop['badge_id'] }}</span>
                    &middot; <strong class="dark:text-zinc-200 text-zinc-900"><span class="lang-en">{{ $stop['meta_en'] }}</span><span class="lang-id">{{ $stop['meta_id'] }}</span></strong>
                </span>
                <a href="{{ $stop['link'] }}" class="dark:text-white text-black hover:text-emerald-500 dark:hover:text-emerald-400 font-mono text-[11px] font-bold inline-flex items-center gap-1 shrink-0 transition-colors">
                    <span class="lang-en">DETAIL</span><span class="lang-id">LIHAT</span> &rarr;
                </a>
            </div>
        </div>
    </div>
</div>
