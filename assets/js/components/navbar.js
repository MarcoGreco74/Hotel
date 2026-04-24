// components/navbar.js
// Gestisce: scroll effect header, toggle menu mobile, smooth scroll

export function initNavbar() {
    const header = document.querySelector('header');

    if (header) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 100) {
                header.classList.add('scrolled');
                header.style.boxShadow = '0 4px 30px rgba(233, 83, 14, 0.4)';
            } else {
                header.classList.remove('scrolled');
                header.style.boxShadow = '0 4px 20px rgba(233, 83, 14, 0.3)';
            }
        }, { passive: true });
    }

    // Toggle menu mobile custom
    window.toggleMenu = function () {
        const mobileMenu = document.getElementById('mobileMenu');
        const overlay    = document.querySelector('.overlay');
        if (!mobileMenu) return;

        mobileMenu.classList.toggle('active');
        if (overlay) overlay.classList.toggle('active');
        document.body.style.overflow = mobileMenu.classList.contains('active') ? 'hidden' : '';
    };
}

export function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]:not([href="#"])').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (!target) return;

            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });

            // Chiude menu Bootstrap se aperto
            const navCollapse = document.getElementById('macmarkNavMenu');
            if (navCollapse && navCollapse.classList.contains('show')) {
                bootstrap.Collapse.getInstance(navCollapse)?.hide();
            }

            // Chiude menu custom se aperto
            const mobileMenu = document.getElementById('mobileMenu');
            if (mobileMenu && mobileMenu.classList.contains('active')) {
                window.toggleMenu();
            }
        });
    });
}