@extends('layouts.app')

@section('content')
    @php
        $features = $service['features'] ?? [
            'Requirements discovery aligned with your operational workflows',
            'Clean, maintainable architecture built for reliability and growth',
            'Responsive user-first design tested across devices and browsers',
            'Transparent milestones, documentation, and post-launch support',
        ];
        $benefits = $service['benefits'] ?? [
            'Clearer operational visibility and reduced manual effort',
            'Consistent brand credibility across customer touchpoints',
            'Dependable performance and clean security practices',
            'Flexible foundation ready for future business expansion',
        ];
        $approach = $service['approach'] ?? [
            ['title' => 'Discovery & Scope', 'detail' => 'Understand goals, users, constraints, and commercial outcomes.'],
            ['title' => 'Strategy & Architecture', 'detail' => 'Agree technical structure, priorities, and delivery schedule.'],
            ['title' => 'Design & Build', 'detail' => 'Implement cleanly with regular review checkpoints.'],
            ['title' => 'QA & Ongoing Care', 'detail' => 'Verify quality thoroughly before launch and provide reliable support.'],
        ];
        $relatedServices = collect(config('busiac.core_service_slugs'))
            ->reject(fn ($s) => $s === $slug)
            ->take(3)
            ->mapWithKeys(fn ($s) => [$s => config('busiac.services')[$s] ?? null])
            ->filter();
    @endphp

    <section class="page-hero-busiac">
        <div class="container-busiac relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7">
                <nav class="flex items-center gap-2 text-xs font-semibold text-[#6b7280] mb-6" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}" class="hover:text-[rgb(59,130,246)]">Home</a>
                    <span>/</span>
                    <a href="{{ route('services') }}" class="hover:text-[rgb(59,130,246)]">Services</a>
                    <span>/</span>
                    <span class="text-[#0f172a]">{{ $service['name'] }}</span>
                </nav>

                <div class="inline-flex items-center gap-3 mb-4">
                    <span class="service-card-icon">
                        <i data-lucide="{{ $service['icon'] }}" class="w-5 h-5"></i>
                    </span>
                    <span class="eyebrow-pill">
                        <span class="eyebrow-dot"></span>
                        BUSIAC Service
                    </span>
                </div>

                <h1 class="page-hero-title">
                    {{ $service['name'] }} <em>engineered for real business impact.</em>
                </h1>

                <p class="page-hero-desc">
                    {{ $service['tagline'] }} {{ $service['description'] }}
                </p>

                <div class="flex flex-wrap gap-3.5 mt-8">
                    <x-buttons :href="route('start.project')" variant="primary" size="lg">
                        Request This Service
                    </x-buttons>
                    <x-buttons :href="route('contact')" variant="outline" size="lg" icon="mail">
                        Ask a Question
                    </x-buttons>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="media-frame aspect-[16/10] shadow-xl">
                    <img
                        src="{{ asset($service['image'] ?? 'images/hero-studio.jpg') }}"
                        alt="{{ $service['alt'] ?? $service['name'] }}"
                        width="800"
                        height="500"
                    >
                </div>
            </div>
        </div>
    </section>

    {{-- Key Features & Business Benefits --}}
    <section class="section-pad bg-white border-b border-[#e5e7eb]">
        <div class="container-busiac grid grid-cols-1 lg:grid-cols-2 gap-8" data-stagger-group>
            <div class="agency-card p-8 sm:p-10" data-stagger-item>
                <span class="text-xs font-bold uppercase tracking-widest text-[rgb(59,130,246)]">What Is Included</span>
                <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#0f172a] mt-2 mb-6">
                    Key Features
                </h2>
                <ul class="space-y-4">
                    @foreach($features as $feature)
                        <li class="flex items-start gap-3 text-sm sm:text-base text-[#374151]">
                            <span class="w-6 h-6 rounded-full bg-[rgba(59,130,246,0.12)] text-[rgb(59,130,246)] flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                            </span>
                            <span>{{ $feature }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="agency-card p-8 sm:p-10 bg-[#f8fafc]" data-stagger-item>
                <span class="text-xs font-bold uppercase tracking-widest text-[rgb(59,130,246)]">Why It Matters</span>
                <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#0f172a] mt-2 mb-6">
                    Business Benefits
                </h2>
                <ul class="space-y-4">
                    @foreach($benefits as $benefit)
                        <li class="flex items-start gap-3 text-sm sm:text-base text-[#374151]">
                            <span class="w-6 h-6 rounded-full bg-[#0f172a] text-[#93c5fd] flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                            </span>
                            <span>{{ $benefit }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Working Approach --}}
    <section class="section-pad surface-gray border-b border-[#e5e7eb]">
        <div class="container-busiac">
            <x-section-heading
                eyebrow="Our Working Approach"
                title='How BUSIAC delivers <span class="text-[rgb(59,130,246)]">{{ $service["name"] }}.</span>'
                description="Structured collaboration from initial discovery through testing, rollout, and ongoing support."
            />

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" data-stagger-group>
                @foreach($approach as $step)
                    <article class="process-step-card" data-stagger-item>
                        <span class="font-display text-xs font-extrabold tracking-widest text-[rgb(59,130,246)]">
                            STEP 0{{ $loop->iteration }}
                        </span>
                        <h3 class="font-display text-lg font-bold text-[#0f172a] mt-3 mb-2">{{ $step['title'] }}</h3>
                        <p class="text-sm text-[#4b5563] leading-relaxed">{{ $step['detail'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Related Services --}}
    <section class="section-pad bg-white">
        <div class="container-busiac">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="eyebrow-pill"><span class="eyebrow-dot"></span> Explore More</span>
                    <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#0f172a] mt-4">Related BUSIAC Services</h2>
                </div>
                <x-buttons :href="route('services')" variant="outline">View All Services</x-buttons>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-stagger-group>
                @foreach($relatedServices as $relSlug => $relService)
                    <x-service-card :slug="$relSlug" :service="$relService" />
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-banner
        eyebrow="Request This Service"
        :title="'Ready to start your <span class=\"text-[#93c5fd]\">' . e($service['name']) . '</span> initiative?'"
        primaryLabel="Request This Service"
    />
@endsection
