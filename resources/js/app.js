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

// Form kontak (validasi frontend saja; belum mengirim ke server)
const contactForm = document.querySelector('[data-contact-form]');

if (contactForm) {
    const status = contactForm.querySelector('[data-form-status]');
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    const setError = (field, message) => {
        const error = contactForm.querySelector(`[data-error-for="${field.name}"]`);
        field.setAttribute('aria-invalid', String(Boolean(message)));
        field.classList.toggle('border-red-700', Boolean(message));
        if (error) {
            error.textContent = message;
        }
    };

    const validate = (field) => {
        const value = field.value.trim();
        let message = '';

        if (field.required && !value) {
            message = 'This field is required.';
        } else if (field.type === 'email' && value && !emailPattern.test(value)) {
            message = 'Please enter a valid email address.';
        } else if (field.name === 'message' && value && value.length < 10) {
            message = 'Message should be at least 10 characters.';
        }

        setError(field, message);

        return message === '';
    };

    const fields = [...contactForm.querySelectorAll('input, textarea')];

    fields.forEach((field) => field.addEventListener('blur', () => validate(field)));

    contactForm.addEventListener('submit', (event) => {
        event.preventDefault();

        const valid = fields.map(validate).every(Boolean);

        if (!valid) {
            fields.find((field) => field.getAttribute('aria-invalid') === 'true')?.focus();
            status.textContent = '';
            return;
        }

        // TODO (tahap backend): kirim ke server dan simpan ke tabel contact_messages.
        status.textContent = 'Thank you! Your message is ready, but sending is not active yet.';
        contactForm.reset();
    });
}