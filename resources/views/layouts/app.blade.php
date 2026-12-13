<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ ($pageTitle ?? 'Digital Solutions & Software Engineering') . ' — ' . config('busiac.company.name') }}</title>
    <meta name="description" content="{{ $metaDescription ?? config('busiac.company.description') }}">
    <meta name="theme-color" content="#0b1120">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph & Twitter Metadata --}}
    <meta property="og:site_name" content="BUSIAC — Business Accounting Systems">
    <meta property="og:title" content="{{ ($pageTitle ?? 'BUSIAC') . ' — BUSIAC' }}">
    <meta property="og:description" content="{{ $metaDescription ?? config('busiac.company.description') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/busiac-logo.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ ($pageTitle ?? 'BUSIAC') . ' — BUSIAC' }}">
    <meta name="twitter:description" content="{{ $metaDescription ?? config('busiac.company.description') }}">

    {{-- Original Company Logo Favicon --}}
    <link rel="icon" type="image/jpeg" href="{{ asset('images/busiac-logo.jpg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/busiac-logo.jpg') }}">

    {{-- Premium Typography --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @php
        $schemaOrg = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => config('busiac.company.name'),
            'alternateName' => config('busiac.company.full_name'),
            'url' => config('busiac.company.domain'),
            'logo' => asset('images/busiac-logo.jpg'),
            'description' => config('busiac.company.description'),
            'email' => 'info@busiac.com',
            'telephone' => '+92302-8585252',
            'areaServed' => ['United Kingdom', 'Pakistan'],
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Mingora',
                'addressRegion' => 'Swat',
                'addressCountry' => 'PK',
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($schemaOrg, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('head')
</head>
<body class="bg-white text-[#0f172a] antialiased selection:bg-[rgba(59,130,246,0.22)] selection:text-[#0f172a]">

    {{-- Loading Screen Featuring Original BUSIAC Logo --}}
    <div id="busiacLoader" class="busiac-loader" aria-hidden="true">
        <div class="busiac-loader-card">
            <img src="{{ asset('images/busiac-logo.jpg') }}" alt="BUSIAC Logo" width="132" height="132">
        </div>
        <div class="busiac-loader-bar"><span></span></div>
    </div>

    {{-- Smooth Page Transition Curtain --}}
    <div id="pageCurtain" class="page-curtain" aria-hidden="true"></div>

    @include('layouts.header')

    <main id="mainContent">
        @yield('content')
    </main>

    @include('layouts.footer')

    <button id="backToTop" class="back-to-top" type="button" aria-label="Back to top">
        <i data-lucide="arrow-up" class="w-5 h-5"></i>
    </button>

    <div id="busiacToast" class="busiac-toast" role="status" aria-live="polite"></div>

    @stack('scripts')
</body>
</html>
