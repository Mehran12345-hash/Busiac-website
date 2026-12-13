@extends('layouts.app')

@section('content')
    <section class="page-hero-busiac">
        <div class="container-busiac relative z-10">
            <nav class="flex items-center gap-2 text-xs font-semibold text-[#6b7280] mb-6" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[rgb(59,130,246)]">Home</a>
                <span>/</span>
                <span class="text-[#0f172a]">Our Team</span>
            </nav>

            <span class="eyebrow-pill">
                <span class="eyebrow-dot"></span>
                BUSIAC Team
            </span>

            <h1 class="page-hero-title">
                Multidisciplinary specialists across <em>engineering, accounting &amp; design.</em>
            </h1>

            <p class="page-hero-desc">
                Collaboration across the United Kingdom and Pakistan brings together software engineers, accounting workflow analysts, UI/UX designers, and technical support specialists.
            </p>
        </div>
    </section>

    <section class="section-pad bg-white">
        <div class="container-busiac">
            <div class="mb-12 rounded-2xl border border-[#e5e7eb] bg-[#f8fafc] p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6" data-reveal>
                <div class="max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-widest text-[rgb(59,130,246)]">Reusable Profile Architecture</p>
                    <h2 class="font-display text-2xl font-bold text-[#0f172a] mt-1.5">Verified department structure</h2>
                    <p class="text-sm text-[#4b5563] mt-2 leading-relaxed">
                        In accordance with BUSIAC’s accuracy standards, no unverified personal names, photographs, or biographies are fabricated. Individual team member profiles and LinkedIn URLs can be populated directly via <code class="px-1.5 py-0.5 rounded bg-[#e5e7eb]/70 text-xs">config/busiac.php</code>.
                    </p>
                </div>
                <x-buttons :href="route('contact')" variant="dark" class="shrink-0">
                    Connect With Our Team
                </x-buttons>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7" data-stagger-group>
                @foreach(config('busiac.team_departments') as $member)
                    <x-team-card :member="$member" />
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-banner
        eyebrow="Collaborate With BUSIAC"
        title='Work directly with the specialists <span class="text-[#93c5fd]">building your product.</span>'
    />
@endsection
