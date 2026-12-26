const dialog = document.getElementById('site-search');

if (dialog) {
    const form = dialog.querySelector('form');
    const input = dialog.querySelector('input[type="search"]');
    const results = dialog.querySelector('[data-search-results]');
    const hint = dialog.querySelector('[data-search-hint]');
    const defaultHint = hint.textContent;
    let timer;
    let request;

    const open = () => {
        if (dialog.open) return;
        dialog.showModal();
        input.select();
    };

    const showHint = (text) => {
        results.replaceChildren();
        hint.textContent = text;
        hint.hidden = false;
    };

    // Titles come from the database, so they are only ever written as text.
    const render = (groups) => {
        hint.hidden = true;
        results.replaceChildren(...groups.map((group) => {
            const section = document.createElement('section');
            const heading = document.createElement('h3');
            const list = document.createElement('ul');
            heading.textContent = group.label;
            group.items.forEach((item) => {
                const row = document.createElement('li');
                const link = document.createElement('a');
                const title = document.createElement('strong');
                link.href = item.url;
                title.textContent = item.title;
                link.append(title);
                if (item.meta) {
                    const meta = document.createElement('small');
                    meta.textContent = item.meta;
                    link.append(meta);
                }
                row.append(link);
                list.append(row);
            });
            section.append(heading, list);
            return section;
        }));
    };

    const suggest = async (term) => {
        request?.abort();
        request = new AbortController();
        try {
            const url = new URL(form.dataset.suggestUrl);
            url.searchParams.set('q', term);
            const response = await fetch(url, { headers: { Accept: 'application/json' }, signal: request.signal });
            if (!response.ok) throw new Error(`Search responded with ${response.status}`);
            const { groups } = await response.json();
            if (groups.length) render(groups);
            else showHint(`Tidak ada hasil untuk “${term}”. Coba kata yang lebih umum.`);
        } catch (error) {
            if (error.name !== 'AbortError') showHint('Saran belum bisa dimuat. Tekan Cari untuk melihat hasil lengkap.');
        }
    };

    input.addEventListener('input', () => {
        clearTimeout(timer);
        const term = input.value.trim();
        if (term.length < 2) {
            request?.abort();
            showHint(defaultHint);
            return;
        }
        timer = setTimeout(() => suggest(term), 250);
    });

    // Browsers use the first Escape to clear a search field; here it should close the dialog.
    input.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        event.preventDefault();
        dialog.close();
    });
    document.querySelectorAll('[data-search-open]').forEach((link) => link.addEventListener('click', (event) => {
        if (event.ctrlKey || event.metaKey || event.shiftKey) return;
        event.preventDefault();
        open();
    }));
    dialog.querySelector('[data-search-close]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    });
    document.addEventListener('keydown', (event) => {
        const typing = event.target.closest?.('input, textarea, select, [contenteditable]');
        if ((event.key === '/' && !typing) || (event.key.toLowerCase() === 'k' && (event.ctrlKey || event.metaKey))) {
            event.preventDefault();
            open();
        }
    });
}
