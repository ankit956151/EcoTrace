{{-- Shared public site footer (matches EcoTrace bg-brand-950 header, cursor glow & staggered reveal) --}}
<footer class="relative overflow-hidden bg-[#06130D] text-emerald-100/80 border-t border-emerald-900/70 cursor-glow-surface" data-cursor-glow>
    <div class="absolute inset-0 pointer-events-none" aria-hidden="true"
         style="background-image: linear-gradient(to right, rgb(163 230 53 / 0.04) 1px, transparent 1px), linear-gradient(to bottom, rgb(163 230 53 / 0.04) 1px, transparent 1px); background-size: 48px 48px;"></div>
    <div class="cursor-glow-orb" aria-hidden="true"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-8 lg:pt-14 lg:pb-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10">
            {{-- Col 1: Brand --}}
            <div class="lg:col-span-4 space-y-4 footer-reveal" data-footer-col style="--reveal-delay: 0ms;">
                <a href="{{ route('home') }}" class="inline-flex items-center rounded-lg focus-visible:outline-lime-300 transition-transform duration-200 hover:scale-[1.02]" aria-label="EcoTrace Home">
                    <img src="{{ asset('images/brand/ecotrace-logo-dark.png') }}" alt="EcoTrace" width="180" height="60" class="h-10 w-auto object-contain">
                </a>
                <p class="text-xs sm:text-sm text-emerald-100/75 leading-relaxed max-w-sm">
                    Accredited e-waste collection and chain-of-custody recycling platform for households and enterprises across India.
                </p>
                <div class="flex items-center gap-2.5 pt-1 text-emerald-200/80">
                    <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="w-9 h-9 rounded-full bg-emerald-900/60 border border-emerald-800/80 hover:bg-lime-300 hover:border-lime-300 hover:text-brand-950 transition-all duration-200 hover:-translate-y-0.5 flex items-center justify-center">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                    <a href="https://twitter.com" target="_blank" rel="noopener noreferrer" aria-label="Twitter / X" class="w-9 h-9 rounded-full bg-emerald-900/60 border border-emerald-800/80 hover:bg-lime-300 hover:border-lime-300 hover:text-brand-950 transition-all duration-200 hover:-translate-y-0.5 flex items-center justify-center">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-9 h-9 rounded-full bg-emerald-900/60 border border-emerald-800/80 hover:bg-lime-300 hover:border-lime-300 hover:text-brand-950 transition-all duration-200 hover:-translate-y-0.5 flex items-center justify-center">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M22.675 0h-21.35C.597 0 0 .597 0 1.326v21.348C0 23.403.597 24 1.326 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116c.73 0 1.323-.597 1.323-1.326V1.326C24 .597 23.403 0 22.675 0z"/></svg>
                    </a>
                </div>
            </div>

            {{-- Col 2: Quick Links --}}
            <div class="lg:col-span-2 footer-reveal" data-footer-col style="--reveal-delay: 80ms;">
                <h3 class="text-xs font-bold uppercase tracking-[0.14em] text-white mb-4">Quick Links</h3>
                <ul class="space-y-2.5 text-xs sm:text-sm text-emerald-100/75">
                    <li><a href="{{ route('home') }}" class="hover:text-lime-300 transition-colors">Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-lime-300 transition-colors">About Us</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-lime-300 transition-colors">Services</a></li>
                    <li><a href="{{ route('how-it-works') }}" class="hover:text-lime-300 transition-colors">How It Works</a></li>
                    <li><a href="{{ route('gallery') }}" class="hover:text-lime-300 transition-colors">Gallery</a></li>
                    <li><a href="{{ route('blog.index') }}" class="hover:text-lime-300 transition-colors">Blog</a></li>
                </ul>
            </div>

            {{-- Col 3: Customer Care --}}
            <div class="lg:col-span-3 footer-reveal" data-footer-col style="--reveal-delay: 160ms;">
                <h3 class="text-xs font-bold uppercase tracking-[0.14em] text-white mb-4">Customer Care</h3>
                <ul class="space-y-2.5 text-xs sm:text-sm text-emerald-100/75">
                    <li><a href="{{ auth()->check() && auth()->user()->role === 'customer' ? route('customer.requests.create') : route('register') }}" class="hover:text-lime-300 transition-colors">Schedule a Pickup</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-lime-300 transition-colors">Sign In &amp; Track Order</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-lime-300 transition-colors">Become a Collection Partner</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-lime-300 transition-colors">Help Center &amp; FAQ</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-lime-300 transition-colors">Contact Support</a></li>
                </ul>
            </div>

            {{-- Col 4: Contact Info --}}
            <div class="lg:col-span-3 footer-reveal" data-footer-col style="--reveal-delay: 240ms;">
                <h3 class="text-xs font-bold uppercase tracking-[0.14em] text-white mb-4">Contact Us</h3>
                <ul class="space-y-3 text-xs sm:text-sm text-emerald-100/75">
                    <li class="flex items-start gap-2.5">
                        <x-icon name="map-pin" class="w-4 h-4 text-lime-300 mt-0.5 shrink-0" />
                        <span>BKC Environmental Hub, Bandra East, Mumbai 400051</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <x-icon name="mail" class="w-4 h-4 text-lime-300 shrink-0" />
                        <a href="mailto:support@ecotrace.test" class="hover:text-lime-300 transition-colors break-all">support@ecotrace.test</a>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <x-icon name="phone" class="w-4 h-4 text-lime-300 shrink-0" />
                        <a href="tel:+9118002334567" class="hover:text-lime-300 transition-colors tabular-nums">+91 1800 233 4567 (Toll-Free)</a>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Bottom Sub-Footer --}}
        <div class="mt-10 pt-6 border-t border-emerald-900/70 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-emerald-200/70">
            <p>&copy; {{ date('Y') }} EcoTrace. All rights reserved.</p>
            <div class="flex flex-wrap items-center justify-center gap-6">
                <a href="{{ route('privacy') }}" class="hover:text-white transition-colors">Privacy Policy</a>
                <a href="{{ route('terms') }}" class="hover:text-white transition-colors">Terms of Service</a>
                <a href="{{ route('api.docs') }}" class="hover:text-white transition-colors">API Docs</a>
            </div>
        </div>
    </div>
</footer>
