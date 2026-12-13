@extends('layouts.app')

@section('content')
    <section class="min-h-[78vh] flex items-center bg-gradient-to-b from-[#0b1120] to-[#111827] text-white py-32 relative overflow-hidden">
        <div class="hero-grid-pattern"></div>
        <div class="hero-glow-orb" style="right: 5%; top: 10%;"></div>

        <div class="container-busiac relative z-10 max-w-3xl text-center mx-auto space-y-6" data-reveal>
            <div class="inline-flex bg-white rounded-2xl p-3 shadow-xl border border-[#e5e7eb] mb-2">
                <img src="{{ asset('images/busiac-logo.jpg') }}" alt="BUSIAC original logo" class="w-16 h-16 object-contain">
            </div>

            <div>
                <span class="eyebrow-pill eyebrow-pill--dark">
                    <span class="eyebrow-dot"></span>
                    Release In Preparation
                </span>
            </div>

            <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.08]">
                Something thoughtfully engineered is <span class="text-[#93c5fd]">coming soon.</span>
            </h1>

            <p class="text-base sm:text-lg text-[#d1d5db] leading-relaxed max-w-2xl mx-auto">
                BUSIAC publishes software releases and downloadable builds only after full verification and quality assurance. Contact our team to request early access or discuss a custom deployment.
            </p>

            <div class="flex flex-wrap items-center justify-center gap-4 pt-4">
                <x-buttons :href="route('contact')" variant="primary" size="lg">
                    Request Early Access
                </x-buttons>
                <x-buttons :href="route('downloads')" variant="ghost" size="lg" icon="arrow-left">
                    Back to Software Hub
                </x-buttons>
            </div>
        </div>
    </section>
@endsection
