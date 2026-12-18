document.addEventListener('DOMContentLoaded', () => {
    const pageGallery = document.querySelector('.page-gallery');
    const thumbnails = document.querySelectorAll('.page-gallery__thumbs img');
    const largeImage = document.getElementById('largeImage');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');

    let currentIndex = 0;

    if (pageGallery) {
        const updateGallery = index => {
            largeImage.src = thumbnails[index].src;
            thumbnails.forEach(thumb => thumb.classList.remove('active'));
            thumbnails[index].classList.add('active');
        };

        thumbnails.forEach((thumb, index) => {
            thumb.addEventListener('click', () => {
                currentIndex = index;
                updateGallery(currentIndex);
            });
        });

        prevBtn.addEventListener('click', () => {
            currentIndex = currentIndex === 0 ? thumbnails.length - 1 : currentIndex - 1;
            updateGallery(currentIndex);
        });

        nextBtn.addEventListener('click', () => {
            currentIndex = currentIndex === thumbnails.length - 1 ? 0 : currentIndex + 1;
            updateGallery(currentIndex);
        });

        updateGallery(currentIndex);
    }
});
