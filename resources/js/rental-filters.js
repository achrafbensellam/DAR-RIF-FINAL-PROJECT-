const form = document.querySelector('[data-rentals] [data-search]');
if (form) {
    const {start_date: start, end_date: end, min_price: min, max_price: max, sort} = form.elements;

    function updateDates() {
        const next = new Date((start.value || start.min) + 'T00:00:00Z');
        next.setUTCDate(next.getUTCDate() + 1);
        end.min = next.toISOString().slice(0, 10);
        if (end.value && end.value < end.min) end.value = '';
        start.required = Boolean(end.value);
        end.required = Boolean(start.value);
    }

    function updatePrices() {
        max.min = min.value || '0';
    }

    start.addEventListener('change', updateDates);
    end.addEventListener('change', updateDates);
    min.addEventListener('input', updatePrices);
    sort.addEventListener('change', () => form.requestSubmit());
    updateDates();
    updatePrices();
}
