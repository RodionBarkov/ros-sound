<html>

@include ('parts.header')


<body class="welcome-body">




    <div class="welcome-logo">
        <a href="{{ evo()->getConfig('site_url') }}"><img src="img/logo.png"></a>
    </div>


    <a href="http://ros-sound.ru/" target="_blank" class="welcome-a">
        <div class="welcome">
            <div class="welcome-item">
                <div class="welcome-ico">
                    <img src="img/web.png">
                </div>
                <div class="welcome-content">
                    www.ros-sound.ru
                </div>
            </div>
        </div>
    </a>

    <a href="https://t.me/roskoshniisound" target="_blank" class="welcome-a">
        <div class="welcome">
            <div class="welcome-item">
                <div class="welcome-ico">
                    <img src="img/tg.png">
                </div>
                <div class="welcome-content">
                    Telegram
                </div>
            </div>
        </div>
    </a>

    <a href="https://wa.me/qr/3IVRA6LE3LNII1" target="_blank" class="welcome-a">
        <div class="welcome">
            <div class="welcome-item">
                <div class="welcome-ico">
                    <img src="img/wh.png">
                </div>
                <div class="welcome-content">
                    WhatsApp
                </div>
            </div>
        </div>
    </a>

    <a href="https://www.instagram.com/roskoshniisound/" target="_blank" class="welcome-a">
        <div class="welcome">
            <div class="welcome-item">
                <div class="welcome-ico">
                <img src="img/inst.png">
                </div>
                <div class="welcome-content">
                    Instagram
                </div>
            </div>
        </div>
    </a>

    <a href="tel:+79998481260" class="welcome-a">
        <div class="welcome">
            <div class="welcome-item">
                <div class="welcome-ico">
                    <img src="img/call.png">
                </div>
                <div class="welcome-content">
                +7 (999) 848-12-60
                </div>
            </div>
        </div>
    </a>



    <div class="callback" style="margin-top:20px;">
        @include ('bot.bot')
    </div>

</body>

</html>