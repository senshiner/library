document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

const lookupButton = document.querySelector('[data-isbn-lookup]');

if (lookupButton) {
    const status = document.querySelector('[data-isbn-status]');
    const isbnInput = document.querySelector('#isbn');

    const setValue = (selector, value) => {
        const field = document.querySelector(selector);
        if (field && value !== null && value !== undefined && value !== '') {
            field.value = value;
        }
    };

    lookupButton.addEventListener('click', async () => {
        const isbn = isbnInput?.value.trim();

        if (!isbn) {
            status.textContent = 'Isi ISBN terlebih dahulu.';
            status.classList.add('is-error');
            isbnInput?.focus();
            return;
        }

        lookupButton.disabled = true;
        status.classList.remove('is-error');
        status.textContent = 'Mengambil data buku...';

        try {
            const url = new URL(lookupButton.dataset.isbnLookup, window.location.origin);
            url.searchParams.set('isbn', isbn);

            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });
            const payload = await response.json().catch(() => ({}));

            if (!response.ok || !payload.book) {
                throw new Error(payload.message || 'Metadata ISBN tidak ditemukan.');
            }

            const book = payload.book;
            setValue('#title', book.title);
            setValue('#author', book.author);
            setValue('#isbn', book.isbn);
            setValue('#publisher', book.publisher);
            setValue('#published_year', book.published_year);
            setValue('#external_cover_url', book.cover_url);

            const category = document.querySelector('#category_id');
            const categoryNames = Array.isArray(book.categories) ? book.categories : [];
            let categoryMatched = false;

            if (category) {
                for (const option of category.options) {
                    if (categoryNames.includes(option.textContent.trim())) {
                        category.value = option.value;
                        categoryMatched = true;
                        break;
                    }
                }
            }

            status.textContent = categoryMatched
                ? 'Data terisi. Periksa sebelum menyimpan.'
                : 'Data terisi. Pilih kategori yang sesuai.';
        } catch (error) {
            status.textContent = error.message || 'Data tidak ditemukan. Isi manual saja.';
            status.classList.add('is-error');
        } finally {
            lookupButton.disabled = false;
        }
    });
}

const filterToggle = document.querySelector('[data-filter-toggle]');
const filterPanel = document.querySelector('#filter-panel');
if (filterToggle && filterPanel) {
    filterToggle.addEventListener('click', () => {
        const open = filterPanel.hidden;
        filterPanel.hidden = !open;
        filterToggle.setAttribute('aria-expanded', String(open));
    });
}

const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
if (!reduced) {
    document.addEventListener('pointerdown', (event) => {
        const target = event.target.closest('.btn,.chip,.mobile-nav a,.menu-item summary,.book-cover');
        if (!target) return;
        const rect = target.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const ripple = document.createElement('span');
        ripple.className = 'ripple';
        ripple.style.cssText = `width:${size}px;height:${size}px;left:${event.clientX-rect.left-size/2}px;top:${event.clientY-rect.top-size/2}px`;
        target.appendChild(ripple);
        setTimeout(() => ripple.remove(), 600);
    });
    const header = document.querySelector('.site-header');
    addEventListener('scroll', () => header?.classList.toggle('is-scrolled', scrollY > 24), { passive: true });
    const nav = document.querySelector('.mobile-nav');
    const active = nav?.querySelector('[aria-current="page"]');
    if (nav && active) {
        const indicator = document.createElement('span');
        indicator.className = 'nav-indicator';
        nav.prepend(indicator);
        const place = () => { indicator.style.left = active.offsetLeft + 'px'; indicator.style.width = active.offsetWidth + 'px'; };
        place(); addEventListener('resize', place);
    }
}
document.querySelectorAll('.book-cover img,.list-cover,.detail-cover img').forEach((img) => {
    if (img.complete && img.naturalWidth) img.classList.add('is-loaded');
    else img.addEventListener('load', () => img.classList.add('is-loaded'));
});
setTimeout(() => document.querySelectorAll('.flash').forEach((el) => el.remove()), 4200);
