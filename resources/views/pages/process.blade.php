@extends('layouts.app')

@section('content')
    <section class="page-hero-busiac">
        <div class="container-busiac relative z-10">
            <nav class="flex items-center gap-2 text-xs font-semibold text-[#6b7280] mb-6" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[rgb(59,130,246)]">Home</a>
                <span>/</span>
                <span class="text-[#0f172a]">Our Process</span>
            </nav>
            <span class="eyebrow-pill"><span class="eyebrow-dot"></span> Working Process</span>
            <h1 class="page-hero-title">A clear process built for <em>predictable results.</em></h1>
            <p class="page-hero-desc">Every BUSIAC project moves through five disciplined stages from discovery to long-term support.</p>
        </div>
    </section>

    <section class="section-pad bg-white">
        <div class="container-busiac grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach(config('busiac.process') as $step)
                <article class="agency-card p-8 space-y-3">
                    <span class="text-xs font-bold uppercase tracking-widest text-[rgb(59,130,246)]">STEP {{ $step['step'] }}</span>
                    <h2 class="font-display text-2xl font-bold text-[#0f172a]">{{ $step['title'] }}</h2>
                    <p class="text-sm text-[#4b5563] leading-relaxed">{{ $step['details'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <x-cta-banner />
@endsection
