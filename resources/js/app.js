import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const finePointer = window.matchMedia('(pointer: fine)');

if (finePointer.matches && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.addEventListener('pointermove', (event) => {
        const surface = event.target.closest('[data-pointer-surface]');

        if (!surface) return;

        const bounds = surface.getBoundingClientRect();
        surface.style.setProperty('--pointer-x', `${event.clientX - bounds.left}px`);
        surface.style.setProperty('--pointer-y', `${event.clientY - bounds.top}px`);
    }, { passive: true });

    document.querySelectorAll('.magnetic-action').forEach((element) => {
        element.addEventListener('pointermove', (event) => {
            const bounds = element.getBoundingClientRect();
            const x = (event.clientX - bounds.left - bounds.width / 2) * 0.035;
            const y = (event.clientY - bounds.top - bounds.height / 2) * 0.08;
            element.style.transform = `translate3d(${x}px, ${y}px, 0)`;
        });
        element.addEventListener('pointerleave', () => {
            element.style.transform = '';
        });
    });
}

const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        revealObserver.unobserve(entry.target);
    });
}, { threshold: 0.12 });

document.querySelectorAll('.reveal-section').forEach((element) => revealObserver.observe(element));

document.querySelectorAll('[data-counter]').forEach((element) => {
    const target = Number(element.textContent.trim());
    if (!Number.isFinite(target) || target <= 0) return;

    const duration = 420;
    const start = performance.now();
    const tick = (time) => {
        const progress = Math.min((time - start) / duration, 1);
        element.textContent = Math.round(target * (1 - Math.pow(1 - progress, 3)));
        if (progress < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
});
