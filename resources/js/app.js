import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
window.loadJsPDF = () => import('jspdf').then(({ jsPDF }) => jsPDF);
window.loadJSZip = () => import('jszip').then((module) => module.default);

document.addEventListener('alpine:init', () => {
    Alpine.store('theme', {
        dark: (() => {
            try {
                const savedTheme = localStorage.getItem('tw_theme');
                return savedTheme ? savedTheme === 'dark' : document.documentElement.dataset.defaultTheme === 'dark';
            } catch {
                return document.documentElement.dataset.defaultTheme === 'dark';
            }
        })(),
        init() {
            this.apply();
        },
        toggle() {
            this.dark = !this.dark;
            try {
                localStorage.setItem('tw_theme', this.dark ? 'dark' : 'light');
            } catch {
                // The current selection still applies when storage is unavailable.
            }
            this.apply();
        },
        apply() {
            document.documentElement.classList.toggle('dark', this.dark);
            document.documentElement.style.colorScheme = this.dark ? 'dark' : 'light';
            const themeColor = document.querySelector('meta[name="theme-color"]');
            if (themeColor) themeColor.content = this.dark ? '#241A14' : '#F5E9D8';
        },
    });
});

Alpine.start();
