import './verhuiscalculator';

const initializeMobileNavigation = () => {
    document.querySelectorAll('[data-mobile-nav]').forEach((nav) => {
        if (nav._mobileNavigationInitialized) {
            return;
        }

        const toggle = nav.querySelector('[data-mobile-menu-toggle]');
        const menu = nav.querySelector('[data-mobile-menu]');
        const openIcon = nav.querySelector('[data-mobile-menu-open-icon]');
        const closeIcon = nav.querySelector('[data-mobile-menu-close-icon]');
        const menuLinks = nav.querySelectorAll('[data-mobile-menu-link]');

        if (! toggle || ! menu) {
            return;
        }

        const setOpen = (isOpen) => {
            menu.classList.toggle('hidden', ! isOpen);
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            openIcon?.classList.toggle('hidden', isOpen);
            closeIcon?.classList.toggle('hidden', ! isOpen);
        };

        toggle.addEventListener('click', () => {
            setOpen(menu.classList.contains('hidden'));
        });

        menuLinks.forEach((link) => {
            link.addEventListener('click', () => setOpen(false));
        });

        document.addEventListener('click', (event) => {
            if (! nav.contains(event.target)) {
                setOpen(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape' || menu.classList.contains('hidden')) {
                return;
            }

            setOpen(false);
            toggle.focus();
        });

        window.matchMedia('(min-width: 1024px)').addEventListener('change', (event) => {
            if (event.matches) {
                setOpen(false);
            }
        });

        nav._mobileNavigationInitialized = true;
        setOpen(false);
    });
};


document.addEventListener('DOMContentLoaded', initializeMobileNavigation);
