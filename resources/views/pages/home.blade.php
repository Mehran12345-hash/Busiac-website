@extends('layouts.app')

@section('content')
    @php
        $allServices = config('busiac.services');
        $coreServices = collect(config('busiac.core_service_slugs'))
            ->mapWithKeys(fn ($slug) => [$slug => $allServices[$slug] ?? null])
            ->filter();
        $featuredPortfolio = array_slice(config('busiac.portfolio'), 0, 3, true);
    @endphp

    {{-- A. HERO SECTION --}}
    <section class="hero-home">
        <div class="hero-grid-pattern"></div>
        <div class="hero-glow-orb" style="right: -80px; top: -60px;" data-parallax="-35"></div>
        <div class="hero-glow-orb" style="left: -140px; bottom: -140px; opacity: 0.6;" data-parallax="28"></div>

        <div class="container-busiac hero-layout">
            <div>
                <div data-hero-stagger>
                    <span class="eyebrow-pill eyebrow-pill--dark">
                        <span class="eyebrow-dot"></span>
                        United Kingdom &amp; Pakistan • Global Digital Agency
                    </span>
                </div>

                <h1 class="hero-headline" data-hero-stagger>
                    Engineering software, accounting &amp; <span>digital transformation.</span>
                </h1>

                <p class="hero-subcopy" data-hero-stagger>
                    BUSIAC (Business Accounting Systems) partners with ambitious organisations to streamline financial operations, engineer scalable web and mobile software, and build refined digital experiences that move businesses forward.
                </p>

                <div class="flex flex-wrap items-center gap-3.5" data-hero-stagger>
                    <x-buttons :href="route('start.project')" variant="primary" size="lg">
                        Start a Project
                    </x-buttons>
                    <x-buttons :href="route('services')" variant="ghost" size="lg" icon="arrow-right">
                        Explore Our Services
                    </x-buttons>
                </div>

                <div class="mt-10 pt-8 border-t border-white/10 grid grid-cols-1 sm:grid-cols-3 gap-5 max-w-xl" data-hero-stagger>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-[#9ca3af] font-semibold">Core Focus</p>
                        <p class="text-sm font-semibold text-white mt-1">Software &amp; Accounting</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-[#9ca3af] font-semibold">Architecture</p>
                        <p class="text-sm font-semibold text-white mt-1">Web, Mobile &amp; UX/UI</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-[#9ca3af] font-semibold">Presence</p>
                        <p class="text-sm font-semibold text-white mt-1">UK &amp; Pakistan</p>
                    </div>
                </div>
            </div>

            <div class="hero-visual-stage" data-hero-visual>
                <div class="hero-frame">
                    <img
                        src="{{ asset('images/hero-studio.jpg') }}"
                        alt="BUSIAC software engineering and financial analytics workspace"
                        width="1200"
                        height="750"
                        fetchpriority="high"
                    >
                    <div class="hero-frame-overlay"></div>
                    <div class="absolute bottom-5 left-5 right-5 flex items-center justify-between gap-4 text-white">
                        <div>
                            <p class="text-[11px] uppercase tracking-widest text-[#93c5fd] font-bold">BUSIAC Studio</p>
                            <p class="font-display text-base sm:text-lg font-bold">Strategy • Engineering • Financial Systems</p>
                        </div>
                        <span class="px-3 py-1.5 rounded-full text-xs font-semibold bg-white/12 backdrop-blur-md border border-white/20 shrink-0">
                            10 Core Disciplines
                        </span>
                    </div>
                </div>

                <div class="glass-float-card float-pos-1">
                    <span class="w-9 h-9 rounded-lg bg-[rgba(59,130,246,0.14)] text-[rgb(59,130,246)] flex items-center justify-center">
                        <i data-lucide="calculator" class="w-5 h-5"></i>
                    </span>
                    <div>
                        <p class="text-xs font-bold text-[#0f172a]">Accounting Systems</p>
                        <p class="text-[11px] text-[#6b7280]">Ledgers, invoicing &amp; reporting</p>
                    </div>
                </div>

                <div class="glass-float-card glass-float-card--dark float-pos-2">
                    <span class="w-9 h-9 rounded-lg bg-[rgba(59,130,246,0.28)] text-[#93c5fd] flex items-center justify-center">
                        <i data-lucide="code-2" class="w-5 h-5"></i>
                    </span>
                    <div>
                        <p class="text-xs font-bold text-white">Custom Software &amp; Web</p>
                        <p class="text-[11px] text-[#d1d5db]">Scalable, secure architecture</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- B. COMPANY INTRODUCTION --}}
    <section class="section-pad bg-white border-b border-[#e5e7eb]">
        <div class="container-busiac grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            <div class="lg:col-span-6" data-reveal>
                <div class="media-frame aspect-[16/10] shadow-lg">
                    <img
                        src="{{ asset('images/about-studio.jpg') }}"
                        alt="BUSIAC international software and design team collaborating"
                        loading="lazy"
                        width="1000"
                        height="625"
                    >
                </div>
            </div>

            <div class="lg:col-span-6 space-y-6" data-reveal>
                <span class="eyebrow-pill">
                    <span class="eyebrow-dot"></span>
                    About BUSIAC
                </span>

                <h2 class="font-display text-3xl sm:text-4xl lg:text-[44px] font-extrabold tracking-tight leading-[1.12] text-[#0f172a]">
                    Where business clarity meets <span class="text-[rgb(59,130,246)]">thoughtful engineering.</span>
                </h2>

                <p class="text-base sm:text-lg text-[#1e293b] font-medium leading-relaxed">
                    What sets BUSIAC apart is the bridge between operational finance and modern software delivery.
                </p>

                <p class="text-sm sm:text-base text-[#4b5563] leading-relaxed">
                    Operating across the United Kingdom and Pakistan, we combine practical business accounting expertise with custom software architecture, responsive web and mobile engineering, UX design, and digital growth—so your technology works cleanly for the people who rely on it every day.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="p-4 rounded-xl bg-[#f8fafc] border border-[#e5e7eb]">
                        <p class="font-display font-bold text-sm text-[#0f172a]">Domain + Code Alignment</p>
                        <p class="text-xs text-[#4b5563] mt-1">Financial workflows and software engineered together without translation gaps.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-[#f8fafc] border border-[#e5e7eb]">
                        <p class="font-display font-bold text-sm text-[#0f172a]">Cross-Border Delivery</p>
                        <p class="text-xs text-[#4b5563] mt-1">Collaborative teams serving businesses across the UK, Pakistan, and beyond.</p>
                    </div>
                </div>

                <div class="pt-2">
                    <x-buttons :href="route('about.us')" variant="dark">
                        Learn More About BUSIAC
                    </x-buttons>
                </div>
            </div>
        </div>
    </section>

    {{-- C. SERVICES OVERVIEW (ALL 10 SERVICES) --}}
    <section class="section-pad surface-gray border-b border-[#e5e7eb]">
        <div class="container-busiac">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12">
                <div class="max-w-2xl" data-reveal>
                    <span class="eyebrow-pill">
                        <span class="eyebrow-dot"></span>
                        Our Services
                    </span>
                    <h2 class="font-display text-3xl sm:text-4xl lg:text-[44px] font-extrabold tracking-tight leading-[1.12] text-[#0f172a] mt-5">
                        Ten integrated disciplines. <span class="text-[rgb(59,130,246)]">One accountable partner.</span>
                    </h2>
                    <p class="mt-4 text-base text-[#4b5563] leading-relaxed">
                        From financial accounting systems to custom software, mobile apps, UX design, and search growth—explore every capability we deliver.
                    </p>
                </div>
                <div data-reveal>
                    <x-buttons :href="route('services')" variant="outline">
                        Explore All Services
                    </x-buttons>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" data-stagger-group>
                @foreach($coreServices as $slug => $service)
                    <x-service-card :slug="$slug" :service="$service" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- D. WHY CHOOSE BUSIAC --}}
    <section class="section-pad bg-white border-b border-[#e5e7eb]">
        <div class="container-busiac">
            <x-section-heading
                eyebrow="Why Choose BUSIAC"
                title='Built on precision, transparency, and <span class="text-[rgb(59,130,246)]">lasting reliability.</span>'
                description="We approach every engagement as a long-term technology partnership focused on measurable operational value."
            />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" data-stagger-group>
                @foreach(config('busiac.why_choose') as $item)
                    <article class="agency-card p-7 flex flex-col justify-between" data-stagger-item>
                        <div>
                            <div class="flex items-center justify-between mb-6">
                                <span class="w-11 h-11 rounded-xl bg-[rgba(59,130,246,0.1)] border border-[rgba(59,130,246,0.28)] text-[rgb(59,130,246)] flex items-center justify-center">
                                    <i data-lucide="{{ $item['icon'] }}" class="w-5 h-5"></i>
                                </span>
                                <span class="font-display text-xs font-extrabold tracking-widest text-[#6b7280]">
                                    {{ $item['number'] }}
                                </span>
                            </div>
                            <h3 class="font-display text-xl font-bold text-[#0f172a] mb-2.5">{{ $item['title'] }}</h3>
                            <p class="text-sm text-[#4b5563] leading-relaxed">{{ $item['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- E. OUR WORKING PROCESS --}}
    <section class="section-pad surface-gray border-b border-[#e5e7eb]">
        <div class="container-busiac">
            <x-section-heading
                eyebrow="Our Working Process"
                title='A structured path from idea to <span class="text-[rgb(59,130,246)]">dependable launch.</span>'
                description="Clear milestones, open communication, and rigorous validation at every stage of delivery."
                :center="true"
            />

            <div class="process-rail grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5" data-stagger-group>
                @foreach(config('busiac.process') as $step)
                    <article class="process-step-card flex flex-col justify-between" data-stagger-item>
                        <div>
                            <div class="flex items-center justify-between mb-5">
                                <span class="w-10 h-10 rounded-xl bg-[#0f172a] text-white flex items-center justify-center">
                                    <i data-lucide="{{ $step['icon'] }}" class="w-4 h-4 text-[#93c5fd]"></i>
                                </span>
                                <span class="font-display text-xs font-extrabold tracking-widest text-[rgb(59,130,246)]">
                                    STEP {{ $step['step'] }}
                                </span>
                            </div>
                            <h3 class="font-display text-lg font-bold text-[#0f172a] mb-2">{{ $step['title'] }}</h3>
                            <p class="text-xs sm:text-sm text-[#4b5563] leading-relaxed">{{ $step['summary'] }}</p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-[#e5e7eb]">
                            <span class="block h-1 w-10 rounded-full bg-[rgba(59,130,246,0.5)]"></span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- F. FEATURED PORTFOLIO --}}
    <section class="section-pad bg-white border-b border-[#e5e7eb]">
        <div class="container-busiac">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12">
                <div class="max-w-2xl" data-reveal>
                    <span class="eyebrow-pill">
                        <span class="eyebrow-dot"></span>
                        Featured Portfolio
                    </span>
                    <h2 class="font-display text-3xl sm:text-4xl lg:text-[44px] font-extrabold tracking-tight leading-[1.12] text-[#0f172a] mt-5">
                        Capability showcases &amp; <span class="text-[rgb(59,130,246)]">solution blueprints.</span>
                    </h2>
                    <p class="mt-4 text-base text-[#4b5563] leading-relaxed">
                        Explore how BUSIAC structures custom accounting suites, corporate web platforms, mobile applications, and digital growth systems.
                    </p>
                </div>
                <div data-reveal>
                    <x-buttons :href="route('portfolio')" variant="outline">
                        View Full Portfolio
                    </x-buttons>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-7" data-stagger-group>
                @foreach($featuredPortfolio as $slug => $project)
                    <x-portfolio-card :slug="$slug" :project="$project" :featured="$loop->first" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- G. TECHNOLOGY & EXPERTISE --}}
    <section class="section-pad surface-gray border-b border-[#e5e7eb]">
        <div class="container-busiac">
            <x-section-heading
                eyebrow="Technology & Expertise"
                title='Modern engineering tools chosen for <span class="text-[rgb(59,130,246)]">speed and longevity.</span>'
                description="We select maintainable frameworks, clean frontend tooling, and resilient infrastructure aligned with your business roadmap."
            />

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" data-stagger-group>
                @foreach(config('busiac.technologies') as $tech)
                    <div class="agency-card p-6 flex flex-col gap-4" data-stagger-item>
                        <div class="flex items-center justify-between">
                            <span class="w-10 h-10 rounded-xl bg-[rgba(59,130,246,0.1)] border border-[rgba(59,130,246,0.25)] text-[rgb(59,130,246)] flex items-center justify-center">
                                <i data-lucide="{{ $tech['icon'] }}" class="w-5 h-5"></i>
                            </span>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#6b7280]">
                                {{ $tech['category'] }}
                            </span>
                        </div>
                        <div>
                            <h3 class="font-display text-lg font-bold text-[#0f172a]">{{ $tech['name'] }}</h3>
                            <p class="text-xs sm:text-sm text-[#4b5563] mt-1.5 leading-relaxed">{{ $tech['description'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- I. CLIENT FEEDBACK & VERIFIED REFERENCES (ZERO INVENTED REVIEWS) --}}
    <section class="section-pad bg-white">
        <div class="container-busiac">
            <div class="rounded-2xl border border-[#e5e7eb] bg-gradient-to-br from-[#f8fafc] to-[#f3f4f6] p-8 sm:p-12 lg:p-14 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center" data-reveal>
                <div class="lg:col-span-7 space-y-5">
                    <span class="eyebrow-pill">
                        <span class="eyebrow-dot"></span>
                        Client Testimonials &amp; Trust
                    </span>
                    <h2 class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight text-[#0f172a] leading-[1.15]">
                        Verified client feedback, <span class="text-[rgb(59,130,246)]">published only with permission.</span>
                    </h2>
                    <p class="text-sm sm:text-base text-[#4b5563] leading-relaxed">
                        BUSIAC never fabricates client reviews, ratings, or third-party endorsements. Genuine client testimonials from verified BUSIAC engagements are published only with explicit client authorization and attribution.
                    </p>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <x-buttons :href="route('testimonials')" variant="dark">
                            Client Feedback Policy
                        </x-buttons>
                        <x-buttons :href="route('contact')" variant="outline" icon="mail">
                            Request Direct References
                        </x-buttons>
                    </div>
                </div>

                <div class="lg:col-span-5 grid grid-cols-1 gap-4">
                    <div class="bg-white rounded-xl p-5 border border-[#e5e7eb] shadow-sm">
                        <div class="flex items-center gap-3 mb-2">
                            <i data-lucide="shield-check" class="w-5 h-5 text-[rgb(59,130,246)]"></i>
                            <h3 class="font-display font-bold text-sm text-[#0f172a]">100% Authentic Attribution</h3>
                        </div>
                        <p class="text-xs text-[#4b5563] leading-relaxed">Every published quote requires client sign-off on name, role, and project scope.</p>
                    </div>
                    <div class="bg-white rounded-xl p-5 border border-[#e5e7eb] shadow-sm">
                        <div class="flex items-center gap-3 mb-2">
                            <i data-lucide="message-square" class="w-5 h-5 text-[rgb(59,130,246)]"></i>
                            <h3 class="font-display font-bold text-sm text-[#0f172a]">Direct Project Walkthroughs</h3>
                        </div>
                        <p class="text-xs text-[#4b5563] leading-relaxed">Speak directly with our team across the UK and Pakistan for live capability demonstrations.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- H. CALL TO ACTION --}}
    <x-cta-banner />
@endsection
