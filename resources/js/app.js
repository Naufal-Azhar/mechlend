import './bootstrap';
import '../css/app.css';
import Alpine from 'alpinejs';
import { initAnimations } from './animations';

window.Alpine = Alpine;
Alpine.start();
initAnimations();

// Theme toggle
const storedTheme = localStorage.getItem('theme');
if (storedTheme === 'light') document.documentElement.classList.add('light');

window.toggleTheme = function () {
    document.documentElement.classList.toggle('light');
    const theme = document.documentElement.classList.contains('light') ? 'light' : 'dark';
    localStorage.setItem('theme', theme);
};
