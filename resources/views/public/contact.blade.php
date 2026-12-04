@extends('layouts.public')

@section('meta_description', 'Contact EcoTrace for home or enterprise e-waste collection, partnerships, compliance guidance and operational support.')

@section('title', 'Contact Us — EcoTrace Support, Operations Hub & Partner Inquiries')

@section('content')
<div data-page="public-contact">
<x-page-hero
    eyebrow="Direct support & regional operations"
    title="Get in Touch with Our Team"
    subtitle="Questions about residential pickups, collection-partner onboarding, or enterprise decommissioning? We respond within 24 business hours."
/>

<section class="py-16 lg:py-22 bg-[#F8FAF9]">
    <div class="container-custom">
        <div id="contact-alert" class="mb-6 hidden p-4 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-900 text-sm" role="status"></div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
            <!-- Left: channels + partner banner -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/90 shadow-xs space-y-6">
                    <h2 class="text-lg sm:text-xl font-semibold text-slate-900 font-heading tracking-tight">Direct Contact Channels</h2>

                    <ul class="space-y-5 text-xs sm:text-sm">
                        <li class="flex items-start gap-3.5">
                            <span class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0">
                                <x-icon name="mail" class="w-4 h-4" />
                            </span>
                            <span class="min-w-0">
                                <span class="block font-bold text-slate-900">Email inquiries</span>
                                <a href="mailto:support@ecotrace.test" class="block text-slate-600 hover:text-emerald-700 mt-0.5 break-all">support@ecotrace.test</a>
                                <a href="mailto:partners@ecotrace.test" class="block text-slate-600 hover:text-emerald-700 break-all">partners@ecotrace.test</a>
                            </span>
                        </li>
                        <li class="flex items-start gap-3.5">
                            <span class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0">
                                <x-icon name="phone" class="w-4 h-4" />
                            </span>
                            <span class="min-w-0">
                                <span class="block font-bold text-slate-900">Customer helpline</span>
                                <a href="tel:+9118002334567" class="block text-slate-600 hover:text-emerald-700 mt-0.5">+91 1800 233 4567 <span class="text-slate-400">(toll-free, Mon–Sat)</span></a>
                                <a href="tel:+919876543210" class="block text-slate-600 hover:text-emerald-700">+91 98765 43210 <span class="text-slate-400">(HQ operations)</span></a>
                            </span>
                        </li>
                        <li class="flex items-start gap-3.5">
                            <span class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0">
                                <x-icon name="map-pin" class="w-4 h-4" />
                            </span>
                            <span class="min-w-0">
                                <span class="block font-bold text-slate-900">Central operations hub</span>
                                <span class="block text-slate-600 mt-0.5 leading-relaxed">
                                    Plot C-22, BKC Environmental Logistics Corridor, Bandra Kurla Complex, Mumbai, Maharashtra 400051
                                </span>
                            </span>
                        </li>
                    </ul>
                </div>

                <!-- Partner banner -->
                <div class="relative overflow-hidden rounded-2xl bg-[#06130D] border border-emerald-900/70 p-6 sm:p-8 space-y-4 shadow-lg">
                    <div class="absolute -right-10 -top-10 w-40 h-40 rounded-full border border-emerald-800/50" aria-hidden="true"></div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-lime-400">Authorized Recyclers</p>
                    <h3 class="text-lg font-semibold text-white leading-snug font-heading tracking-tight">Become an EcoTrace Regional Collection Partner</h3>
                    <p class="text-xs sm:text-[13px] text-slate-300 leading-relaxed">
                        Join the government-approved logistics network — verified collection orders, automated dispatching, and digital chain-of-custody tooling.
                    </p>
                    <a href="{{ route('register') }}" class="btn-accent btn-sm rounded-full text-slate-950 font-bold inline-flex">
                        Apply as Collection Partner
                    </a>
                </div>
            </div>

            <!-- Right: form -->
            <div class="lg:col-span-7">
                <div class="bg-white p-6 sm:p-9 rounded-2xl border border-slate-200/90 shadow-xs">
                    <div class="mb-6">
                        <h2 class="text-xl sm:text-2xl font-semibold text-slate-900 font-heading tracking-tight">Send an Inquiry</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">Tell us your device types, approximate quantities, and city — our logistics team will respond promptly.</p>
                    </div>

                    <form id="contact-form" novalidate class="space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div data-field>
                                <label for="name" class="form-label">Full Name <span class="text-rose-600">*</span></label>
                                <input type="text" id="name" name="name" required placeholder="Ankit Sharma" autocomplete="name" class="form-input">
                                <p class="field-error hidden text-[11px] text-rose-600 mt-1" role="alert"></p>
                            </div>
                            <div data-field>
                                <label for="email" class="form-label">Email Address <span class="text-rose-600">*</span></label>
                                <input type="email" id="email" name="email" required placeholder="ankit@example.com" autocomplete="email" class="form-input">
                                <p class="field-error hidden text-[11px] text-rose-600 mt-1" role="alert"></p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div data-field>
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" id="phone" name="phone" minlength="10" maxlength="10" pattern="[0-9]{10}" placeholder="9876543210" autocomplete="tel" inputmode="numeric" class="form-input">
                                <p class="field-error hidden text-[11px] text-rose-600 mt-1" role="alert"></p>
                            </div>
                            <div data-field>
                                <label for="subject" class="form-label">Inquiry Type <span class="text-rose-600">*</span></label>
                                <select id="subject" name="subject" required class="form-select">
                                    <option value="residential">Residential E-Waste Pickup</option>
                                    <option value="corporate">Corporate EPR &amp; Bulk ITAD</option>
                                    <option value="partner">Become a Collection Partner</option>
                                    <option value="data_sanitization">NIST Data Destruction</option>
                                    <option value="other">General Inquiries</option>
                                </select>
                                <p class="field-error hidden text-[11px] text-rose-600 mt-1" role="alert"></p>
                            </div>
                        </div>

                        <div data-field>
                            <label for="message" class="form-label">Your Message / Requirements <span class="text-rose-600">*</span></label>
                            <textarea id="message" name="message" rows="5" required placeholder="Device types, approximate quantities, and your city location…" class="form-input min-h-[120px]"></textarea>
                            <p class="field-error hidden text-[11px] text-rose-600 mt-1" role="alert"></p>
                        </div>

                        <button type="submit" class="btn-primary rounded-md px-7 w-full sm:w-auto">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- HQ location -->
<section class="py-14 lg:py-18 bg-white border-t border-slate-200/80">
    <div class="container-custom">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 sm:gap-8 items-center bg-[#F8FAF9] rounded-3xl border border-slate-200/90 p-6 sm:p-9">
            <div class="md:col-span-6 space-y-3">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">Headquarters &amp; Hub</p>
                <h2 class="text-xl sm:text-3xl font-semibold tracking-tight text-slate-900 font-heading">Visit Our BKC Technology &amp; Logistics Corridor</h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Administrative dispatching, driver training facilities, and accredited calibration scales for large commercial equipment drop-offs.
                </p>
                <p class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-800">
                    Authorized commercial drop-offs: Mon–Sat, 09:00 AM – 06:30 PM
                </p>
            </div>
            <div class="md:col-span-6">
                <img
                    src="{{ asset('images/ewaste/recycling-center.jpg') }}"
                    alt="EcoTrace central logistics corridor at Bandra Kurla Complex"
                    width="720" height="400"
                    loading="lazy"
                    class="w-full h-48 sm:h-60 object-cover rounded-2xl border border-slate-200 shadow-sm"
                >
            </div>
        </div>
    </div>
</section>

<!-- Contact FAQs -->
<section id="contact-faqs" class="hidden py-14 sm:py-18 bg-[#F8FAF9] border-t border-slate-200/80">
    <div class="container-custom max-w-3xl">
        <div class="mb-8">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">Good to Know</p>
            <h2 class="mt-1.5 text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 font-heading">Contact &amp; Scheduling FAQs</h2>
        </div>
        <div id="contact-faq-list" class="divide-y divide-slate-200 border-y border-slate-200"></div>
    </div>
</section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/public-contact.js') }}" defer></script>
@endpush
