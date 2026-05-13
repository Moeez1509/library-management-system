document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-confirm]').forEach((item) => {
        item.addEventListener('click', (event) => {
            if (!confirm(item.dataset.confirm || 'Are you sure?')) {
                event.preventDefault();
            }
        });
    });
});

