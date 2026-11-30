{{--
    Component: Main Ministry Navigation Bar
    Purpose: Displays Coat of Arms / Ministry title and primary navigation links with dropdowns.
    Note: Replace coat-of-arms placeholder SVG with asset('images/malawi-coat-of-arms.png') once images are added.
--}}
<header x-data="{ mobileOpen: false }" class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200 shadow-xs">
    <!-- Subtle Malawi National Flag Accent Stripe (Black, Red, Green) -->
    <div class="h-1 w-full grid grid-cols-3">
        <div class="bg-slate-950"></div>
        <div class="bg-red-600"></div>
        <div class="bg-emerald-700"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">

            <!-- Brand / Coat of Arms & Ministry Name -->
            <a href="{{ route('home') }}" class="flex items-center gap-3.5 group">
                <div class="w-12 h-12 rounded-lg bg-emerald-50 border border-emerald-200 flex items-center justify-center shrink-0 group-hover:border-emerald-400 transition">
                    <!-- Placeholder Emblem (Replace with official Malawi Coat of Arms image) -->
                    <svg class="w-7 h-7 text-emerald-800" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75z"/>
                    </svg>
                </div>
                <div class="leading-tight">
                    <span class="block text-[11px] font-semibold uppercase tracking-wider text-emerald-700">
                        Government of Malawi
                    </span>
                    <span class="block font-bold text-slate-900 text-sm sm:text-base lg:text-lg tracking-tight">
                        Ministry of Finance, Economic Planning &amp; Decentralization
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <nav class="hidden lg:flex items-center gap-1 text-sm font-medium text-slate-700" aria-label="Primary Navigation">
                <a href="{{ route('home') }}"
                   class="px-3.5 py-2 rounded-md transition {{ request()->routeIs('home') ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'hover:bg-slate-100 hover:text-slate-900' }}">
                    Home
                </a>

                <!-- About Us Dropdown -->
                <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative">
                    <button @click="open = !open" type="button"
                            class="inline-flex items-center gap-1 px-3.5 py-2 rounded-md hover:bg-slate-100 hover:text-slate-900 transition">
                        <span>About Us</span>
                        <svg class="w-4 h-4 text-slate-400 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-transition.opacity.duration.150ms style="display: none;"
                         class="absolute left-0 mt-1 w-56 bg-white rounded-lg shadow-lg border border-slate-200 py-1.5 z-50">
                        <a href="{{ route('about') }}#overview" class="block px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-800">Overview &amp; Mandate</a>
                        <a href="{{ route('about') }}#leadership" class="block px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-800">Leadership</a>
                        <a href="{{ route('about') }}#service-charter" class="block px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-800">Service Charter</a>
                        <a href="{{ route('about') }}#partners" class="block px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-800">Development Partners</a>
                        <a href="{{ route('faqs') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-800">Frequently Asked Questions</a>
                    </div>
                </div>

                <!-- Departments Dropdown -->
                <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative">
                    <button @click="open = !open" type="button"
                            class="inline-flex items-center gap-1 px-3.5 py-2 rounded-md hover:bg-slate-100 hover:text-slate-900 transition">
                        <span>Departments</span>
                        <svg class="w-4 h-4 text-slate-400 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-transition.opacity.duration.150ms style="display: none;"
                         class="absolute left-0 mt-1 w-72 bg-white rounded-lg shadow-lg border border-slate-200 py-1.5 z-50">
                        <a href="{{ route('departments') }}#treasury" class="block px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-800">Treasury</a>
                        <a href="{{ route('departments') }}#epd" class="block px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-800">Economic Planning &amp; Decentralization</a>
                        <a href="{{ route('departments') }}#accountant-general" class="block px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-800">Accountant General</a>
                        <a href="{{ route('departments') }}#nso" class="block px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-800">National Statistical Office</a>
                    </div>
                </div>

                <a href="{{ route('news') }}"
                   class="px-3.5 py-2 rounded-md hover:bg-slate-100 hover:text-slate-900 transition">
                    News
                </a>

                <!-- Resources Dropdown -->
                <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative">
                    <button @click="open = !open" type="button"
                            class="inline-flex items-center gap-1 px-3.5 py-2 rounded-md hover:bg-slate-100 hover:text-slate-900 transition">
                        <span>Resources</span>
                        <svg class="w-4 h-4 text-slate-400 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-transition.opacity.duration.150ms style="display: none;"
                         class="absolute left-0 mt-1 w-64 bg-white rounded-lg shadow-lg border border-slate-200 py-1.5 z-50">
                        <a href="{{ route('resources') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-800">All Publications &amp; Budgets</a>
                        <a href="{{ route('resources') }}?type=regulations" class="block px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-800">PFM Acts &amp; Regulations</a>
                        <a href="{{ route('resources') }}?type=press" class="block px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-800">Press Statements</a>
                        <a href="{{ route('systems') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-800">Related Government Systems</a>
                    </div>
                </div>

                <a href="{{ route('contact') }}"
                   class="ml-2 px-4 py-2 rounded-md bg-emerald-700 text-white font-semibold hover:bg-emerald-800 transition shadow-xs">
                    Contact Us
                </a>
            </nav>

            <!-- Mobile Menu Hamburger Button -->
            <button @click="mobileOpen = !mobileOpen" type="button"
                    class="lg:hidden inline-flex items-center justify-center p-2 rounded-md text-slate-600 hover:text-slate-900 hover:bg-slate-100"
                    aria-label="Toggle navigation menu">
                <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="mobileOpen" style="display: none;" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Drawer Menu -->
    <div x-show="mobileOpen" x-transition style="display: none;" class="lg:hidden bg-white border-t border-slate-200 px-4 pt-3 pb-5 space-y-2">
        <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md font-semibold text-emerald-800 bg-emerald-50">Home</a>
        <a href="{{ route('about') }}" class="block px-3 py-2 rounded-md text-slate-700 hover:bg-slate-100">About Us</a>
        <a href="{{ route('departments') }}" class="block px-3 py-2 rounded-md text-slate-700 hover:bg-slate-100">Departments</a>
        <a href="{{ route('news') }}" class="block px-3 py-2 rounded-md text-slate-700 hover:bg-slate-100">News</a>
        <a href="{{ route('resources') }}" class="block px-3 py-2 rounded-md text-slate-700 hover:bg-slate-100">Resources</a>
        <a href="{{ route('faqs') }}" class="block px-3 py-2 rounded-md text-slate-700 hover:bg-slate-100">FAQs</a>
        <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-md text-center font-semibold bg-emerald-700 text-white">Contact Us</a>
    </div>
</header>