const bannerContainers = document.querySelectorAll('.banner-carousel__container');

const bannerCarousel = elm => {
    const viewport = elm.querySelector('.banner-carousel');
    const track = elm.querySelector('.banner-carousel__track');
    const items = [...elm.querySelectorAll('.banner-carousel__item')];
    const prevBtn = elm.querySelector('.banner-carousel__prev');
    const nextBtn = elm.querySelector('.banner-carousel__next');

    let currentIndex = 0;
    let itemOffsets = [];
    let itemWidths = [];

    function calculateMetrics() {
        const trackRect = track.getBoundingClientRect();
        itemOffsets = items.map(item => item.getBoundingClientRect().left - trackRect.left);
        itemWidths = items.map(item => item.getBoundingClientRect().width);
    }

    function isEndFullyVisible() {
        const viewportWidth = viewport.offsetWidth;
        const lastIndex = items.length - 1;
        const lastItemRight = itemOffsets[lastIndex] + itemWidths[lastIndex];
        const currentTranslateX = itemOffsets[currentIndex];

        return lastItemRight - currentTranslateX <= viewportWidth + 1;
    }

    function updateButtons() {
        prevBtn.disabled = currentIndex === 0;
        nextBtn.disabled = isEndFullyVisible();
    }

    function moveToIndex(index) {
        currentIndex = index;

        const viewportWidth = viewport.offsetWidth;
        const lastIndex = items.length - 1;
        const lastRight = itemOffsets[lastIndex] + itemWidths[lastIndex];
        let translateX = itemOffsets[currentIndex];

        if (lastRight - translateX < viewportWidth) {
            translateX = lastRight - viewportWidth;
        }

        track.style.transform = `translateX(-${Math.max(translateX, 0)}px)`;
        updateButtons();
    }

    calculateMetrics();
    moveToIndex(0);

    prevBtn.addEventListener('click', () => {
        moveToIndex(Math.max(currentIndex - 1, 0));
    });

    nextBtn.addEventListener('click', () => {
        moveToIndex(Math.min(currentIndex + 1, items.length - 1));
    });

    const resizeObserver = new ResizeObserver(() => {
        calculateMetrics();
        moveToIndex(currentIndex);
    });
    resizeObserver.observe(viewport);
    resizeObserver.observe(track);
};

bannerContainers.forEach(bannerCarousel);
