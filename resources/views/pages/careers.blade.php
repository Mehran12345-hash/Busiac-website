@extends('layouts.app')

@section('content')
    <section class="page-hero-busiac">
        <div class="container-busiac relative z-10">
            <nav class="flex items-center gap-2 text-xs font-semibold text-[#6b7280] mb-6" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[rgb(59,130,246)]">Home</a>
                <span>/</span>
                <span class="text-[#0f172a]">{{ $pageTitle }}</span>
            </nav>
            <span class="eyebrow-pill"><span class="eyebrow-dot"></span> BUSIAC</span>
            <h1 class="page-hero-title">{{ $pageTitle }}</h1>
            <p class="page-hero-desc">Thoughtful digital engineering, accounting workflows, and business transformation across the United Kingdom and Pakistan.</p>
        </div>
    </section>

    <section class="section-pad bg-white">
        <div class="container-busiac grid grid-cols-1 md:grid-cols-3 gap-6">
            <article class="agency-card p-8">
                <span class="text-xs font-bold text-[rgb(59,130,246)]">01</span>
                <h2 class="font-display text-xl font-bold text-[#0f172a] mt-3 mb-2">Explore Our Services</h2>
                <p class="text-sm text-[#4b5563] mb-4">Review all ten core BUSIAC service practices and detailed delivery approaches.</p>
                <a href="{{ route('services') }}" class="text-xs font-bold uppercase tracking-wider text-[rgb(59,130,246)] hover:underline">View Services →</a>
            </article>
            <article class="agency-card p-8">
                <span class="text-xs font-bold text-[rgb(59,130,246)]">02</span>
                <h2 class="font-display text-xl font-bold text-[#0f172a] mt-3 mb-2">View Portfolio</h2>
                <p class="text-sm text-[#4b5563] mb-4">Inspect our capability showcases across accounting, web, mobile, and UX systems.</p>
                <a href="{{ route('portfolio') }}" class="text-xs font-bold uppercase tracking-wider text-[rgb(59,130,246)] hover:underline">View Portfolio →</a>
            </article>
            <article class="agency-card p-8">
                <span class="text-xs font-bold text-[rgb(59,130,246)]">03</span>
                <h2 class="font-display text-xl font-bold text-[#0f172a] mt-3 mb-2">Start a Project</h2>
                <p class="text-sm text-[#4b5563] mb-4">Share your scope and timeline using our guided project inquiry brief.</p>
                <a href="{{ route('start.project') }}" class="text-xs font-bold uppercase tracking-wider text-[rgb(59,130,246)] hover:underline">Start a Project →</a>
            </article>
        </div>
    </section>

    <x-cta-banner />
@endsection
