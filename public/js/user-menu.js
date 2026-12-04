(function () {
    function closeAll() {
        document.querySelectorAll('.user-menu.is-open').forEach((menu) => {
            menu.classList.remove('is-open');
            const toggle = menu.querySelector('[data-user-menu-toggle]');
            if (toggle) toggle.setAttribute('aria-expanded', 'false');
        });
    }

    document.addEventListener('click', function (event) {
        const toggle = event.target.closest('[data-user-menu-toggle]');
        if (toggle) {
            event.preventDefault();
            const menu = toggle.closest('.user-menu');
            const willOpen = !menu.classList.contains('is-open');
            closeAll();
            if (willOpen) {
                menu.classList.add('is-open');
                toggle.setAttribute('aria-expanded', 'true');
            }
            return;
        }

        if (!event.target.closest('.user-menu')) {
            closeAll();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeAll();
    });
})();
