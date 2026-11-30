@props(['slides' => []])

{{-- Full-width hero slideshow. Mirrors the original Revolution Slider behaviour:
     fade transitions, 10 second auto-advance, animated captions and progress bar. --}}
<div id="banner" class="clearfix banner">
    <div id="banner-inside" class="clearfix banner-inside">
        <div class="banner-area">
            <div class="region region-banner">
                <div id="hero-slideshow" class="block">
                    <div class="content">
                        <div id="slideshow-fullwidth"
                             class="slideshow-fullwidth rev_slider_wrapper"
                             role="region"
                             aria-roledescription="carousel"
                             aria-label="Featured highlights"
                             tabindex="0"
                             x-data="{
                                 active: 0,
                                 leaving: null,
                                 total: {{ count($slides) }},
                                 delay: 10000,
                                 progress: 0,
                                 timer: null,
                                 swipeStartX: null,
                                 init() {
                                     this.play();
                                 },
                                 play() {
                                     this.stop();
                                     this.progress = 0;
                                     const startedAt = Date.now();
                                     this.timer = setInterval(() => {
                                         const elapsed = Date.now() - startedAt;
                                         this.progress = Math.min(100, (elapsed / this.delay) * 100);
                                         if (elapsed >= this.delay) {
                                             this.next();
                                         }
                                     }, 50);
                                 },
                                 stop() {
                                     if (this.timer !== null) {
                                         clearInterval(this.timer);
                                         this.timer = null;
                                     }
                                 },
                                 show(index) {
                                     if (index === this.active) {
                                         return;
                                     }
                                     this.leaving = this.active;
                                     this.active = index;
                                     setTimeout(() => { this.leaving = null; }, 1000);
                                     this.play();
                                 },
                                 next() {
                                     this.show((this.active + 1) % this.total);
                                 },
                                 prev() {
                                     this.show((this.active - 1 + this.total) % this.total);
                                 },
                                 handleSwipe(endX) {
                                     if (this.swipeStartX === null) {
                                         return;
                                     }
                                     const distance = endX - this.swipeStartX;
                                     this.swipeStartX = null;
                                     if (Math.abs(distance) >= 75) {
                                         distance < 0 ? this.next() : this.prev();
                                     }
                                 }
                             }"
                             @keydown.arrow-left.prevent="prev()"
                             @keydown.arrow-right.prevent="next()"
                             @touchstart.passive="swipeStartX = $event.changedTouches[0].screenX"
                             @touchend.passive="handleSwipe($event.changedTouches[0].screenX)">
                            <div class="rev_slider">
                                <ul>
                                    @foreach ($slides as $index => $slide)
                                        <li aria-roledescription="slide"
                                            aria-label="{{ $index + 1 }} of {{ count($slides) }}"
                                            @class(['is-active' => $index === 0])
                                            :class="{
                                                'is-active': active === {{ $index }},
                                                'is-leaving': leaving === {{ $index }}
                                            }">
                                            <img src="{{ $slide['image'] }}" width="1950" height="500" alt="{{ $slide['alt'] }}">
                                            <div class="tp-caption title-teaser-text">
                                                <div class="title"><a href="{{ $slide['url'] }}">{{ $slide['title'] }}</a></div>
                                                <p>{{ $slide['description'] }}</p>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>

                                <button type="button"
                                        class="tparrows tp-leftarrow"
                                        aria-label="Previous slide"
                                        @click="prev()"></button>
                                <button type="button"
                                        class="tparrows tp-rightarrow"
                                        aria-label="Next slide"
                                        @click="next()"></button>

                                <div class="tp-bullets horizontal" role="tablist" aria-label="Choose slide">
                                    @foreach ($slides as $index => $slide)
                                        <button type="button"
                                                class="tp-bullet"
                                                role="tab"
                                                @class(['selected' => $index === 0])
                                                :class="active === {{ $index }} ? 'selected' : ''"
                                                :aria-selected="active === {{ $index }}"
                                                aria-label="Show slide {{ $index + 1 }}: {{ $slide['title'] }}"
                                                @click="show({{ $index }})"></button>
                                    @endforeach
                                </div>

                                <div class="tp-bannertimer tp-bottom"
                                     aria-hidden="true"
                                     :style="'width: ' + progress + '%'"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
