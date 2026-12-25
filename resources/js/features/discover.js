const resultsSelector = '[data-discover-results]';
const headingSelector = '[data-discover-heading]';
const formSelector = '[data-discover-form]';

const isPlainClick = (event) =>
    event.button === 0 && !event.metaKey && !event.ctrlKey && !event.shiftKey && !event.altKey;

const formUrl = (form) => {
    const url = new URL(form.action);

    new FormData(form).forEach((value, name) => {
        if (value !== '') {
            url.searchParams.set(name, value);
        }
    });

    return url.href;
};

export default function () {
    const root = document.querySelector('[data-discover]');

    if (!root) {
        return;
    }

    const panel = root.querySelector('[data-discover-panel]');
    const status = root.querySelector('[data-discover-status]');
    let pending;

    const swap = (page, selector) => root.querySelector(selector).replaceWith(page.querySelector(selector));

    const show = async (url, { updateForm = true, updateHistory = true, moveFocus = true } = {}) => {
        pending?.abort();
        const current = new AbortController();
        pending = current;
        root.querySelector(resultsSelector).setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(url, { headers: { Accept: 'text/html' }, signal: current.signal });

            if (!response.ok) {
                throw new Error(response.statusText);
            }

            const page = new DOMParser().parseFromString(await response.text(), 'text/html');

            if (current.signal.aborted) {
                return;
            }

            swap(page, headingSelector);
            swap(page, resultsSelector);

            if (updateForm) {
                swap(page, formSelector);
            }

            if (updateHistory) {
                history.pushState(null, '', response.url);
            }

            const heading = root.querySelector(headingSelector);
            status.textContent = `${heading.textContent} updated`;

            if (moveFocus) {
                heading.focus();
            }
        } catch (error) {
            if (error.name !== 'AbortError') {
                location.assign(url);
            }
        }
    };

    root.addEventListener('change', (event) => {
        const form = event.target.closest(formSelector);

        if (form?.checkValidity()) {
            show(formUrl(form), { updateForm: false, moveFocus: false });
        }
    });

    root.addEventListener('submit', (event) => {
        if (!event.target.matches(formSelector)) {
            return;
        }

        event.preventDefault();
        panel.open = false;
        show(formUrl(event.target), { updateForm: false });
    });

    root.addEventListener('click', (event) => {
        const link = event.target.closest('[data-discover-link]');

        if (link && isPlainClick(event)) {
            event.preventDefault();
            show(link.href);
        }
    });

    window.addEventListener('popstate', () => show(location.href, { updateHistory: false, moveFocus: false }));
}
