<header>

<title>{{ evo()->getConfig('site_name') }} |
    {{ !empty($documentObject['metatitle']) ? $documentObject['metatitle'] : $documentObject['pagetitle'] }}</title>
<base href="{{ evo()->getConfig('site_url') }}">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<link rel='stylesheet' href='views/css/style.css' type='text/css' />
{{-- <link href="https://fonts.googleapis.com/css2?family=Sen:wght@400;700&display=swap" rel="stylesheet"> --}}



<link rel="stylesheet" href="bot/botstyle.css">
<script src="bot/botscript.js" defer></script>
<script src="bot/botphoneinput.js"></script>



<link rel="stylesheet" href="views/carusel/carusel.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" />

<link rel="shortcut icon" type="image/vnd.microsoft.icon" href="favicon.ico">

</header>