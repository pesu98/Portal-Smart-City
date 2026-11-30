(() => {
    const form = document.querySelector('.achievement-editor form');
    if (!form) return;

    const fileInput = form.querySelector('#photos');
    const countHint = form.querySelector('[data-photo-count]');
    const removeChecks = [...form.querySelectorAll('input[name="remove_photos[]"]')];
    const existingCount = removeChecks.length;

    function updatePhotoCount() {
        const removed = removeChecks.filter(input => input.checked).length;
        const remaining = existingCount - removed;
        const selected = fileInput.files.length;
        const total = remaining + selected;
        countHint.textContent = `${remaining} existing + ${selected} selected = ${total} of 8 images.`;
        countHint.classList.toggle('is-error', total > 8);
        fileInput.setCustomValidity(total > 8 ? 'Remove an existing image or choose fewer files. The maximum is 8 images.' : '');
    }

    fileInput.addEventListener('change', updatePhotoCount);
    removeChecks.forEach(input => input.addEventListener('change', updatePhotoCount));
    form.addEventListener('submit', event => {
        updatePhotoCount();
        if (!fileInput.checkValidity()) {
            event.preventDefault();
            fileInput.reportValidity();
        }
    });
    document.querySelector('[data-error-summary]')?.focus();
    updatePhotoCount();
})();
