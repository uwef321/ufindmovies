const DELAY = 200;
const MINIMUM_LENGTH = 2;

const connect = (form) => {
    const input = form.querySelector('[role="combobox"]');
    const list = form.querySelector('[role="listbox"]');
    const template = form.querySelector('template');
    let timer;
    let pending;
    let activeIndex = -1;

    const activate = (index) => {
        activeIndex = index;
        input.removeAttribute('aria-activedescendant');

        [...list.children].forEach((option, position) => {
            const isActive = position === index;
            option.setAttribute('aria-selected', String(isActive));

            if (isActive) {
                input.setAttribute('aria-activedescendant', option.id);
                option.scrollIntoView({ block: 'nearest' });
            }
        });
    };

    const setOpen = (isOpen) => {
        list.hidden = !isOpen;
        input.setAttribute('aria-expanded', String(isOpen));
        activate(-1);
    };

    const cancel = () => {
        clearTimeout(timer);
        pending?.abort();
    };

    const createOption = (suggestion, index) => {
        const option = template.content.firstElementChild.cloneNode(true);
        option.id = `${list.id}-${index}`;
        option.dataset.url = suggestion.url;
        option.querySelector('[data-name]').textContent = suggestion.name;
        option.querySelector('[data-year]').textContent = suggestion.year ?? '';

        return option;
    };

    const load = async (term) => {
        const current = new AbortController();
        pending = current;
        const url = new URL(form.dataset.suggestionsUrl);
        url.searchParams.set('q', term);

        try {
            const response = await fetch(url, { headers: { Accept: 'application/json' }, signal: current.signal });
            const suggestions = response.ok ? await response.json() : [];

            if (current.signal.aborted) {
                return;
            }

            list.replaceChildren(...suggestions.map(createOption));
            setOpen(suggestions.length > 0);
        } catch (error) {
            if (error.name !== 'AbortError') {
                setOpen(false);
            }
        }
    };

    const move = (step) => {
        const count = list.children.length;
        const start = activeIndex === -1 && step < 0 ? count : activeIndex;
        activate((start + step + count) % count);
    };

    input.addEventListener('input', () => {
        cancel();
        const term = input.value.trim();

        if (term.length < MINIMUM_LENGTH) {
            setOpen(false);
            return;
        }

        timer = setTimeout(() => load(term), DELAY);
    });

    input.addEventListener('keydown', (event) => {
        if (event.isComposing) {
            return;
        }

        if (event.key === 'Escape') {
            cancel();
        }

        if (list.hidden) {
            return;
        }

        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            move(event.key === 'ArrowDown' ? 1 : -1);
        } else if (event.key === 'Escape') {
            event.preventDefault();
            setOpen(false);
        } else if (event.key === 'Enter' && activeIndex >= 0) {
            event.preventDefault();
            location.assign(list.children[activeIndex].dataset.url);
        }
    });

    list.addEventListener('mousedown', (event) => event.preventDefault());

    list.addEventListener('click', (event) => {
        const option = event.target.closest('[role="option"]');

        if (option) {
            location.assign(option.dataset.url);
        }
    });

    input.addEventListener('blur', () => {
        cancel();
        setOpen(false);
    });
};

export default function () {
    document.querySelectorAll('[data-search]').forEach(connect);
}
