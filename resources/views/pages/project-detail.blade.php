@extends('layouts.app')

@section('content')
    @php
        $portfolio = config('busiac.portfolio');
        $project = $portfolio[$slug] ?? [
            'title' => $pageTitle,
            'category' => 'Digital Solutions',
            'status' => 'Solution Blueprint',
            'image' => 'images/hero-studio.jpg',
            'alt' => $pageTitle . ' showcase',
            'summary' => 'Structured architecture and delivery overview by BUSIAC.',
            'description' => 'A detailed capability blueprint illustrating BUSIAC engineering, design, and operational delivery practices.',
            'tags' => ['Laravel', 'Architecture', 'UX/UI'],
            'challenge' => 'Organisations require coherent systems that align business operations, financial visibility, and intuitive user experiences.',
            'approach' => 'BUSIAC combines discovery workshops, clean modular engineering, and rigorous testing to deliver dependable long-term systems.',
            'deliverables' => [
                'Discovery & technical specification',
                'Responsive UI/UX architecture',
                'Modular engineering & QA verification',
                'Deployment & ongoing technical support',
            ],
        ];
    @endphp

    <section class="page-hero-busiac">
        <div class="container-busiac relative z-10">
            <nav class="flex items-center gap-2 text-xs font-semibold text-[#6b7280] mb-6" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[rgb(59,130,246)]">Home</a>
                <span>/</span>
                <a href="{{ route('portfolio') }}" class="hover:text-[rgb(59,130,246)]">Portfolio</a>
                <span>/</span>
                <span class="text-[#0f172a]">{{ $project['title'] }}</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2.5 mb-4">
                <span class="eyebrow-pill">
                    <span class="eyebrow-dot"></span>
                    {{ $project['category'] }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#0f172a] text-[#e5e7eb]">
                    {{ $project['status'] }}
                </span>
            </div>

            <h1 class="page-hero-title">{{ $project['title'] }}</h1>
            <p class="page-hero-desc">{{ $project['description'] }}</p>

            <div class="flex flex-wrap gap-2 mt-6">
                @foreach($project['tags'] as $tag)
                    <span class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-[#1e293b] border border-[#e5e7eb]">
                        {{ $tag }}
                    </span>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-pad bg-white">
        <div class="container-busiac space-y-14">
            <div class="media-frame aspect-[16/9] max-h-[560px] shadow-xl" data-reveal>
                <img
                    src="{{ asset($project['image']) }}"
                    alt="{{ $project['alt'] }}"
                    width="1200"
                    height="675"
                >
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8" data-stagger-group>
                <article class="agency-card p-8" data-stagger-item>
                    <p class="text-xs font-bold uppercase tracking-widest text-[rgb(59,130,246)] mb-2">01 / Context</p>
                    <h2 class="font-display text-2xl font-bold text-[#0f172a] mb-3">The Challenge</h2>
                    <p class="text-sm sm:text-base text-[#4b5563] leading-relaxed">{{ $project['challenge'] }}</p>
                </article>

                <article class="agency-card p-8" data-stagger-item>
                    <p class="text-xs font-bold uppercase tracking-widest text-[rgb(59,130,246)] mb-2">02 / Execution</p>
                    <h2 class="font-display text-2xl font-bold text-[#0f172a] mb-3">Our Approach</h2>
                    <p class="text-sm sm:text-base text-[#4b5563] leading-relaxed">{{ $project['approach'] }}</p>
                </article>

                <article class="agency-card p-8 bg-[#f8fafc]" data-stagger-item>
                    <p class="text-xs font-bold uppercase tracking-widest text-[rgb(59,130,246)] mb-2">03 / Scope</p>
                    <h2 class="font-display text-2xl font-bold text-[#0f172a] mb-4">Key Deliverables</h2>
                    <ul class="space-y-2.5 text-sm text-[#374151]">
                        @foreach($project['deliverables'] as $item)
                            <li class="flex items-start gap-2.5">
                                <i data-lucide="check" class="w-4 h-4 text-[rgb(59,130,246)] shrink-0 mt-1"></i>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </article>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-[#e5e7eb]">
                <x-buttons :href="route('portfolio')" variant="outline" icon="">
                    Back to Portfolio
                </x-buttons>
                <x-buttons :href="route('start.project')" variant="primary">
                    Build Something Similar
                </x-buttons>
            </div>
        </div>
    </section>

    <x-cta-banner />
@endsection
