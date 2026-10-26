(() => {
    const tools = document.querySelector('[data-article-tools]');
    if (!tools || tools.dataset.ready) return;
    tools.dataset.ready = 'true';
    tools.hidden = false;
    const url = tools.dataset.url;
    const status = tools.querySelector('[role="status"]');
    const copy = async () => {
        try {
            if (!navigator.clipboard?.writeText) throw new Error('Clipboard unavailable');
            await navigator.clipboard.writeText(url);
            status.textContent = 'Link copied.';
        } catch (_) {
            const fallback = tools.querySelector('.news-copy-fallback');
            fallback.hidden = false;
            fallback.querySelector('input').focus();
            fallback.querySelector('input').select();
            status.textContent = 'Select and copy the article link below.';
        }
    };
    tools.querySelector('[data-copy]').addEventListener('click', copy);
    tools.querySelector('[data-print]').addEventListener('click', () => window.print());
    const share = tools.querySelector('[data-share]');
    if (navigator.share) {
        share.hidden = false;
        share.addEventListener('click', async () => {
            try { await navigator.share({title: tools.dataset.title, url}); }
            catch (error) { if (error.name !== 'AbortError') await copy(); }
        });
    }
})();
