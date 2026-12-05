import './bootstrap';
import Alpine from 'alpinejs';
import JSZip from 'jszip';
import { jsPDF } from 'jspdf';

window.Alpine = Alpine;
window.JSZip = JSZip;
window.jsPDF = jsPDF;

document.addEventListener('alpine:init', () => {
    Alpine.store('theme', {
        dark: localStorage.getItem('tw_theme') === 'dark',
        init() {
            this.apply();
        },
        toggle() {
            this.dark = !this.dark;
            localStorage.setItem('tw_theme', this.dark ? 'dark' : 'light');
            this.apply();
        },
        apply() {
            document.documentElement.classList.toggle('dark', this.dark);
        },
    });
});

Alpine.start();
