<html>

<head>
    <link rel="stylesheet" href="style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Sen:wght@400..800&display=swap"
        rel="stylesheet">


    <link rel="stylesheet" href="api/botstyle.css">
    <script src="api/apiscript.js" defer></script>
    <script src="bot/botscript.js" defer></script>
    <script src="api/botphoneinput.js"></script>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>
</head>

<body>
    <div id="capture" class="main">




        <div class="content">


            <div class="logo">
                <img src="logo_sny.png" alt="">
            
                <p>Кофе с тобой</p>
            </div>

            <div class="header" id="header">
                

            <h1>Заведи нашу карту</h1>

            <h3>и получай каждый 6-й кофе в подарок</h3>

            </div>
        </div>


        <div class="pre-continer">
            <div class="container" id="container">

                <div class="formstyle">
                    <form id="sendForm">
                        <!-- <label for="name">Имя:</label> -->
                        <input type="text" id="name" name="name" placeholder="Имя" required>

                        <!-- <label for="phone">Телефон:</label> -->
                        <input type="tel" id="phone" name="phone" data-tel-input placeholder="Телефон" required>

                        <button type="submit">Отправить</button>
                    </form>
                </div>

            
            </div>


            <div class="header" id="successMessage" style="display: none;">


                <!-- Привет, NAME -->
                <h2 class="output" id="output"></h2>

                <h3>Давай дружить :3 </h3>
                    <h3>Мы ждём тебя в нашей уютной кофейне</h3>
                <br />

                <form action="https://yandex.ru/maps/-/CHb57Q3~">
                    <button id="captureBtn">Куда идти <img style="height: 40pt;" src="ylogo.png" alt=""></button>
                </form>                
                <form action="https://t.me/snyandcoffee_place">
                    <button id="captureBtn">Telegram канал <img style="height: 40pt;" src="tglogo.png" alt=""></button>
                </form>

                <!-- <button id="closeMessage">Закрыть</button> -->
            </div>
        </div>


        <div class="private" id="private" ><a class="href" href="private.php" target="_blank">Политика конфиденциальности</a></div>

    </div>


    <script>
        document.getElementById('sendForm').onsubmit = function (event) {
            event.preventDefault(); // предотвращаем отправку формы

            // Получаем значение имени из поля ввода
            var name = document.getElementById('name').value;

            // Выводим имя в тег <H2>
            document.getElementById('output').innerText = 'Привет, ' + name + '!';
        };
    </script>
</body>

</html>