{{--
    Component: Global Top Utility Bar
    Purpose: Displays Government of Malawi badge, official social links, and quick search input.
--}}
<div class="bg-slate-900 text-slate-300 border-b border-slate-800 text-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-col sm:flex-row items-center justify-between gap-2">

        <!-- Left: Official Government Indicator & Social Channels -->
        <div class="flex items-center gap-4">
            <span class="inline-flex items-center gap-2 font-medium text-slate-200">
                <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                Republic of Malawi &bull; Official Ministry Portal
            </span>

            <span class="hidden md:inline text-slate-600">|</span>

            <!-- Social Media Icons (Facebook, X, LinkedIn, YouTube) -->
            <div class="flex items-center gap-3" aria-label="Official Social Media">
                <a href="#" target="_blank" rel="noopener" class="hover:text-white transition" title="Facebook">
                    <span class="sr-only">Facebook</span>
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>
                </a>
                <a href="#" target="_blank" rel="noopener" class="hover:text-white transition" title="X (Twitter)">
                    <span class="sr-only">X (Twitter)</span>
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
                <a href="#" target="_blank" rel="noopener" class="hover:text-white transition" title="LinkedIn">
                    <span class="sr-only">LinkedIn</span>
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                </a>
                <a href="#" target="_blank" rel="noopener" class="hover:text-white transition" title="YouTube">
                    <span class="sr-only">YouTube</span>
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                </a>
            </div>
        </div>

        <!-- Right: Global Portal Search -->
        <form action="{{ route('resources') }}" method="GET" class="w-full sm:w-auto flex items-center">
            <label for="topbar-search" class="sr-only">Search portal</label>
            <div class="relative w-full sm:w-64">
                <input
                    id="topbar-search"
                    name="q"
                    type="search"
                    placeholder="Search budgets, policies, news..."
                    class="w-full bg-slate-800/90 text-slate-100 placeholder-slate-400 border border-slate-700 rounded-md pl-3 pr-8 py-1 text-xs focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500"
                >
                <button type="submit" class="absolute inset-y-0 right-0 px-2.5 text-slate-400 hover:text-white" title="Search">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>
            </div>
        </form>

    </div>
</div>