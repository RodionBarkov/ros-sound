@extends('layout.app')

@section('content')



<div class="porfolio-div">


    <div class="main-block">

        @php
            $gallery = json_decode($documentObject['gallery']);
        @endphp
        @if ($gallery && isset($gallery->fieldValue) && is_array($gallery->fieldValue) && count($gallery->fieldValue) > 0)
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
        @else
            <div class="item">
                <img src="assets/images/noimage.jpg" alt="Не загружены фотографии">
            </div>
        @endif
    </div>

</div>
@endsection