// Theme2 layout behaviours (extracted verbatim from theme2/app.blade.php):
// hero carousel init, admission popup auto-open, sticky header on scroll.

// Graceful fallback for missing upload files (DB copies often lack files):
(function () {
    var FALLBACK = 'data:image/svg+xml;utf8,' + encodeURIComponent(
        '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="600">' +
        '<rect width="800" height="600" fill="#E7F2EE"/>' +
        '<text x="50%" y="50%" font-family="Arial" font-size="30" fill="#0E7C66" text-anchor="middle">Image</text></svg>');
    function fix(img) {
        if (img && img.tagName === 'IMG' && !img.getAttribute('data-fallback')) {
            img.setAttribute('data-fallback', '1');
            img.src = FALLBACK;
        }
    }
    document.addEventListener('error', function (e) { fix(e.target); }, true);
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('img').forEach(function (img) {
            if (img.complete && img.naturalWidth === 0) fix(img);
        });
    });
})();

$(document).ready(function() {
    $('.owl-carousel').owlCarousel({
        loop: true,
        margin: 0,
        nav: true,
        items: 1,
        autoHeight: true
    });
    if ($('#popupModal').length) {
        $('#popupModal').modal('show');
    }

    // Animated counters (Eduka-style stats band): count up when visible.
    var counters = document.querySelectorAll('.t2-stat-num[data-count]');
    if (counters.length && 'IntersectionObserver' in window) {
        var counterObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                var el = entry.target;
                counterObserver.unobserve(el);
                var target = parseInt(el.getAttribute('data-count'), 10) || 0;
                var start = null;
                function step(ts) {
                    if (!start) start = ts;
                    var progress = Math.min((ts - start) / 1200, 1);
                    el.textContent = Math.floor(target * progress);
                    if (progress < 1) requestAnimationFrame(step);
                    else el.textContent = target;
                }
                requestAnimationFrame(step);
            });
        }, { threshold: 0.4 });
        counters.forEach(function (c) { counterObserver.observe(c); });
    }

    window.addEventListener('scroll', function() {
        var header = document.getElementById('header-container') || document.querySelector('.header-container');
        if (!header) { return; }
        var top = header.querySelector('.header-top');
        var middle = header.querySelector('.header-middle');
        var bottom = header.querySelector('.header-bottom');
        if (!top || !middle || !bottom) { return; }

        var headerHeight = header.offsetHeight;
        var scrolled = window.scrollY;

        if (scrolled > headerHeight) {
            header.style.position = "sticky";
            top.style.height = '0px';
            middle.style.height = '0px';
            top.style.padding = '0px';
            middle.style.padding = '0px';
            bottom.classList.add('st');

        } else {
            header.style.position = "absolute";
            top.style.height = 'auto';
            middle.style.height = 'auto';
            top.style.padding = '5px 70px';
            middle.style.padding = '5px 70px';
            bottom.classList.remove('st');

        }
    });

});
