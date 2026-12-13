@extends('layouts.app')

@section('content')
    @php
        $allServices = config('busiac.services');
        $coreSlugs = config('busiac.core_service_slugs');
        $coreServices = collect($coreSlugs)->mapWithKeys(fn ($slug) => [$slug => $allServices[$slug] ?? null])->filter();
        $extendedServices = collect($allServices)->except($coreSlugs);
    @endphp

    <section class="page-hero-busiac">
        <div class="container-busiac relative z-10">
            <nav class="flex items-center gap-2 text-xs font-semibold text-[#6b7280] mb-6" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[rgb(59,130,246)]">Home</a>
                <span>/</span>
                <span class="text-[#0f172a]">Our Services</span>
            </nav>

            <span class="eyebrow-pill">
                <span class="eyebrow-dot"></span>
                10 Core Disciplines
            </span>

            <h1 class="page-hero-title">
                Software, accounting &amp; digital services built for <em>measurable clarity.</em>
            </h1>

            <p class="page-hero-desc">
                Every BUSIAC engagement combines business understanding, thoughtful user experience, and maintainable engineering across ten core practice areas.
            </p>

            {{-- Quick Jump Pills --}}
            <div class="flex flex-wrap gap-2 mt-8">
                @foreach($coreServices as $slug => $service)
                    <a href="#service-{{ $slug }}" class="filter-pill">
                        {{ $service['name'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Detailed 10 Core Services Showcase --}}
    <section class="section-pad bg-white border-b border-[#e5e7eb]">
        <div class="container-busiac space-y-14">
            @foreach($coreServices as $slug => $service)
                <article id="service-{{ $slug }}" class="agency-card overflow-hidden grid grid-cols-1 lg:grid-cols-12 group" data-reveal>
                    <div class="lg:col-span-5 bg-[#f8fafc] border-b lg:border-b-0 lg:border-r border-[#e5e7eb] flex flex-col justify-between p-6 sm:p-8">
                        <div>
                            <div class="flex items-center justify-between gap-4 mb-5">
                                <span class="service-card-icon">
                                    <i data-lucide="{{ $service['icon'] }}" class="w-5 h-5"></i>
                                </span>
                                <span class="text-xs font-bold uppercase tracking-widest text-[#6b7280]">
                                    {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} / 10
                                </span>
                            </div>

                            <a href="{{ route('services.show', $slug) }}" class="block media-frame aspect-[16/10] shadow-sm">
                                <img
                                    src="{{ asset($service['image']) }}"
                                    alt="{{ $service['alt'] ?? $service['name'] }}"
                                    loading="lazy"
                                    width="800"
                                    height="500"
                                >
                            </a>
                        </div>

                        <div class="pt-6 mt-6 border-t border-[#e5e7eb] flex flex-wrap items-center justify-between gap-3">
                            <x-buttons :href="route('start.project')" variant="primary">
                                Request This Service
                            </x-buttons>
                            <a href="{{ route('services.show', $slug) }}" class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#0f172a] hover:text-[rgb(59,130,246)] transition-colors">
                                Full Service Page
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-7 p-6 sm:p-9 lg:p-10 space-y-7">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-[rgb(59,130,246)]">
                                {{ $service['tagline'] }}
                            </p>
                            <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#0f172a] mt-1.5">
                                <a href="{{ route('services.show', $slug) }}" class="hover:text-[rgb(59,130,246)] transition-colors">
                                    {{ $service['name'] }}
                                </a>
                            </h2>
                            <p class="mt-3 text-sm sm:text-base text-[#4b5563] leading-relaxed">
                                {{ $service['description'] }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @if(!empty($service['features']))
                                <div class="p-5 rounded-xl bg-[#f8fafc] border border-[#e5e7eb]">
                                    <h3 class="font-display text-sm font-bold text-[#0f172a] uppercase tracking-wider mb-3">
                                        Key Features
                                    </h3>
                                    <ul class="space-y-2 text-xs sm:text-sm text-[#4b5563]">
                                        @foreach(array_slice($service['features'], 0, 4) as $feature)
                                            <li class="flex items-start gap-2">
                                                <i data-lucide="check" class="w-4 h-4 text-[rgb(59,130,246)] shrink-0 mt-0.5"></i>
                                                <span>{{ $feature }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if(!empty($service['benefits']))
                                <div class="p-5 rounded-xl bg-[#f8fafc] border border-[#e5e7eb]">
                                    <h3 class="font-display text-sm font-bold text-[#0f172a] uppercase tracking-wider mb-3">
                                        Business Benefits
                                    </h3>
                                    <ul class="space-y-2 text-xs sm:text-sm text-[#4b5563]">
                                        @foreach(array_slice($service['benefits'], 0, 4) as $benefit)
                                            <li class="flex items-start gap-2">
                                                <i data-lucide="check-circle-2" class="w-4 h-4 text-[rgb(59,130,246)] shrink-0 mt-0.5"></i>
                                                <span>{{ $benefit }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>

                        @if(!empty($service['approach']))
                            <div>
                                <h3 class="font-display text-xs font-bold uppercase tracking-widest text-[#6b7280] mb-3">
                                    Our Working Approach
                                </h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                                    @foreach($service['approach'] as $step)
                                        <div class="p-3.5 rounded-xl border border-[#e5e7eb] bg-white">
                                            <span class="text-[11px] font-bold text-[rgb(59,130,246)]">0{{ $loop->iteration }}</span>
                                            <p class="font-display text-xs font-bold text-[#0f172a] mt-1">{{ $step['title'] }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Additional Specialized Capabilities --}}
    @if($extendedServices->isNotEmpty())
        <section class="section-pad surface-gray">
            <div class="container-busiac">
                <x-section-heading
                    eyebrow="Specialized Modules"
                    title='Additional technical &amp; business <span class="text-[rgb(59,130,246)]">capabilities.</span>'
                    description="Focused engagements supporting ERP, CRM, POS, Laravel architecture, cloud deployment, and continuous optimization."
                />

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5" data-stagger-group>
                    @foreach($extendedServices as $slug => $service)
                        <x-service-card :slug="$slug" :service="$service" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-banner
        eyebrow="Tailored Scopes"
        title='Not sure which service fits <span class="text-[#93c5fd]">your goals best?</span>'
        primaryLabel="Start a Project"
        secondaryLabel="Talk to Our Team"
    />
@endsection
