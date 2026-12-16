@php
    $partners = [
        ['name' => 'World Bank Logo', 'url' => 'https://www.worldbank.org/en/country/malawi', 'image' => asset('images/content/2024-03/world-bank.png')],
        ['name' => 'European Union Logo', 'url' => 'https://www.eeas.europa.eu/delegations/malawi_en', 'image' => asset('images/content/2024-03/european-union.png')],
        ['name' => 'IMF Logo', 'url' => 'https://www.imf.org/en/Countries/MWI', 'image' => asset('images/content/2025-02/imf.png')],
        ['name' => 'African Development Bank Logo', 'url' => 'https://www.afdb.org/en/countries/southern-africa/malawi', 'image' => asset('images/content/2024-03/adb.png')],
        ['name' => 'JICA Logo', 'url' => 'https://www.jica.go.jp/english/overseas/malawi/office/index.html', 'image' => asset('images/content/2024-03/jica.png')],
        ['name' => "Norwegian People's Aid Logo", 'url' => 'https://www.npaid.org', 'image' => asset('images/content/2024-03/npa.jpg')],
        ['name' => 'USAID Logo', 'url' => 'https://www.usaid.gov/malawi', 'image' => asset('images/content/2024-03/usaid.png')],
        ['name' => 'UNDP Logo', 'url' => 'https://www.mw.undp.org', 'image' => asset('images/content/2024-03/undp.png')],
        ['name' => 'UNICEF Logo', 'url' => 'https://www.unicef.org/malawi', 'image' => asset('images/content/2024-03/unicef.jpg')],
        ['name' => 'GIZ Logo', 'url' => 'https://www.giz.de/en/worldwide/341.html', 'image' => asset('images/content/2024-03/giz.png')],
    ];
@endphp

{{-- Site-wide partner carousel shown below the About Us page content. --}}
<div id="featured" class="clearfix featured white-region">
    <div class="container">
        <div id="featured-inside" class="clearfix featured-inside fade in">
            <div class="row">
                <div class="col-md-12">
                    <div class="featured-area">
                        <div class="region region-featured">
                            <div class="views-element-container block block-views" id="block-views-block-partners-block-1">
                                <h2 class="title">Partners</h2>
                                <div class="content">
                                    <div class="row view-promoted-items view view-partners view-id-partners view-display-id-block_1">
                                        <div class="view-content">
                                            <x-partners-strip :partners="$partners" />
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
