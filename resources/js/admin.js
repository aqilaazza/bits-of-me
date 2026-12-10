import Cropper from 'cropperjs';
import 'cropperjs/dist/cropper.css';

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

// Review & crop gambar sebelum upload
const cropModal = document.querySelector('[data-image-crop-modal]');

if (cropModal) {
    const cropImage = cropModal.querySelector('[data-image-crop-image]');
    const cropTitle = cropModal.querySelector('[data-image-crop-title]');
    const cropFrame = cropModal.querySelector('[data-image-crop-frame]');
    const zoomInput = cropModal.querySelector('[data-image-crop-zoom]');
    const applyButton = cropModal.querySelector('[data-image-crop-apply]');
    const cancelButton = cropModal.querySelector('[data-image-crop-cancel]');
    const closeButton = cropModal.querySelector('[data-image-crop-close]');
    const resetButton = cropModal.querySelector('[data-image-crop-reset]');

    let cropper = null;
    let activeField = null;
    let activeInput = null;
    let activePreview = null;
    let activeOrigin = null;
    let sourceObjectUrl = null;
    let session = 0;

    const aspectRatio = (value) => {
        if (!value) return NaN;

        if (value.includes('/')) {
            const [width, height] = value.split('/').map(Number);

            if (!width || !height) return NaN;

            return width / height;
        }

        return Number(value);
    };

    const cleanup = () => {
        session += 1;

        if (cropper) {
            cropper.destroy();
            cropper = null;
        }

        if (sourceObjectUrl) {
            URL.revokeObjectURL(sourceObjectUrl);
            sourceObjectUrl = null;
        }

        cropImage.onload = null;
        cropImage.onerror = null;
        cropImage.removeAttribute('src');
        activeField = null;
        activeInput = null;
        activePreview = null;
        activeOrigin = null;
        zoomInput.value = '1';
    };

    const closeModal = () => {
        if (cropModal.open) {
            cropModal.close();
        }

        cleanup();
    };

    const startCropper = () => {
        if (!activeField || !cropImage.naturalWidth) return;

        cropImage.onload = null;

        if (cropper) {
            cropper.destroy();
        }

        cropper = new Cropper(cropImage, {
            aspectRatio: aspectRatio(activeField.dataset.aspect),
            viewMode: 1,
            dragMode: 'move',
            autoCropArea: 1,
            background: false,
            responsive: true,
            checkOrientation: true,
            guides: true,
            center: true,
            cropBoxMovable: false,
            cropBoxResizable: false,
            toggleDragModeOnDblclick: false,
        });
    };

    const openCropper = (field, { file = null, src = null, origin = 'change' } = {}) => {
        cleanup();

        activeField = field;
        activeInput = field.querySelector('[data-image-crop-input]');
        activePreview = field.querySelector('[data-image-crop-preview]');
        activeOrigin = origin;

        if (file) {
            sourceObjectUrl = URL.createObjectURL(file);
        }

        const source = sourceObjectUrl || src;

        if (!source) {
            cleanup();
            return;
        }

        cropTitle.textContent = field.dataset.cropTitle || 'Sesuaikan gambar';
        cropFrame.textContent = field.dataset.frame ? `Rasio bingkai ${field.dataset.frame}` : '';
        zoomInput.value = '1';

        if (typeof cropModal.showModal === 'function') {
            if (!cropModal.open) {
                cropModal.showModal();
            }
        } else {
            cropModal.setAttribute('open', 'open');
        }

        cropImage.onload = startCropper;
        cropImage.onerror = () => {
            window.alert('Gambar tidak bisa dibuka di browser ini. Silakan gunakan JPG atau PNG.');
            closeModal();
        };
        cropImage.src = source;
    };

    const applyCrop = () => {
        if (!cropper || !activeField || !activeInput) return;

        const field = activeField;
        const input = activeInput;
        const preview = activePreview;
        const requestSession = session;
        let canvas = null;

        try {
            canvas = cropper.getCroppedCanvas({
                maxWidth: 1800,
                maxHeight: 1800,
                fillColor: '#ffffff',
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });
        } catch (error) {
            window.alert('Gambar ini tidak bisa diproses. Silakan pilih gambar lain.');
            return;
        }

        if (!canvas) return;

        canvas.toBlob((blob) => {
            if (!blob || requestSession !== session) return;

            const originalName = input.files?.[0]?.name || 'gambar';
            const baseName = originalName.replace(/\.[^.]+$/, '') || 'gambar';
            const file = new File([blob], `${baseName}-crop.jpg`, { type: 'image/jpeg' });

            try {
                const transfer = new DataTransfer();
                transfer.items.add(file);
                input.files = transfer.files;
            } catch (error) {
                window.alert('Browser ini tidak mendukung penggantian file otomatis.');
                return;
            }

            const previousPreviewUrl = field._committedPreviewUrl;
            const previewUrl = preview ? URL.createObjectURL(file) : null;

            field._committedFile = file;
            field._committedPreviewUrl = previewUrl;

            const shouldSubmit = field.dataset.autoSubmit === '1';

            closeModal();

            if (preview && previewUrl) {
                preview.src = previewUrl;
                field.querySelector('[data-image-crop-preview-wrap]')?.removeAttribute('hidden');
                field.querySelector('[data-image-crop-existing]')?.removeAttribute('hidden');

                if (previousPreviewUrl) {
                    URL.revokeObjectURL(previousPreviewUrl);
                }
            }

            if (shouldSubmit) {
                field.closest('form')?.requestSubmit();
            }
        }, 'image/jpeg', 0.88);
    };

    const restoreField = (field) => {
        if (!activeInput) return;

        try {
            if (field._committedFile) {
                const transfer = new DataTransfer();
                transfer.items.add(field._committedFile);
                activeInput.files = transfer.files;
            } else {
                activeInput.value = '';
            }
        } catch (error) {
            activeInput.value = '';
        }

        const preview = field.querySelector('[data-image-crop-preview]');
        const previewUrl = field._committedPreviewUrl || field._originalPreviewUrl;
        const previewWrap = field.querySelector('[data-image-crop-preview-wrap]');
        const existingButton = field.querySelector('[data-image-crop-existing]');

        if (!preview) return;

        if (previewUrl) {
            preview.src = previewUrl;
            previewWrap?.removeAttribute('hidden');
            existingButton?.removeAttribute('hidden');
        } else {
            preview.removeAttribute('src');
            previewWrap?.setAttribute('hidden', 'hidden');
            existingButton?.setAttribute('hidden', 'hidden');
        }
    };

    const cancelCrop = () => {
        if (activeOrigin === 'change' && activeField?.dataset.autoSubmit !== '1') {
            restoreField(activeField);
        }

        closeModal();
    };

    zoomInput.addEventListener('input', () => {
        if (cropper) {
            cropper.zoomTo(Number(zoomInput.value));
        }
    });

    cropModal.querySelectorAll('[data-image-crop-rotate]').forEach((button) => {
        button.addEventListener('click', () => {
            cropper?.rotate(Number(button.dataset.imageCropRotate));
        });
    });

    resetButton.addEventListener('click', () => {
        cropper?.reset();
        zoomInput.value = '1';
    });

    applyButton.addEventListener('click', applyCrop);
    cancelButton.addEventListener('click', cancelCrop);
    closeButton.addEventListener('click', cancelCrop);

    cropModal.addEventListener('cancel', (event) => {
        event.preventDefault();
        cancelCrop();
    });

    cropModal.addEventListener('close', cleanup);

    document.querySelectorAll('[data-image-crop-field]').forEach((field) => {
        const preview = field.querySelector('[data-image-crop-preview]');

        field._committedFile = null;
        field._committedPreviewUrl = null;
        field._originalPreviewUrl = preview?.getAttribute('src') || '';

        field.querySelector('[data-image-crop-input]')?.addEventListener('change', (event) => {
            const file = event.target.files?.[0];

            if (!file || !file.type.startsWith('image/')) {
                return;
            }

            openCropper(field, { file, origin: 'change' });
        });

        field.querySelector('[data-image-crop-existing]')?.addEventListener('click', () => {
            const button = field.querySelector('[data-image-crop-existing]');
            const src = preview?.getAttribute('src') || button?.dataset.imageCropSrc;

            if (!src) return;

            openCropper(field, { src, origin: 'existing' });
        });
    });
}
