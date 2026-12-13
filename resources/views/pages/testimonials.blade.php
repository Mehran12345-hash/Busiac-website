@extends('layouts.app')

@section('content')
    <section class="page-hero-busiac">
        <div class="container-busiac relative z-10">
            <nav class="flex items-center gap-2 text-xs font-semibold text-[#6b7280] mb-6" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[rgb(59,130,246)]">Home</a>
                <span>/</span>
                <span class="text-[#0f172a]">Client Feedback</span>
            </nav>
            <span class="eyebrow-pill"><span class="eyebrow-dot"></span> Verified References</span>
            <h1 class="page-hero-title">Trust built through <em>authentic work.</em></h1>
            <p class="page-hero-desc">BUSIAC publishes client testimonials only with explicit permission and verified attribution.</p>
        </div>
    </section>

    <section class="section-pad bg-white">
        <div class="container-busiac grid grid-cols-1 md:grid-cols-3 gap-6">
            <article class="agency-card p-8">
                <span class="text-xs font-bold text-[rgb(59,130,246)]">01</span>
                <h2 class="font-display text-xl font-bold text-[#0f172a] mt-3 mb-2">Permission First</h2>
                <p class="text-sm text-[#4b5563]">No synthetic quotes or invented customer names are displayed. Every testimonial requires written client approval.</p>
            </article>
            <article class="agency-card p-8">
                <span class="text-xs font-bold text-[rgb(59,130,246)]">02</span>
                <h2 class="font-display text-xl font-bold text-[#0f172a] mt-3 mb-2">Project Context</h2>
                <p class="text-sm text-[#4b5563]">Approved endorsements are linked directly to the delivered scope, timeline, and measurable operational results.</p>
            </article>
            <article class="agency-card p-8">
                <span class="text-xs font-bold text-[rgb(59,130,246)]">03</span>
                <h2 class="font-display text-xl font-bold text-[#0f172a] mt-3 mb-2">Direct References</h2>
                <p class="text-sm text-[#4b5563]">Contact BUSIAC directly to schedule a live capability walkthrough or request verified client references.</p>
            </article>
        </div>
    </section>

    <x-cta-banner />
@endsection
