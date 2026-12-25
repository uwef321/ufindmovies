const NAMES = { opening: 'opening-picture', closing: 'closing-picture' };

const stillness = matchMedia('(prefers-reduced-motion: reduce)');

let pressed = null;
let named = [];

const pathOf = (url) => new URL(url, location.href).pathname;

const areaOf = (element) => {
    const { width, height } = element.getBoundingClientRect();

    return width * height;
};

const isOnScreen = (element) => {
    const { top, right, bottom, left } = element.getBoundingClientRect();

    return areaOf(element) > 0 && bottom > 0 && right > 0 && top < innerHeight && left < innerWidth;
};

const findPicture = (url) => {
    const path = pathOf(url);
    const pictures = [...document.querySelectorAll('[data-shared]')]
        .filter((element) => pathOf(element.dataset.shared) === path && isOnScreen(element))
        .sort((first, second) => areaOf(second) - areaOf(first));

    return pictures.find((element) => pressed?.contains(element)) ?? pictures[0];
};

const clearNames = () => {
    named.forEach((element) => element.style.removeProperty('view-transition-name'));
    named = [];
};

const nameElement = (element, name) => {
    if (element && !named.includes(element)) {
        element.style.setProperty('view-transition-name', name);
        named.push(element);
    }
};

const connect = (viewTransition, from, to) => {
    clearNames();

    if (!viewTransition || !from || !to || stillness.matches) {
        return;
    }

    nameElement(findPicture(to), NAMES.opening);
    nameElement(findPicture(from), NAMES.closing);
    viewTransition.finished.finally(clearNames);
};

document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href]');

    pressed = link?.closest('li, article') ?? link;
});

addEventListener('pageswap', ({ viewTransition, activation }) => {
    connect(viewTransition, location.href, activation?.entry?.url);
});

addEventListener('pagereveal', ({ viewTransition }) => {
    connect(viewTransition, window.navigation?.activation?.from?.url, location.href);
});
