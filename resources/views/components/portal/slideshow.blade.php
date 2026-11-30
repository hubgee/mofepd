@props(['slides' => []])

{{-- Drupal-equivalent full-width Revolution-style slideshow, driven by Alpine. --}}
<div id="banner" class="clearfix banner">
    <div id="banner-inside" class="clearfix banner-inside">
        <div class="banner-area">
            <div class="region region-banner">
                <div class="views-element-container block block-views" id="block-views-block-mt-slideshow-full-width-block-1">
                    <div class="content">
                        <div class="view view-mt-slideshow-full-width view-id-mt_slideshow_full_width view-display-id-block_1">
                            <div class="view-content">
                                <div id="slideshow-fullwidth"
                                     class="slideshow-fullwidth slider-revolution-wrapper rev_slider_wrapper"
                                     x-data="{ active: 0, total: {{ count($slides) }}, init() { setInterval(() => { this.active = (this.active + 1) % this.total; }, 10000); } }">
                                    <div class="rev_slider" data-version="5.4.8">
                                        <ul>
                                            @foreach ($slides as $index => $slide)
                                                <li data-transition="fade"
                                                    data-title="{{ $slide['title'] }}"
                                                    @class(['is-active' => $index === 0])
                                                    :class="active === {{ $index }} ? 'is-active' : ''">
                                                    <img src="{{ $slide['image'] }}" width="1950" height="500" alt="{{ $slide['alt'] }}" typeof="foaf:Image">
                                                    <div class="tp-caption title-teaser-text">
                                                        <div class="title"><a href="{{ $slide['url'] }}">{{ $slide['title'] }}</a></div>
                                                        <p>{{ $slide['description'] }}</p>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                        <div class="tp-bannertimer tp-bottom"></div>
                                        <div class="slideshow-controls" aria-label="Slideshow controls">
                                            @foreach ($slides as $index => $slide)
                                                <button type="button"
                                                        :class="active === {{ $index }} ? 'is-active' : ''"
                                                        @click="active = {{ $index }}"
                                                        aria-label="Show slide {{ $index + 1 }}: {{ $slide['title'] }}"></button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
