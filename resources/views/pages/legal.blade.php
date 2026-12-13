@extends('layouts.app')

@section('content')
    <section class="page-hero-busiac">
        <div class="container-busiac relative z-10">
            <nav class="flex items-center gap-2 text-xs font-semibold text-[#6b7280] mb-6" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[rgb(59,130,246)]">Home</a>
                <span>/</span>
                <span class="text-[#0f172a]">{{ $pageTitle }}</span>
            </nav>
            <span class="eyebrow-pill"><span class="eyebrow-dot"></span> BUSIAC Information</span>
            <h1 class="page-hero-title">{{ $pageTitle }}</h1>
            <p class="page-hero-desc">Clear guidelines and operational information regarding the BUSIAC website.</p>
        </div>
    </section>

    <section class="section-pad bg-white">
        <div class="container-busiac max-w-4xl space-y-6 text-sm sm:text-base text-[#4b5563] leading-relaxed">
            <p class="text-lg font-medium text-[#1e293b]">This document outlines BUSIAC’s general standards for {{ strtolower($pageTitle) }} and should be reviewed alongside your project agreement prior to live deployment.</p>
            <p>BUSIAC operates across the United Kingdom and Pakistan and strives to maintain accurate, accessible, and transparent digital communications.</p>
            <p>For questions or clarifications, please contact <a href="mailto:info@busiac.com" class="font-semibold text-[rgb(59,130,246)] underline">info@busiac.com</a>.</p>
        </div>
    </section>
@endsection
