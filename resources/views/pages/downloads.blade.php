@extends('layouts.app')

@section('content')
    <section class="page-hero-busiac">
        <div class="container-busiac relative z-10">
            <nav class="flex items-center gap-2 text-xs font-semibold text-[#6b7280] mb-6" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[rgb(59,130,246)]">Home</a>
                <span>/</span>
                <span class="text-[#0f172a]">Download Software</span>
            </nav>

            <span class="eyebrow-pill">
                <span class="eyebrow-dot"></span>
                Software Hub
            </span>

            <h1 class="page-hero-title">
                BUSIAC software products &amp; <em>digital utilities.</em>
            </h1>

            <p class="page-hero-desc">
                Explore desktop tools, business accounting suites, mobile companions, and productivity software. Only verified releases and official installers are published here.
            </p>
        </div>
    </section>

    <section class="section-pad bg-white" data-filter-container>
        <div class="container-busiac">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10 pb-8 border-b border-[#e5e7eb]">
                <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter software by category">
                    @foreach(config('busiac.software_categories') as $cat)
                        <button
                            type="button"
                            data-filter-btn="{{ $cat }}"
                            class="filter-pill {{ $loop->first ? 'is-active' : '' }}"
                        >
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>

                <span class="text-xs font-medium text-[#6b7280]">
                    Verified release policy: unverified binaries are never simulated.
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7" data-stagger-group>
                @foreach(config('busiac.software_products') as $product)
                    <article
                        class="agency-card overflow-hidden flex flex-col justify-between"
                        data-filter-item
                        data-category="{{ $product['category'] }}"
                        data-stagger-item
                    >
                        <div>
                            <div class="relative media-frame aspect-[16/9] rounded-none border-0 border-b border-[#e5e7eb]">
                                <img
                                    src="{{ asset($product['image']) }}"
                                    alt="{{ $product['name'] }} preview"
                                    loading="lazy"
                                    width="800"
                                    height="450"
                                >
                                <div class="absolute top-3.5 left-3.5">
                                    <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-white/95 text-[#0f172a] border border-[#e5e7eb]">
                                        {{ $product['category'] }}
                                    </span>
                                </div>
                                <div class="absolute top-3.5 right-3.5">
                                    <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-[#0b1120]/85 text-[#93c5fd] border border-white/15">
                                        {{ $product['status'] }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-6 sm:p-7">
                                <div class="flex items-center gap-3 mb-4">
                                    <span class="w-10 h-10 rounded-xl bg-[rgba(59,130,246,0.1)] border border-[rgba(59,130,246,0.28)] text-[rgb(59,130,246)] flex items-center justify-center shrink-0">
                                        <i data-lucide="{{ $product['icon'] }}" class="w-5 h-5"></i>
                                    </span>
                                    <h2 class="font-display text-lg font-bold text-[#0f172a] leading-snug">
                                        {{ $product['name'] }}
                                    </h2>
                                </div>

                                <p class="text-sm text-[#4b5563] leading-relaxed">
                                    {{ $product['description'] }}
                                </p>

                                <div class="mt-5 pt-4 border-t border-[#e5e7eb] space-y-2 text-xs">
                                    <div class="flex justify-between gap-3">
                                        <span class="text-[#6b7280]">Platform</span>
                                        <span class="font-semibold text-[#0f172a]">{{ $product['platform'] }}</span>
                                    </div>
                                    <div class="flex justify-between gap-3">
                                        <span class="text-[#6b7280]">Version</span>
                                        <span class="font-semibold text-[#0f172a]">{{ $product['version'] }}</span>
                                    </div>
                                    <div class="flex justify-between gap-3">
                                        <span class="text-[#6b7280]">Release Date</span>
                                        <span class="font-semibold text-[#0f172a]">{{ $product['release_date'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="px-6 sm:px-7 pb-6 pt-2">
                            @if(!empty($product['download_url']))
                                <a href="{{ $product['download_url'] }}" class="btn-busiac btn-busiac-primary w-full justify-center">
                                    Download Installer
                                    <i data-lucide="download"></i>
                                </a>
                            @else
                                <a href="{{ route('coming.soon') }}" class="btn-busiac btn-busiac-outline w-full justify-center">
                                    Coming Soon — Request Access
                                    <i data-lucide="clock"></i>
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <div data-filter-empty class="hidden text-center py-12 text-sm text-[#6b7280]">
                No software products match this category yet.
            </div>
        </div>
    </section>

    <x-cta-banner
        eyebrow="Need Custom Business Software?"
        title='Looking for a tailored <span class="text-[#93c5fd]">accounting or ERP build?</span>'
        primaryLabel="Request Custom Software"
    />
@endsection
