@php
    $coreSlugs = config('busiac.core_service_slugs');
    $allServices = config('busiac.services');
@endphp

<footer class="bg-[#0b1120] text-white border-t border-white/10 pt-20 pb-10">
    <div class="container-busiac">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-12 pb-14 border-b border-white/10">
            {{-- Column 1: Original Logo, Company Info & Social Icons --}}
            <div class="lg:col-span-4 space-y-6">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3.5 group" aria-label="BUSIAC Home">
                    <span class="bg-white rounded-xl p-1.5 shadow-md border border-[#e5e7eb] inline-flex items-center justify-center transition-transform duration-300 group-hover:-translate-y-0.5">
                        <img src="{{ asset('images/busiac-logo.jpg') }}" alt="BUSIAC original logo" class="w-12 h-12 object-contain" width="48" height="48">
                    </span>
                    <span class="flex flex-col">
                        <strong class="font-display text-lg font-extrabold tracking-widest text-white">BUSIAC</strong>
                        <span class="text-[11px] uppercase tracking-wider text-[#9ca3af]">Business Accounting Systems</span>
                    </span>
                </a>

                <p class="text-sm text-[#d1d5db] leading-relaxed max-w-sm">
                    BUSIAC delivers business accounting software, custom software development, web &amp; mobile engineering, UX/UI design, SEO, and digital solutions across the United Kingdom and Pakistan.
                </p>

                <div class="flex flex-wrap items-center gap-2.5 pt-1">
                    @foreach(config('busiac.company.socials') as $social)
                        @if($social['verified'] && $social['url'])
                            <a
                                href="{{ $social['url'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="{{ $social['name'] }}"
                                title="{{ $social['name'] }}"
                                class="w-10 h-10 rounded-full border border-white/15 bg-white/5 flex items-center justify-center text-[#e5e7eb] hover:bg-[rgb(59,130,246)] hover:border-[rgb(59,130,246)] hover:text-white transition-all duration-200"
                            >
                                <x-social-icon :name="$social['name']" />
                            </a>
                        @else
                            <button
                                type="button"
                                data-pending-social="{{ $social['name'] }}"
                                aria-label="{{ $social['name'] }} (official profile link pending verification)"
                                title="{{ $social['name'] }} — official link pending verification"
                                class="w-10 h-10 rounded-full border border-white/15 bg-white/5 flex items-center justify-center text-[#9ca3af] hover:bg-[rgba(59,130,246,0.22)] hover:border-[rgba(59,130,246,0.5)] hover:text-white transition-all duration-200 cursor-pointer"
                            >
                                <x-social-icon :name="$social['name']" />
                            </button>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- Column 2: Quick Links --}}
            <div class="lg:col-span-2">
                <h3 class="text-xs font-bold uppercase tracking-widest text-[#9ca3af] mb-5">Quick Links</h3>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ route('home') }}" class="text-[#d1d5db] hover:text-white transition-colors">Home</a></li>
                    <li><a href="{{ route('about.us') }}" class="text-[#d1d5db] hover:text-white transition-colors">About Us</a></li>
                    <li><a href="{{ route('services') }}" class="text-[#d1d5db] hover:text-white transition-colors">Our Services</a></li>
                    <li><a href="{{ route('portfolio') }}" class="text-[#d1d5db] hover:text-white transition-colors">Portfolio</a></li>
                    <li><a href="{{ route('team') }}" class="text-[#d1d5db] hover:text-white transition-colors">Our Team</a></li>
                    <li><a href="{{ route('contact') }}" class="text-[#d1d5db] hover:text-white transition-colors">Contact Us</a></li>
                    <li><a href="{{ route('downloads') }}" class="text-[#d1d5db] hover:text-white transition-colors">Download Software</a></li>
                    <li><a href="{{ route('start.project') }}" class="text-[#93c5fd] font-semibold hover:text-white transition-colors">Start a Project</a></li>
                </ul>
            </div>

            {{-- Column 3: Our 10 Core Services --}}
            <div class="lg:col-span-3">
                <h3 class="text-xs font-bold uppercase tracking-widest text-[#9ca3af] mb-5">Our Services</h3>
                <ul class="space-y-2.5 text-sm">
                    @foreach($coreSlugs as $slug)
                        @if(isset($allServices[$slug]))
                            <li>
                                <a href="{{ route('services.show', $slug) }}" class="text-[#d1d5db] hover:text-white transition-colors">
                                    {{ $allServices[$slug]['name'] }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>

            {{-- Column 4: Contact Information --}}
            <div class="lg:col-span-3 space-y-5">
                <h3 class="text-xs font-bold uppercase tracking-widest text-[#9ca3af] mb-5">Contact Information</h3>

                <div class="space-y-4 text-sm text-[#d1d5db]">
                    <div class="flex items-start gap-3">
                        <i data-lucide="map-pin" class="w-4 h-4 text-[rgb(59,130,246)] mt-1 shrink-0"></i>
                        <div>
                            <p class="font-semibold text-white">United Kingdom &amp; Pakistan</p>
                            <p class="text-xs text-[#9ca3af] mt-0.5">Headquarters: Mingora, Swat, Pakistan</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <i data-lucide="phone" class="w-4 h-4 text-[rgb(59,130,246)] shrink-0"></i>
                        <a href="{{ config('busiac.company.phone_href') }}" class="hover:text-white transition-colors font-medium">
                            +92302-8585252
                        </a>
                    </div>

                    <div class="flex items-start gap-3">
                        <i data-lucide="mail" class="w-4 h-4 text-[rgb(59,130,246)] mt-1 shrink-0"></i>
                        <div class="flex flex-col gap-1">
                            <a href="mailto:info@busiac.com" class="hover:text-white transition-colors">info@busiac.com</a>
                            <a href="mailto:jawadnasar7886@gmail.com" class="hover:text-white transition-colors break-all">jawadnasar7886@gmail.com</a>
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <a href="{{ route('start.project') }}" class="btn-busiac btn-busiac-primary w-full justify-center">
                        Discuss Your Project
                        <i data-lucide="arrow-up-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#9ca3af]">
            <p>&copy; {{ date('Y') }} BUSIAC. All rights reserved.</p>
            <div class="flex flex-wrap items-center gap-6">
                <a href="{{ route('privacy.policy') }}" class="hover:text-white transition-colors">Privacy Policy</a>
                <a href="{{ route('terms.and.conditions') }}" class="hover:text-white transition-colors">Terms &amp; Conditions</a>
                <a href="{{ route('coming.soon') }}" class="hover:text-white transition-colors">Coming Soon</a>
                <button
                    type="button"
                    onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
                    class="inline-flex items-center gap-1.5 text-[#d1d5db] hover:text-white transition-colors cursor-pointer"
                >
                    Back to top
                    <i data-lucide="arrow-up" class="w-3.5 h-3.5"></i>
                </button>
            </div>
        </div>
    </div>
</footer>
