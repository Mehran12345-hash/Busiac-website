@props([
    'eyebrow' => 'Ready to Build',
    'title' => 'Let’s discuss your <span class="text-[#93c5fd]">next digital project.</span>',
    'description' => 'Whether you need business accounting software, custom web engineering, a mobile app, or SEO & digital growth, our UK and Pakistan teams are ready to help.',
    'primaryLabel' => 'Start a Project',
    'primaryRoute' => 'start.project',
    'secondaryLabel' => 'Contact Us',
    'secondaryRoute' => 'contact',
])

<section class="relative overflow-hidden bg-[#0b1120] text-white py-20 sm:py-24">
    <div class="absolute inset-0 pointer-events-none" style="background: radial-gradient(circle at 85% 20%, rgba(59,130,246,0.28), transparent 50%), radial-gradient(circle at 15% 85%, rgba(59,130,246,0.14), transparent 45%);"></div>
    <div class="container-busiac relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-10" data-reveal>
        <div class="max-w-2xl">
            <span class="eyebrow-pill eyebrow-pill--dark">
                <span class="eyebrow-dot"></span>
                {{ $eyebrow }}
            </span>
            <h2 class="font-display text-3xl sm:text-4xl lg:text-[46px] font-extrabold tracking-tight leading-[1.12] mt-5">
                {!! $title !!}
            </h2>
            <p class="mt-4 text-base text-[#d1d5db] leading-relaxed">
                {{ $description }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3.5 shrink-0">
            <x-buttons :href="route($primaryRoute)" variant="primary" size="lg">
                {{ $primaryLabel }}
            </x-buttons>
            <x-buttons :href="route($secondaryRoute)" variant="ghost" size="lg" icon="arrow-right">
                {{ $secondaryLabel }}
            </x-buttons>
        </div>
    </div>
</section>
