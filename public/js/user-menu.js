(function () {
    function closeAllMenus() {
        document.querySelectorAll('.user-menu.is-open').forEach(function (menu) {
            menu.classList.remove('is-open');
            const toggle = menu.querySelector('[data-user-menu-toggle]');
            if (toggle) toggle.setAttribute('aria-expanded', 'false');
        });
    }

    function getLogoutModal() {
        return document.querySelector('[data-logout-modal]') || document.getElementById('appLogoutModal') || document.getElementById('cashierLogoutModal');
    }

    function openLogoutModal() {
        const modal = getLogoutModal();
        if (!modal) return false;
        closeAllMenus();
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('overflow-hidden');
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons();
        }
        return true;
    }

    function closeLogoutModal() {
        const modal = getLogoutModal();
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('overflow-hidden');
    }

    document.addEventListener('click', function (event) {
        const toggle = event.target.closest('[data-user-menu-toggle]');
        if (toggle) {
            event.preventDefault();
            event.stopPropagation();
            const menu = toggle.closest('.user-menu');
            const willOpen = !menu.classList.contains('is-open');
            closeAllMenus();
            if (willOpen) {
                menu.classList.add('is-open');
                toggle.setAttribute('aria-expanded', 'true');
            }
            return;
        }

        const logoutConfirm = event.target.closest('[data-user-logout-confirm]');
        if (logoutConfirm) {
            event.preventDefault();
            event.stopPropagation();
            if (!openLogoutModal()) {
                // Fallback: submit a hidden logout form if modal is missing.
                const form = document.querySelector('[data-user-logout-form]');
                if (form) form.submit();
            }
            return;
        }

        const logoutCancel = event.target.closest('[data-logout-cancel]');
        if (logoutCancel) {
            event.preventDefault();
            closeLogoutModal();
            return;
        }

        const modal = getLogoutModal();
        if (modal && event.target === modal) {
            closeLogoutModal();
            return;
        }

        if (!event.target.closest('.user-menu')) {
            closeAllMenus();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;
        closeAllMenus();
        closeLogoutModal();
    });

    window.RplanterzUserMenu = {
        closeAllMenus: closeAllMenus,
        openLogoutModal: openLogoutModal,
        closeLogoutModal: closeLogoutModal,
    };
})();
