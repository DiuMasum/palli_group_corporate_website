<div class="header-carousel owl-carousel position-relative">
    @foreach ($sliders as $slider)
        <div class="header-carousel-item position-relative">

            @php
                // Detect file type (image or video)
                $filePath = 'uploads/slider/' . $slider->image_path;
                $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                $isVideo = in_array($extension, ['mp4', 'webm', 'ogg']); // video formats
            @endphp

            <!-- Media Section -->
            @if ($isVideo)
                <video autoplay muted loop playsinline
                    class="w-100 h-100 position-absolute top-0 start-0"
                    style="object-fit: cover;">
                    <source src="{{ asset($filePath) }}" type="video/{{ $extension }}">
                </video>
            @else
                <img src="{{ asset($filePath) }}"
                     alt="Slider Image"
                     class="w-100 h-100 position-absolute top-0 start-0"
                     style="object-fit: cover;">
            @endif

            <!-- Overlay Content -->
            <div class="carousel-caption position-absolute top-50 translate-middle-y w-100">
                <div class="container">
                    <div class="row gy-0 gx-5 align-items-center">
                        <!-- Text Content -->
                        <div class="col-xl-7 animated fadeInLeft py-5">
                            <div class="text-sm-center text-md-start">
                                <h4 class="bg-success custom-bg-size py-2 text-white text-uppercase fw-bold mb-4 buynow-btn">
                                    @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ $slider->title }}
                                        @else
                                            {{ getTranslatedValue('sliders', 'title', $slider->id) }}
                                        @endif
                                    @endif
                                </h4>
                                <h1 class="display-4 text-uppercase text-white mb-4">
                                    @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ strip_tags($slider->description) }}
                                        @else
                                            {!! strip_tags(getTranslatedValue('sliders', 'description', $slider->id)) !!}
                                        @endif
                                    @endif
                                </h1>
                                <p class="mb-5 fs-5">
                                    @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ strip_tags($slider->short_description) }}
                                        @else
                                            {!! strip_tags(getTranslatedValue('sliders', 'short_description', $slider->id)) !!}
                                        @endif
                                    @endif
                                </p>
                            </div>
                        </div>
                        <!-- Optional Right Column -->
                        <div class="col-lg-0 col-xl-5"></div>
                    </div>
                </div>
            </div>

        </div>
    @endforeach
</div>

<!-- Custom Navigation Buttons -->
{{-- <div class="carousel-nav">
    <button class="carousel-prev btn btn-success position-absolute top-50 start-0 translate-middle-y">
        <i class="fa fa-chevron-left"></i>
    </button>
    <button class="carousel-next btn btn-success position-absolute top-50 end-0 translate-middle-y">
        <i class="fa fa-chevron-right"></i>
    </button>
</div> --}}


{{-- <script>
$(document).ready(function(){
    var owl = $(".header-carousel");

    owl.owlCarousel({
        items: 1,
        loop: true,
        autoplay: true,
        autoplayTimeout: 5000, // 5 seconds
        autoplayHoverPause: true,
        animateOut: 'fadeOut',
        animateIn: 'fadeIn',
        smartSpeed: 1000,
        dots: false,
        nav: false
    });

    // Custom Nav
    $(".carousel-prev").click(function(){
        owl.trigger('prev.owl.carousel');
    });

    $(".carousel-next").click(function(){
        owl.trigger('next.owl.carousel');
    });
});
</script> --}}
