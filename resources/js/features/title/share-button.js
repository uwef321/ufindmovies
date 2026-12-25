async function copy(url) {
    try {
        await navigator.clipboard.writeText(url);

        return 'Link copied';
    } catch {
        return 'Copy the link from the address bar';
    }
}

async function share(title, url) {
    if (!navigator.share) {
        return copy(url);
    }

    try {
        await navigator.share({ title, url });

        return 'Shared';
    } catch (error) {
        return error.name === 'AbortError' ? '' : copy(url);
    }
}

export default function shareButton() {
    const button = document.querySelector('[data-share]');

    if (!button) {
        return;
    }

    const status = document.querySelector('[data-share-status]');

    button.addEventListener('click', async () => {
        status.textContent = '';
        status.textContent = await share(button.dataset.shareTitle, button.dataset.share);
    });
}
