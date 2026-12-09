// const nextEventsContainer = document.getElementById('nextEvents');
// const prevEventsContainer = document.getElementById('prevEvents');
// const clonedPrev = prevEventsContainer.cloneNode(true);
// const clonedNext = nextEventsContainer.cloneNode(true);
// const lParent = nextEventsContainer.parentElement;
// const resetCalendar = document.getElementById('reset-cal');

// resetCalendar.addEventListener('click', () => {
//     lParent.innerHTML = '';
//     lParent.append(clonedNext, clonedPrev);
// });

const lang = document.querySelector('html').lang;
const az = n => (n > 9 ? n : '0' + n);
const handleEventElement = (data, className) => {
    const { startDate, title, place, eventLink, endDate } = data;

    const dt = new Date(startDate);
    const d = az(dt.getDate());
    const m = az(dt.getMonth() + 1);
    const y = dt.getFullYear();
    const h = az(dt.getHours());
    const mi = az(dt.getMinutes());
    const div = document.createElement('div');
    const ed = new Date(endDate);
    const range = dt.getDate() !== ed.getDate() || dt.getMonth() !== ed.getMonth() ? az(ed.getDate()) + '.' + az(ed.getMonth() + 1) : '';

    //prettier-ignore
    const el =  `<div class="col-md-6">
                    <a href="${eventLink? eventLink : '#'}" class="event">
                    <div class="row">
                    <div class="event__date ${range  ? 'col-auto': 'col-12'}" aria-hidden="true">${d}.${m}<span>${y}</span></div>
                    ${range ? '<div class="event__date col-auto" aria-hidden="true">'+ range +  '<span>'+ y +'</span></div>':''}
                    </div>
                    <h3 class="event__title"><span class="visually-hidden">${lang === 'en' ? 'date' : 'дата'}:${d}.${m}.${y}</span>
                    ${title} <span class="visually-hidden">${lang === 'en' ? 'at' : 'в'} ${h}:${mi}, ${lang === 'en' ? 'place' : 'място'}:${place}</span>
                    </h3>
                    <small class="event__meta" aria-hidden="true">${h}:${mi} ${place}</small>
                    </a>
                </div>`;
    div.innerHTML = el;
    return div.firstChild;
};

const handleUpcoming = (data, calDate) => {
    const calDateToInt = new Date(calDate).getTime();

    const n = data.filter(e => new Date(e.startDate.split('T')[0]).getTime() <= calDateToInt && new Date(e.endDate.split('T')[0]).getTime() >= calDateToInt);

    nextEventsContainer.querySelector('h2').innerHTML = '';
    nextEventsContainer.querySelector('.row').innerHTML = '';
    prevEventsContainer.innerHTML = '';
    nextEventsContainer.querySelector('.row').append(...n.map(e => handleEventElement(e)));
};

const handleDayClick = (ev, calendar) => {
    const d = calendar.selectedDates[0];
    if (d) {
        window.location.hash = 'evntDt=' + d;
        handleUpcoming(eventsData.events, d);
    }
};

const options = {
    settings: {
        lang: lang === 'en' ? 'en-US' : 'bg-BG',
        visibility: {
            theme: 'light'
        },
        range: {
            disableAllDays: true,
            enabled: []
        }
    },
    actions: {
        clickDay(event, self) {
            handleDayClick(event, self);
        }
    }
};

const eventsData = {
    currentDate: '2024-02-23',
    events: [
        {
            startDate: '2024-02-21T12:00:00+00:00',
            endDate: '2024-02-24T12:00:00+00:00',
            title: 'Пресконференция за представяне на екипа на Комисията по приемането на еврото',
            place: 'bta',
            eventLink: 'https://bta.bg'
        },
        {
            startDate: '2024-02-23T13:00:00+00:00',
            endDate: '2024-02-24T12:00:00+00:00',
            title: 'Пресконференция за представяне на екипа на Комисията по приемането на еврото',
            place: 'BTA',
            eventLink: 'https://bta.bg'
        },
        {
            startDate: '2024-02-15T09:00:00+00:00',
            endDate: '2024-02-15T09:00:00+00:00',
            title: 'Пресконференция за представяне на екипа на Комисията по приемането на еврото',
            place: 'BTAa',
            eventLink: 'https://bta.bg'
        },
        {
            startDate: '2024-02-15T09:00:00+00:00',
            endDate: '2024-02-15T09:00:00+00:00',
            title: 'Пресконференция за представяне на екипа на Комисията по приемането на еврото',
            place: 'BTAa',
            eventLink: 'https://bta.bg'
        },
        {
            startDate: '2024-03-21T14:00:00+00:00',
            endDate: '2024-04-24T12:00:00+00:00',
            title: 'lorem10lorem10 lorem10lorem10 lorem10lorem10lorem10lorem10',
            place: 'bta',
            eventLink: 'https://bta.bg'
        }
    ]
};

const ebabledDates = eventsData.events.map(e => (e.startDate === e.endDate ? e.startDate.split('T')[0] : e.startDate.split('T')[0] + ':' + e.endDate.split('T')[0]));

options.settings.range.enabled = [...ebabledDates];
const calendar = new VanillaCalendar('#calendar', options);
calendar.init();

const calHash = window.location.hash;
if (calHash.includes('evntDt')) {
    calendar.settings.selected.dates = [calHash.split('=')[1]];
    calendar.update({ dates: true });
    calendar.actions.clickDay(this, { selectedDates: [calHash.split('=')[1]] });
}
