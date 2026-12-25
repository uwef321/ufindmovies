const KEY = 'ufindmovies.saved';
const VALID_ID = /^(movie|tv):\d{1,18}$/;

const listeners = new Set();
let sessionIds = null;

function clean(ids) {
    return Array.isArray(ids) ? [...new Set(ids.filter((id) => typeof id === 'string' && VALID_ID.test(id)))] : [];
}

function write(ids) {
    try {
        localStorage.setItem(KEY, JSON.stringify(ids));
        sessionIds = null;
    } catch {
        sessionIds = ids;
    }

    notify();
}

function notify() {
    listeners.forEach((listener) => listener());
}

export function savedIds() {
    if (sessionIds) {
        return sessionIds;
    }

    try {
        return clean(JSON.parse(localStorage.getItem(KEY)));
    } catch {
        return [];
    }
}

export function toggleSaved(id) {
    const ids = savedIds();

    write(ids.includes(id) ? ids.filter((saved) => saved !== id) : [id, ...ids]);
}

export function clearSaved() {
    write([]);
}

export function storageBlocked() {
    try {
        localStorage.getItem(KEY);

        return false;
    } catch {
        return true;
    }
}

export function onSavedChange(listener) {
    listeners.add(listener);
}

window.addEventListener('storage', ({ key }) => {
    if (key === KEY || key === null) {
        notify();
    }
});

window.addEventListener('pageshow', ({ persisted }) => {
    if (persisted) {
        notify();
    }
});
