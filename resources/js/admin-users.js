import { animate } from 'motion';

// Animation is optional. Search and account access do not depend on Vite.
document.addEventListener('darrif:users-reveal', event => {
    if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
        animate(event.target, {opacity:[0.65,1], y:[5,0]}, {duration:0.18});
    }
});