import gallery from './title/gallery';
import shareButton from './title/share-button';
import trailer from './title/trailer';

export default function () {
    document.querySelectorAll('[data-title-dialog]').forEach((dialog) => {
        dialog.querySelector('[data-dialog-close]').addEventListener('click', () => dialog.close());
    });

    trailer();
    gallery();
    shareButton();
}
