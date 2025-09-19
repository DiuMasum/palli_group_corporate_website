<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Palli Group</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <link rel="icon" href="{{ asset('/uploads/setting/' . $setting->logo_path) }}" type="image/png">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    {{-- <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=Roboto:wght@400;500;700;900&display=swap"
        rel="stylesheet"> --}}

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link rel="stylesheet" href="{{ asset('/web/lib/animate/animate.min.css') }}" />
    <link href="{{ asset('/web/lib/lightbox/css/lightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('/web/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">


    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('/web/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('/web/css/style.css?v6') }}" rel="stylesheet">
    <link href="{{ asset('/web/css/masum.css?v4') }}" rel="stylesheet">
    <link href="{{ asset('/web/css/masumnew.css') }}" rel="stylesheet">
    <link href="{{ asset('/web/css/pllai-group.css') }}" rel="stylesheet">


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('/web/css/slick.css') }}">

    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/font-awesome/3.1.0/css/font-awesome.min.css" />
    <link href="{{ asset('dashboard/css/vendor/toastr.min.css') }}" rel="stylesheet" type="text/css" />
    {{-- <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"> --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


    <style>
        .mt-5 {
            margin-top: -8rem !important;
        }

        .carousel-control-prev,
        .carousel-control-next {
            position: relative !important;
            display: inline-block;
            top: -30px;
            color: #fff;
            background-color: var(--bs-primary) !important;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            transition: 0.3s ease;
            width: 35px;
            height: 35px;
            line-height: 35px;
        }

        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            background-color: var(--bs-dark);
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            font-size: 14px;
            width: 10px;
            height: 10px;
        }

        .vertical-line {
            position: absolute;
            top: 5%;
            right: 0;
            height: 90%;
            width: 2px;
            background-color: #1a1919;
        }


        .carousel-container {
            position: relative;
            z-index: 10;
        }

        .my-5 {
            margin-top: -6rem !important;
        }


        /* about */
        .about-color {
            background-color: #F3F7FF;
        }
    </style>
</head>

@include('web.layouts.header')
<!-- Content Start -->
@yield('content')
<!-- Content End -->


<!-- Footer Start -->
<div class="container-fluid custom-container-size footer wow fadeIn" data-wow-delay="0.2s">

    <div class="py-2 px-4 border-start-0 border-end-0">
        <div class="row g-5 py-5">
            <div class="col-md-6 col-lg-6 col-xl-4">
                <div class="footer-item">
                    <h4 class="mb-4">{{ session('lang') == 'en' ? 'Contact Us' : 'যোগাযোগ ' }}</h4>
                    <div class="d-flex">
                        <i class="fa fa-phone-alt me-3"></i>
                        <p class="">
                            @if(session('lang'))
                                         @if(session('lang') == 'en')
                                            {{ $setting->phone_one }}
                                        @else
                                           {{ getTranslatedValue('settings', 'phone_one', $setting->id) }}
                                        @endif
                            @endif
                            <!--{{ $setting->phone_one }}-->
                        </p>
                    </div>
                    <div class="d-flex">
                        <i class="fas fa-envelope  me-3"></i>
                        <p class="">
                            @if(session('lang'))
                                         @if(session('lang') == 'en')
                                            {{ $setting->email_one }}
                                        @else
                                           {{ getTranslatedValue('settings', 'email_one', $setting->id) }}
                                        @endif
                            @endif
                            <!--{{ $setting->email_one }}-->
                        </p>
                    </div>
                    <div class="d-flex mb-2">
                        <i class="fas fa-map-marker-alt  me-3"></i>
                        <p class="">
                            @if(session('lang'))
                                         @if(session('lang') == 'en')
                                            {{ $setting->contact_address }}
                                        @else
                                           {{ getTranslatedValue('settings', 'contact_address', $setting->id) }}
                                        @endif
                            @endif
                            <!--{{ $setting->contact_address }}-->
                        </p>
                    </div>
                    <h5 class="mb-2 mt-2">{{ session('lang') == 'en' ? 'FOLLOW US' : 'অনুসরণ  করুন' }}</h5>
                    <div class="d-flex mt-3">
                        <a class="btn btn-light btn-sm-square rounded-circle me-3" href="{{ $social->facebook }}"><i
                                class="fab fa-facebook-f text-white"></i></a>
                        <a class="btn btn-light btn-sm-square rounded-circle me-3" href="{{ $social->twitter }}"><i
                                class="fab fa-twitter text-white"></i></a>
                        <a class="btn btn-light btn-sm-square rounded-circle me-3" href="{{ $social->instagram }}"><i
                                class="fab fa-instagram text-white"></i></a>
                        <a class="btn btn-light btn-sm-square rounded-circle me-0" href="{{ $social->linkedin }}"><i
                                class="fab fa-linkedin-in text-white"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-6 col-xl-2">
                <div class="footer-item">
                    <h4 class="mb-4">{{ session('lang') == 'en' ? 'Company' : 'প্রতিষ্ঠান' }}</h4>
                    <a href="{{ route('aboutushistory') }}">{{ session('lang') == 'en' ? 'About Us' : 'আমাদের সম্পর্কে' }}</a>
                    <a href="{{ route('projects') }}">{{ session('lang') == 'en' ? 'Projects' : 'প্রকল্প' }}</a>
                    <a href="{{ route('newsletter') }}">{{ session('lang') == 'en' ? 'Blog' : 'গবেষণা কেন্দ্র' }}</a>
                    <a href="{{ route('gallery') }}">{{ session('lang') == 'en' ? 'Gallery' : 'গ্যালারি' }}</a>
                    <a href="{{ route('aboutus') }}">{{ session('lang') == 'en' ? 'Our Team' : 'আমাদের ফসল' }}</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-2">
                <div class="footer-item">
                    <h4 class="mb-4">{{ session('lang') == 'en' ? 'Links' : 'লিঙ্ক' }}</h4>
                    <a href="{{ route('career') }}">{{ session('lang') == 'en' ? 'Career' : 'কর্মজীবন' }}</a>
                    <a href="{{ route('projects') }}">{{ session('lang') == 'en' ? 'Concern' : 'এখনই কিনুন' }}</a>
                    <a href="{{ route('contactus') }}">{{ session('lang') == 'en' ? 'Contacts' : 'যোগাযোগ করুন' }}</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-6 col-xl-4">
                <div class="footer-item">
                    <h4 class="mb-4">{{ session('lang') == 'en' ? 'Newsletter' : 'নিউজ লেটার' }}</h4>
                    <span class="mb-3">
                        {{ session('lang') == 'en' ? 'Subscribe to our email newsletter to receive useful articles and special offers' : 'দরকারী নিবন্ধ এবং বিশেষ অফার পেতে আমাদের ইমেল নিউজলেটার সাবস্ক্রাইব করুন ' }}
                        </span>


                    <form action="{{ route('subscribe.store') }}" method="POST"
                        class="subscribe-container position-relative mt-3">
                        @csrf
                        <input type="email" name="email"
                            class="rounded-pill border-0 px-4 py-2 subscribe-input text-white"
                            placeholder="Email" required>
                        <button type="submit" class="btn btn-danger subscribe-btn buynow-btn position-absolute">
                            {{ session('lang') == 'en' ? 'Subscribe Now' : 'সাবস্ক্রাইব করুন ' }} <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </form>



                </div>
            </div>
        </div>
        <hr>
        <div class="text-center">
            <span class="">{{ session('lang') == 'en' ? 'Copyright@ 2025 Palli Group' : 'কপিরাইট@ ২০২৪ লাল তীর সিড লিমিটেড ' }}</span>
        </div>
    </div>
</div>
<!-- Footer End -->




<!-- Back to Top -->
<a href="#" class="btn btn-primary btn-lg-square rounded-circle back-to-top"><i class="fa fa-arrow-up"></i></a>


<!-- JavaScript Libraries -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script> <!-- Only one jQuery version -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script> <!-- Bootstrap 5 with Popper.js included -->
<script src="{{ asset('/web/lib/wow/wow.min.js') }}"></script>
<script src="{{ asset('/web/lib/easing/easing.min.js') }}"></script>
<script src="{{ asset('/web/lib/waypoints/waypoints.min.js') }}"></script>
<script src="{{ asset('/web/lib/counterup/counterup.min.js') }}"></script>
<script src="{{ asset('/web/lib/lightbox/js/lightbox.min.js') }}"></script>
<script src="{{ asset('/web/lib/owlcarousel/owl.carousel.min.js') }}"></script>
<script src="{{ asset('/web/js/main_new.js') }}"></script>
    <script src="{{ asset('dashboard/js/vendor/toastr.min.js') }}"></script>

<script src="{{ asset('/web/js/slick.js') }}"></script>

<script type="text/javascript" src="{{ asset('/web/js/turn.min.js') }}"></script>


<script>
    $(window).ready(function() {
        $('#magazine').turn({
            display: 'double',
            acceleration: true,
            gradients: !$.isTouch,
            elevation: 50,
            when: {
                turned: function(e, page) {
                    console.log('Current view: ', $(this).turn('view'));
                }
            }
        });
    });

    function turn_now(val) {
        $('#magazine').turn(val);
    }
    $(window).bind('keydown', function(e) {

        if (e.keyCode == 37)
            $('#magazine').turn('previous');
        else if (e.keyCode == 39)
            $('#magazine').turn('next');

    });
    $(document).ready(function() {
        $('#slick1').slick({
            rows: 2, // Number of rows in the slider
            dots: false, // Disable dots
            arrows: true, // Enable arrows
            infinite: true, // Infinite loop
            speed: 300, // Slide transition speed
            slidesToShow: 4, // Number of slides visible
            slidesToScroll: 4, // Number of slides to scroll at once
            prevArrow: '<button type="button" class="slick-prev"><i class="fa fa-chevron-left"></i></button>',
            nextArrow: '<button type="button" class="slick-next"><i class="fa fa-chevron-right"></i></button>'
        });
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const videos = document.querySelectorAll('video[data-lazy="true"]');

        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const video = entry.target;
                    const src = video.getAttribute('data-src');
                    if (src) {
                        video.setAttribute('src', src); // Set the video source
                        video.removeAttribute('data-src'); // Remove data-src
                    }
                    observer.unobserve(video); // Stop observing the video
                }
            });
        }, {
            rootMargin: '0px',
            threshold: 0.5 // Video should be 50% in view before loading
        });

        videos.forEach(video => {
            observer.observe(video);
        });
    });
</script>
   @toastr_render

    <script type="text/javascript">
        @if($errors->any())
            @foreach($errors->all() as $error)
                toastr["error"]("{{ $error }}");
            @endforeach
        @endif
    </script>

<!-- Template Javascript -->
<script src="{{ asset('/web/js/main_new.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
