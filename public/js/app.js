// SkillUp Academy — shared front-end behaviour

(function () {
    'use strict';

    // Dark mode toggle (persisted in localStorage)
    const stored = localStorage.getItem('su-theme');
    if (stored) {
        document.documentElement.setAttribute('data-bs-theme', stored);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.getElementById('themeToggle');
        if (toggle) {
            syncIcon();
            toggle.addEventListener('click', function () {
                const current = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-bs-theme', current);
                localStorage.setItem('su-theme', current);
                syncIcon();
            });
        }

        function syncIcon() {
            const icon = toggle.querySelector('i');
            if (!icon) return;
            const dark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
            icon.className = dark ? 'bi bi-sun' : 'bi bi-moon-stars';
        }

        // Auto-dismiss alerts
        document.querySelectorAll('.alert-auto').forEach(function (el) {
            setTimeout(function () {
                el.classList.remove('show');
                setTimeout(() => el.remove(), 400);
            }, 4500);
        });

        // Fade-up on scroll
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-up');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('[data-animate]').forEach(el => observer.observe(el));
    });
})();
