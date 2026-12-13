@extends('layouts.app')

@section('content')
    <section class="page-hero-busiac">
        <div class="container-busiac relative z-10">
            <nav class="flex items-center gap-2 text-xs font-semibold text-[#6b7280] mb-6" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[rgb(59,130,246)]">Home</a>
                <span>/</span>
                <span class="text-[#0f172a]">Portfolio</span>
            </nav>

            <span class="eyebrow-pill">
                <span class="eyebrow-dot"></span>
                BUSIAC Portfolio
            </span>

            <h1 class="page-hero-title">
                Architecture blueprints &amp; <em>digital solution showcases.</em>
            </h1>

            <p class="page-hero-desc">
                Explore representative BUSIAC architectures across custom accounting systems, web engineering, mobile apps, UI/UX design, brand identity, and integrated digital solutions.
            </p>
        </div>
    </section>

    <section class="section-pad bg-white" data-filter-container>
        <div class="container-busiac">
            <div class="mb-10 pb-8 border-b border-[#e5e7eb] flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter portfolio by category">
                    @foreach(config('busiac.portfolio_categories') as $cat)
                        <button
                            type="button"
                            data-filter-btn="{{ $cat }}"
                            class="filter-pill {{ $loop->first ? 'is-active' : '' }}"
                        >
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>

                <p class="text-xs text-[#6b7280] max-w-md">
                    Transparency note: Entries below showcase BUSIAC solution architectures without claiming unverified third-party client names.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8" data-stagger-group>
                @foreach(config('busiac.portfolio') as $slug => $project)
                    <x-portfolio-card :slug="$slug" :project="$project" :featured="$loop->first || $loop->iteration === 4" />
                @endforeach
            </div>

            <div data-filter-empty class="hidden text-center py-12 text-sm text-[#6b7280]">
                No portfolio showcases found in this category.
            </div>
        </div>
    </section>

    <x-cta-banner
        eyebrow="Start Your Build"
        title='Want to see how BUSIAC can architect <span class="text-[#93c5fd]">your next solution?</span>'
    />
@endsection
