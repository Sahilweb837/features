import './bootstrap';
import Alpine from 'alpinejs';
import JSZip from 'jszip';
import { jsPDF } from 'jspdf';

window.Alpine = Alpine;
window.JSZip = JSZip;
window.jsPDF = jsPDF;

document.addEventListener('alpine:init', () => {
    Alpine.store('theme', {
        dark: (() => {
            try {
                return localStorage.getItem('tw_theme') !== 'light';
            } catch {
                return true;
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
        },
    });
});

Alpine.start();
