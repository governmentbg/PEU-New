(function () {
    const lang = document.querySelector('html').getAttribute('lang');
    [...document.querySelectorAll('.events-calendar')].map(function (item) {
        let dates = [];
        try {
            dates = JSON.parse(item.dataset.dates);
        } catch (e) {
            dates = [];
        }
        const popUps = {};
        dates.forEach(date => {
            popUps[date] = {
                modifier: 'has-event'
            };
        });
        const location = item.dataset.location;
        const options = {
            settings: {
                lang: lang === 'en' ? 'en-US' : 'bg-BG',
                visibility: {
                    theme: 'light'
                },
                range: {
                    disableAllDays: true,
                    enabled: dates
                }
            },
            popups: popUps,
            actions: {
                clickDay(event, self) {
                    window.location = location + '?start=' + calendar.selectedDates[0] +
                        '&end=' + calendar.selectedDates[0];
                },
            }
        };
        const calendar = new VanillaCalendar(item, options);
        calendar.init();
        const arrowPrev = calendar.HTMLElement.querySelector('.vanilla-calendar-arrow_prev');
        if (arrowPrev) {
            arrowPrev.setAttribute('aria-label', 'prev');
        }
        const arrowNext = calendar.HTMLElement.querySelector('.vanilla-calendar-arrow_next');
        if (arrowNext) {
            arrowNext.setAttribute('aria-label', 'next');
        }
    })
})();
