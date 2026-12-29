// Animations liées au défilement. Sans ce script, tout le contenu reste visible.
const clamp = (value) => Math.min(1, Math.max(0, value));
const still = matchMedia('(prefers-reduced-motion: reduce)').matches;

// Passer l'ouverture : clic, touche, molette ou glissement.
const doors = document.querySelector('[data-doors]');

if (doors) {
    const events = ['pointerdown', 'keydown', 'wheel', 'touchmove'];
    const skip = () => {
        doors.remove();
        events.forEach((name) => removeEventListener(name, skip));
    };

    events.forEach((name) => addEventListener(name, skip, { passive: true }));
    doors.addEventListener('animationend', (event) => event.animationName === 'doors-end' && skip());
}

// Barre de contact mobile : inutile tant que l'ouverture montre déjà ses boutons.
const bar = document.querySelector('[data-action-bar]');
const hero = document.querySelector('.hero [data-hero-text]');

if (bar && hero) {
    new IntersectionObserver(([entry]) => bar.classList.toggle('is-away', entry.isIntersecting)).observe(hero);
}

if (! still) {
    document.querySelectorAll('[data-reveal]').forEach((list) => {
        if (list.getBoundingClientRect().top < innerHeight) {
            return;
        }

        [...list.children].forEach((item, index) => item.style.setProperty('--i', index));
        list.classList.add('is-waiting');
        new IntersectionObserver((entries, observer) => {
            if (entries.some((entry) => entry.isIntersecting)) {
                list.classList.replace('is-waiting', 'is-shown');
                observer.disconnect();
                setTimeout(() => list.classList.remove('is-shown'), 1000);
            }
        }).observe(list);
    });

    const plan = document.querySelector('[data-plan]');
    const steps = document.querySelector('[data-steps]');
    const mark = (items, isOn) => [...items].forEach((item, index) => item.classList.toggle('is-on', isOn(index)));

    plan?.classList.add('is-live');

    const update = () => {
        if (plan) {
            const box = plan.getBoundingClientRect();
            const pin = plan.querySelector('.plan-pin');
            const progress = clamp((parseFloat(getComputedStyle(pin).top) - box.top) / (box.height - pin.offsetHeight));
            const current = progress < 0.15 ? 0 : progress < 0.5 ? 1 : 2;

            plan.style.setProperty('--d', clamp(0.15 + progress / 0.45));
            plan.style.setProperty('--w', `${clamp((progress - 0.45) / 0.45) * 100}%`);
            mark(plan.querySelectorAll('.plan-steps li'), (index) => index === current);
        }

        if (steps) {
            const box = steps.getBoundingClientRect();
            const progress = clamp((innerHeight * 0.85 - box.top) / (innerWidth >= 1024 ? innerHeight * 0.4 : box.height));

            steps.style.setProperty('--p', progress);
            mark(steps.children, (index) => progress > index / steps.children.length);
        }
    };

    let frame = 0;
    const request = () => {
        frame ||= requestAnimationFrame(() => {
            frame = 0;
            update();
        });
    };

    if (plan || steps) {
        addEventListener('scroll', request, { passive: true });
        addEventListener('resize', request);
        update();
    }
}
