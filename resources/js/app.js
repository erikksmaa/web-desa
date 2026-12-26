// Images referenced from Blade with Vite::asset().
import.meta.glob('../images/*.{png,jpg}', { eager: true, query: '?url' });

// Only the Bootstrap plugins used by public pages.
import Carousel from 'bootstrap/js/dist/carousel';
import 'bootstrap/js/dist/collapse';
import 'bootstrap/js/dist/dropdown';
import './public/lightbox';
import './public/search';
import { setupMotionToggles } from './public/motion';

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

// The progress bar is the timer: when its CSS animation ends the slider advances.
// Hover, keyboard focus and the pause button stop the bar, so they also stop the slider.
document.querySelectorAll('[data-slider]').forEach((slider) => {
    const carousel = Carousel.getOrCreateInstance(slider);
    const controls = document.querySelector(`[data-slider-for="${slider.id}"]`) ?? slider;

    controls.addEventListener('animationend', (event) => {
        if (event.target.classList.contains('public-slide-bar')) carousel.next();
    });
});

setupMotionToggles(reducedMotion);

// The floating visitor counter steps aside when the full numbers in the footer are on screen.
const visitorWidget = document.querySelector('[data-visitor-widget]');
const footerVisitors = document.querySelector('[data-footer-visitors]');
if (visitorWidget && footerVisitors) {
    new IntersectionObserver(([entry]) => {
        visitorWidget.classList.toggle('is-hidden', entry.isIntersecting || entry.boundingClientRect.top < 0);
    }).observe(footerVisitors);
    document.addEventListener('click', (event) => {
        if (!visitorWidget.contains(event.target)) visitorWidget.open = false;
    });
    visitorWidget.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || !visitorWidget.open) return;
        visitorWidget.open = false;
        visitorWidget.querySelector('summary').focus();
    });
}
