@props(['slug', 'service', 'showImage' => false])

<article class="service-card-pro group" data-stagger-item>
    <div>
        @if($showImage && !empty($service['image']))
            <a href="{{ route('services.show', $slug) }}" class="block media-frame aspect-[16/10] mb-6">
                <img
                    src="{{ asset($service['image']) }}"
                    alt="{{ $service['alt'] ?? $service['name'] }}"
                    loading="lazy"
                    width="640"
                    height="400"
                >
            </a>
        @endif

        <div class="flex items-start justify-between gap-4 mb-6">
            <span class="service-card-icon">
                <i data-lucide="{{ $service['icon'] }}" class="w-5 h-5"></i>
            </span>
            <a
                href="{{ route('services.show', $slug) }}"
                aria-label="Learn more about {{ $service['name'] }}"
                class="w-9 h-9 rounded-full border border-[#e5e7eb] flex items-center justify-center text-[#6b7280] group-hover:border-[rgba(59,130,246,0.5)] group-hover:text-[rgb(59,130,246)] transition-colors"
            >
                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
            </a>
        </div>

        <h3 class="font-display text-xl font-bold text-[#0f172a] mb-2.5">
            <a href="{{ route('services.show', $slug) }}" class="hover:text-[rgb(59,130,246)] transition-colors">
                {{ $service['name'] }}
            </a>
        </h3>

        <p class="text-sm text-[#4b5563] leading-relaxed">
            {{ $service['description'] }}
        </p>
    </div>

    <div class="pt-6 mt-6 border-t border-[#e5e7eb] flex items-center justify-between">
        <a href="{{ route('services.show', $slug) }}" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#0f172a] group-hover:text-[rgb(59,130,246)] transition-colors">
            Learn More
            <i data-lucide="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
        </a>
        <span class="text-[11px] font-medium text-[#6b7280]">BUSIAC Service</span>
    </div>
</article>
