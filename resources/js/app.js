function initPublicMobileMenu() {
    document.querySelectorAll('[data-mobile-menu-root]').forEach((root) => {
        if (root.dataset.mobileMenuBound === '1') {
            return;
        }

        const toggleButton = root.querySelector('[data-mobile-menu-toggle]');
        const closeButton = root.querySelector('[data-mobile-menu-close]');
        const menuPanel = root.querySelector('[data-mobile-menu]');

        if (!toggleButton || !menuPanel) {
            return;
        }

        const openIcon = toggleButton.querySelector('[data-mobile-menu-icon="open"]');
        const closeIcon = toggleButton.querySelector('[data-mobile-menu-icon="close"]');

        const setMenuOpen = (isOpen, { restoreFocus = false } = {}) => {
            menuPanel.hidden = !isOpen;
            toggleButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            toggleButton.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');

            if (openIcon) {
                openIcon.classList.toggle('hidden', isOpen);
            }

            if (closeIcon) {
                closeIcon.classList.toggle('hidden', !isOpen);
            }

            if (!isOpen && restoreFocus) {
                toggleButton.focus();
            }
        };

        toggleButton.addEventListener('click', () => {
            setMenuOpen(menuPanel.hidden);
        });

        if (closeButton) {
            closeButton.addEventListener('click', () => {
                setMenuOpen(false, { restoreFocus: true });
            });
        }

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !menuPanel.hidden) {
                event.preventDefault();
                setMenuOpen(false, { restoreFocus: true });
            }
        });

        document.addEventListener('click', (event) => {
            if (!menuPanel.hidden && event.target instanceof Node && !root.contains(event.target)) {
                setMenuOpen(false);
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024 && !menuPanel.hidden) {
                setMenuOpen(false);
            }
        });

        root.dataset.mobileMenuBound = '1';
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPublicMobileMenu);
} else {
    initPublicMobileMenu();
}

document.addEventListener('livewire:navigated', initPublicMobileMenu);
