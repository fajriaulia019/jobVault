document.addEventListener('submit', (event) => {
    const button = event.target.querySelector('[data-loading-label]');

    if (!button) {
        return;
    }

    button.disabled = true;
    button.textContent = button.dataset.loadingLabel;
});

const header = document.getElementById('site-header');
const navToggle = document.getElementById('nav-toggle');
const siteMenu = document.getElementById('site-menu');

if (navToggle && siteMenu) {
    const setMenuOpen = (open) => {
        navToggle.setAttribute('aria-expanded', String(open));
        navToggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
        siteMenu.classList.toggle('hidden', !open);
    };

    navToggle.addEventListener('click', () => {
        setMenuOpen(navToggle.getAttribute('aria-expanded') !== 'true');
    });

    siteMenu.addEventListener('click', (event) => {
        if (event.target.closest('a')) {
            setMenuOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && navToggle.getAttribute('aria-expanded') === 'true') {
            setMenuOpen(false);
            navToggle.focus();
        }
    });
}

if (header) {
    const syncHeader = () => {
        header.classList.toggle('is-scrolled', window.scrollY > 24);
    };

    syncHeader();
    window.addEventListener('scroll', syncHeader, { passive: true });
}
