@extends('layouts.app')

@section('content')
    <section class="page-hero-busiac">
        <div class="container-busiac relative z-10">
            <nav class="flex items-center gap-2 text-xs font-semibold text-[#6b7280] mb-6" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[rgb(59,130,246)]">Home</a>
                <span>/</span>
                <span class="text-[#0f172a]">Start a Project</span>
            </nav>

            <span class="eyebrow-pill">
                <span class="eyebrow-dot"></span>
                Project Inquiry Brief
            </span>

            <h1 class="page-hero-title">
                Tell us about your project and <em>business goals.</em>
            </h1>

            <p class="page-hero-desc">
                Complete this guided 3-step brief so our engineering, accounting, and design leads can prepare a focused, practical first consultation.
            </p>
        </div>
    </section>

    <section class="section-pad bg-white">
        <div class="container-busiac grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-4 space-y-6" data-reveal>
                <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#0f172a]">
                    What happens <span class="text-[rgb(59,130,246)]">next?</span>
                </h2>
                <p class="text-sm text-[#4b5563] leading-relaxed">
                    Even if some requirements are still evolving, sharing your priorities helps us assign the right technical or accounting specialist to your discussion.
                </p>

                <div class="space-y-4">
                    <div class="p-4 rounded-xl bg-[#f8fafc] border border-[#e5e7eb] flex items-start gap-3">
                        <i data-lucide="compass" class="w-5 h-5 text-[rgb(59,130,246)] shrink-0 mt-0.5"></i>
                        <div>
                            <p class="font-display text-sm font-bold text-[#0f172a]">1. Brief Review</p>
                            <p class="text-xs text-[#4b5563] mt-0.5">We review your selected service, timeline, and objectives.</p>
                        </div>
                    </div>
                    <div class="p-4 rounded-xl bg-[#f8fafc] border border-[#e5e7eb] flex items-start gap-3">
                        <i data-lucide="message-square" class="w-5 h-5 text-[rgb(59,130,246)] shrink-0 mt-0.5"></i>
                        <div>
                            <p class="font-display text-sm font-bold text-[#0f172a]">2. Discovery Call</p>
                            <p class="text-xs text-[#4b5563] mt-0.5">Clarify workflows, scope, and technical approach together.</p>
                        </div>
                    </div>
                    <div class="p-4 rounded-xl bg-[#f8fafc] border border-[#e5e7eb] flex items-start gap-3">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-[rgb(59,130,246)] shrink-0 mt-0.5"></i>
                        <div>
                            <p class="font-display text-sm font-bold text-[#0f172a]">3. Actionable Proposal</p>
                            <p class="text-xs text-[#4b5563] mt-0.5">Receive a transparent roadmap, milestones, and estimate.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-8" data-reveal>
                <form class="bg-white border border-[#e5e7eb] rounded-2xl p-6 sm:p-10 shadow-lg" data-validated-form novalidate>
                    <div data-wizard-body>
                        {{-- Progress Header --}}
                        <div class="mb-8">
                            <div class="flex items-center justify-between gap-4 mb-3">
                                <span data-wizard-step-label class="text-xs font-bold uppercase tracking-widest text-[rgb(59,130,246)]">
                                    Step 01 of 03
                                </span>
                                <div class="flex items-center gap-2">
                                    <span data-step-pill class="w-7 h-7 rounded-full text-xs font-bold flex items-center justify-center bg-[var(--busiac-blue-solid)] text-white transition-colors">1</span>
                                    <span data-step-pill class="w-7 h-7 rounded-full text-xs font-bold flex items-center justify-center bg-[var(--busiac-gray-soft)] text-[var(--busiac-muted)] transition-colors">2</span>
                                    <span data-step-pill class="w-7 h-7 rounded-full text-xs font-bold flex items-center justify-center bg-[var(--busiac-gray-soft)] text-[var(--busiac-muted)] transition-colors">3</span>
                                </div>
                            </div>
                            <div class="h-2 w-full rounded-full bg-[#e5e7eb] overflow-hidden">
                                <div data-wizard-progress class="h-full rounded-full bg-[rgb(59,130,246)] transition-all duration-300" style="width: 33.33%;"></div>
                            </div>
                        </div>

                        {{-- STEP 1: Contact Details --}}
                        <div data-wizard-step class="space-y-5">
                            <div>
                                <h3 class="font-display text-2xl font-bold text-[#0f172a]">Your contact details</h3>
                                <p class="text-xs text-[#6b7280] mt-1">Who should we reach out to regarding this brief?</p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div data-field>
                                    <label for="projName" class="block text-xs font-bold text-[#1e293b] mb-2">Your Name *</label>
                                    <input id="projName" name="name" type="text" required minlength="2" class="busiac-input" placeholder="Full name" data-required-msg="Please enter your name.">
                                    <p class="field-error"></p>
                                </div>
                                <div data-field>
                                    <label for="projCompany" class="block text-xs font-bold text-[#1e293b] mb-2">Company Name</label>
                                    <input id="projCompany" name="company" type="text" class="busiac-input" placeholder="Company or organisation">
                                    <p class="field-error"></p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div data-field>
                                    <label for="projEmail" class="block text-xs font-bold text-[#1e293b] mb-2">Email Address *</label>
                                    <input id="projEmail" name="email" type="email" required class="busiac-input" placeholder="you@company.com" data-required-msg="Please provide a valid email.">
                                    <p class="field-error"></p>
                                </div>
                                <div data-field>
                                    <label for="projPhone" class="block text-xs font-bold text-[#1e293b] mb-2">Phone Number *</label>
                                    <input id="projPhone" name="phone" type="tel" required class="busiac-input" placeholder="+92 302 8585252" data-required-msg="Please enter a phone number.">
                                    <p class="field-error"></p>
                                </div>
                            </div>

                            <div class="pt-4 flex justify-end">
                                <x-buttons type="button" variant="primary" size="lg" icon="arrow-right" data-wizard-next>
                                    Next Step
                                </x-buttons>
                            </div>
                        </div>

                        {{-- STEP 2: Service, Budget & Timeline --}}
                        <div data-wizard-step class="hidden space-y-5">
                            <div>
                                <h3 class="font-display text-2xl font-bold text-[#0f172a]">Scope, budget &amp; timeline</h3>
                                <p class="text-xs text-[#6b7280] mt-1">Select the primary service and your preferred delivery window.</p>
                            </div>

                            <div data-field>
                                <label for="projService" class="block text-xs font-bold text-[#1e293b] mb-2">Required Service *</label>
                                <select id="projService" name="service" required class="busiac-input" data-required-msg="Please select a required service.">
                                    <option value="">Choose a service</option>
                                    @foreach(config('busiac.core_service_slugs') as $slug)
                                        @if(isset(config('busiac.services')[$slug]))
                                            <option value="{{ config('busiac.services')[$slug]['name'] }}">
                                                {{ config('busiac.services')[$slug]['name'] }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                                <p class="field-error"></p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div data-field>
                                    <label for="projBudget" class="block text-xs font-bold text-[#1e293b] mb-2">Project Budget *</label>
                                    <select id="projBudget" name="budget" required class="busiac-input" data-required-msg="Please select an indicative budget.">
                                        <option value="">Select budget range</option>
                                        <option value="To be discussed">To be discussed</option>
                                        <option value="Under £1,500">Under £1,500</option>
                                        <option value="£1,500 – £5,000">£1,500 – £5,000</option>
                                        <option value="£5,000 – £15,000">£5,000 – £15,000</option>
                                        <option value="£15,000+">£15,000+</option>
                                    </select>
                                    <p class="field-error"></p>
                                </div>

                                <div data-field>
                                    <label for="projTimeline" class="block text-xs font-bold text-[#1e293b] mb-2">Project Timeline *</label>
                                    <select id="projTimeline" name="timeline" required class="busiac-input" data-required-msg="Please choose a timeline.">
                                        <option value="">Select timeline</option>
                                        <option value="Immediate / As soon as possible">Immediate / As soon as possible</option>
                                        <option value="1 – 2 Months">1 – 2 Months</option>
                                        <option value="3 – 6 Months">3 – 6 Months</option>
                                        <option value="Flexible / Exploring">Flexible / Exploring</option>
                                    </select>
                                    <p class="field-error"></p>
                                </div>
                            </div>

                            <div class="pt-4 flex items-center justify-between gap-4">
                                <x-buttons type="button" variant="outline" icon="" data-wizard-prev>
                                    Previous
                                </x-buttons>
                                <x-buttons type="button" variant="primary" size="lg" icon="arrow-right" data-wizard-next>
                                    Next Step
                                </x-buttons>
                            </div>
                        </div>

                        {{-- STEP 3: Project Details --}}
                        <div data-wizard-step class="hidden space-y-5">
                            <div>
                                <h3 class="font-display text-2xl font-bold text-[#0f172a]">Project details &amp; goals</h3>
                                <p class="text-xs text-[#6b7280] mt-1">Describe what you want to achieve, key features, or any reference systems.</p>
                            </div>

                            <div data-field>
                                <label for="projDetails" class="block text-xs font-bold text-[#1e293b] mb-2">Project Details *</label>
                                <textarea id="projDetails" name="details" rows="6" required minlength="15" class="busiac-input" placeholder="Describe your objectives, key users, integrations, or operational pain points..." data-required-msg="Please provide at least a short overview of your project."></textarea>
                                <p class="field-error"></p>
                            </div>

                            <div class="pt-4 flex items-center justify-between gap-4">
                                <x-buttons type="button" variant="outline" icon="" data-wizard-prev>
                                    Previous
                                </x-buttons>
                                <x-buttons type="submit" variant="primary" size="lg">
                                    Submit Project Brief
                                </x-buttons>
                            </div>
                        </div>
                    </div>

                    {{-- Final Confirmation Screen --}}
                    <div data-wizard-confirmation class="hidden space-y-6">
                        <div class="flex items-start gap-4 p-5 rounded-xl bg-[rgba(59,130,246,0.08)] border border-[rgba(59,130,246,0.35)]">
                            <span class="w-11 h-11 rounded-full bg-[rgb(59,130,246)] text-white flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="w-5 h-5"></i>
                            </span>
                            <div>
                                <h3 class="font-display text-xl font-bold text-[#0f172a]">Project Brief Validated!</h3>
                                <p class="text-sm text-[#4b5563] mt-1">
                                    Your project brief passed all validation checks and is formatted for backend API submission. To speak with our team directly right now, email <a href="mailto:info@busiac.com" class="font-semibold text-[rgb(59,130,246)] underline">info@busiac.com</a> or call <a href="tel:+923028585252" class="font-semibold text-[#0f172a]">+92302-8585252</a>.
                                </p>
                            </div>
                        </div>

                        <div class="rounded-xl border border-[#e5e7eb] p-5 bg-[#f8fafc]">
                            <p class="text-xs font-bold uppercase tracking-wider text-[#6b7280] mb-3">Brief Summary</p>
                            <div data-summary-list></div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                            <button type="button" data-wizard-reset class="text-xs font-bold text-[#4b5563] hover:text-[#0f172a] underline cursor-pointer">
                                Submit Another Brief
                            </button>
                            <x-buttons :href="route('services')" variant="dark">
                                Explore Services
                            </x-buttons>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
