@extends('layouts.app')

@section('content')
    <section class="page-hero-busiac">
        <div class="container-busiac relative z-10">
            <nav class="flex items-center gap-2 text-xs font-semibold text-[#6b7280] mb-6" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[rgb(59,130,246)]">Home</a>
                <span>/</span>
                <span class="text-[#0f172a]">Technology &amp; Expertise</span>
            </nav>
            <span class="eyebrow-pill"><span class="eyebrow-dot"></span> Engineering Stack</span>
            <h1 class="page-hero-title">The right tools for <em>scalable delivery.</em></h1>
            <p class="page-hero-desc">We choose reliable, maintainable frameworks and infrastructure aligned with your product goals.</p>
        </div>
    </section>

    <section class="section-pad bg-white">
        <div class="container-busiac grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach(config('busiac.technologies') as $tech)
                <article class="agency-card p-6 space-y-3">
                    <span class="w-10 h-10 rounded-xl bg-[rgba(59,130,246,0.1)] border border-[rgba(59,130,246,0.28)] text-[rgb(59,130,246)] flex items-center justify-center">
                        <i data-lucide="{{ $tech['icon'] }}" class="w-5 h-5"></i>
                    </span>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#6b7280]">{{ $tech['category'] }}</p>
                    <h2 class="font-display text-lg font-bold text-[#0f172a]">{{ $tech['name'] }}</h2>
                    <p class="text-sm text-[#4b5563]">{{ $tech['description'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <x-cta-banner />
@endsection
