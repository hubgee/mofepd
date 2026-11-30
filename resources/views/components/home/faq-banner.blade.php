{{--
    Component: Frequently Asked Questions Callout Banner
    Purpose: Prompts citizens, researchers, and stakeholders to visit the Ministry FAQ section.
--}}
<section class="py-10 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-2xl bg-gradient-to-r from-emerald-800 to-teal-900 px-6 py-8 sm:px-10 sm:py-10 text-white shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="space-y-1.5 max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-200">Citizen &amp; Stakeholder Support</span>
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">Frequently Asked Questions</h2>
                <p class="text-sm sm:text-base text-emerald-100">
                    Want to know more about national budget processes, public finance regulations, or economic planning? Visit the FAQ section.
                </p>
            </div>
            <div class="shrink-0">
                <a href="{{ route('faqs') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-white text-emerald-900 font-bold text-sm hover:bg-emerald-50 transition shadow-xs">
                    Visit the FAQ Section
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>
    </div>
</section>