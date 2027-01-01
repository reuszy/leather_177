import { Carousel } from 'bootstrap';

// Galeri foto di halaman detail produk. Dibuat manual (tanpa putar otomatis) agar swipe langsung aktif.
document.querySelectorAll('[data-gallery]').forEach((gallery) => {
    const element = gallery.querySelector('.carousel');
    const strip = gallery.querySelector('.gallery-thumbs');
    const thumbs = [...strip.children];
    const current = gallery.querySelector('[data-gallery-current]');

    Carousel.getOrCreateInstance(element, { interval: false, ride: false, touch: true });

    element.addEventListener('slide.bs.carousel', ({ to }) => {
        current.textContent = to + 1;
        thumbs.forEach((thumb, index) => {
            thumb.classList.toggle('active', index === to);
            thumb.toggleAttribute('aria-current', index === to);
        });
        // Geser deretan thumbnail saja, bukan seluruh halaman
        const active = thumbs[to];
        strip.scrollTo({ left: active.offsetLeft - (strip.clientWidth - active.clientWidth) / 2, behavior: 'smooth' });
    });
});
