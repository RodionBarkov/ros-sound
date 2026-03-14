@extends('layout.app')

@section('content')
    {{-- Карусель --}}

    <div class="carousel">
        <!-- Слайды -->
        <div class="carousel-slide active">
            <img src="assets/images/20220716_173321-01.jpeg " alt="Роскошный саунд">
        </div>
        <div class="carousel-slide">
            <img src="assets/images/20240309_070036-01.jpeg" alt="Роскошный саунд">
        </div>
        <div class="carousel-slide">
            <img src="assets/images/20221231_185920-01.jpeg" alt="Роскошный саунд">
        </div>
        <div class="carousel-slide">
            <img src="assets/images/img_20190531_193645-01.jpeg" alt="Роскошный саунд">
        </div>
        <div class="carousel-slide">
            <img src="assets/images/20230623_180009-01.jpeg" alt="Роскошный саунд">
        </div>
        <div class="carousel-slide">
            <img src="assets/images/20231231_194428-01.jpeg" alt="Роскошный саунд">
        </div>
        <div class="carousel-slide">
            <img src="assets/images/img_20211231_182342-01.jpeg" alt="Роскошный саунд">
        </div>

        <!-- Стрелки -->
        <button class="arrow arrow-left">&#9664;</button>
        <button class="arrow arrow-right">&#9654;</button>

        <!-- Точки -->
        <div class="pagination">
            <div class="dot active"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
    </div>


    {{-- Старые плитки --}}
    {{-- <div class="index-div">

        <div class="main-div" id="div1">

            <div class="sq" id="sq1">
                <a class="sq-a" href="#">
                    <img class="sq-img" src="assets/images/1635802051067-01.jpeg" alt="">
                    <div class="sq-text">
                        <h1>Заголовок</h1>
                        <p>Описание проблемы</p>
                    </div>
                </a>
            </div>

            <div class="sq" id="sq2">
                <a class="sq-a" href="#">
                    <img class="sq-img" src="assets/images/20220216_170404-01.jpeg" alt="">
                    <div class="sq-text">
                        <h1>Заголовок</h1>
                        <p>Описание проблемы</p>
                    </div>
                </a>
            </div>
            <div class="sq" id="sq3">
                <a class="sq-a" href="#">
                    <img class="sq-img" src="assets/images/20240309_070036-01.jpeg" alt="">
                    <div class="sq-text">
                        <h1>Заголовок</h1>
                        <p>Описание проблемы</p>
                    </div>
                </a>
            </div>
        </div>

        <div class="main-div" id="div2">
            <div class="sq" id="sq4">
                <a class="sq-a" href="#">
                    <img class="sq-img" src="assets/images/20240224_144430-01.jpeg" alt="">
                    <div class="sq-text">
                        <h1>Заголовок</h1>
                        <p>Описание проблемы</p>
                    </div>
                </a>
            </div>
            <div class="sq" id="sq5">
                <a class="sq-a" href="#">
                    <img class="sq-img" src="assets/images/1628722465585-02.jpeg" alt="">
                    <div class="sq-text">
                        <h1>Заголовок</h1>
                        <p>Описание проблемы</p>
                    </div>
                </a>
            </div>
        </div>

        <div class="main-div" id="div3">
            <div class="sq" id="sq6">
                <a class="sq-a" href="#">
                    <img class="sq-img" src="assets/images/20240224_144430-01.jpeg" alt="">
                    <div class="sq-text">
                        <h1>Заголовок</h1>
                        <p>Описание проблемы</p>
                    </div>
                </a>
            </div>
            <div class="sq" id="sq7">
                <a class="sq-a" href="#">
                    <img class="sq-img" src="assets/images/1628722465585-02.jpeg" alt="">
                    <div class="sq-text">
                        <h1>Заголовок</h1>
                        <p>Описание проблемы</p>
                    </div>
                </a>
            </div>
            <div class="sq" id="sq">
                <a class="sq-a" href="#">
                    <img class="sq-img" src="assets/images/1628722465585-02.jpeg" alt="">
                    <div class="sq-text">
                        <h1>Заголовок</h1>
                        <p>Описание проблемы</p>
                    </div>
                </a>
            </div>
        </div> --}}

    {{-- Краткая презентация --}}

    <div class="maintext">
        <div class="maintextarea">
            <div class="maintextgrid">
                <div class="maintextfoto">
                    <img src="img/logo.png" alt="">
                </div>
                <div class="maintexttext">
                    <h3>Роскошный саунд – ваш надежный партнер в создании незабываемых событий! </h3>

                    <p>Мы предоставляем
                        профессиональный прокат звукового, светового и видеооборудования, а также полное техническое
                        обеспечение
                        мероприятий любого масштаба: от свадеб и корпоративов до крупных городских концертов и конференций.
                    </p>

                    <p>Современное оборудование, опытная команда и внимание к деталям – все для того, чтобы ваше
                        мероприятие
                        стало настоящим шедевром. Доверьте вашу атмосферу нам, и мы сделаем её по-настоящему роскошной!</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Почему мы? --}}

    <div class="mainwhy">
        <div class="maintextarea">
            <div class="h1why">
                <h1>ПОЧЕМУ РОСКОШНЫЙ САУНД?</h1>
            </div>
            <div class="textwhy">

                <div class="whypoint">
                    <img src="img/icons/oborud.png" alt="">
                    <h2>Профессиональное оборудование</h2>
                    <p>Мы используем только проверенное и оригинальное оборудование от ведущих мировых брендов.
                    </p>
                </div>
                <div class="whypoint">
                    <img src="img/icons/people.png" alt="">
                    <h2>Опытная команда</h2>
                    <p>Наши специалисты – это профессионалы с многолетним опытом в сфере технического обеспечения
                        мероприятий, готовые к любым внештатным ситуациям.</p>
                </div>
                <div class="whypoint">
                    <img src="img/icons/individ.png" alt="">
                    <h2>Индивидуальный подход</h2>
                    <p>Мы учитываем ваши пожелания и особенности проекта для создания уникальной атмосферы и
                        готовы к любым нестандартным запросам.
                    </p>
                </div>
                <div class="whypoint">
                    <img src="img/icons/key.png" alt="">
                    <h2>Решения под ключ</h2>
                    <p>Мы берем на себя весь спектр технических задач. Вам не придётся разбираться в подсчётах нагрузки, расчёте звукового давления
                        и прочих страшных штуках.</p>
                </div>
                <div class="whypoint">
                    <img src="img/icons/car.png" alt="">
                    <h2>Собственный автопарк</h2>
                    <p>Собственные машины позволяют нам быстро и надежно доставлять оборудование на площадку. Нам не нужны пропуска в центр Москвы, мы найдём подъезд к любой
                        площадке.</p>
                </div>
                <div class="whypoint">
                    <img src="img/icons/time.png" alt="">
                    <h2>Пунктуальность</h2>
                    <p>Мы ценимваше время и гарантируем своевременную доставку оборудования и начало работы команды.
                        Саундчек всегда будет вовремя.</p>
                </div>
                <div class="whypoint">
                    <img src="img/icons/tshort.png" alt="">
                    <h2>Единая униформа</h2>
                    <p>Наш персонал всегда выглядит профессионально и опрятно, что подчеркивает высокие стандарты нашей
                        компании. Мы всегда "Total Black", краснеть перед гостями не придётся.</p>
                </div>
                <div class="whypoint">
                    <img src="img/icons/kachestvo.png" alt="">
                    <h2>Гарантия качества</h2>
                    <p>Каждое мероприятие проходит с детальной подготовкой, благодаря чему обеспечивается четкость и
                        надежность работы оборудования и команды. Форс-мажоры во время мероприятия исключены.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Партнёры --}}
    <div class="partners">
        <div class="logospre">
            <h1>НАМ ДОВЕРЯЮТ</h1>
            <div class="logos">
                <img src="img/partners/bk.png" alt="">
                <img src="img/partners/coca.png" alt="">
                <img src="img/partners/gazprom.png" alt="">
                <img src="img/partners/heli.png" alt="">
                <img src="img/partners/leroy.png" alt="">
                <img src="img/partners/mail.png" alt="">
                <img src="img/partners/norni.png" alt="">
                <img src="img/partners/parking.png" alt="">
                <img src="img/partners/porshe.png" alt="">
                <img src="img/partners/redbull.png" alt="">
                <img src="img/partners/rosneft.png" alt="">
                <img src="img/partners/samsung.png" alt="">
                <img src="img/partners/sber.png" alt="">
                <img src="img/partners/sfr.png" alt="">
                <img src="img/partners/sk.png" alt="">
                <img src="img/partners/spb.png" alt="">
                <img src="img/partners/tatneft.png" alt="">
                <img src="img/partners/xz.png" alt="">
                <img src="img/partners/xz2.png" alt="">
                <img src="img/partners/zaryad.gif" alt="">
                <img src="img/partners/zenit.png" alt="">
            </div>
        </div>
    </div>


    {{-- Оставьте заявку --}}
    <div class="maincall">
        <div class="maintextarea">
            <div class="maintextgrid ">
                <div class="maintexttext">
                </div>
                <div class="maintextfoto">
                    <div class="callback">
                        @include ('bot.bot')
                    </div>
                </div>

            </div>
        </div>
    </div>



    </div>
@endsection
