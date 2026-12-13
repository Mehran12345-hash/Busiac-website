@extends('layouts.app')

@section('content')
    <section class="min-h-[74vh] flex items-center bg-[#f8fafc] py-32 border-b border-[#e5e7eb]">
        <div class="container-busiac max-w-3xl">
            <span class="eyebrow-pill">
                <span class="eyebrow-dot"></span>
                Error 404
            </span>

            <h1 class="page-hero-title">
                We couldn’t find the page you were <em>looking for.</em>
            </h1>

            <p class="page-hero-desc">
                The URL may have changed or been mistyped. Explore our services, portfolio, or return to the BUSIAC homepage.
            </p>

            <div class="flex flex-wrap gap-3.5 mt-8">
                <x-buttons :href="route('home')" variant="primary" size="lg">
                    Back to Home
                </x-buttons>
                <x-buttons :href="route('services')" variant="outline" size="lg" icon="arrow-right">
                    Explore Services
                </x-buttons>
                <x-buttons :href="route('contact')" variant="dark" size="lg" icon="mail">
                    Contact Us
                </x-buttons>
            </div>
        </div>
    </section>
@endsection
