const SWIPE_DISTANCE = 40;
const ARROW_STEPS = { ArrowLeft: -1, ArrowRight: 1 };

function onSwipe(element, move) {
    let startX = null;

    element.addEventListener('pointerdown', (event) => {
        startX = event.clientX;
        element.setPointerCapture(event.pointerId);
    });

    element.addEventListener('pointerup', (event) => {
        const distance = event.clientX - (startX ?? event.clientX);
        startX = null;

        if (Math.abs(distance) >= SWIPE_DISTANCE) {
            move(distance < 0 ? 1 : -1);
        }
    });

    element.addEventListener('pointercancel', () => {
        startX = null;
    });
}

export default function gallery() {
    const dialog = document.querySelector('[data-gallery]');

    if (!dialog) {
        return;
    }

    const openers = [...document.querySelectorAll('[data-gallery-open]')];
    const image = dialog.querySelector('[data-gallery-image]');
    const counter = dialog.querySelector('[data-gallery-counter]');
    let current = 0;

    const show = (index) => {
        current = (index + openers.length) % openers.length;

        const still = openers[current].querySelector('img');

        image.src = still.src;
        image.alt = still.alt;
        counter.textContent = `${current + 1} of ${openers.length}`;
    };

    const move = (step) => show(current + step);

    openers.forEach((opener, index) => {
        opener.addEventListener('click', () => {
            show(index);
            dialog.showModal();
        });
    });

    dialog.querySelectorAll('[data-gallery-step]').forEach((button) => {
        button.addEventListener('click', () => move(Number(button.dataset.galleryStep)));
    });

    dialog.addEventListener('keydown', (event) => {
        if (event.key in ARROW_STEPS) {
            event.preventDefault();
            move(ARROW_STEPS[event.key]);
        }
    });

    dialog.addEventListener('close', () => openers[current].focus());

    onSwipe(image, move);
}
