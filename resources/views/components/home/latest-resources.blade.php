{{--
    Component: Latest Resources Section
    Purpose: Lists recent downloadable financial regulations, budget documents, SDG reviews, and press statements with file sizes.
    Props: $resources (array of ['title', 'file_type', 'file_size', 'category', 'url'])
--}}
@props(['resources' => []])

<section class="py-12 lg:py-16 bg-white border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Public Documents &amp; Downloads</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">Latest Resources</h2>
            </div>
            <a href="{{ route('resources') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-700 hover:text-emerald-900 transition">
                View All Resources
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <!-- Clean Document List Card -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden divide-y divide-slate-200">
            @foreach($resources as $item)
                <div class="p-4 sm:px-6 sm:py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/90 transition group">
                    <div class="flex items-start sm:items-center gap-4 min-w-0">
                        <!-- File Type Badge -->
                        <div class="w-11 h-11 rounded-lg flex items-center justify-center shrink-0 font-bold text-xs uppercase
                            {{ strtoupper($item['file_type']) === 'PDF' ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                            {{ $item['file_type'] }}
                        </div>

                        <div class="min-w-0">
                            <a href="{{ $item['url'] }}" class="block font-semibold text-slate-900 group-hover:text-emerald-700 transition truncate">
                                {{ $item['title'] }}
                            </a>
                            <div class="flex items-center gap-3 mt-1 text-xs text-slate-500">
                                <span>{{ $item['category'] }}</span>
                                <span>&bull;</span>
                                <span class="font-mono font-medium text-slate-600">{{ $item['file_size'] }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Download Action -->
                    <div class="shrink-0 self-end sm:self-center">
                        <a href="{{ $item['url'] }}"
                           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-xs font-semibold text-emerald-800 bg-emerald-50 hover:bg-emerald-700 hover:text-white border border-emerald-200 hover:border-emerald-700 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            Download
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>