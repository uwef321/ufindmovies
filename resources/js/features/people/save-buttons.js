import { onSavedChange, savedIds, toggleSaved } from './saved-store';

const SELECTOR = '[data-save]';

function paint(buttons) {
    const ids = new Set(savedIds());

    buttons.forEach((button) => button.setAttribute('aria-pressed', String(ids.has(button.dataset.save))));
}

function buttonsWithin(node) {
    if (!(node instanceof Element)) {
        return [];
    }

    return node.matches(SELECTOR) ? [node] : [...node.querySelectorAll(SELECTOR)];
}

export default function saveButtons() {
    const paintAll = () => paint(document.querySelectorAll(SELECTOR));

    document.addEventListener('click', (event) => {
        const button = event.target.closest?.(SELECTOR);

        if (button) {
            event.preventDefault();
            toggleSaved(button.dataset.save);
        }
    });

    new MutationObserver((mutations) => {
        const added = mutations.flatMap(({ addedNodes }) => [...addedNodes].flatMap(buttonsWithin));

        if (added.length) {
            paint(added);
        }
    }).observe(document.body, { childList: true, subtree: true });

    onSavedChange(paintAll);
    paintAll();
}
