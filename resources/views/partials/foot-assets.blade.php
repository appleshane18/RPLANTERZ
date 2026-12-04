{{-- Defer icons until after first paint --}}
<script>
(function () {
    function bootLucide() {
        var s = document.createElement('script');
        s.src = @json(asset('vendor/lucide.min.js'));
        s.onload = function () {
            if (window.lucide && typeof window.lucide.createIcons === 'function') {
                window.lucide.createIcons();
            }
        };
        document.head.appendChild(s);
    }

    if ('requestIdleCallback' in window) {
        requestIdleCallback(bootLucide, { timeout: 1200 });
    } else {
        setTimeout(bootLucide, 1);
    }
})();
</script>
