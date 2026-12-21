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
        status.textContent = 'Mengambil metadata dari Buku Indonesia API...';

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
                ? 'Metadata terisi dari Buku Indonesia API. Periksa kembali sebelum menyimpan.'
                : 'Metadata terisi. Kategori API belum ada di daftar, pilih kategori yang paling sesuai.';
        } catch (error) {
            status.textContent = error.message || 'API tidak terjangkau. Form tetap bisa diisi manual.';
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
