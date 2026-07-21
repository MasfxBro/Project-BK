import './bootstrap';

import ApexCharts from 'apexcharts';
import Alpine from 'alpinejs';
import { createIcons } from 'lucide';
import Swal from 'sweetalert2';

window.ApexCharts = ApexCharts;
window.Alpine = Alpine;
window.Swal = Swal;
window.createLucideIcons = createIcons;

Alpine.start();
createIcons();

const showGlobalLoading = () => {
    const overlay = document.querySelector('[data-global-loading]');
    if (overlay) {
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
    }
};

const hideGlobalLoading = () => {
    const overlay = document.querySelector('[data-global-loading]');
    if (overlay) {
        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
    }
};

document.addEventListener('submit', (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement) || form.dataset.skipLoading === 'true') {
        return;
    }

    const submitButton = form.querySelector('button[type="submit"], button:not([type])');
    if (submitButton instanceof HTMLButtonElement) {
        submitButton.disabled = true;
        submitButton.dataset.originalText = submitButton.textContent?.trim() ?? '';
        submitButton.textContent = submitButton.dataset.loadingLabel ?? 'Memproses...';
    }

    showGlobalLoading();
});

document.addEventListener('click', (event) => {
    const link = event.target instanceof Element
        ? event.target.closest('a[data-loading-link="true"]')
        : null;

    if (link) {
        showGlobalLoading();
        window.setTimeout(hideGlobalLoading, 4000);
    }
});

window.addEventListener('pageshow', hideGlobalLoading);
