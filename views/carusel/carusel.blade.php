<div class="gallery-container">
    <div class="thumb-gallery">
        <button class="trumb-button trumb-button-top" id="scroll-top">
        </button>
        <div class="thumbs" id="gallery">
            @php
                $gallery = json_decode($documentObject['gallery']);
            @endphp

            @if ($gallery && isset($gallery->fieldValue) && is_array($gallery->fieldValue) && count($gallery->fieldValue) > 0)
                @foreach ($gallery->fieldValue as $photo)
                    <div class="thumb-gallery-img">
                        <img src="{{ $photo->image }}" alt="Thumb Image" data-slide-index="0">
                    </div>
                @endforeach
            @else
                <div class="thumb-gallery-img">
                    <img src="assets/images/noimage.jpg" alt="Не загружены фотографии">
                </div>
            @endif
        </div>
        <button class="trumb-button trumb-button-bot" id="scroll-bot">
        </button>
    </div>

    <div class="swiper mySwiper">
        <div class="swiper-wrapper">
            @if ($gallery && isset($gallery->fieldValue) && is_array($gallery->fieldValue) && count($gallery->fieldValue) > 0)
                @foreach ($gallery->fieldValue as $photo)
                    <div class="swiper-slide">
                        <a href="{{ $photo->image }}" data-lightbox="gallery">
                            <img src="{{ $photo->image }}" alt="Image">
                        </a>
                    </div>
                @endforeach
            @else
                <div class="swiper-slide">
                    <img src="assets/images/noimage.jpg" alt="Не загружены фотографии">
                </div>
            @endif
        </div>
    </div>
</div>