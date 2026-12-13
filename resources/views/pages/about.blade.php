@extends('layouts.app')

@section('content')
    <section class="page-hero-busiac">
        <div class="container-busiac relative z-10">
            <nav class="flex items-center gap-2 text-xs font-semibold text-[#6b7280] mb-6" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[rgb(59,130,246)]">Home</a>
                <span>/</span>
                <span class="text-[#0f172a]">About Us</span>
            </nav>

            <span class="eyebrow-pill">
                <span class="eyebrow-dot"></span>
                About BUSIAC
            </span>

            <h1 class="page-hero-title">
                A dedicated technology &amp; accounting partner for <em>modern businesses.</em>
            </h1>

            <p class="page-hero-desc">
                Operating across the United Kingdom and Pakistan, BUSIAC brings together business accounting systems, software engineering, UI/UX design, and digital transformation under one cohesive team.
            </p>
        </div>
    </section>

    {{-- Company Introduction & Our Story --}}
    <section class="section-pad bg-white border-b border-[#e5e7eb]">
        <div class="container-busiac grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            <div class="lg:col-span-6 space-y-6" data-reveal>
                <span class="eyebrow-pill">
                    <span class="eyebrow-dot"></span>
                    Company Introduction &amp; Story
                </span>
                <h2 class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight text-[#0f172a]">
                    Rooted in Business Accounting Systems. Built for <span class="text-[rgb(59,130,246)]">digital growth.</span>
                </h2>
                <p class="text-base text-[#1e293b] font-medium leading-relaxed">
                    BUSIAC (Business Accounting Systems) began with a practical mission: helping businesses gain clear control over their finances, operations, and customer workflows through dependable software.
                </p>
                <p class="text-sm sm:text-base text-[#4b5563] leading-relaxed">
                    With operations connecting Mingora, Swat in Pakistan and clients in the United Kingdom, our work expanded naturally from accounting workflows and business software into full-stack web development, mobile applications, UX/UI design, technical support, SEO, and digital marketing.
                </p>
                <p class="text-sm sm:text-base text-[#4b5563] leading-relaxed">
                    Rather than separating business logic from design and engineering, we align all three from day one so every website, mobile app, or enterprise system serves real commercial goals.
                </p>
            </div>

            <div class="lg:col-span-6" data-reveal>
                <div class="media-frame aspect-[16/10] shadow-lg">
                    <img
                        src="{{ asset('images/about-studio.jpg') }}"
                        alt="BUSIAC software engineers and designers collaborating in studio"
                        loading="lazy"
                        width="1000"
                        height="625"
                    >
                </div>
            </div>
        </div>
    </section>

    {{-- Our Mission, Vision & Values --}}
    <section class="section-pad surface-gray border-b border-[#e5e7eb]">
        <div class="container-busiac">
            <x-section-heading
                eyebrow="Purpose & Principles"
                title='Our Mission, Vision &amp; <span class="text-[rgb(59,130,246)]">Core Values.</span>'
                description="The principles guiding every client conversation, line of code, and visual system we produce."
            />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-stagger-group>
                <article class="agency-card p-8" data-stagger-item>
                    <span class="w-11 h-11 rounded-xl bg-[rgba(59,130,246,0.1)] border border-[rgba(59,130,246,0.28)] text-[rgb(59,130,246)] flex items-center justify-center mb-6">
                        <i data-lucide="target" class="w-5 h-5"></i>
                    </span>
                    <h3 class="font-display text-2xl font-bold text-[#0f172a] mb-3">Our Mission</h3>
                    <p class="text-sm text-[#4b5563] leading-relaxed">
                        To empower organisations with practical accounting software, bespoke digital products, and reliable technical guidance that simplify complex workflows and accelerate measurable growth.
                    </p>
                </article>

                <article class="agency-card p-8" data-stagger-item>
                    <span class="w-11 h-11 rounded-xl bg-[rgba(59,130,246,0.1)] border border-[rgba(59,130,246,0.28)] text-[rgb(59,130,246)] flex items-center justify-center mb-6">
                        <i data-lucide="compass" class="w-5 h-5"></i>
                    </span>
                    <h3 class="font-display text-2xl font-bold text-[#0f172a] mb-3">Our Vision</h3>
                    <p class="text-sm text-[#4b5563] leading-relaxed">
                        To be a trusted international software and business-solutions partner recognized for clarity, technical integrity, and thoughtful execution across the United Kingdom, Pakistan, and global markets.
                    </p>
                </article>

                <article class="agency-card p-8" data-stagger-item>
                    <span class="w-11 h-11 rounded-xl bg-[rgba(59,130,246,0.1)] border border-[rgba(59,130,246,0.28)] text-[rgb(59,130,246)] flex items-center justify-center mb-6">
                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                    </span>
                    <h3 class="font-display text-2xl font-bold text-[#0f172a] mb-3">Our Values</h3>
                    <ul class="text-sm text-[#4b5563] space-y-2 leading-relaxed">
                        <li>• Honesty in scope, timelines, and capabilities</li>
                        <li>• Craftsmanship in design, code, and usability</li>
                        <li>• Accountability from discovery through support</li>
                        <li>• Continuous learning as technology evolves</li>
                    </ul>
                </article>
            </div>
        </div>
    </section>

    {{-- Why Work With Us, Our Expertise, Our Approach --}}
    <section class="section-pad bg-white">
        <div class="container-busiac space-y-16">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8" data-stagger-group>
                <div class="p-8 rounded-2xl border border-[#e5e7eb] bg-[#f8fafc]" data-stagger-item>
                    <p class="text-xs font-bold uppercase tracking-widest text-[rgb(59,130,246)] mb-3">01 / Partnership</p>
                    <h3 class="font-display text-2xl font-bold text-[#0f172a] mb-3">Why Work With Us?</h3>
                    <p class="text-sm text-[#4b5563] leading-relaxed">
                        You work directly with practitioners who understand both commercial realities and technical trade-offs. We communicate plainly, avoid unnecessary complexity, and stay responsive long after launch.
                    </p>
                </div>

                <div class="p-8 rounded-2xl border border-[#e5e7eb] bg-[#f8fafc]" data-stagger-item>
                    <p class="text-xs font-bold uppercase tracking-widest text-[rgb(59,130,246)] mb-3">02 / Capabilities</p>
                    <h3 class="font-display text-2xl font-bold text-[#0f172a] mb-3">Our Expertise</h3>
                    <p class="text-sm text-[#4b5563] leading-relaxed">
                        Our core capabilities span Business Accounting Systems, Custom Software Development, Web &amp; Mobile Applications, Graphic &amp; Web Design, UX Design, SEO, Digital Marketing, and Technical Support.
                    </p>
                </div>

                <div class="p-8 rounded-2xl border border-[#e5e7eb] bg-[#f8fafc]" data-stagger-item>
                    <p class="text-xs font-bold uppercase tracking-widest text-[rgb(59,130,246)] mb-3">03 / Methodology</p>
                    <h3 class="font-display text-2xl font-bold text-[#0f172a] mb-3">Our Approach</h3>
                    <p class="text-sm text-[#4b5563] leading-relaxed">
                        Discovery first, architecture second, design and engineering in clear milestones, thorough quality assurance before launch, and structured technical support as your organisation scales.
                    </p>
                </div>
            </div>

            <div class="rounded-2xl border border-[#e5e7eb] p-8 sm:p-10 flex flex-col md:flex-row md:items-center justify-between gap-6 bg-white shadow-sm" data-reveal>
                <div>
                    <h3 class="font-display text-2xl font-bold text-[#0f172a]">Explore our 10 core digital &amp; accounting services</h3>
                    <p class="text-sm text-[#4b5563] mt-1">See how BUSIAC can support your upcoming software, web, or operational initiative.</p>
                </div>
                <div class="flex flex-wrap gap-3 shrink-0">
                    <x-buttons :href="route('services')" variant="outline">Our Services</x-buttons>
                    <x-buttons :href="route('start.project')" variant="primary">Let's Work Together</x-buttons>
                </div>
            </div>
        </div>
    </section>

    <x-cta-banner
        eyebrow="Let's Work Together"
        title='Ready to build something <span class="text-[#93c5fd]">built to last?</span>'
        primaryLabel="Let's Work Together"
    />
@endsection
