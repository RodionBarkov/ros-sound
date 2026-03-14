<div class="footer-div">

    <div class="footer">

        <div class="footer-block">



            <a href="index.html"><img style="width: 80%" src="img/logo.png"></a>
            <h2>Мы в социальных сетях</h2>
            <div class="action">
                <div class="wt1">
                    <div class="wt-1" id="wt1footer">
                        <div class="wt2">

                            <a href="https://t.me/roskoshniisound" target="_blank" class="wt-a">
                                <img src="img/tg.png">

                            </a>

                        </div>


                        <div class="wt2">
                            <a href="https://wa.me/qr/3IVRA6LE3LNII1" target="_blank" class="wt-a">
                                <img src="img/wh.png">
                            </a>
                        </div>
                        <div class="wt2">
                            <a href="https://www.instagram.com/roskoshniisound/" target="_blank" class="wt-a">
                                <img src="img/inst.png">
                            </a>
                        </div>


                    </div>
                </div>
                <p><span style="color: #ffffff;">© Роскошный саунд, 2018 -
                        <script>
                            document.write(new Date().getFullYear());
                        </script>
                </p>
                <p><span style="color: #ffffff;">© Разработка сайта. Родион Барков, 2024<br />rodion_barkov@mail.ru</p>
                <p><span style="color: #373737;">© А. С. Калинин, 2024</span></p>
            </div>
        </div>
        <div class="footer-block" id="color-footer">


            <h1>Контакты</h1>
            <div class="text">
                <p>Работаем по всей
                    России
                </p>
                <p>
                    Пн - Пт с 9:00 до 23:00<br>
                    Сб - Вскр с 10:00 до 24:00</p>
                <p><a href="tel:+7(999)848-12-60">+7 (999) 848-12-60</a></p>

                <p><a href="mailto:info@ros-sound.ru">info@ros-sound.ru</a></p>
                <p><a target="_blank" href="http://www.ros-sound.ru">www.ros-sound.ru</a></p>



            </div>
        </div>

        <div class="footer-block" id="footer_none" style="text-align: left">
            @foreach ($secondmenu as $menu_item)
                <ul class="menu-ul">
                    <li class="menu-li @if (isset($menu_item['children'])) dropdown @endif">
                        <a class="menu-link 
                                    @if (isset($menu_item['here'])) active @endif 
                                    @if (isset($menu_item['children'])) dropdown-toggle @endif" @if (isset($menu_item['children'])) data-bs-toggle="dropdown" @endif
                            href="{{ $menu_item['url'] }}">{{ $menu_item['pagetitle'] }}</a>


                    </li>
                </ul>
            @endforeach
        </div>
        <div class="footer-block" id="footer_none" style="text-align: left">
            @foreach ($mainmenu as $menu_item)
                <ul class="menu-ul">
                    <li class="menu-li @if (isset($menu_item['children'])) dropdown @endif">
                        <a class="menu-link 
                                    @if (isset($menu_item['here'])) active @endif 
                                    @if (isset($menu_item['children'])) dropdown-toggle @endif" @if (isset($menu_item['children'])) data-bs-toggle="dropdown" @endif
                            href="{{ $menu_item['url'] }}">{{ $menu_item['pagetitle'] }}</a>


                    </li>
                </ul>
            @endforeach
        </div>
    </div>
</div>




<a href="#" id="scrollToTop" style="display: none;"><img src="assets/images/arrow-up.png" alt=""
        style="width: 100%"><br /><b>наверх</b></a>




<script>
    // Получаем кнопку
    const scrollToTopButton = document.getElementById("scrollToTop");
    let header = document.getElementById("menu");
    let sticky = header.offsetTop;

    // Обработчик прокрутки
    window.onscroll = function () {
        // Работа с кнопкой "наверх"
        if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
            scrollToTopButton.style.display = "block"; // Показываем кнопку
        } else {
            scrollToTopButton.style.display = "none"; // Скрываем кнопку
        }

        // Работа с липким меню
        if (window.pageYOffset - 150 > sticky) {
            header.style.display = 'flex'; // Устанавливаем непрозрачность
        } else {
            header.style.display = 'none'; // Скрываем меню
        }
    };

    // Прокрутка к верху страницы при нажатии на кнопку
    scrollToTopButton.onclick = function (event) {
        event.preventDefault(); // Отменяем стандартное действие ссылки
        window.scrollTo({
            top: 0,
            behavior: "smooth" // Прокрутка будет плавной
        });
    };
</script>

<script>
document.getElementById('menu-toggle').addEventListener('click', function (e) {
  var div = document.getElementById('menu-div')
  div.classList.toggle('active'); // Переключаем класс active
})
</script>


{{-- Карусель --}}

<script>
    // JS Код для управления слайдами
    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('.dot');
    const prevArrow = document.querySelector('.arrow-left');
    const nextArrow = document.querySelector('.arrow-right');
    let currentIndex = 0;

    function showSlide(index) {
      // Убираем класс 'active' со всех слайдов
      slides.forEach(slide => slide.classList.remove('active'));
      dots.forEach(dot => dot.classList.remove('active'));

      // Добавляем класс 'active' для текущего слайда и точки
      slides[index].classList.add('active');
      dots[index].classList.add('active');
    }

    function showNextSlide() {
      currentIndex = (currentIndex + 1) % slides.length;
      showSlide(currentIndex);
    }

    function showPrevSlide() {
      currentIndex = (currentIndex - 1 + slides.length) % slides.length;
      showSlide(currentIndex);
    }

    // Автоматическая смена слайдов
    setInterval(showNextSlide, 6500);

    // Обработчики событий для стрелок
    nextArrow.addEventListener('click', showNextSlide);
    prevArrow.addEventListener('click', showPrevSlide);

    // Обработчики событий для точек
    dots.forEach((dot, index) => {
      dot.addEventListener('click', () => {
        currentIndex = index;
        showSlide(currentIndex);
      });
    });
  </script>


<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox-plus-jquery.min.js"></script>
<script src="views/carusel/carusel.js"></script>