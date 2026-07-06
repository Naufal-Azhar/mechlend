import { animate, onScroll, stagger } from 'animejs';

// Page content fade-in
export function pageEntrance(selector = 'main > div') {
    animate(selector, {
        opacity: [0, 1],
        translateY: [24, 0],
        duration: 500,
        ease: 'outCubic',
        delay: stagger(50, { from: 'first' }),
    });
}

// Scroll-triggered reveal
export function scrollReveal(selector = '.reveal') {
    onScroll({
        target: selector,
        enter: 'top 85%',
        leave: 'bottom 15%',
        sync: 0.08,
    }).link(animate(selector, {
        opacity: [0, 1],
        translateY: [30, 0],
        duration: 500,
        ease: 'outCubic',
    }));
}

// Sidebar width animation (supplements CSS transition)
export function sidebarAnimate(element, from, to) {
    animate(element, {
        width: [from, to],
        duration: 250,
        ease: 'outQuart',
    });
}

// Init all animations
export function initAnimations() {
    document.addEventListener('DOMContentLoaded', () => {
        pageEntrance();
        scrollReveal();

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    });
}
