/**
 * @param {object} opts  - options object
 * opts.carouselSelector - selector of carousel wrapper - default is: ".carousel-mini" if the selector gets more then one carousel,
 * it will work for all of them, no need to call it for every carousel with the same class
 *
 * opts.itemSelector     - carousel item selector - default is: ".carousel-mini-item"
 *
 * opts.navSelector      - selector for nav - default is: ".carousel-mini-nav"
 *
 * opts.ride             - boolean for ride  - default is: true
 *
 * opts.rideInterval     - ride interval in ms, default is: 3000 
 *
 * opts.showArrows       - boolean for showing side arrows default is: true
 * 
 * opts.stopRideOnHover  - boolean should carousel stop on hover and continue on mouse out default is: true
 * 
 * opts.enableSwipe      - boolean for enabling swipe events
 
 *
 * @param  {string} opts.carouselSelector  - selector of carousel wrapper - default is: ".carousel-mini" if the selector gets more then one carousel,
 * it will work for all of them, no need to call it for every carousel with the same class
 * 
 * @param  {string} opts.itemSelector      - carousel item selector - default is: ".carousel-mini-item"
 * 
 * @param  {string} opts.navSelector       - selector for nav - default is: ".carousel-mini-nav"
 * 
 * @param  {boolean} opts.ride             - boolean for ride  - default is: true
 * 
 * @param  {number} opts.rideInterval      - ride interval in ms, default is: 3000 
 * 
 * @param  {boolean} opts.showArrows       - boolean for showing side arrows default is: true
 * 
 * @param  {boolean} opts.stopRideOnHover  - call functions in array when deactivating textOnly
 * @param  {boolean} opts.enableSwipe      - boolean for enabling swipe events
 * 
 * @example carousel({ showArrows: true, rideInterval: 5000, ride: true, stopRideOnHover: false });
 */

const carousel = (opts = {}) => {
    const defaultOpts = {
        carouselSelector: '.carousel-mini',
        itemSelector: '.carousel-mini-item',
        navSelector: '.carousel-mini-nav',
        ride: false,
        rideInterval: 3000,
        showArrows: true,
        stopRideOnHover: true,
        enableSwipe: true
    };

    const { carouselSelector, itemSelector, rideInterval, navSelector, ride, stopRideOnHover, enableSwipe } = {
        ...defaultOpts,
        ...opts
    };

    const carousels = document.querySelectorAll(carouselSelector);
    const indexControlObj = {};
    const addActive = (carouselIndex, index) => {
        const btns = carousels[carouselIndex].querySelectorAll('.carousel-mini-nav-btn');
        btns.forEach(e => e.classList.remove('carousel-mini-nav-btn--active'));
        btns[index].classList.add('carousel-mini-nav-btn--active');
    };
    const indexControl = (carouselIndex, items) => {
        const showItem = (items, index) => {
            items.forEach((item, i) => {
                i === index ? (item.classList.remove('carousel-mini-item-invisible'), item.classList.add('carousel-mini-item-visible'), addActive(carouselIndex, index)) : (item.classList.add('carousel-mini-item-invisible'), item.classList.remove('carousel-mini-item-visible'));
            });
        };
        let interval = null;
        const clearInter = () => {
            if (interval) {
                clearInterval(interval);
            }
        };

        const startRide = () => {
            if (interval) {
                clearInterval(interval);
            }
            interval = setInterval(() => {
                next();
            }, rideInterval);
        };

        const prev = () => {
            clearInter();
            if (indexControlObj[carouselIndex] > 0) {
                indexControlObj[carouselIndex] = indexControlObj[carouselIndex] - 1;
                showItem(items, indexControlObj[carouselIndex]);
            } else {
                indexControlObj[carouselIndex] = items.length - 1;
                showItem(items, indexControlObj[carouselIndex]);
            }
            ride && startRide();
        };
        const next = () => {
            clearInter();
            if (indexControlObj[carouselIndex] + 1 < items.length) {
                indexControlObj[carouselIndex] = indexControlObj[carouselIndex] + 1;
                showItem(items, indexControlObj[carouselIndex]);
            } else {
                indexControlObj[carouselIndex] = 0;
                showItem(items, indexControlObj[carouselIndex]);
            }
            ride && startRide();
        };
        const to = i => {
            clearInter();
            indexControlObj[carouselIndex] = i;
            showItem(items, i);
            ride && startRide();
        };

        const start = () => {
            if (ride) {
                startRide();
            }
            showItem(items, indexControlObj[carouselIndex]);
        };
        return { prev, next, clearInter, startRide, to, start };
    };

    const addBtns = (c, prev, next, sr, ci) => {
        const p = document.createElement('button');
        p.classList.add('carousel-mini-prev');
        p.setAttribute('aria-label', 'previous');
        p.setAttribute('aria-title', 'previous');
        p.addEventListener('click', prev);
        p.addEventListener('focus', ci);
        p.addEventListener('blur', sr);
        c.appendChild(p);

        const n = document.createElement('button');
        n.classList.add('carousel-mini-next');
        n.setAttribute('aria-label', 'next');
        n.setAttribute('aria-title', 'next');
        n.addEventListener('click', next);
        n.addEventListener('focus', ci);
        n.addEventListener('blur', sr);
        c.appendChild(n);
    };
    const addNavBtns = (c, items, to, carouselIndex) => {
        const nav = c.querySelector(navSelector);

        if (nav) {
            const btns = [];
            items.forEach((item, index) => {
                const d = document.createElement('button');
                d.setAttribute(`aria-label`, `slider ${index}`);
                d.classList.add('carousel-mini-nav-btn');

                btns.push(d);
                d.addEventListener('click', () => {
                    to(index);
                    addActive(carouselIndex, index);
                });
                nav.appendChild(d);
            });
        }
    };
    let xDown = null;
    let yDown = null;

    const handleTouchStart = ev => {
        const ft = ev.touches[0];
        xDown = ft.clientX;
        yDown = ft.clientY;
    };
    const handleTouchMove = (ev, next, prev) => {
        if (!xDown || !yDown) {
            return;
        }
        let xUp = ev.touches[0].clientX;
        let yUp = ev.touches[0].clientY;
        let xDiff = xDown - xUp;
        let yDiff = yDown - yUp;

        if (Math.abs(xDiff) > Math.abs(yDiff)) {
            if (xDiff > 0) {
                //right swipe
                next();
            } else {
                // left swipe
                prev();
            }
        } else {
            if (yDiff > 0) {
                //down swipe
            } else {
                //up swipe/
            }
        }

        xDown = null;
        yDown = null;
    };
    carousels.forEach((c, i) => {
        indexControlObj[i] = 0;
        const items = c.querySelectorAll(itemSelector);
        items.forEach(item => {
            item.classList.remove('carousel-mini-item-visible');
            item.classList.add('carousel-mini-item-invisible');
        });
        const { prev, next, clearInter, startRide, to, start } = indexControl(i, items);

        addBtns(c, prev, next, startRide, clearInter);
        addNavBtns(c, items, to, i);

        if (stopRideOnHover) {
            c.addEventListener('mouseover', clearInter);
            c.addEventListener('mouseleave', startRide);
        }
        if (enableSwipe) {
            c.addEventListener('touchstart', handleTouchStart);
            c.addEventListener('touchmove', ev => {
                handleTouchMove(ev, next, prev);
            });
        }

        c.addEventListener('blur', startRide);
        start();
    });
};
carousel({ showArrows: true, rideInterval: 5000, ride: false, stopRideOnHover: false });
