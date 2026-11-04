import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

// Konfirmasi sebelum menghapus data (form dengan atribut data-confirm)
document.addEventListener('submit', (event) => {
    const form = event.target;
    const message = form.dataset.confirm;

    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});

// Pratinjau gambar sebelum diunggah
document.addEventListener('change', (event) => {
    const input = event.target;
    if (!input.matches('input[type="file"][data-preview]')) {
        return;
    }

    const preview = document.querySelector(input.dataset.preview);
    const file = input.files?.[0];
    if (preview && file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
    }
});
