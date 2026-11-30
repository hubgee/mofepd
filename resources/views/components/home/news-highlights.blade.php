{{--
    Component: News Highlights Grid
    Purpose: Displays latest Ministry press releases and bilateral cooperation news items.
    Props: $articles (array of ['title', 'excerpt', 'author', 'date', 'comments_count', 'has_image', 'url'])
--}}
@props(['articles' => []])

<section class="py-12 lg:py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Media &amp; Press Releases</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">News Highlights</h2>
            </div>
            <a href="{{ route('news') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-700 hover:text-emerald-900 transition">
                More News
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <!-- 2x2 Responsive Article Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($articles as $article)
                <article class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col">
                    <!-- Article Cover Placeholder -->
                    <a href="{{ $article['url'] }}" class="block h-48 bg-gradient-to-r from-slate-800 to-emerald-900 relative overflow-hidden group">
                        <div class="absolute inset-0 flex items-center justify-center text-white/30 group-hover:scale-105 transition-transform duration-300">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z"/>
                            </svg>
                        </div>
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded bg-slate-950/75 text-white text-[11px] font-medium backdrop-blur-xs">
                            {{ $article['date'] }}
                        </span>
                    </a>

                    <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
                        <div class="space-y-2.5">
                            <!-- Meta Row -->
                            <div class="flex items-center gap-3 text-xs text-slate-500">
                                <span class="font-medium text-slate-700">By {{ $article['author'] }}</span>
                                <span>&bull;</span>
                                <span>{{ $article['comments_count'] }} {{ Str::plural('comment', $article['comments_count']) }}</span>
                            </div>

                            <h3 class="text-base sm:text-lg font-bold text-slate-900 leading-snug line-clamp-2">
                                <a href="{{ $article['url'] }}" class="hover:text-emerald-700 transition">
                                    {{ $article['title'] }}
                                </a>
                            </h3>

                            <p class="text-sm text-slate-600 leading-relaxed line-clamp-3">
                                {{ $article['excerpt'] }}
                            </p>
                        </div>

                        <div class="pt-2">
                            <a href="{{ $article['url'] }}" class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 hover:text-emerald-900 transition">
                                Read Full Release
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

    </div>
</section>