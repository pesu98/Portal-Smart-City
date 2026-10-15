(() => {
    const password = document.querySelector('#login-password');
    const toggle = document.querySelector('[data-password-toggle]');
    if (!password || !toggle) return;
    const conceal = () => {
        password.type = 'password';
        toggle.setAttribute('aria-label', 'Show password');
        toggle.setAttribute('aria-pressed', 'false');
    };
    toggle.addEventListener('click', () => {
        const show = password.type === 'password';
        password.type = show ? 'text' : 'password';
        toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        toggle.setAttribute('aria-pressed', String(show));
    });
    window.addEventListener('pagehide', conceal);
})();
