{{--
    Component: Ministry Departments Grid
    Purpose: Showcases the 4 core operational arms of MoFEPD with quick navigation links.
    Props: $departments (array of ['name', 'short_desc', 'url', 'icon'])
--}}
@props(['departments' => []])

<section class="py-12 lg:py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Organizational Structure</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">Core Departments</h2>
            <p class="text-sm text-slate-600 mt-2">
                Explore the four specialized departments executing fiscal policy, national planning, public accounting, and official statistics.
            </p>
        </div>

        <!-- 4-Column Department Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($departments as $dept)
                <a href="{{ $dept['url'] }}"
                   class="group bg-white rounded-xl border border-slate-200 p-6 shadow-xs hover:shadow-md hover:border-emerald-400 transition flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 group-hover:bg-emerald-700 group-hover:text-white flex items-center justify-center transition mb-5">
                            {!! $dept['icon'] !!}
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 group-hover:text-emerald-700 transition leading-snug">
                            {{ $dept['name'] }}
                        </h3>
                        <p class="text-xs text-slate-600 leading-relaxed mt-2.5">
                            {{ $dept['short_desc'] }}
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-emerald-700">
                        <span>Explore Department</span>
                        <span class="group-hover:translate-x-1 transition-transform" aria-hidden="true">&rarr;</span>
                    </div>
                </a>
            @endforeach
        </div>

    </div>
</section>