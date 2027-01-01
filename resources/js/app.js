import * as bootstrap from 'bootstrap';
import './product-gallery';
import './product-photos';

window.bootstrap = bootstrap;

// Konfirmasi sebelum menghapus data (form dengan atribut data-confirm)
document.addEventListener('submit', (event) => {
    const form = event.target;
    const message = form.dataset.confirm;

    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});

// Pilihan urutan katalog langsung diterapkan saat diubah
document.addEventListener('change', (event) => {
    if (event.target.matches('select[data-autosubmit]')) {
        event.target.form.requestSubmit();
    }
});
