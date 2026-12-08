import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// Public and internal theme toggle. The selected theme is shared across pages.
const themeKey = 'simrs-theme';

function applyTheme(theme) {
    const isDark = theme === 'dark';
    document.documentElement.classList.toggle('dark', isDark);
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
        button.setAttribute('title', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
        button.setAttribute('aria-pressed', String(isDark));
    });
}

try {
    applyTheme(localStorage.getItem(themeKey) === 'dark' ? 'dark' : 'light');
} catch (error) {
    applyTheme('light');
}

document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-theme-toggle]');
    if (!button) return;

    const nextTheme = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
    applyTheme(nextTheme);
    try {
        localStorage.setItem(themeKey, nextTheme);
    } catch (error) {
        // Theme still works for the current page if storage is unavailable.
    }
});
