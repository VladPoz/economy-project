import './bootstrap';

import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import { builderApp } from './builder';

window.Alpine = Alpine;
window.Chart = Chart;

window.finChartTheme = function () {
    const styles = getComputedStyle(document.documentElement);
    const token = (name, fallback) => {
        const value = styles.getPropertyValue(name).trim();

        return value || fallback;
    };

    const lang = document.documentElement.lang || 'kk';
    const numberLocale = lang === 'en' ? 'en-US' : (lang === 'ru' ? 'ru-RU' : 'kk-KZ');
    let formatter;

    try {
        formatter = new Intl.NumberFormat(numberLocale, { maximumFractionDigits: 0 });
    } catch (error) {
        formatter = new Intl.NumberFormat('en-US', { maximumFractionDigits: 0 });
    }

    return {
        accent: token('--color-accent-500', '#2f7d68'),
        accentHover: token('--color-accent-600', '#256553'),
        grid: token('--color-rule', '#d8dde3'),
        muted: token('--color-ink-500', '#64717c'),
        font: token('--font-sans', 'Onest, sans-serif'),
        format: (value) => formatter.format(Number(value) || 0),
    };
};

Alpine.data('builder', builderApp);
Alpine.start();

document.addEventListener('click', (event) => {
    const link = event.target.closest('[data-locale]');

    if (!link) {
        return;
    }

    const locale = link.dataset.locale;

    try {
        localStorage.setItem('locale', locale);
    } catch (exception) {
        // Storage can be unavailable in private mode; the server route still works.
    }
});
