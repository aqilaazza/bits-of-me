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

    contactForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        const valid = fields.map(validate).every(Boolean);

        if (!valid) {
            fields.find((field) => field.getAttribute('aria-invalid') === 'true')?.focus();
            status.textContent = '';
            return;
        }

        const token = contactForm.querySelector('input[name="_token"]')?.value ?? '';
        const submitButton = contactForm.querySelector('button[type="submit"]');

        if (submitButton) submitButton.disabled = true;
        status.textContent = '';

        try {
            const response = await fetch(contactForm.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': token,
                },
                body: new FormData(contactForm),
            });

            const payload = await response.json().catch(() => ({}));

            if (response.ok) {
                status.textContent = payload.message ?? 'Terima kasih! Pesan Anda sudah terkirim.';
                contactForm.reset();
                fields.forEach((field) => setError(field, ''));
            } else if (response.status === 422 && payload.errors) {
                Object.entries(payload.errors).forEach(([name, messages]) => {
                    const field = fields.find((item) => item.name === name);
                    if (field) setError(field, messages[0]);
                });
                status.textContent = 'Periksa kembali data Anda.';
            } else {
                status.textContent = 'Maaf, pesan gagal dikirim. Silakan coba lagi.';
            }
        } catch (error) {
            status.textContent = 'Maaf, terjadi kesalahan jaringan. Silakan coba lagi.';
        } finally {
            if (submitButton) submitButton.disabled = false;
        }
    });
}