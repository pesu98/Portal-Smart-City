(() => {
  document.querySelectorAll('[data-add-row]').forEach(button => {
    button.addEventListener('click', () => {
      const group = button.dataset.addRow;
      const container = document.querySelector(`[data-repeat-group="${group}"]`);
      const template = document.querySelector(`template[data-row-template="${group}"]`);
      if (!container || !template) return;
      const nextIndex = Math.max(-1, ...Array.from(container.querySelectorAll('[name]'), field => {
        const match = field.name.match(new RegExp(`^${group}\\[(\\d+)\\]`));
        return match ? Number(match[1]) : -1;
      })) + 1;
      const row = template.content.cloneNode(true);
      row.querySelectorAll('[name]').forEach(field => { field.name = field.name.replaceAll('__INDEX__', String(nextIndex)); });
      row.querySelectorAll('label[for]').forEach(label => { label.htmlFor = label.htmlFor.replaceAll('__INDEX__', String(nextIndex)); });
      container.append(row);
      container.lastElementChild?.querySelector('input, textarea')?.focus();
    });
  });

  document.addEventListener('click', event => {
    const button = event.target.closest('[data-remove-row]');
    if (!button) return;
    const container = button.closest('[data-repeat-group]');
    const row = button.closest('.initiative-repeat-row');
    if (!container || !row) return;
    if (container.querySelectorAll('.initiative-repeat-row').length > 1) row.remove();
    else row.querySelectorAll('input, textarea').forEach(field => { field.value = ''; });
  });

  const objectUrls = [];
  const setupImagePreview = (inputSelector, previewSelector, imageSelector, nameSelector, removeName) => {
    const input = document.querySelector(inputSelector);
    const preview = document.querySelector(previewSelector);
    const image = document.querySelector(imageSelector);
    const name = document.querySelector(nameSelector);
    if (!input || !preview || !image || !name) return;

    input.addEventListener('change', () => {
      const file = input.files?.[0];
      if (!file) return;
      const objectUrl = URL.createObjectURL(file);
      objectUrls.push(objectUrl);
      image.src = objectUrl;
      name.textContent = file.name;
      preview.hidden = false;
      const removeExisting = preview.querySelector(`input[name="${removeName}"]`);
      if (removeExisting) removeExisting.checked = false;
    });
  };

  setupImagePreview('#image', '[data-initiative-image-preview]', '[data-initiative-image]', '[data-initiative-image-name]', 'remove_image');
  setupImagePreview('#header_image', '[data-initiative-header-preview]', '[data-initiative-header-image]', '[data-initiative-header-name]', 'remove_header_image');
  window.addEventListener('pagehide', () => objectUrls.forEach(url => URL.revokeObjectURL(url)));
})();
