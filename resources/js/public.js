import Alpine from 'alpinejs';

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

window.Alpine = Alpine;

Alpine.start();
