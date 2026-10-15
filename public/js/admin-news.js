(() => {
  document.querySelectorAll('[data-close-dialog]').forEach(button => button.addEventListener('click', () => button.closest('dialog').close()));
  const deleteDialog = document.querySelector('#delete-news');
  document.querySelectorAll('[data-delete-action]').forEach(button => button.addEventListener('click', () => {
    deleteDialog.querySelector('[data-delete-name]').textContent = button.dataset.deleteTitle;
    deleteDialog.querySelector('[data-delete-form]').action = button.dataset.deleteAction;
    deleteDialog.showModal();
  }));
  const form = document.querySelector('[data-news-form]');
  if (!form) return;
  const title = form.querySelector('#title');
  const count = form.querySelector('#title-counter');
  const input = form.querySelector('#image');
  const zone = form.querySelector('[data-drop-zone]');
  const card = form.querySelector('[data-image-preview]');
  const image = card.querySelector('[data-image]');
  const remove = card.querySelector('[data-remove-image]');
  const fileName = card.querySelector('[data-file-name]');
  const fileInfo = card.querySelector('[data-file-info]');
  const error = form.querySelector('[data-file-error]');
  const status = form.querySelector('[data-file-status]');
  let objectUrl = null;
  const updateCount = () => { count.textContent = `${Array.from(title.value).length} / 120`; };
  title.addEventListener('input', updateCount);
  updateCount();
  function restore() {
    if (objectUrl) URL.revokeObjectURL(objectUrl);
    objectUrl = null;
    input.value = '';
    image.onload = image.onerror = null;
    if (card.dataset.currentSrc) image.src = card.dataset.currentSrc;
    else image.removeAttribute('src');
    card.hidden = !card.dataset.currentSrc;
    fileName.textContent = card.dataset.currentName;
    fileInfo.textContent = 'Current image · kept unless replaced';
    remove.hidden = true;
    status.classList.remove('is-success');
    status.textContent = card.dataset.currentSrc ? 'Your current image will remain until you save a replacement.' : 'Choose a JPG, PNG or WebP image, up to 10 MB.';
  }
  function reject(message) {
    restore();
    error.hidden = false;
    error.textContent = message;
    input.setAttribute('aria-invalid', 'true');
  }
  function selectImage() {
    const file = input.files[0];
    if (!file) return;
    error.hidden = true;
    input.removeAttribute('aria-invalid');
    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) return reject('Please select a JPG, PNG or WebP image.');
    if (file.size > 10 * 1024 * 1024) return reject('The image must not exceed 10 MB.');
    if (objectUrl) URL.revokeObjectURL(objectUrl);
    objectUrl = URL.createObjectURL(file);
    const selectedUrl = objectUrl;
    const size = file.size >= 1024 * 1024 ? `${(file.size / 1024 / 1024).toFixed(2)} MB` : `${Math.ceil(file.size / 1024)} KB`;
    fileName.textContent = file.name;
    fileInfo.textContent = size;
    image.onload = () => {
      if (objectUrl !== selectedUrl) return;
      fileInfo.textContent = `${size} · ${image.naturalWidth} × ${image.naturalHeight} px`;
      status.textContent = 'Image selected successfully. It will be uploaded when you save.';
      status.classList.add('is-success');
    };
    image.onerror = () => { if (objectUrl === selectedUrl) reject('This file could not be read as an image. Please select another.'); };
    image.src = objectUrl;
    card.hidden = false;
    remove.hidden = false;
  }
  form.querySelector('[data-browse]').addEventListener('click', () => input.click());
  input.addEventListener('change', selectImage);
  remove.addEventListener('click', () => { restore(); error.hidden = true; input.removeAttribute('aria-invalid'); form.querySelector('[data-browse]').focus(); });
  ['dragenter', 'dragover'].forEach(name => zone.addEventListener(name, event => { event.preventDefault(); zone.classList.add('is-dragging'); }));
  zone.addEventListener('dragleave', event => { if (!zone.contains(event.relatedTarget)) zone.classList.remove('is-dragging'); });
  zone.addEventListener('drop', event => {
    event.preventDefault(); zone.classList.remove('is-dragging');
    if (event.dataTransfer.files.length !== 1) return reject('Please drop one image at a time.');
    input.files = event.dataTransfer.files;
    selectImage();
  });
  form.querySelector('[data-preview-news]').addEventListener('click', () => {
    const dialog = document.querySelector('#news-preview');
    dialog.querySelector('[data-preview-title]').textContent = title.value.trim() || 'Your news headline';
    const source = dialog.querySelector('[data-preview-source]');
    source.textContent = form.querySelector('#source').value.trim();
    source.hidden = !source.textContent;
    dialog.querySelector('[data-preview-date]').textContent = form.querySelector('#news_date').value || 'News date';
    const previewImage = dialog.querySelector('[data-preview-image]');
    previewImage.hidden = card.hidden;
    if (!card.hidden) previewImage.src = image.src;
    else previewImage.removeAttribute('src');
    const link = dialog.querySelector('[data-preview-link]');
    link.hidden = true;
    link.removeAttribute('href');
    try {
      const url = new URL(form.querySelector('#url').value);
      if (['http:', 'https:'].includes(url.protocol)) { link.href = url.href; link.hidden = false; }
    } catch (_) {}
    dialog.showModal();
  });
  document.querySelector('[data-error-summary]')?.focus();
  window.addEventListener('pagehide', () => { if (objectUrl) URL.revokeObjectURL(objectUrl); });
})();
