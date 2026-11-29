function resetPasswordFields(form) {
    form.querySelectorAll('[data-password-input]').forEach(input => {
        input.value = '';
        input.type = 'password';
    });

    form.querySelectorAll('[data-password-toggle]').forEach(toggle => {
        toggle.setAttribute('aria-pressed', 'false');
        toggle.setAttribute('aria-label', 'Tampilkan kata sandi');
        toggle.querySelector('[data-password-eye]').hidden = false;
        toggle.querySelector('[data-password-eye-off]').hidden = true;
    });
}

document.addEventListener('click', event => {
    if (!(event.target instanceof Element)) {
        return;
    }

    const passwordToggle = event.target.closest('[data-password-toggle]');
    if (passwordToggle) {
        const input = document.getElementById(passwordToggle.getAttribute('aria-controls'));
        if (!input) return;

        const visible = input.type === 'password';
        input.type = visible ? 'text' : 'password';
        passwordToggle.setAttribute('aria-pressed', String(visible));
        passwordToggle.setAttribute('aria-label', visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        passwordToggle.querySelector('[data-password-eye]').hidden = visible;
        passwordToggle.querySelector('[data-password-eye-off]').hidden = !visible;
        return;
    }

    const openButton = event.target.closest('[data-dialog-open]');
    if (openButton) {
        const dialog = document.getElementById(openButton.dataset.dialogOpen);
        const form = dialog?.querySelector('[data-record-form]');

        if (form) {
            resetPasswordFields(form);
            const methodOverride = form.querySelector('[data-method-override]');
            const recordId = form.querySelector('[name="_editing_id"]');
            const title = dialog.querySelector('[data-form-title]');
            const submit = dialog.querySelector('[data-form-submit]');

            if (openButton.dataset.dialogMode === 'edit') {
                form.action = openButton.dataset.action;
                if (methodOverride) methodOverride.value = 'PUT';
                if (recordId) recordId.value = openButton.dataset.recordId;
                form.querySelectorAll('[data-edit-optional]').forEach(field => {
                    field.required = false;
                    field.placeholder = 'Kosongkan jika tidak diubah';
                });
                form.querySelectorAll('[data-readonly-on-edit]').forEach(field => {
                    field.readOnly = true;
                });
                form.querySelectorAll('[data-record-field]').forEach(field => {
                    const [fieldKey, optionKey] = field.dataset.recordField.split('.');
                    const dataKey = fieldKey.replace(/_([a-z])/g, (_, letter) => letter.toUpperCase());
                    let value = openButton.dataset[dataKey] ?? '';

                    if (optionKey) {
                        value = JSON.parse(value || '{}')[optionKey] ?? '';
                    } else if (field.type === 'checkbox' && typeof value === 'string' && value.startsWith('[')) {
                        value = JSON.parse(value);
                    }

                    if (field.type === 'checkbox') {
                        field.checked = Array.isArray(value)
                            ? value.includes(field.value)
                            : value === true || value === 'true' || value === '1';
                    } else if (field.type !== 'file') {
                        field.value = value;
                    }
                });
                if (title) title.textContent = dialog.dataset.editTitle;
                if (submit) submit.textContent = dialog.dataset.editSubmit;
            } else {
                form.reset();
                form.action = form.dataset.createAction;
                if (methodOverride) methodOverride.value = '';
                if (recordId) recordId.value = '';
                form.querySelectorAll('[data-edit-optional]').forEach(field => {
                    field.required = true;
                    field.placeholder = 'Minimal 4 karakter';
                });
                form.querySelectorAll('[data-readonly-on-edit]').forEach(field => {
                    field.readOnly = false;
                });
                if (title) title.textContent = dialog.dataset.createTitle;
                if (submit) submit.textContent = dialog.dataset.createSubmit;
            }
        }

        const imagePreview = dialog?.querySelector('[data-question-image-preview]');
        if (imagePreview) {
            const image = imagePreview.querySelector('[data-question-image]');
            const imageUrl = openButton.dataset.dialogMode === 'edit' ? openButton.dataset.imageUrl : '';
            imagePreview.hidden = !imageUrl;
            image.src = imageUrl || '';
            if (imageUrl) image.alt = openButton.dataset.imageCaption || 'Gambar soal saat ini';
        }

        dialog?.showModal();
        return;
    }

    const closeButton = event.target.closest('[data-dialog-close]');
    if (closeButton) {
        closeButton.closest('dialog')?.close();
        return;
    }

    if (event.target.matches('dialog[data-create-dialog]')) {
        event.target.close();
    }
});

document.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
        document.querySelector('dialog[open]')?.close();
    }
});

document.querySelectorAll('dialog[data-create-dialog][data-open-on-load="true"]').forEach(dialog => {
    dialog.showModal();
});
