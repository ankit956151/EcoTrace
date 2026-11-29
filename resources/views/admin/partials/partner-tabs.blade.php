<nav class="flex items-center gap-2 overflow-x-auto pb-1 -mx-4 px-4 sm:mx-0 sm:px-0" aria-label="Partner directory views">
    <a href="{{ route('admin.partners.index') }}"
       @if(request()->routeIs('admin.partners.*')) aria-current="page" @endif
       class="inline-flex items-center px-4 min-h-[40px] rounded-full text-xs font-semibold border whitespace-nowrap shrink-0 transition-colors {{ request()->routeIs('admin.partners.*') ? 'bg-brand-700 border-brand-700 text-white shadow-xs' : 'bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700' }}">
        All Partners
    </a>
    <a href="{{ route('admin.verifications.index') }}"
       @if(request()->routeIs('admin.verifications.*')) aria-current="page" @endif
       class="inline-flex items-center px-4 min-h-[40px] rounded-full text-xs font-semibold border whitespace-nowrap shrink-0 transition-colors {{ request()->routeIs('admin.verifications.*') ? 'bg-brand-700 border-brand-700 text-white shadow-xs' : 'bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700' }}">
        Verification Queue
    </a>
</nav>
