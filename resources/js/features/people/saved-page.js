import { clearSaved, onSavedChange, savedIds, storageBlocked } from './saved-store';

const BATCH = 60;

function savedId(row) {
    return row.querySelector('[data-save]')?.dataset.save;
}

async function fetchRows(endpoint, ids) {
    const url = new URL(endpoint, window.location.origin);
    ids.forEach((id) => url.searchParams.append('ids[]', id));

    const response = await fetch(url);

    if (!response.ok) {
        throw new Error(`Saved titles responded with ${response.status}`);
    }

    const page = new DOMParser().parseFromString(await response.text(), 'text/html');

    return [...page.querySelectorAll('li')].filter(savedId);
}

async function fetchAll(endpoint, ids) {
    const batches = [];

    for (let start = 0; start < ids.length; start += BATCH) {
        batches.push(fetchRows(endpoint, ids.slice(start, start + BATCH)));
    }

    return (await Promise.all(batches)).flat();
}

export default function savedPage() {
    const page = document.querySelector('[data-saved-page]');

    if (!page) {
        return;
    }

    const part = (name) => page.querySelector(`[data-saved-${name}]`);
    const list = part('list');
    const dialog = part('dialog');
    const known = new Set();
    let latest = 0;

    const items = () => [...list.children];

    const show = (state) => {
        ['loading', 'empty', 'error', 'blocked'].forEach((name) => {
            part(name).hidden = name !== state;
        });
        list.hidden = state !== 'list';
        part('toolbar').hidden = state !== 'list';
    };

    const settle = () => {
        const count = items().length;

        part('count').textContent = count === 1 ? '1 title' : `${count} titles`;

        if (count) {
            show('list');
        } else {
            show(storageBlocked() ? 'blocked' : 'empty');
        }
    };

    const removeMissing = (ids) => {
        const focused = items().findIndex((item) => item.contains(document.activeElement));

        items()
            .filter((item) => !ids.includes(savedId(item)))
            .forEach((item) => item.remove());
        known.forEach((id) => ids.includes(id) || known.delete(id));

        return focused;
    };

    const restoreFocus = (position) => {
        if (position < 0 || list.contains(document.activeElement)) {
            return;
        }

        const neighbour = items()[Math.min(position, items().length - 1)];

        (neighbour?.querySelector('[data-save]') ?? part('heading')).focus();
    };

    const refresh = async () => {
        const request = ++latest;
        const ids = savedIds();
        const focused = removeMissing(ids);
        const missing = ids.filter((id) => !known.has(id));

        if (missing.length) {
            if (!items().length) {
                show('loading');
            }

            try {
                const rows = await fetchAll(page.dataset.savedPage, missing);

                if (request !== latest) {
                    return;
                }

                missing.forEach((id) => known.add(id));
                list.prepend(...rows);
            } catch {
                if (request === latest) {
                    show('error');
                }

                return;
            }
        }

        settle();
        restoreFocus(focused);
    };

    part('clear').addEventListener('click', () => dialog.showModal());
    part('retry').addEventListener('click', refresh);
    dialog.addEventListener('close', () => {
        if (dialog.returnValue === 'clear') {
            clearSaved();
            part('heading').focus();
        }

        dialog.returnValue = '';
    });

    onSavedChange(refresh);
    refresh();
}
