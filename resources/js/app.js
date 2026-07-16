import './bootstrap';
import '../css/app.css';

import AOS from 'aos';
import 'aos/dist/aos.css';

AOS.init({
    duration: 1200,
    once: true,
    offset: 150,
    easing: 'ease-out-cubic',
});

window.addEventListener('load', () => {
    const loader = document.getElementById('loader');
    if (loader) {
        loader.classList.add('opacity-0');
        setTimeout(() => loader.remove(), 500);
    }
});