// Sidebar admin (mobile)
const sidebar = document.querySelector('[data-admin-sidebar]');
const overlay = document.querySelector('[data-admin-overlay]');
const sidebarToggle = document.querySelector('[data-admin-toggle]');

function setSidebar(open) {
    if (!sidebar) return;
    sidebar.classList.toggle('-translate-x-full', !open);
    overlay?.classList.toggle('hidden', !open);
}

if (sidebarToggle) {
    sidebarToggle.addEventListener('click', () => {
        setSidebar(sidebar.classList.contains('-translate-x-full'));
    });
}

overlay?.addEventListener('click', () => setSidebar(false));

// Konfirmasi sebelum menghapus data
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        const message = form.dataset.confirm || 'Yakin ingin menghapus data ini?';
        if (!window.confirm(message)) {
            event.preventDefault();
        }
    });
});

// Repeater dinamis (baris input bisa ditambah/dihapus)
document.querySelectorAll('[data-repeater]').forEach((repeater) => {
    const template = repeater.querySelector('template[data-repeater-template]');
    const items = repeater.querySelector('[data-repeater-items]');
    let index = items ? items.children.length : 0;

    repeater.querySelector('[data-repeater-add]')?.addEventListener('click', () => {
        if (!template || !items) return;

        const html = template.innerHTML.replaceAll('__INDEX__', String(index));
        index += 1;

        const holder = document.createElement('div');
        holder.innerHTML = html.trim();
        const node = holder.firstElementChild;
        if (node) {
            items.appendChild(node);
        }
    });

    repeater.addEventListener('click', (event) => {
        const remove = event.target.closest('[data-repeater-remove]');
        if (remove) {
            event.preventDefault();
            remove.closest('[data-repeater-item]')?.remove();
        }
    });
});

// Dropdown kategori dengan opsi input manual ("Lainnya")
document.querySelectorAll('[data-category-select]').forEach((select) => {
    const wrapper = select.closest('label') ?? select.parentElement;
    const input = wrapper?.querySelector('[data-category-input]');
    if (!input) return;

    const sync = (initial) => {
        if (select.value === '__other') {
            input.classList.remove('hidden');
            if (!initial) {
                input.value = '';
                input.focus();
            }
        } else {
            input.classList.add('hidden');
            input.value = select.value;
        }
    };

    select.addEventListener('change', () => sync(false));
    sync(true);
});
