// Images referenced from Blade with Vite::asset().
import.meta.glob('../images/*.png', { eager: true, query: '?url' });

// Only the Bootstrap plugins used by public pages.
import 'bootstrap/js/dist/carousel';
import 'bootstrap/js/dist/collapse';
import 'bootstrap/js/dist/dropdown';
