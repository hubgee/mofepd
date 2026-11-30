{{--
    Component: Homepage Hero, Ministry Mandate & Minister Profile
    Purpose: Highlights Capital Hill Headquarters, MoFEPD core mandate, and the Minister of Finance.
    Backend Note: Minister name, title, photo, and mandate text can be driven by a SiteSetting or Leadership model.
--}}
<section class="relative bg-gradient-to-br from-slate-900 via-emerald-950 to-slate-900 text-white overflow-hidden">
    <!-- Subtle Geometric Background Pattern -->
    <div class="absolute inset-0 opacity-10 pointer-events-none"
         style="background-image: radial-gradient(#10b981 1px, transparent 1px); background-size: 24px 24px;">
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">

            <!-- Left Column (7 cols): Headquarters Spotlight & Core Mandate -->
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 text-xs font-semibold tracking-wide uppercase">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    Ministry Headquarters &bull; Capital Hill, Lilongwe
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-[2.65rem] font-extrabold tracking-tight leading-tight text-white">
                    Driving Malawi’s Economic Stability, Fiscal Discipline &amp; Inclusive Growth
                </h1>

                <p class="text-slate-300 text-base sm:text-lg leading-relaxed">
                    Located at Capital Hill, the Ministry Headquarters provides strategic leadership for the entire Ministry.
                    The <strong class="text-white font-semibold">Ministry of Finance, Economic Planning and Decentralization (MoFEPD)</strong>
                    is mandated to formulate economic and fiscal policies that manage
                    <a href="https://www.malawi.gov.mw" target="_blank" rel="noopener" class="text-emerald-300 underline decoration-emerald-400/50 hover:text-white transition">Government of Malawi</a>
                    financial and material resources, and provide strategic guidance on economic and development planning based on accurate and reliable statistics for socio-economic development.
                </p>

                <!-- Quick Primary Actions -->
                <div class="pt-2 flex flex-wrap items-center gap-3.5">
                    <a href="{{ route('resources') }}"
                       class="inline-flex items-center gap-2 px-5 py-3 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Browse Budget &amp; Policy Documents
                    </a>
                    <a href="{{ route('about') }}#overview"
                       class="inline-flex items-center gap-2 px-5 py-3 rounded-lg bg-white/10 hover:bg-white/15 border border-white/20 text-white font-semibold text-sm transition">
                        Explore Ministry Mandate
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>

            <!-- Right Column (5 cols): Minister Spotlight Card -->
            <div class="lg:col-span-5">
                <div class="bg-white/5 backdrop-blur-md border border-white/15 rounded-2xl p-6 shadow-xl">
                    <div class="flex flex-col sm:flex-row lg:flex-col items-center sm:items-start lg:items-center text-center sm:text-left lg:text-center gap-5">
                        <!-- Portrait Placeholder (Replace src with asset('images/minister-mwanamvekha.jpg')) -->
                        <div class="w-28 h-28 sm:w-32 sm:h-32 rounded-2xl bg-slate-800 border-2 border-emerald-400/50 overflow-hidden shrink-0 flex items-center justify-center shadow-inner">
                            <svg class="w-14 h-14 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                            </svg>
                        </div>

                        <div class="space-y-2">
                            <span class="inline-block px-2.5 py-0.5 rounded bg-amber-500/20 border border-amber-400/30 text-amber-300 text-[11px] font-semibold uppercase tracking-wider">
                                Office of the Minister
                            </span>
                            <h2 class="text-xl font-bold text-white">
                                <a href="{{ route('about') }}#leadership" class="hover:text-emerald-300 transition">
                                    Hon. Joseph Mwanamvekha
                                </a>
                            </h2>
                            <p class="text-sm text-emerald-200/90 font-medium">
                                Minister of Finance, Economic Planning and Decentralization
                            </p>
                            <p class="text-xs text-slate-300 leading-relaxed pt-1">
                                Providing political and policy oversight over national fiscal policy, public expenditure management, economic planning, and local government decentralization.
                            </p>
                            <div class="pt-2">
                                <a href="{{ route('about') }}#leadership" class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-300 hover:text-white transition">
                                    View Ministry Leadership Profile
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>