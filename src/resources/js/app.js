import './bootstrap';

/** Ana sayfa (welcome): bölümler görünürken yumuşak geçiş */
document.addEventListener('DOMContentLoaded', () => {
    const nodes = document.querySelectorAll('[data-welcome-reveal]');
    if (!nodes.length || !('IntersectionObserver' in window)) {
        nodes.forEach((el) => el.classList.add('welcome-in-view'));
        return;
    }
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        nodes.forEach((el) => el.classList.add('welcome-in-view'));
        return;
    }
    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('welcome-in-view');
                    io.unobserve(entry.target);
                }
            });
        },
        { rootMargin: '0px 0px 8% 0px', threshold: 0.06 },
    );
    nodes.forEach((el) => io.observe(el));
});
