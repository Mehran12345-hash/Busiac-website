@extends('layouts.app')

@section('content')
    <section class="page-hero-busiac">
        <div class="container-busiac relative z-10">
            <nav class="flex items-center gap-2 text-xs font-semibold text-[#6b7280] mb-6" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[rgb(59,130,246)]">Home</a>
                <span>/</span>
                <span class="text-[#0f172a]">Contact Us</span>
            </nav>

            <span class="eyebrow-pill">
                <span class="eyebrow-dot"></span>
                Contact BUSIAC
            </span>

            <h1 class="page-hero-title">
                Let’s start a clear, <em>productive conversation.</em>
            </h1>

            <p class="page-hero-desc">
                Reach out to discuss custom software, business accounting solutions, web or mobile development, UI/UX design, or ongoing technical support.
            </p>
        </div>
    </section>

    <section class="section-pad bg-white border-b border-[#e5e7eb]">
        <div class="container-busiac grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            {{-- Contact Information Cards --}}
            <div class="lg:col-span-5 space-y-6" data-reveal>
                <div>
                    <span class="eyebrow-pill">
                        <span class="eyebrow-dot"></span>
                        Direct Channels
                    </span>
                    <h2 class="font-display text-3xl font-extrabold text-[#0f172a] mt-4">
                        Connect with our <span class="text-[rgb(59,130,246)]">UK &amp; Pakistan</span> teams.
                    </h2>
                    <p class="text-sm text-[#4b5563] mt-2 leading-relaxed">
                        Call, email, or send your enquiry using the validated form. We respond promptly with practical next steps.
                    </p>
                </div>

                <div class="space-y-4">
                    <div class="agency-card p-5 flex items-start gap-4">
                        <span class="w-11 h-11 rounded-xl bg-[rgba(59,130,246,0.1)] border border-[rgba(59,130,246,0.28)] text-[rgb(59,130,246)] flex items-center justify-center shrink-0">
                            <i data-lucide="map-pin" class="w-5 h-5"></i>
                        </span>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-[#6b7280]">Locations</p>
                            <p class="font-display font-bold text-[#0f172a] mt-0.5">United Kingdom &amp; Pakistan</p>
                            <p class="text-xs text-[#4b5563] mt-1">Headquarters: Mingora, Swat, Pakistan</p>
                        </div>
                    </div>

                    <div class="agency-card p-5 flex items-start gap-4">
                        <span class="w-11 h-11 rounded-xl bg-[rgba(59,130,246,0.1)] border border-[rgba(59,130,246,0.28)] text-[rgb(59,130,246)] flex items-center justify-center shrink-0">
                            <i data-lucide="phone" class="w-5 h-5"></i>
                        </span>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-[#6b7280]">Phone</p>
                            <a href="{{ config('busiac.company.phone_href') }}" class="font-display font-bold text-lg text-[#0f172a] hover:text-[rgb(59,130,246)] transition-colors block mt-0.5">
                                +92302-8585252
                            </a>
                            <a href="{{ config('busiac.company.whatsapp_url') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-bold text-[rgb(59,130,246)] mt-1.5 hover:underline">
                                <i data-lucide="message-circle" class="w-3.5 h-3.5"></i>
                                Message on WhatsApp
                            </a>
                        </div>
                    </div>

                    <div class="agency-card p-5 flex items-start gap-4">
                        <span class="w-11 h-11 rounded-xl bg-[rgba(59,130,246,0.1)] border border-[rgba(59,130,246,0.28)] text-[rgb(59,130,246)] flex items-center justify-center shrink-0">
                            <i data-lucide="mail" class="w-5 h-5"></i>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-bold uppercase tracking-wider text-[#6b7280]">Email</p>
                            <a href="mailto:info@busiac.com" class="font-display font-bold text-[#0f172a] hover:text-[rgb(59,130,246)] transition-colors block mt-0.5">
                                info@busiac.com
                            </a>
                            <a href="mailto:jawadnasar7886@gmail.com" class="font-medium text-sm text-[#4b5563] hover:text-[rgb(59,130,246)] transition-colors block mt-1 break-all">
                                jawadnasar7886@gmail.com
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Contact Form with Frontend Validation --}}
            <div class="lg:col-span-7" data-reveal>
                <form class="bg-white border border-[#e5e7eb] rounded-2xl p-6 sm:p-10 shadow-lg space-y-5" data-validated-form novalidate>
                    <div class="pb-4 border-b border-[#e5e7eb]">
                        <h3 class="font-display text-2xl font-bold text-[#0f172a]">Send us a message</h3>
                        <p class="text-xs text-[#6b7280] mt-1">Fields marked with * are required. Instant frontend validation is active.</p>
                    </div>

                    <div data-form-error class="hidden p-4 rounded-xl border border-[#111827] bg-[#f3f4f6] text-xs font-semibold text-[#0f172a]">
                        Please check the highlighted fields before submitting your enquiry.
                    </div>

                    <div data-form-success class="hidden p-4 rounded-xl border border-[rgba(59,130,246,0.5)] bg-[rgba(59,130,246,0.08)] text-sm font-medium text-[#0f172a]">
                        <strong class="block font-display text-base mb-1">Enquiry validated and ready!</strong>
                        Thank you for contacting BUSIAC. Connect your live mail or CRM endpoint on deployment, or reach us immediately at <a href="mailto:info@busiac.com" class="underline font-semibold">info@busiac.com</a>.
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div data-field>
                            <label for="contactName" class="block text-xs font-bold text-[#1e293b] mb-2">Full Name *</label>
                            <input id="contactName" name="name" type="text" required minlength="2" class="busiac-input" placeholder="Your full name" data-required-msg="Please enter your full name.">
                            <p class="field-error"></p>
                        </div>

                        <div data-field>
                            <label for="contactEmail" class="block text-xs font-bold text-[#1e293b] mb-2">Email Address *</label>
                            <input id="contactEmail" name="email" type="email" required class="busiac-input" placeholder="you@company.com" data-required-msg="Please enter your email address.">
                            <p class="field-error"></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div data-field>
                            <label for="contactPhone" class="block text-xs font-bold text-[#1e293b] mb-2">Phone Number</label>
                            <input id="contactPhone" name="phone" type="tel" class="busiac-input" placeholder="+92 302 8585252">
                            <p class="field-error"></p>
                        </div>

                        <div data-field>
                            <label for="contactService" class="block text-xs font-bold text-[#1e293b] mb-2">Service Selection *</label>
                            <select id="contactService" name="service" required class="busiac-input" data-required-msg="Please select a service.">
                                <option value="">Choose a service</option>
                                @foreach(config('busiac.core_service_slugs') as $slug)
                                    @if(isset(config('busiac.services')[$slug]))
                                        <option value="{{ config('busiac.services')[$slug]['name'] }}">
                                            {{ config('busiac.services')[$slug]['name'] }}
                                        </option>
                                    @endif
                                @endforeach
                                <option value="Other / General Inquiry">Other / General Inquiry</option>
                            </select>
                            <p class="field-error"></p>
                        </div>
                    </div>

                    <div data-field>
                        <label for="contactSubject" class="block text-xs font-bold text-[#1e293b] mb-2">Project Subject *</label>
                        <input id="contactSubject" name="subject" type="text" required minlength="3" class="busiac-input" placeholder="e.g., Custom accounting dashboard or company website" data-required-msg="Please enter a subject.">
                        <p class="field-error"></p>
                    </div>

                    <div data-field>
                        <label for="contactMessage" class="block text-xs font-bold text-[#1e293b] mb-2">Message *</label>
                        <textarea id="contactMessage" name="message" rows="5" required minlength="12" class="busiac-input" placeholder="Tell us about your requirements, timeline, and goals..." data-required-msg="Please share a short message about your enquiry."></textarea>
                        <p class="field-error"></p>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2">
                        <x-buttons type="submit" variant="primary" size="lg">
                            Send Message
                        </x-buttons>
                        <span class="text-xs text-[#6b7280]">Prefer a structured brief? <a href="{{ route('start.project') }}" class="font-semibold text-[rgb(59,130,246)] hover:underline">Start a Project</a></span>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <x-cta-banner
        eyebrow="Need a Scoped Proposal?"
        title='Have a detailed project in mind? <span class="text-[#93c5fd]">Use our project brief.</span>'
        primaryLabel="Start a Project"
        secondaryLabel="Explore Services"
        secondaryRoute="services"
    />
@endsection
