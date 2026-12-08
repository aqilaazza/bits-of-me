// Menu mobile
const toggle = document.querySelector('[data-menu-toggle]');
const menu = document.querySelector('[data-menu]');

function setMenu(open) {
    menu.classList.toggle('hidden', !open);
    menu.classList.toggle('flex', open);
    toggle.setAttribute('aria-expanded', String(open));
}

if (toggle && menu) {
    toggle.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));
    menu.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setMenu(false)));
}

// Filter kategori proyek
const filters = document.querySelectorAll('[data-filter]');

filters.forEach((button) => {
    button.addEventListener('click', () => {
        const category = button.dataset.filter;

        filters.forEach((item) => item.setAttribute('aria-pressed', String(item === button)));

        document.querySelectorAll('[data-category]').forEach((card) => {
            card.classList.toggle('hidden', category !== 'all' && card.dataset.category !== category);
        });
    });
});