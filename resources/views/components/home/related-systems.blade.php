{{--
    Component: Related Systems Portal Links
    Purpose: Quick access cards for PEGIU, PSIP, AMP, and IFMIS platforms.
    Props: $systems (array of ['acronym', 'name', 'description', 'url'])
--}}
@props(['systems' => []])

<section class="py-12 lg:py-16 bg-white border-y border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Digital Public Finance</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">Related Systems</h2>
            </div>
            <a href="{{ route('systems') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-700 hover:text-emerald-900 transition">
                More Related Systems
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <!-- 4 System Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($systems as $system)
                <a href="{{ $system['url'] }}"
                   class="group relative bg-slate-50 hover:bg-emerald-950 rounded-xl border border-slate-200 hover:border-emerald-800 p-6 transition duration-200 flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-2.5 py-1 rounded-md bg-emerald-100 text-emerald-800 group-hover:bg-emerald-500/20 group-hover:text-emerald-300 text-xs font-bold tracking-wider uppercase transition">
                            {{ $system['acronym'] }}
                        </span>
                        <h3 class="text-base font-bold text-slate-900 group-hover:text-white mt-4 leading-snug transition">
                            {{ $system['name'] }}
                        </h3>
                        <p class="text-xs text-slate-600 group-hover:text-slate-300 mt-2 leading-relaxed transition">
                            {{ $system['description'] }}
                        </p>
                    </div>
                    <div class="mt-5 flex items-center gap-1.5 text-xs font-semibold text-emerald-700 group-hover:text-emerald-300 transition">
                        <span>Access Portal</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                        </svg>
                    </div>
                </a>
            @endforeach
        </div>

    </div>
</section>