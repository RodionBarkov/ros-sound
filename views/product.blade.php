@extends('layout.app')

@section('content')


    <div class="product-page">
        <div class="product-div">


            <?
                                        if ($titleimg) {
                                            echo '<img class="img-simple-item" src="' . $titleimg . '" alt="Ваше изображение">';
                                                            } else {echo '<img src="assets/images/noimage.jpg" alt="Нет фотографий">';}
                                        ?>

            <div class="product-sidebar">

                <div class="product-part" id="part-head">
                    <h1>{{ $documentObject['pagetitle'] }}</h1>
                    <p class="introtext">{!! $documentObject['introtext'] !!}</p>
                </div>
                <!-- <div class="product-part" id="part-characteristics">
                                                                        <h3><b>Характеристики</b></h3>
                                                                        {!! $documentObject['characteristics'] !!}

                                                                    </div> -->
                {{-- <div class="product-part" id="part-content">
                    {!! $documentObject['officialdecr'] !!}
                </div> --}}
            </div>

            <!-- <div class="product-content">

                                            </div> -->

        </div>

        <div class="product-content" id="foot">
            <div class="product-officialdecr">
                <div class="product-part" id="part-officialdecr">

                    {!! $documentObject['content'] !!}

                    {!! $documentObject['items'] !!}

                </div>
            </div>

            <!-- @include ('parts.related') -->

            @php
                $gallery = json_decode($documentObject['gallery']);
            @endphp
            @if ($gallery && isset($gallery->fieldValue) && is_array($gallery->fieldValue) && count($gallery->fieldValue) > 0)
                <div class="fotopage">
                    <h2 style="margin:20px; text-align: center;">КАК ЭТО ВЫГЛЯДИТ</h2>
                    <div class="porfolio-div">
                        <div class="main-block">
                            @php
                                // Перемешивание массива фотографий
                                $photos = $gallery->fieldValue;
                                shuffle($photos);
                            @endphp
                            @foreach ($photos as $photo)
                                <div class="item">
                                    <a href="{{ $photo->image }}" data-lightbox="gallery">
                                        <img src="{{ $photo->image }}" alt="Image">
                                    </a>
                                </div>
                            @endforeach
                        </div>

                    </div>
                </div>
            @else
                {{-- <div class="item">
                                <img src="assets/images/noimage.jpg" alt="Не загружены фотографии">
                            </div> --}}
            @endif
        </div>

    </div>
    <div class="callinpage">
        <div class="callback">
            @include ('bot.bot')
        </div>
    </div>

@endsection
