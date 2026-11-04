const autoFilterForm = document.querySelector('[data-auto-filter]');

if (autoFilterForm) {
    const searchInput = autoFilterForm.querySelector('input[name="search"]');
    let searchTimeout;

    const submitFilters = () => {
        autoFilterForm.requestSubmit();
    };

    searchInput?.addEventListener('input', () => {
        window.clearTimeout(searchTimeout);
        searchTimeout = window.setTimeout(submitFilters, 250);
    });

    autoFilterForm.querySelectorAll('select').forEach((select) => {
        select.addEventListener('change', submitFilters);
    });
}
