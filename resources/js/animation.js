export function initScrollReveal(selector = '[data-reveal]') {
    if (document.getElementById('scroll-reveal-styles')) return;

    const style = document.createElement('style');
    style.id = 'scroll-reveal-styles';
    style.textContent = `
        [data-reveal] {
            opacity: 0;
            transform: translateY(1.5rem);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }
        [data-reveal].is-visible {
            opacity: 1;
            transform: translateY(0);
        }
    `;
    document.head.appendChild(style);

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;

                const el = entry.target;
                const delay = Number(el.dataset.revealDelay) || 0;

                setTimeout(() => el.classList.add('is-visible'), delay);
                observer.unobserve(el);
            });
        },
        { threshold: 0.15, rootMargin: '0px 0px -40px 0px' }
    );

    document.querySelectorAll(selector).forEach((el) => observer.observe(el));
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => initScrollReveal());
} else {
    initScrollReveal();
}
