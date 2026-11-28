@extends('layouts.public')

@section('meta_description', 'Frequently asked questions about EcoTrace e-waste pickup, data sanitization, CPCB compliance, and partner onboarding.')

@section('title', 'Frequently Asked Questions — EcoTrace Help Center')

@section('content')
@php
    $faqGroups = [
        [
            'category' => 'Residential Pickups & Accepted Items',
            'items' => [
                [
                    'q' => 'Is residential e-waste pickup completely free?',
                    'a' => 'Yes, standard household e-waste collections (laptops, phones, cables, chargers, monitors, and kitchen electronics) are 100% free. We partner with authorized recycling plants who fund collection logistics through sustainable material recovery.',
                ],
                [
                    'q' => 'What electronic items do you collect?',
                    'a' => 'We accept IT hardware (computers, laptops, tablets, servers), telecommunications devices, CRT/LED TVs, audio systems, large appliances (refrigerators, air conditioners, washing machines), and UPS batteries.',
                ],
                [
                    'q' => 'Do I need to pack the items in cardboard boxes?',
                    'a' => 'Boxes are not required. Our collection drivers arrive equipped with protective transit bins, anti-static wraps, and hand-trucks for heavy equipment.',
                ],
            ],
        ],
        [
            'category' => 'Data Security & Storage Media Destruction',
            'items' => [
                [
                    'q' => 'How do you sanitize my personal or corporate data?',
                    'a' => 'All hard drives, solid-state drives (SSDs), and embedded memory chips undergo either cryptographic erasure compliant with NIST SP 800-88 Rev. 1 or physical industrial shredding into 2mm fragments. Serialized destruction certificates are issued.',
                ],
                [
                    'q' => 'Can I witness the storage destruction process?',
                    'a' => 'Yes. For commercial and bulk enterprise accounts, we provide on-site degaussing and shredding services with live video recording and barcoded custody transfers.',
                ],
            ],
        ],
        [
            'category' => 'Partner Network & Environmental Compliance',
            'items' => [
                [
                    'q' => 'Who are the EcoTrace collection partners?',
                    'a' => 'Collection partners are independent logistics providers and authorized aggregators accredited by State Pollution Control Boards (SPCB). Every partner must maintain valid hazardous transport permits and undergo vehicle safety audits.',
                ],
                [
                    'q' => 'How can my company become an accredited collection partner?',
                    'a' => 'Navigate to the Registration page and select "Collection Partner". Submit your company details, SPCB authorization numbers, and territory coverage for review by our compliance team.',
                ],
            ],
        ],
    ];
@endphp

<div data-page="public-faq">
<x-page-hero
    eyebrow="Knowledge Base & Help Center"
    title="Frequently Asked Questions"
    subtitle="Find immediate answers regarding residential pickups, corporate asset recycling, data sanitization standards, and partner accreditations."
/>

<section class="py-14 lg:py-20 bg-[#F8FAF9]">
    <div class="container-custom max-w-4xl space-y-8">
        <!-- Search Filter -->
        <div class="relative">
            <svg class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            <label for="faq-search" class="sr-only">Search frequently asked questions</label>
            <input id="faq-search" type="search" placeholder="Search questions (e.g. free pickup, NIST data wipe, SPCB, certificate)…" class="form-input pl-12 py-3.5 rounded-2xl shadow-xs">
        </div>

        <div id="faq-groups" class="space-y-8">
            @foreach($faqGroups as $groupIndex => $group)
                <div class="faq-group space-y-3">
                    <h2 class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700 px-1">{{ $group['category'] }}</h2>
                    <div class="space-y-3">
                        @foreach($group['items'] as $itemIndex => $item)
                            @php $uid = "faq-{$groupIndex}-{$itemIndex}"; @endphp
                            <div class="faq-card bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden" data-faq-text="{{ strtolower($item['q'] . ' ' . $item['a']) }}">
                                <button type="button"
                                        class="faq-btn w-full px-5 sm:px-6 py-4 text-left flex items-center justify-between gap-4 text-slate-900 font-bold text-sm sm:text-base hover:text-emerald-700 transition"
                                        aria-expanded="false"
                                        aria-controls="{{ $uid }}">
                                    <span class="min-w-0">{{ $item['q'] }}</span>
                                    <svg class="faq-chevron w-5 h-5 text-slate-400 transform transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                                <div id="{{ $uid }}" class="faq-panel hidden px-5 sm:px-6 pb-5 pt-3 border-t border-slate-100 text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    {{ $item['a'] }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div id="faq-empty" class="hidden bg-white rounded-2xl border border-slate-200 p-10 text-center space-y-2">
            <p class="text-base font-bold text-slate-900">No matching questions found</p>
            <p class="text-xs sm:text-sm text-slate-500">Try a different keyword or reach out to our operations team directly.</p>
        </div>

        <div class="bg-[#06130D] text-white rounded-2xl p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <h3 class="text-base sm:text-lg font-extrabold text-white font-heading">Still have questions?</h3>
                <p class="text-xs sm:text-sm text-slate-300">Our support team is available Monday through Saturday, 09:00 AM – 06:30 PM.</p>
            </div>
            <a href="{{ route('contact') }}" class="btn-accent btn-sm rounded-full text-slate-950 font-bold shrink-0">Contact Support</a>
        </div>
    </div>
</section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.faq-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var panel = document.getElementById(btn.getAttribute('aria-controls'));
            var chevron = btn.querySelector('.faq-chevron');
            var expanded = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
            if (panel) panel.classList.toggle('hidden', expanded);
            if (chevron) chevron.classList.toggle('rotate-180', !expanded);
        });
    });

    var searchInput = document.getElementById('faq-search');
    var emptyState = document.getElementById('faq-empty');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            var q = searchInput.value.trim().toLowerCase();
            var visibleCount = 0;
            document.querySelectorAll('.faq-group').forEach(function (group) {
                var groupVisible = 0;
                group.querySelectorAll('.faq-card').forEach(function (card) {
                    var match = !q || (card.getAttribute('data-faq-text') || '').includes(q);
                    card.classList.toggle('hidden', !match);
                    if (match) {
                        groupVisible++;
                        visibleCount++;
                    }
                });
                group.classList.toggle('hidden', groupVisible === 0);
            });
            if (emptyState) emptyState.classList.toggle('hidden', visibleCount > 0);
        });
    }
});
</script>
@endpush
