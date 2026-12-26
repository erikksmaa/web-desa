// Pause buttons for content that moves on its own (sliders and the news ticker).
export function setupMotionToggles(reducedMotion) {
    document.querySelectorAll('[data-motion-toggle]').forEach((button) => {
        const target = document.getElementById(button.dataset.motionToggle);
        if (!target) return;

        // Page header sliders keep their progress bars outside the carousel element.
        const surfaces = [target, document.querySelector(`[data-slider-for="${target.id}"]`)].filter(Boolean);
        const sync = () => { button.hidden = reducedMotion.matches; };

        button.addEventListener('click', () => {
            const paused = !button.classList.contains('is-paused');
            button.classList.toggle('is-paused', paused);
            surfaces.forEach((surface) => surface.classList.toggle('is-paused', paused));
            button.setAttribute('aria-label', `${paused ? 'Jalankan' : 'Jeda'} ${button.dataset.subject}`);
        });
        reducedMotion.addEventListener('change', sync);
        sync();
    });
}
