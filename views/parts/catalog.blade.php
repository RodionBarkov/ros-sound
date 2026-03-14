<div class="any-content">

    @foreach ($catalog as $item)
        <div class="catalog-item">



            <a class=item-link href="{{ $item->url }}">
                
                    <?
$img = $item->titleimg;
if ($img) {
    echo '<img src="' . $img . '" alt="Ваше изображение">';
                    } else {echo '<img src="assets/images/noimage.jpg" alt="Нет фотографий">';}
?>
                            <div class="grid2">
                <div class="item-text">
                    <h2>{{ $item->pagetitle }}</h2>
                    <p>{{ $item->introtext }}</p>
                </div>
                <div class="item-button">
                    <button href="{{ $item->url }}">Подробнее</button>
                </div>
            </div>
            </a>



        </div>
    @endforeach

</div>
