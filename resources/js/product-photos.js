// Form produk: pilih banyak foto, pratinjau, pilih foto utama, dan hapus foto.
const MAX_SIDE = 1600;
const KEEP_BELOW = 1024 * 1024;

// Foto besar (misalnya dari kamera HP) diperkecil dulu agar unggahan dan halaman katalog ringan
async function shrink(file) {
    try {
        const bitmap = await createImageBitmap(file);
        const scale = Math.min(1, MAX_SIDE / Math.max(bitmap.width, bitmap.height));
        if (scale === 1 && file.size <= KEEP_BELOW) {
            return file;
        }

        const canvas = document.createElement('canvas');
        canvas.width = Math.round(bitmap.width * scale);
        canvas.height = Math.round(bitmap.height * scale);
        const context = canvas.getContext('2d');
        context.fillStyle = '#fff'; // latar PNG transparan
        context.fillRect(0, 0, canvas.width, canvas.height);
        context.drawImage(bitmap, 0, 0, canvas.width, canvas.height);
        bitmap.close();

        const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.85));
        return blob && blob.size < file.size
            ? new File([blob], file.name.replace(/\.\w+$/, '') + '.jpg', { type: 'image/jpeg' })
            : file;
    } catch {
        return file; // bukan gambar yang dapat dibaca browser; biarkan divalidasi server
    }
}

document.querySelectorAll('[data-product-photos]').forEach((root) => {
    const input = root.querySelector('input[type="file"]');
    const grid = root.querySelector('[data-photo-grid]');
    const template = root.querySelector('template');
    const notice = root.querySelector('[data-photo-notice]');
    const submit = root.closest('form').querySelector('[type="submit"]');
    const max = Number(root.dataset.max);
    let photos = []; // foto baru: { file, tile }

    const removeBoxes = () => [...grid.querySelectorAll('[name="remove_images[]"]')];
    const total = () => removeBoxes().filter((box) => !box.checked).length + photos.length;

    function refresh() {
        const transfer = new DataTransfer();
        photos.forEach(({ file, tile }, index) => {
            transfer.items.add(file);
            tile.querySelector('[name="cover"]').value = `new-${index}`;
        });
        input.files = transfer.files;

        // Foto yang akan dihapus tidak dapat menjadi foto utama
        removeBoxes().forEach((box) => {
            const radio = box.closest('.photo-tile').querySelector('[name="cover"]');
            radio.disabled = box.checked;
            if (box.checked) {
                radio.checked = false;
            }
        });
        if (!grid.querySelector('[name="cover"]:checked')) {
            const first = grid.querySelector('[name="cover"]:not(:disabled)');
            if (first) {
                first.checked = true;
            }
        }
    }

    function addPhoto(file) {
        const tile = template.content.firstElementChild.cloneNode(true);
        const image = tile.querySelector('img');
        const photo = { file, tile };
        image.src = URL.createObjectURL(file);
        tile.querySelector('[data-photo-remove]').addEventListener('click', () => {
            URL.revokeObjectURL(image.src);
            tile.remove();
            photos = photos.filter((item) => item !== photo);
            notice.textContent = '';
            refresh();
        });
        photos.push(photo);
        grid.append(tile);
    }

    input.addEventListener('change', async () => {
        const picked = [...input.files];
        const accepted = picked.slice(0, Math.max(0, max - total()));
        notice.textContent = accepted.length < picked.length
            ? `Foto produk maksimal ${max} per produk. ${picked.length - accepted.length} foto tidak ditambahkan.`
            : '';

        input.disabled = submit.disabled = true;
        try {
            for (const file of accepted) {
                addPhoto(await shrink(file));
            }
        } finally {
            input.disabled = submit.disabled = false;
            refresh();
        }
    });

    grid.addEventListener('change', (event) => {
        if (!event.target.matches('[name="remove_images[]"]')) {
            return;
        }
        if (total() > max) {
            event.target.checked = true; // batal hapus akan melebihi batas
            notice.textContent = `Foto produk maksimal ${max} per produk.`;
        }
        refresh();
    });

    refresh();
});
