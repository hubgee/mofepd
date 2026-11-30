{{--
    Component: Development Partners Strip
    Purpose: Displays MoFEPD multilateral and bilateral development partners.
    Props: $partners (array of ['name', 'short_name', 'url'])
--}}
@props(['partners' => []])

<section class="pt-10 pb-2 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-7">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">International Cooperation</span>
            <h2 class="text-xl font-bold text-slate-900 mt-1">Our Development Partners</h2>
        </div>

        <!-- Clean 2-row x 5-column Badge Grid (Replace badges with official partner logos in public/images/partners/) -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
            @foreach($partners as $partner)
                <a href="{{ $partner['url'] }}" target="_blank" rel="noopener"
                   title="{{ $partner['name'] }}"
                   class="bg-white border border-slate-200 hover:border-emerald-400 rounded-xl px-4 py-5 flex flex-col items-center justify-center text-center shadow-2xs hover:shadow-xs transition group">
                    <span class="text-sm font-extrabold tracking-tight text-slate-700 group-hover:text-emerald-800 transition">
                        {{ $partner['short_name'] }}
                    </span>
                    <span class="text-[11px] text-slate-400 mt-1 line-clamp-1">
                        {{ $partner['name'] }}
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>