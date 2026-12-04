// v-reveal: fade items in once when they scroll into view. Skipped for reduced motion.
const reduce = typeof window !== 'undefined' && window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
let observer;

function getObserver() {
    observer ??= new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.replace('reveal-hidden', 'reveal-shown');
                observer.unobserve(entry.target);
            });
        },
        { threshold: 0.12 },
    );
    return observer;
}

export const reveal = {
    mounted(el, binding) {
        if (reduce || !('IntersectionObserver' in window)) return;
        if (el.getBoundingClientRect().top < window.innerHeight) return; // already visible
        if (binding.value?.delay) el.style.transitionDelay = `${binding.value.delay}ms`;
        el.classList.add('reveal-hidden');
        getObserver().observe(el);
    },
    unmounted(el) {
        observer?.unobserve(el);
    },
};
