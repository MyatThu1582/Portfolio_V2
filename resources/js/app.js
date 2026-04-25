import './bootstrap';
import '../css/app.css';

const menuBtn = document.querySelector('#menuBtn');
const menuOverlay = document.querySelector('#menuOverlay');
const lines = menuBtn.querySelectorAll('.menu-line');
let menuOpen = false;

menuBtn.addEventListener('click', () => {
    if (!menuOpen) {
        // Show overlay
        gsap.to(menuOverlay, {
            opacity: 1,
            duration: 0.5,
            onStart: () => menuOverlay.classList.remove('pointer-events-none'),
        });
        gsap.fromTo(menuOverlay.children,
            { y: 40, opacity: 0 },
            { y: 0, opacity: 1, stagger: 0.1, duration: 0.4 }
        );

        // Transform hamburger → X
        gsap.to(lines[0], { rotate: 45, y: 6, duration: 0.3 });
        gsap.to(lines[1], { opacity: 0, duration: 0.3 });
        gsap.to(lines[2], { rotate: -45, y: -6, duration: 0.3 });

        menuOpen = true;
    } else {
        // Hide overlay
        gsap.to(menuOverlay, {
            opacity: 0,
            duration: 0.5,
            onComplete: () => menuOverlay.classList.add('pointer-events-none'),
        });

        // Transform X → hamburger
        gsap.to(lines[0], { rotate: 0, y: 0, duration: 0.3 });
        gsap.to(lines[1], { opacity: 1, duration: 0.3 });
        gsap.to(lines[2], { rotate: 0, y: 0, duration: 0.3 });

        menuOpen = false;
    }
});
