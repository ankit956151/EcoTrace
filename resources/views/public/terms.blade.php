@extends('layouts.public')

@section('title', 'Terms and Conditions — EcoTrace')

@section('content')
<x-page-hero
    eyebrow="Service Agreement"
    title="Terms & Conditions of Service"
    subtitle="Effective Date: November 2026 • Standard terms governing EcoTrace e-waste pickup and custody services."
/>

<section class="py-14 lg:py-20 bg-[#F8FAF9]">
    <div class="container-custom max-w-4xl">
        <div class="bg-white rounded-3xl border border-slate-200/90 p-7 sm:p-12 shadow-xs space-y-8 text-xs sm:text-sm text-slate-700 leading-relaxed">
            <div class="space-y-2">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900 font-heading">1. Scope of Service</h2>
                <p>
                    EcoTrace provides an authorized electronic waste aggregation, logistics coordination, and environmental traceability platform connecting e-waste generators (households, educational institutions, corporations) with accredited collection partners and dismantling facilities.
                </p>
            </div>

            <div class="pt-6 border-t border-slate-100 space-y-2">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900 font-heading">2. Ownership and Title Transfer</h2>
                <p>
                    Upon physical handover and digital signature generation at the collection point, full title and disposal rights of the discarded items transfer irrevocably to the licensed recovery facility for responsible processing, material recycling, or safe component recovery.
                </p>
            </div>

            <div class="pt-6 border-t border-slate-100 space-y-2">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900 font-heading">3. Prohibited &amp; Hazardous Materials</h2>
                <p>
                    Users agree not to introduce radioactive devices, bio-medical equipment, explosive materials, or non-electronic hazardous chemical waste into e-waste pickup lots. Suspected hazardous consignments will be refused at the collection point.
                </p>
            </div>

            <div class="pt-6 border-t border-slate-100 space-y-2">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900 font-heading">4. Partner Compliance Mandate</h2>
                <p>
                    Collection partners operating within the EcoTrace network warrant that they possess all required statutory permits from regional environmental authorities and comply with safe transit protocols.
                </p>
            </div>

            <div class="pt-6 border-t border-slate-100 space-y-2">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900 font-heading">5. Governing Law</h2>
                <p>
                    These terms are governed by the laws of India and subject to the exclusive jurisdiction of courts located in Mumbai, Maharashtra.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
