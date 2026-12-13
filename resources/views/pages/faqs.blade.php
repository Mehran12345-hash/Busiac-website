@extends('layouts.app')

@section('content')
    <section class="page-hero-busiac">
        <div class="container-busiac relative z-10">
            <nav class="flex items-center gap-2 text-xs font-semibold text-[#6b7280] mb-6" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[rgb(59,130,246)]">Home</a>
                <span>/</span>
                <span class="text-[#0f172a]">FAQs</span>
            </nav>
            <span class="eyebrow-pill"><span class="eyebrow-dot"></span> Common Questions</span>
            <h1 class="page-hero-title">Frequently asked <em>questions.</em></h1>
            <p class="page-hero-desc">Clear answers about working with BUSIAC across accounting, software, web, mobile, and digital marketing.</p>
        </div>
    </section>

    <section class="section-pad bg-white">
        <div class="container-busiac grid grid-cols-1 md:grid-cols-3 gap-6">
            <article class="agency-card p-8">
                <span class="text-xs font-bold text-[rgb(59,130,246)]">01</span>
                <h2 class="font-display text-xl font-bold text-[#0f172a] mt-3 mb-2">What services do you provide?</h2>
                <p class="text-sm text-[#4b5563]">BUSIAC delivers Accounting, Graphic Design, Web Design, Mobile Application Development, Web Development, SEO, UX Design, Custom Software, Technical Support, and Digital Marketing.</p>
            </article>
            <article class="agency-card p-8">
                <span class="text-xs font-bold text-[rgb(59,130,246)]">02</span>
                <h2 class="font-display text-xl font-bold text-[#0f172a] mt-3 mb-2">How do we start a project?</h2>
                <p class="text-sm text-[#4b5563]">Use our <a href="{{ route('start.project') }}" class="text-[rgb(59,130,246)] font-semibold underline">Start a Project</a> brief or <a href="{{ route('contact') }}" class="text-[rgb(59,130,246)] font-semibold underline">Contact Us</a> directly to schedule an initial consultation.</p>
            </article>
            <article class="agency-card p-8">
                <span class="text-xs font-bold text-[rgb(59,130,246)]">03</span>
                <h2 class="font-display text-xl font-bold text-[#0f172a] mt-3 mb-2">Where does BUSIAC operate?</h2>
                <p class="text-sm text-[#4b5563]">BUSIAC operates across the United Kingdom and Pakistan, with global headquarters in Mingora, Swat, Pakistan.</p>
            </article>
        </div>
    </section>

    <x-cta-banner />
@endsection
