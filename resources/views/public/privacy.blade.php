@extends('layouts.public')

@section('title', 'Privacy Policy — EcoTrace')

@section('content')
<x-page-hero
    eyebrow="Legal & Transparency"
    title="Privacy Policy"
    subtitle="Last updated: November 2026 • Compliant with India’s Digital Personal Data Protection Act."
/>

<section class="py-14 lg:py-20 bg-[#F8FAF9]">
    <div class="container-custom max-w-4xl">
        <div class="bg-white rounded-3xl border border-slate-200/90 p-7 sm:p-12 shadow-xs space-y-8 text-xs sm:text-sm text-slate-700 leading-relaxed">
            <div class="space-y-2">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900 font-heading">1. Information We Collect</h2>
                <p>
                    EcoTrace collects customer contact information (name, email address, phone number, and physical pickup address) exclusively for scheduling and executing electronic waste collections. We never sell, rent, or trade your contact details with unauthorized third-party advertisers.
                </p>
            </div>

            <div class="pt-6 border-t border-slate-100 space-y-2">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900 font-heading">2. Data Found on Collected Hardware</h2>
                <p>
                    We enforce strict zero-retention data policies. Any secondary storage drives (HDDs, SSDs, flash cards) received at our partner facilities undergo immediate cryptographic wiping or mechanical destruction prior to dismantling. EcoTrace technicians are strictly barred from accessing personal files or data stored on equipment.
                </p>
            </div>

            <div class="pt-6 border-t border-slate-100 space-y-2">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900 font-heading">3. Partner Disclosure &amp; Logistics Dispatch</h2>
                <p>
                    When a collection order is scheduled, your name, telephone number, and pickup address are securely shared with the allocated certified collection partner strictly to complete physical doorstep pickup.
                </p>
            </div>

            <div class="pt-6 border-t border-slate-100 space-y-2">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900 font-heading">4. Regulatory Reporting</h2>
                <p>
                    In accordance with State and Central Pollution Control Board (CPCB) rules, aggregate e-waste quantities (weights and device categories) are cataloged for statutory environmental reporting. Personal identity details are anonymized in public manifests.
                </p>
            </div>

            <div class="pt-6 border-t border-slate-100 space-y-2">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900 font-heading">5. Contact Our Data Protection Officer</h2>
                <p>
                    For data inquiries, access requests, or account deletion requests, please contact: <a href="mailto:privacy@ecotrace.test" class="text-emerald-700 font-bold hover:underline">privacy@ecotrace.test</a>.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
