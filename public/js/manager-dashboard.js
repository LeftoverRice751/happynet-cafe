document.addEventListener('DOMContentLoaded', () => {
    // Toggle member select when "Is Member?" is checked
    const isMemberCheckbox = document.getElementById('is_member');
    const memberWrapper = document.getElementById('member-select-wrapper');

    if (isMemberCheckbox && memberWrapper) {
        const syncMemberVisibility = () => {
            if (isMemberCheckbox.checked) {
                memberWrapper.classList.remove('hidden');
            } else {
                memberWrapper.classList.add('hidden');
            }
        };

        isMemberCheckbox.addEventListener('change', syncMemberVisibility);
        syncMemberVisibility();
    }

    // Countdown display for purchased minutes; Open Time just shows label
    const sessionCards = document.querySelectorAll('[data-session-id]');

    sessionCards.forEach(card => {
        const minutesGiven = parseInt(card.dataset.minutesGiven, 10);
        const startTimeRaw = card.dataset.startTime;
        const remainingEl = card.querySelector('.remaining-time');

        if (!remainingEl) return;

        if (!minutesGiven || !startTimeRaw) {
            remainingEl.textContent = 'Remaining: Open Time';
            return;
        }

        const startTime = new Date(startTimeRaw);

        const update = () => {
            const now = new Date();
            const elapsedMs = now - startTime;
            const elapsedMinutes = Math.floor(elapsedMs / 60000);
            const remaining = Math.max(0, minutesGiven - elapsedMinutes);
            remainingEl.textContent = 'Remaining: ' + remaining + ' min';
        };

        update();
        setInterval(update, 60 * 1000);
    });
});
