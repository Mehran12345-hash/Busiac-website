@extends('layouts.app')

@section('content')
    <section class="page-hero-busiac">
        <div class="container-busiac relative z-10">
            <nav class="flex items-center gap-2 text-xs font-semibold text-[#6b7280] mb-6" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[rgb(59,130,246)]">Home</a>
                <span>/</span>
                <span class="text-[#0f172a]">Terms &amp; Conditions</span>
            </nav>
            <span class="eyebrow-pill"><span class="eyebrow-dot"></span> Legal &amp; Compliance</span>
            <h1 class="page-hero-title">Terms &amp; <em>Conditions</em></h1>
            <p class="page-hero-desc">General terms governing access to the BUSIAC website, software previews, and service enquiries.</p>
        </div>
    </section>

    <section class="section-pad bg-white">
        <div class="container-busiac max-w-4xl space-y-8 text-sm sm:text-base text-[#4b5563] leading-relaxed">
            <div class="p-6 rounded-xl bg-[#f8fafc] border border-[#e5e7eb]">
                <p class="text-xs font-bold uppercase tracking-wider text-[rgb(59,130,246)] mb-1">Agreement Notice</p>
                <p class="text-sm text-[#1e293b]">These terms govern general use of busiac.com. Commercial software development, accounting engagements, and support retainers are governed by individual written statements of work.</p>
            </div>

            <div>
                <h2 class="font-display text-2xl font-bold text-[#0f172a] mb-3">1. Website Content &amp; Accuracy</h2>
                <p>Information on this website describes BUSIAC services, capabilities, and software roadmaps for general informational purposes. Final project scope, deliverables, fees, and timelines are confirmed exclusively in writing.</p>
            </div>

            <div>
                <h2 class="font-display text-2xl font-bold text-[#0f172a] mb-3">2. Intellectual Property &amp; Branding</h2>
                <p>The BUSIAC name, original BAS / Business Accounting Systems logo, copy, custom graphics, and source code remain the intellectual property of BUSIAC unless explicitly transferred or licensed under a signed agreement.</p>
            </div>

            <div>
                <h2 class="font-display text-2xl font-bold text-[#0f172a] mb-3">3. Software Downloads</h2>
                <p>Software packages listed under Download Software are made available only when verified and accompanied by explicit release notes and licensing terms.</p>
            </div>

            <div>
                <h2 class="font-display text-2xl font-bold text-[#0f172a] mb-3">4. Questions &amp; Notices</h2>
                <p>Direct any legal or commercial questions to <a href="mailto:info@busiac.com" class="font-semibold text-[rgb(59,130,246)] underline">info@busiac.com</a>.</p>
            </div>
        </div>
    </section>
@endsection
