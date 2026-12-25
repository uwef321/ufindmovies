function createPlayer(key, label) {
    const player = document.createElement('iframe');

    player.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(key)}?autoplay=1&rel=0`;
    player.title = label;
    player.allow = 'autoplay; encrypted-media; fullscreen; picture-in-picture';
    player.referrerPolicy = 'strict-origin-when-cross-origin';
    player.className = 'aspect-video max-h-full w-full max-w-6xl bg-raised';

    return player;
}

export default function trailer() {
    const dialog = document.querySelector('[data-trailer]');

    if (!dialog) {
        return;
    }

    const stage = dialog.querySelector('[data-trailer-player]');
    const opener = document.querySelector('[data-trailer-open]');

    opener.addEventListener('click', () => {
        stage.replaceChildren(createPlayer(dialog.dataset.trailer, dialog.ariaLabel));
        dialog.showModal();
    });

    dialog.addEventListener('close', () => {
        stage.replaceChildren();
        opener.focus();
    });
}
