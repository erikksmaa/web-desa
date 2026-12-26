const gallery = document.querySelector('[data-lightbox]');
const links = gallery ? [...gallery.querySelectorAll('figure > a')] : [];

if (links.length) {
    const dialog = document.createElement('dialog');
    dialog.className = 'public-lightbox';
    dialog.setAttribute('aria-label', 'Foto ukuran penuh');
    dialog.innerHTML = `
        <figure><img alt=""><figcaption></figcaption></figure>
        <button type="button" class="public-motion-toggle" data-step="-1" aria-label="Foto sebelumnya"><svg class="admin-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m15 5-7 7 7 7"/></svg></button>
        <button type="button" class="public-motion-toggle" data-step="1" aria-label="Foto berikutnya"><svg class="admin-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg></button>
        <button type="button" class="public-motion-toggle" data-close aria-label="Tutup foto"><svg class="admin-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button>`;
    document.body.append(dialog);

    const image = dialog.querySelector('img');
    const caption = dialog.querySelector('figcaption');
    let current = 0;

    const show = (index) => {
        current = (index + links.length) % links.length;
        const thumbnail = links[current].querySelector('img');
        image.src = links[current].href;
        image.alt = thumbnail.alt;
        caption.textContent = links[current].parentElement.querySelector('figcaption')?.textContent ?? thumbnail.alt;
    };

    links.forEach((link, index) => link.addEventListener('click', (event) => {
        if (event.ctrlKey || event.metaKey || event.shiftKey) return;
        event.preventDefault();
        show(index);
        dialog.showModal();
    }));
    dialog.querySelectorAll('[data-step]').forEach((button) => {
        button.hidden = links.length < 2;
        button.addEventListener('click', () => show(current + Number(button.dataset.step)));
    });
    dialog.querySelector('[data-close]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    });
    dialog.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') show(current - 1);
        if (event.key === 'ArrowRight') show(current + 1);
    });
}
