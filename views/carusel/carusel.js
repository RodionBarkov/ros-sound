var swiper = new Swiper('.mySwiper', {
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
});

document.querySelectorAll('.thumb-gallery img').forEach((thumb, index) => {
    thumb.addEventListener('click', () => {
        swiper.slideTo(index);
    });
});



const scrollAmount = 100; // Количество пикселей для прокрутки

document.getElementById('scroll-top').addEventListener('click', function () {

    document.querySelector('.thumbs').scrollBy({
        top: -scrollAmount,
        behavior: 'smooth',
    });
});

document.getElementById('scroll-bot').addEventListener('click', function () {
    document.querySelector('.thumbs').scrollBy({
        top: scrollAmount,
        behavior: 'smooth',
    });

});

// запрещаем прокрутку страницы при определённом диве
const scrollableDiv = document.getElementById('gallery');

// Функция для предотвращения прокрутки документа
const preventScroll = (event) => {
    event.preventDefault();
    event.stopPropagation();
};

// Добавляем обработчик события на scroll
scrollableDiv.addEventListener('wheel', preventScroll, { passive: false });


const gallery = document.getElementById('gallery');
let currentIndex = 0;


// делаем прокрутку дива
let isScrolling = false;
gallery.addEventListener('wheel', function (event) {

    if (!isScrolling) {
        isScrolling = true;
        const direction = event.deltaY > 0 ? 3 : -3;

        document.querySelector('.thumbs').scrollBy({
            top: direction * scrollAmount, // Прокрутка вверх или вниз
            behavior: 'smooth', // Плавная прокрутка
        });


        // Устанавливаем таймер для снятия флага
        setTimeout(() => {
            isScrolling = false; // Сбрасываем флаг после завершения прокрутки
        }, 300); // Задержка, чтобы удовлетворить продолжительность прокрутки
    }
});

