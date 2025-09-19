@extends('web.layouts.master')
@section('content')
<style>
    .gallery-details-page-img{
        width: 100%;
        height: auto;
    }

    @media(max-width: 768px){
        .gallery-details-page-img{
            width: 100%;
            height: auto;
        }
    }


    .toggle-btn {
        padding: 12px 50px;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        color: #fff;
        background: linear-gradient(135deg, #d32f2f, #a10000);
        transition: all 0.3s ease;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.15);
        font-size: 16px;
    }

    .toggle-btn:hover {
        background: linear-gradient(135deg, #b71c1c, #7b0000);
        transform: translateY(-2px);
        box-shadow: 0px 6px 15px rgba(0,0,0,0.25);
    }

    .active-btn {
        background: linear-gradient(135deg, #000000, #028a44) !important;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .toggle-btn {
            padding: 10px 25px;
            font-size: 14px;
        }
    }

    @media (max-width: 480px) {
        .toggle-btn {
            padding: 8px 20px;
            font-size: 13px;
        }
    }
</style>


    {{-- breadcrumb section --}}
    <div class="position-relative" style="background: url('{{ asset('uploads/section/' . $section->image_path) }}') center center/cover no-repeat;
           height: 550px; display: flex; align-items: center; justify-content: center;">

        <!-- Overlay -->
        <div class="position-absolute top-0 start-0 w-100 h-100"
            style="background: rgba(0, 0, 0, 0.45); backdrop-filter: blur(3px);"></div>

        <!-- Content -->
        <div class="container text-center position-relative z-2">
            <h4 class="text-white display-4 fw-bold mb-3 wow fadeInDown" data-wow-delay="0.1s"
                style="text-shadow: 2px 2px 10px rgba(0,0,0,0.6);">
                {{ session('lang') == 'en' ? 'Gallery Details' : 'আমাদের সম্পর্কে ' }}
            </h4>

            <!-- Premium Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb d-inline-flex px-4 py-2 rounded-3 wow fadeInDown"
                    data-wow-delay="0.3s"
                    style="background: rgba(255, 255, 255, 0.15);
                        backdrop-filter: blur(10px);
                        border: 1px solid rgba(255, 255, 255, 0.2);
                        box-shadow: 0 4px 20px rgba(0,0,0,0.2);">

                    <li class="breadcrumb-item">
                        <a href="{{ url('/') }}" class="text-white text-decoration-none fw-semibold"
                        style="transition: color 0.3s;">
                        {{ session('lang') == 'en' ? 'Home' : 'হোম' }}
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ url('/gallery') }}" class="text-white text-decoration-none fw-semibold"
                        style="transition: color 0.3s;">
                        {{ session('lang') == 'en' ? 'Gallery' : 'হোম' }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active fw-bold"
                        style="color: #FFD700;">
                        {{ session('lang') == 'en' ? 'Gallery Details' : 'ইতিহাস ' }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>


    <div class="container-fluid custom-container-size d-flex justify-content-center align-items-center" style="margin-top: 40px; margin-bottom: 40px;">
        <div class="text-center">
            <!-- Buttons to Toggle Content -->
            <div class="container d-flex flex-wrap justify-content-center gap-3 mb-4">
                <a href="#" id="showPhotos" class="toggle-btn active-btn">📷 Photos</a>
                <a href="#" id="showVideos" class="toggle-btn">🎥 Videos</a>
            </div>

            <!-- Photos Section -->
            <div class="collapse show" id="photos">
                <div class="container-fluid">
                    <div class="row">
                        @foreach ($photos as $photo)
                            <div class="col-md-3">
                                <img src="{{ asset($photo) }}" alt="Image" class="img-thumbnail gallery-details-page-img"
                                    style="" data-bs-toggle="modal" data-bs-target="#imageModal"
                                    data-bs-img="{{ asset($photo) }}">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Videos Section -->
            <div class="collapse" id="videos">
                <div class="container-fluid">
                    <div class="row">
                        @foreach ($directvideos as $video)
                            <div class="col-md-3 mb-3">
                                <video width="392" height="294" controls>
                                    <source src="{{ asset($video) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>


        </div>
    </div>

    <!-- jQuery script to handle the content toggling -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initially, show photos and hide others
            $("#showPhotos").click(function() {
                $('#photos').collapse('show');
                $('#videos').collapse('hide');
                $('#news').collapse('hide');
            });

            $("#showVideos").click(function() {
                $('#videos').collapse('show');
                $('#photos').collapse('hide');
                $('#news').collapse('hide');
            });

            $("#showNews").click(function() {
                $('#news').collapse('show');
                $('#photos').collapse('hide');
                $('#videos').collapse('hide');
            });
        });
    </script>
@endsection
