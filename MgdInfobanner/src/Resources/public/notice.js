(() => {
    'use strict';

    const notices = document.querySelectorAll('[data-mgd-hinweisbox-time]');
    for (const notice of notices) {
        const start = notice.dataset.start === '' ? -Infinity : Number(notice.dataset.start);
        const end = notice.dataset.end === '' ? Infinity : Number(notice.dataset.end);
        let timer;

        // Der Seiten-Cache darf die Sichtbarkeit nicht über eine Zeitgrenze hinweg festhalten.
        const update = () => {
            window.clearTimeout(timer);
            const now = Date.now();
            notice.hidden = !(now >= start && now < end);
            const nextChange = now < start ? start : end;
            if (Number.isFinite(nextChange) && nextChange > now) {
                timer = window.setTimeout(update, Math.min(nextChange - now, 2147483647));
            }
        };

        update();
        window.addEventListener('pageshow', update);
        document.addEventListener('visibilitychange', update);
    }
})();
