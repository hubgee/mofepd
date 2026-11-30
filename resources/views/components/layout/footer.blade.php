{{--
    Component: Global Multi-Column Footer
    Purpose: Houses Contact Us, About Us links, Related Links, Visitor Statistics, Interactive Poll, and Subfooter.
    Backend Note: Visitor statistics and active poll choices will bind to Eloquent models in Phase 2.
--}}
<footer class="bg-slate-900 text-slate-300 border-t border-slate-800 mt-16">
    <!-- Main Footer Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10">

            <!-- Column 1: Contact Us (3 cols) -->
            <div class="lg:col-span-3 space-y-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-white border-l-4 border-emerald-500 pl-3">
                    Contact Us
                </h3>
                <ul class="space-y-3 text-sm text-slate-300">
                    <li class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-emerald-400 shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M3 10h18M5 6l7-3 7 3M4 10v11m16-11v11M8 14v3m4-3v3m4-3v3"/>
                        </svg>
                        <span>Secretary to the Treasury<br>Ministry of Finance, Economic Planning and Decentralization</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
                        </svg>
                        <a href="tel:+2651789355" class="hover:text-white transition">+265 1 789 355</a>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-emerald-400 shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                        </svg>
                        <span>Capital Hill, Lilongwe, MALAWI</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-emerald-400 shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                        </svg>
                        <span>P.O. Box 30049, Capital City<br>Lilongwe 3, MALAWI</span>
                    </li>
                </ul>
            </div>

            <!-- Column 2: About Us & Related Links (4 cols split into 2 sub-columns) -->
            <div class="lg:col-span-4 grid grid-cols-2 gap-6">
                <!-- About Us -->
                <div class="space-y-4">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white border-l-4 border-emerald-500 pl-3">
                        About Us
                    </h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('about') }}#overview" class="hover:text-emerald-400 transition">Overview</a></li>
                        <li><a href="{{ route('about') }}#leadership" class="hover:text-emerald-400 transition">Leadership</a></li>
                        <li><a href="{{ route('about') }}#service-charter" class="hover:text-emerald-400 transition">Service Charter</a></li>
                        <li><a href="{{ route('about') }}#partners" class="hover:text-emerald-400 transition">Partners</a></li>
                        <li><a href="{{ route('faqs') }}" class="hover:text-emerald-400 transition">FAQs</a></li>
                    </ul>
                </div>

                <!-- Related Links -->
                <div class="space-y-4">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white border-l-4 border-emerald-500 pl-3">
                        Related Links
                    </h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="https://www.malawi.gov.mw" target="_blank" rel="noopener" class="hover:text-emerald-400 transition">Malawi Government</a></li>
                        <li><a href="https://www.information.gov.mw" target="_blank" rel="noopener" class="hover:text-emerald-400 transition">Ministry of Information</a></li>
                        <li><a href="#" target="_blank" rel="noopener" class="hover:text-emerald-400 transition">Ministry of Agriculture</a></li>
                        <li><a href="#" target="_blank" rel="noopener" class="hover:text-emerald-400 transition">Ministry of Transport</a></li>
                        <li><a href="https://www.rbm.mw" target="_blank" rel="noopener" class="hover:text-emerald-400 transition">Reserve Bank (RBM)</a></li>
                        <li><a href="http://www.nsomalawi.mw" target="_blank" rel="noopener" class="hover:text-emerald-400 transition">National Statistical Office</a></li>
                        <li><a href="https://www.mra.mw" target="_blank" rel="noopener" class="hover:text-emerald-400 transition">Malawi Revenue Authority</a></li>
                        <li><a href="https://www.fia.gov.mw" target="_blank" rel="noopener" class="hover:text-emerald-400 transition">Financial Intelligence Authority</a></li>
                    </ul>
                </div>
            </div>

            <!-- Column 3: Visitor Statistics (2.5 -> 2 cols) -->
            <div class="lg:col-span-2 space-y-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-white border-l-4 border-emerald-500 pl-3">
                    Portal Stats
                </h3>
                <dl class="space-y-2 text-xs text-slate-300 bg-slate-800/60 p-3.5 rounded-lg border border-slate-800">
                    <div class="flex justify-between">
                        <dt class="text-slate-400">Total Visitors:</dt>
                        <dd class="font-semibold text-white">2,781,810</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-400">Unique Visitors:</dt>
                        <dd class="font-semibold text-white">227,130</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-400">Registered Users:</dt>
                        <dd class="font-semibold text-white">35</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-400">Published Items:</dt>
                        <dd class="font-semibold text-white">239</dd>
                    </div>
                    <div class="pt-2 border-t border-slate-700/80 text-[11px] text-slate-400 space-y-1">
                        <div>Your IP: <span class="text-slate-300 font-mono">{{ request()->ip() }}</span></div>
                        <div>Since: 27 Jan 2021</div>
                    </div>
                </dl>
            </div>

            <!-- Column 4: Public Poll Widget (3 cols) -->
            <div x-data="{ selected: null, voted: false }" class="lg:col-span-3 space-y-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-white border-l-4 border-emerald-500 pl-3">
                    Public Poll
                </h3>
                <div class="bg-slate-800/60 p-4 rounded-lg border border-slate-800 space-y-3 text-sm">
                    <p class="font-medium text-white text-xs leading-relaxed">
                        How helpful do you find the online publication of National Budget documents?
                    </p>

                    <!-- Voting State -->
                    <div x-show="!voted" class="space-y-2 text-xs">
                        @foreach(['Very Helpful & Accessible', 'Moderately Helpful', 'Needs More Summary Guides'] as $index => $choice)
                            <label class="flex items-center gap-2.5 p-2 rounded border border-slate-700 hover:border-emerald-500/60 cursor-pointer transition">
                                <input type="radio" name="footer_poll" value="{{ $index }}" x-model="selected" class="text-emerald-600 focus:ring-emerald-500 bg-slate-900 border-slate-600">
                                <span>{{ $choice }}</span>
                            </label>
                        @endforeach

                        <button @click="if(selected !== null) voted = true" type="button"
                                class="w-full mt-2 py-1.5 px-3 rounded bg-emerald-700 hover:bg-emerald-600 text-white font-semibold text-xs transition cursor-pointer">
                            Submit Vote
                        </button>
                    </div>

                    <!-- Results State -->
                    <div x-show="voted" style="display: none;" class="space-y-2 text-xs">
                        <p class="text-emerald-400 font-medium">Thank you for your feedback!</p>
                        <div class="space-y-1.5">
                            <div>
                                <div class="flex justify-between mb-0.5"><span>Very Helpful</span><span>68%</span></div>
                                <div class="w-full bg-slate-700 h-1.5 rounded-full"><div class="bg-emerald-500 h-1.5 rounded-full" style="width: 68%"></div></div>
                            </div>
                            <div>
                                <div class="flex justify-between mb-0.5"><span>Moderately Helpful</span><span>22%</span></div>
                                <div class="w-full bg-slate-700 h-1.5 rounded-full"><div class="bg-emerald-500 h-1.5 rounded-full" style="width: 22%"></div></div>
                            </div>
                            <div>
                                <div class="flex justify-between mb-0.5"><span>Needs Summary Guides</span><span>10%</span></div>
                                <div class="w-full bg-slate-700 h-1.5 rounded-full"><div class="bg-emerald-500 h-1.5 rounded-full" style="width: 10%"></div></div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-slate-700/80 flex items-center justify-between text-xs text-slate-400">
                        <a href="#" class="hover:text-emerald-400 transition">&rsaquo; More Polls</a>
                        <a href="#" class="hover:text-emerald-400 transition">&rsaquo; More Statistics</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Bottom Subfooter -->
    <div class="bg-slate-950 border-t border-slate-800/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-slate-400">
            <div class="flex flex-wrap items-center justify-center md:justify-start gap-x-5 gap-y-2">
                <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
                <a href="{{ route('faqs') }}" class="hover:text-white transition">FAQs</a>
                <a href="{{ route('resources') }}?archive=1" class="hover:text-white transition">Archives</a>
                <a href="#" class="hover:text-white transition">Privacy Policy</a>
                <a href="#" class="hover:text-white transition">Disclaimer</a>
                <a href="{{ route('contact') }}" class="hover:text-white transition">Contact Us</a>
            </div>
            <div class="text-center md:text-right">
                &copy; {{ date('Y') }} Ministry of Finance, Economic Planning and Decentralization (MoFEPD). All Rights Reserved.
            </div>
        </div>
    </div>
</footer>