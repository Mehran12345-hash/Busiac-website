@props(['slug', 'project', 'featured' => false])

<article
    class="portfolio-card-pro agency-card overflow-hidden flex flex-col {{ $featured ? 'lg:col-span-2' : '' }}"
    data-filter-item
    data-category="{{ $project['category'] }}"
    data-stagger-item
>
    <a href="{{ route('portfolio.show', $slug) }}" class="block media-frame {{ $featured ? 'aspect-[16/9]' : 'aspect-[16/10]' }} rounded-none border-0 border-b border-[#e5e7eb]">
        <img
            src="{{ asset($project['image']) }}"
            alt="{{ $project['alt'] }}"
            loading="lazy"
            width="960"
            height="540"
        >
        <div class="absolute inset-0 bg-gradient-to-t from-[#0b1120]/70 via-transparent to-transparent opacity-80 group-hover:opacity-95 transition-opacity"></div>
        <div class="absolute top-4 left-4 flex items-center gap-2">
            <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-white/92 backdrop-blur-md text-[#0f172a] border border-[#e5e7eb]">
                {{ $project['category'] }}
            </span>
            <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-[#0b1120]/80 backdrop-blur-md text-[#e5e7eb] border border-white/15">
                {{ $project['status'] }}
            </span>
        </div>
    </a>

    <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
        <div>
            <h3 class="font-display text-xl sm:text-2xl font-bold text-[#0f172a]">
                <a href="{{ route('portfolio.show', $slug) }}" class="hover:text-[rgb(59,130,246)] transition-colors">
                    {{ $project['title'] }}
                </a>
            </h3>
            <p class="mt-2.5 text-sm text-[#4b5563] leading-relaxed">
                {{ $project['summary'] }}
            </p>
        </div>

        <div class="mt-6 pt-5 border-t border-[#e5e7eb] flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap gap-1.5">
                @foreach($project['tags'] as $tag)
                    <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-[#f3f4f6] text-[#374151] border border-[#e5e7eb]">
                        {{ $tag }}
                    </span>
                @endforeach
            </div>

            <a href="{{ route('portfolio.show', $slug) }}" class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#0f172a] hover:text-[rgb(59,130,246)] transition-colors">
                View Project
                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
            </a>
        </div>
    </div>
</article>
