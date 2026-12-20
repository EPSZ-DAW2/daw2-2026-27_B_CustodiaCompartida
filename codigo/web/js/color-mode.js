(() => {
    'use strict';
    localStorage.removeItem('theme');
    document.documentElement.setAttribute('data-bs-theme', 'light');
})();