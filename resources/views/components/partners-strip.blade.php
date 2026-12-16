@props(['partners' => []])

{{-- Horizontal partner logo strip with pagination dots. --}}
<div class="partners-strip-wrap">
    <div class="partners-strip" id="partnersStrip">
        @foreach ($partners as $partner)
            <div><a href="{{ $partner['url'] }}" target="_blank" rel="noopener"><img src="{{ $partner['image'] }}" alt="{{ $partner['name'] }}"></a></div>
        @endforeach
    </div>
    <div class="partners-dots" id="partnersDots"></div>
</div>

<script>
(function () {
    var strip = document.getElementById('partnersStrip');
    var dots = document.getElementById('partnersDots');
    if (!strip || !dots) return;
    function buildDots() {
        dots.innerHTML = '';
        var items = strip.children.length;
        var perView = Math.max(1, Math.floor(strip.clientWidth / 200));
        var pages = Math.ceil(items / perView);
        for (var i = 0; i < pages; i++) {
            var b = document.createElement('button');
            b.className = 'dot' + (i === 0 ? ' active' : '');
            b.type = 'button';
            b.addEventListener('click', function (idx) {
                return function () {
                    strip.scrollTo({ left: idx * strip.clientWidth, behavior: 'smooth' });
                };
            }(i));
            dots.appendChild(b);
        }
    }
    buildDots();
    window.addEventListener('resize', buildDots);
    strip.addEventListener('scroll', function () {
        var idx = Math.round(strip.scrollLeft / strip.clientWidth);
        dots.querySelectorAll('.dot').forEach(function (d, i) { d.classList.toggle('active', i === idx); });
    });
})();
</script>
