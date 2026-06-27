import './bootstrap';

import Alpine from 'alpinejs';
import NProgress from 'nprogress';
import 'nprogress/nprogress.css';

window.Alpine = Alpine;

Alpine.start();

// NProgress Configuration
NProgress.configure({ showSpinner: false, speed: 400, minimum: 0.2 });

document.addEventListener('DOMContentLoaded', () => {
    NProgress.done();
});

document.addEventListener('click', (e) => {
    const target = e.target.closest('a');
    if (target && target.href && !target.href.startsWith('#') && !target.href.startsWith('javascript') && target.target !== '_blank' && target.host === window.location.host) {
        NProgress.start();
    }
});

document.addEventListener('submit', () => {
    NProgress.start();
});

window.addEventListener('pageshow', (e) => {
    if (e.persisted) {
        NProgress.done();
    }
});
