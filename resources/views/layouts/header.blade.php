@php
    $isHome = request()->routeIs('home');
    $navItems = [
        ['label' => 'Home', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'About Us', 'route' => 'about.us', 'active' => request()->routeIs('about.us')],
        ['label' => 'Our Services', 'route' => 'services', 'active' => request()->routeIs('services') || request()->routeIs('services.show')],
        ['label' => 'Portfolio', 'route' => 'portfolio', 'active' => request()->routeIs('portfolio') || request()->routeIs('portfolio.show')],
        ['label' => 'Our Team', 'route' => 'team', 'active' => request()->routeIs('team')],
        ['label' => 'Contact Us', 'route' => 'contact', 'active' => request()->routeIs('contact')],
        ['label' => 'Download Software', 'route' => 'downloads', 'active' => request()->routeIs('downloads')],
    ];
@endphp

<header id="siteHeader" class="site-header {{ $isHome ? 'site-header--hero' : 'site-header--solid' }}">
    <div class="nav-inner">
        <a href="{{ route('home') }}" class="brand-lockup" aria-label="BUSIAC Home">
            <span class="brand-logo-box">
                <img src="{{ asset('images/busiac-logo.jpg') }}" alt="BUSIAC — Business Accounting Systems original logo" width="40" height="40">
            </span>
            <span class="brand-wordmark">
                <strong>BUSIAC</strong>
                <span>Software &amp; Accounting</span>
            </span>
        </a>

        <div class="nav-right">
            <nav class="main-nav" aria-label="Primary Navigation">
                @foreach($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        class="nav-link {{ $item['active'] ? 'is-active' : '' }}"
                        @if($item['active']) aria-current="page" @endif
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <a href="{{ route('start.project') }}" class="btn-busiac btn-busiac-primary nav-desktop-cta">
                Start a Project
                <i data-lucide="arrow-up-right"></i>
            </a>

            <button
                id="menuToggle"
                class="menu-toggle"
                type="button"
                aria-label="Open navigation menu"
                aria-expanded="false"
                aria-controls="mobileDrawer"
            >
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</header>

<div id="mobileDrawer" class="mobile-drawer" aria-label="Mobile Navigation">
    @foreach($navItems as $item)
        <a
            href="{{ route($item['route']) }}"
            class="mobile-drawer-link {{ $item['active'] ? 'is-active' : '' }}"
            @if($item['active']) aria-current="page" @endif
        >
            {{ $item['label'] }}
        </a>
    @endforeach

    <div class="pt-4 mt-2 border-t border-[var(--busiac-gray)] flex flex-col gap-3">
        <a href="{{ route('start.project') }}" class="btn-busiac btn-busiac-primary btn-busiac-lg w-full justify-center">
            Start a Project
            <i data-lucide="arrow-up-right"></i>
        </a>
        <div class="text-xs text-[var(--busiac-subtle)] px-1 pt-2 flex flex-col gap-1">
            <span>{{ config('busiac.company.locations') }}</span>
            <a href="{{ config('busiac.company.phone_href') }}" class="font-semibold text-[var(--busiac-ink)]">{{ config('busiac.company.phone_display') }}</a>
            <a href="mailto:info@busiac.com" class="font-semibold text-[var(--busiac-ink)]">info@busiac.com</a>
        </div>
    </div>
</div>
