@extends('layouts.app')

@section('content')
    <section class="page-hero-busiac">
        <div class="container-busiac relative z-10">
            <nav class="flex items-center gap-2 text-xs font-semibold text-[#6b7280] mb-6" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[rgb(59,130,246)]">Home</a>
                <span>/</span>
                <span class="text-[#0f172a]">Privacy Policy</span>
            </nav>
            <span class="eyebrow-pill"><span class="eyebrow-dot"></span> Legal &amp; Compliance</span>
            <h1 class="page-hero-title">Privacy <em>Policy</em></h1>
            <p class="page-hero-desc">How BUSIAC handles enquiry details, technical logs, and communication preferences across our website.</p>
        </div>
    </section>

    <section class="section-pad bg-white">
        <div class="container-busiac max-w-4xl space-y-8 text-sm sm:text-base text-[#4b5563] leading-relaxed">
            <div class="p-6 rounded-xl bg-[#f8fafc] border border-[#e5e7eb]">
                <p class="text-xs font-bold uppercase tracking-wider text-[rgb(59,130,246)] mb-1">Publication Notice</p>
                <p class="text-sm text-[#1e293b]">This privacy policy provides a clean corporate baseline for BUSIAC. Review with qualified legal counsel prior to production launch to ensure alignment with UK GDPR, Pakistan data regulations, and active form processors.</p>
            </div>

            <div>
                <h2 class="font-display text-2xl font-bold text-[#0f172a] mb-3">1. Information You Provide</h2>
                <p>When you contact BUSIAC via email, telephone, WhatsApp, or website enquiry forms, we collect only the details you choose to share—such as your name, company name, email address, phone number, and project requirements—for the purpose of responding to your request.</p>
            </div>

            <div>
                <h2 class="font-display text-2xl font-bold text-[#0f172a] mb-3">2. How Information Is Used</h2>
                <p>Submitted information is used strictly to evaluate project scope, prepare proposals, provide requested technical support, and maintain communication related to BUSIAC services. We never sell or rent personal contact details to third parties.</p>
            </div>

            <div>
                <h2 class="font-display text-2xl font-bold text-[#0f172a] mb-3">3. Data Security &amp; Retention</h2>
                <p>BUSIAC applies sensible technical and organisational safeguards to protect communication records and keeps enquiry information only as long as necessary for active business correspondence or statutory obligations.</p>
            </div>

            <div>
                <h2 class="font-display text-2xl font-bold text-[#0f172a] mb-3">4. Contact for Privacy Requests</h2>
                <p>For access, correction, or deletion requests, please email <a href="mailto:info@busiac.com" class="font-semibold text-[rgb(59,130,246)] underline">info@busiac.com</a> or call <a href="tel:+923028585252" class="font-semibold text-[#0f172a]">+92302-8585252</a>.</p>
            </div>
        </div>
    </section>
@endsection
