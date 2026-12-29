document.addEventListener('submit', (event) => {
    const button = event.target.querySelector('[data-loading-label]');

    if (!button) {
        return;
    }

    button.disabled = true;
    button.textContent = button.dataset.loadingLabel;
});
