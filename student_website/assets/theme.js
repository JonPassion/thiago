(function () {
    'use strict';

    const STORAGE_KEY = 'portal-theme';

    function getScriptBase() {
        const script = document.currentScript;
        if (script && script.src) {
            return script.src.replace(/assets\/theme\.js.*$/, '');
        }
        return '';
    }

    function loadStylesheet() {
        if (document.getElementById('portal-theme-css')) {
            return;
        }
        const link = document.createElement('link');
        link.id = 'portal-theme-css';
        link.rel = 'stylesheet';
        link.href = getScriptBase() + 'assets/theme.css';
        document.head.appendChild(link);
    }

    function getPreferredTheme() {
        return localStorage.getItem(STORAGE_KEY) || 'light';
    }

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem(STORAGE_KEY, theme);
        const btn = document.getElementById('portal-theme-toggle');
        if (btn) {
            const isDark = theme === 'dark';
            btn.innerHTML = isDark
                ? '<i class="fa-solid fa-sun"></i><span>Light</span>'
                : '<i class="fa-solid fa-moon"></i><span>Dark</span>';
            btn.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
            btn.title = isDark ? 'Light mode' : 'Dark mode';
        }
    }

    function toggleTheme() {
        applyTheme(getPreferredTheme() === 'dark' ? 'light' : 'dark');
    }

    function mountToggle() {
        if (document.getElementById('portal-theme-toggle')) {
            return;
        }

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.id = 'portal-theme-toggle';
        btn.className = 'theme-toggle-btn';
        btn.addEventListener('click', toggleTheme);

        document.body.appendChild(btn);

        const topbar = document.querySelector('.topbar, .header');
        if (topbar) {
            topbar.style.paddingRight = '120px';
        }
    }

    loadStylesheet();
    applyTheme(getPreferredTheme());

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', mountToggle);
    } else {
        mountToggle();
    }
})();
