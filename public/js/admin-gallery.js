(() => {
  document.querySelector('[data-gallery-errors]')?.focus();
  const filters = document.querySelector('[data-gallery-filters]');
  filters?.querySelectorAll('select').forEach(select => select.addEventListener('change', () => filters.requestSubmit()));
  document.querySelectorAll('[data-counter-for]').forEach(counter => {
    const input = document.getElementById(counter.dataset.counterFor);
    const update = () => counter.textContent = Array.from(input.value).length + ' / ' + input.maxLength;
    input.addEventListener('input', update); update();
  });
  document.querySelectorAll('[data-gallery-browse]').forEach(button => button.addEventListener('click', () => document.getElementById(button.dataset.galleryBrowse).click()));
  document.querySelectorAll('[data-gallery-drop]').forEach(zone => {
    const input = document.getElementById(zone.dataset.galleryInput);
    ['dragenter', 'dragover'].forEach(type => zone.addEventListener(type, e => { e.preventDefault(); zone.classList.add('is-dragging'); }));
    zone.addEventListener('dragleave', e => { if (!zone.contains(e.relatedTarget)) zone.classList.remove('is-dragging'); });
    zone.addEventListener('drop', e => {
      e.preventDefault(); zone.classList.remove('is-dragging');
      if (input.disabled) return;
      if (!input.multiple && e.dataTransfer.files.length !== 1) { showError(input.form, 'Please select one cover image.'); return; }
      input.files = e.dataTransfer.files;
      input.dispatchEvent(new Event('change', { bubbles: true }));
    });
  });
  function showError(form, message) {
    const error = form.querySelector('[data-gallery-upload-error]');
    error.textContent = message; error.hidden = !message;
  }
  function validate(files) {
    if (files.some(f => !['image/jpeg', 'image/png', 'image/webp'].includes(f.type))) return 'Use JPG, PNG or WebP images.';
    if (files.some(f => f.size > 10 * 1024 * 1024)) return 'Each image must not exceed 10 MB.';

    if (files.reduce((sum,f) => sum + f.size, 0) > 30 * 1024 * 1024) return 'Select up to 30 MB in one batch.';
    return '';
  }
  const coverForm = document.querySelector('[data-gallery-album-form]');
  if (coverForm) {
    const input = coverForm.querySelector('#cover_image');
    const preview = coverForm.querySelector('[data-gallery-cover]');
    const label = coverForm.querySelector('[data-gallery-cover-name]');
    const originalName = label.textContent;
    const reset = coverForm.querySelector('[data-gallery-cover-reset]');
    let url;
    function restore() {
      if (url) URL.revokeObjectURL(url); url = null;
      input.value = ''; preview.src = preview.dataset.original; label.textContent = originalName; reset.hidden = true;
    }
    input.addEventListener('change', () => {
      const files = [...input.files]; const error = validate(files); showError(coverForm, error);
      if (error || !files.length) { restore(); return; }
      if (url) URL.revokeObjectURL(url);
      preview.src = url = URL.createObjectURL(files[0]); label.textContent = files[0].name + ' ? ' + (files[0].size / 1024 / 1024).toFixed(2) + ' MB'; reset.hidden = false;
      const remove = coverForm.querySelector('[name=remove_cover]'); if (remove) remove.checked = false;
    });
    reset.addEventListener('click', () => { restore(); showError(coverForm, ''); });
    window.addEventListener('pagehide', () => { if (url) URL.revokeObjectURL(url); });
  }
  const upload = document.querySelector('[data-gallery-upload-form]');
  if (upload) {
    const input = upload.querySelector('#gallery-files');
    const grid = upload.querySelector('[data-gallery-pending]');
    const actions = upload.querySelector('[data-gallery-upload-actions]');
    const remaining = Number(upload.dataset.galleryRemaining);
    const limit = Number(upload.dataset.galleryLimit);
    const validateUpload = files => files.length > remaining
      ? 'Each album can contain up to ' + limit + ' images. ' + (remaining ? 'You can add ' + remaining + ' more image(s).' : 'Delete an existing image before uploading another.')
      : validate(files);
    let urls = [];
    function render() {
      urls.forEach(url => URL.revokeObjectURL(url)); urls = []; grid.replaceChildren();
      const files = [...input.files]; const error = validateUpload(files); showError(upload, error);
      if (error) input.value = '';
      actions.hidden = !!error || !files.length;
      if (actions.hidden) return;
      upload.querySelector('[data-gallery-upload-count]').textContent = files.length + ' images ready to upload';
      files.forEach((file, index) => {
        const figure = document.createElement('figure'), img = document.createElement('img'), caption = document.createElement('figcaption'), remove = document.createElement('button');
        img.src = URL.createObjectURL(file); urls.push(img.src); img.alt = 'Preview: ' + file.name;
        caption.textContent = file.name + ' ? ' + (file.size / 1024 / 1024).toFixed(2) + ' MB';
        remove.type = 'button'; remove.textContent = 'Remove'; remove.setAttribute('aria-label', 'Remove ' + file.name);
        remove.addEventListener('click', () => { const transfer = new DataTransfer(); files.forEach((f,i) => { if (i !== index) transfer.items.add(f); }); input.files = transfer.files; render(); });
        figure.append(img, caption, remove); grid.append(figure);
      });
    }
    input.addEventListener('change', render);
    upload.addEventListener('submit', event => {
      const files = [...input.files];
      const error = validateUpload(files) || (!files.length ? 'Choose at least one image to upload.' : '');
      if (error) { event.preventDefault(); showError(upload, error); }
    });
    upload.querySelector('[data-gallery-upload-clear]').addEventListener('click', () => { input.value = ''; render(); });
    window.addEventListener('pagehide', () => urls.forEach(url => URL.revokeObjectURL(url)));
  }
  const albumDelete = document.querySelector('#gallery-delete-album');
  document.querySelectorAll('[data-gallery-delete]').forEach(button => button.addEventListener('click', () => {
    albumDelete.querySelector('[data-gallery-delete-title]').textContent = button.dataset.galleryTitle;
    albumDelete.querySelector('[data-gallery-delete-form]').action = button.dataset.galleryDelete;
    albumDelete.showModal();
  }));
  const orderForm = document.querySelector('[data-gallery-order-form]');
  if (!orderForm) return;
  const grid = orderForm.querySelector('[data-gallery-managed]');
  const selections = [...orderForm.querySelectorAll('[data-gallery-select]')];
  const selectAll = orderForm.querySelector('[data-gallery-select-all]');
  const deleteSelected = orderForm.querySelector('[data-gallery-delete-selected]');
  const dirtyNotice = document.querySelector('[data-gallery-dirty]');
  let dirty = false, dragged = null;
  function markDirty() { dirty = true; dirtyNotice.hidden = false; }
  orderForm.addEventListener('input', e => { if (e.target.name?.startsWith('images[')) markDirty(); });
  orderForm.addEventListener('submit', () => { dirty = false; });
  window.addEventListener('admin:session-ended', () => { dirty = false; });
  window.addEventListener('beforeunload', event => { if (dirty) { event.preventDefault(); event.returnValue = ''; } });
  function selectionChanged() {
    const checked = selections.filter(input => input.checked);
    orderForm.querySelector('[data-gallery-selection-count]').textContent = checked.length + ' selected';
    selectAll.checked = !!selections.length && checked.length === selections.length;
    selectAll.indeterminate = checked.length > 0 && checked.length < selections.length;
    deleteSelected.disabled = !checked.length;
    selections.forEach(input => input.closest('[data-image-id]').classList.toggle('is-selected', input.checked));
  }
  selectAll.addEventListener('change', () => { selections.forEach(input => input.checked = selectAll.checked); selectionChanged(); });
  selections.forEach(input => input.addEventListener('change', selectionChanged));
  function renumber() { [...grid.children].forEach((card,index) => card.querySelector('[data-gallery-order]').value = index + 1); markDirty(); }
  grid.querySelectorAll('[data-gallery-edit-caption]').forEach(button => button.addEventListener('click', () => {
    const caption = button.closest('[data-image-id]').querySelector('input[id^="caption-"]');
    caption.focus(); caption.select();
  }));
  const previewDialog = document.querySelector('#gallery-image-preview');
  grid.querySelectorAll('[data-gallery-preview-image]').forEach(button => button.addEventListener('click', () => {
    const card = button.closest('[data-image-id]');
    const caption = card.querySelector('input[id^="caption-"]').value.trim();
    const photo = previewDialog.querySelector('[data-gallery-preview-photo]');
    photo.src = card.querySelector('.gallery-managed-photo > img').src;
    photo.alt = caption || 'Album image preview';
    previewDialog.querySelector('[data-gallery-preview-caption]').textContent = caption;
    previewDialog.showModal();
  }));
  previewDialog.addEventListener('click', event => {
    if (event.target !== previewDialog) return;
    const box = previewDialog.getBoundingClientRect();
    if (event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom) previewDialog.close();
  });
  grid.querySelectorAll('.gallery-drag-handle').forEach(handle => {
    handle.addEventListener('keydown', event => {
      if (!['ArrowUp', 'ArrowDown'].includes(event.key)) return;
      event.preventDefault();
      const card = handle.closest('[data-image-id]');
      if (event.key === 'ArrowUp' && card.previousElementSibling) grid.insertBefore(card, card.previousElementSibling);
      else if (event.key === 'ArrowDown' && card.nextElementSibling) grid.insertBefore(card.nextElementSibling, card);
      else return;
      renumber(); handle.focus();
    });
    handle.addEventListener('dragstart', event => { dragged = handle.closest('[data-image-id]'); dragged.classList.add('is-dragging'); event.dataTransfer.effectAllowed = 'move'; event.dataTransfer.setData('text/plain', dragged.dataset.imageId); });
    handle.addEventListener('dragend', () => { dragged?.classList.remove('is-dragging'); dragged = null; });
  });
  grid.addEventListener('dragover', e => { if (dragged) { e.preventDefault(); e.dataTransfer.dropEffect = 'move'; } });
  grid.addEventListener('drop', e => {
    if (!dragged) return; e.preventDefault();
    const target = e.target.closest('[data-image-id]');
    if (!target || target === dragged) return;
    const children = [...grid.children];
    grid.insertBefore(dragged, children.indexOf(dragged) < children.indexOf(target) ? target.nextSibling : target);
    renumber();
  });
  const deleteDialog = document.querySelector('#gallery-delete-images');
  function confirmDelete(ids) {
    if (!ids.length) return;
    const container = deleteDialog.querySelector('[data-gallery-delete-ids]'); container.replaceChildren();
    ids.forEach(id => { const input = document.createElement('input'); input.type = 'hidden'; input.name = 'selected[]'; input.value = id; container.append(input); });
    deleteDialog.querySelector('[data-gallery-delete-message]').textContent = 'Delete ' + ids.length + ' selected image(s)? This cannot be undone.';
    deleteDialog.showModal();
  }
  deleteSelected.addEventListener('click', () => confirmDelete(selections.filter(input => input.checked).map(input => input.value)));
  orderForm.querySelectorAll('[data-gallery-delete-image]').forEach(button => button.addEventListener('click', () => confirmDelete([button.dataset.galleryDeleteImage])));
  selectionChanged();
})();
