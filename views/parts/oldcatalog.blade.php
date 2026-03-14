<div class="any-content">

@foreach ($catalog as $item)

                    <div class="catalog-item">



                        <a class=item-link href="{{ $item->url }}">
                            <div class="item-img">



                                <?

                // Предположим, что $multiTVField содержит JSON-строку вашего поля MultiTV
                $multiTVField = $item->gallery; // или как вы получаете данные


                // Декодирование JSON
                $images = json_decode($multiTVField, true);



                // Проверьте, есть ли изображения и извлеките первое
                if (!empty($images) && is_array($images)) {
                    $firstImageUrl = $images['fieldValue'][0]['image'] ?? null; // 'image' — это предполагаемое имя ключа
                    if ($firstImageUrl) {
                        echo '<img src="' . htmlspecialchars($firstImageUrl) . '" alt="Первое изображение">';
                    } else {
                        echo '<img src="assets/images/noimage.jpg" alt="Нет фотографий">';
                    }
                } else {
                    echo '<img src="assets/images/noimage.jpg" alt="Не загружены фотографии">';
                }


            ?>
                            </div>
                            <div class="item-text">
                                <h2>{{ $item->pagetitle }}</h2>
                                <p>{{ $item->introtext }}</p>
                            </div>
                            <div class="item-button">
                                <button href="{{ $item->url }}">Подробнее</button>
                            </div>
                        </a>



                    </div>

        @endforeach

        </div>