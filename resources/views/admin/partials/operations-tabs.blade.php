<nav class="flex items-center gap-2 overflow-x-auto pb-1 -mx-4 px-4 sm:mx-0 sm:px-0" aria-label="Operations views">
    <a href="{{ route('admin.requests.index') }}"
       @if(request()->routeIs('admin.requests.*')) aria-current="page" @endif
       class="inline-flex items-center px-4 min-h-[40px] rounded-full text-xs font-semibold border whitespace-nowrap shrink-0 transition-colors {{ request()->routeIs('admin.requests.*') ? 'bg-brand-700 border-brand-700 text-white shadow-xs' : 'bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700' }}">
        All Requests
    </a>
    <a href="{{ route('admin.assignments.index') }}"
       @if(request()->routeIs('admin.assignments.*')) aria-current="page" @endif
       class="inline-flex items-center px-4 min-h-[40px] rounded-full text-xs font-semibold border whitespace-nowrap shrink-0 transition-colors {{ request()->routeIs('admin.assignments.*') ? 'bg-brand-700 border-brand-700 text-white shadow-xs' : 'bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700' }}">
        Partner Assignments
    </a>
    <a href="{{ route('admin.tracking.index') }}"
       @if(request()->routeIs('admin.tracking.*')) aria-current="page" @endif
       class="inline-flex items-center px-4 min-h-[40px] rounded-full text-xs font-semibold border whitespace-nowrap shrink-0 transition-colors {{ request()->routeIs('admin.tracking.*') ? 'bg-brand-700 border-brand-700 text-white shadow-xs' : 'bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700' }}">
        Live Tracking &amp; Custody
    </a>
</nav>
