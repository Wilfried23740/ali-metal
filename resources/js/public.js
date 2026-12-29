import Alpine from 'alpinejs';
import './motion';

// Visionneuse des réalisations, dans un élément <dialog> natif.
Alpine.data('gallery', (count) => ({
    index: 0,
    show(index) {
        this.index = index;
        this.$refs.dialog.showModal();
    },
    move(step) {
        this.index = (this.index + step + count) % count;
    },
}));

// Métiers de l'accueil : le nom choisi reste sous le doigt quand le précédent se replie.
Alpine.data('trades', () => ({
    active: 0,
    before: null,
    pick(index) {
        if (index === this.active) {
            return;
        }

        const button = this.$event.currentTarget;
        const top = button.getBoundingClientRect().top;

        this.before = this.active;
        this.active = index;
        this.$nextTick(() => scrollBy({ top: button.getBoundingClientRect().top - top, behavior: 'instant' }));
    },
}));

window.Alpine = Alpine;

Alpine.start();
