const alerts = document.querySelector('#client-alerts, #owner-alerts');
if (alerts) {
    const items = [...alerts.querySelectorAll('[data-booking-alert]')];
    const dots = document.querySelectorAll('[data-alert-dot]');
    const key = (alerts.id === 'owner-alerts' ? 'darrif:pending:' : 'darrif:confirmed:') + alerts.dataset.client + ':';
    const read = new Set();

    function refreshAlerts() {
        for (const item of items) {
            const id = item.dataset.bookingAlert;
            try {
                if (localStorage.getItem(key + id)) read.add(id);
            } catch { /* Storage is optional in private browsing. */ }
            const opened = read.has(id);
            item.toggleAttribute('data-read', opened);
            item.querySelector('[data-read-label]').hidden = !opened;
        }
        const unread = items.some(item => !read.has(item.dataset.bookingAlert));
        dots.forEach(dot => dot.hidden = !unread);
    }

    for (const item of items) {
        item.addEventListener('click', () => {
            const id = item.dataset.bookingAlert;
            read.add(id);
            try {
                localStorage.setItem(key + id, '1');
            } catch { /* Retain the in-memory status. */ }
            alerts.hidePopover?.();
            refreshAlerts();
        });
    }
    window.addEventListener('storage', refreshAlerts);
    window.addEventListener('pageshow', refreshAlerts);
    refreshAlerts();
}