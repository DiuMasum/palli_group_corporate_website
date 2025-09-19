@extends('web.layouts.master')
@section('content')
    <style>
        .card-gallery-image{
            width: 100%;
            height: auto;
            object-fit: cover;
        }

        @media(max-width: 768px){
            .card-gallery-image{
                width: 100%;
                height: auto;
                object-fit: cover;
            }
        }


        .gallery-card {
        height: 100%;
        border-radius: 18px;
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        }
        .gallery-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.25);
        }

        .gallery-img {
        object-fit: cover;
        height: 280px;
        transition: transform 0.5s ease;
        }
        .gallery-card:hover .gallery-img {
        transform: scale(1.08);
        }

        .gallery-overlay {
        position: absolute;
        inset: 0;
        background: rgba(35, 141, 91, 0.8); /* Bootstrap green overlay */
        opacity: 0;
        transition: opacity 0.4s ease;
        }
        .gallery-card:hover .gallery-overlay {
        opacity: 1;
        }

        .gallery-title {
        font-size: 1.5rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        animation: fadeInUp 0.6s ease;
        }

        .gallery-caption {
        background: #fff;
        border-radius: 0 0 18px 18px;
        transition: background 0.3s ease;
        }
        .gallery-card:hover .gallery-caption {
        background: #f8f9fa;
        }

        @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive tweaks */
        @media (max-width: 768px) {
        .gallery-img {
            height: 220px;
        }
        .gallery-title {
            font-size: 1.2rem;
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
                {{ session('lang') == 'en' ? 'Gallery' : 'আমাদের সম্পর্কে ' }}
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
                    <li class="breadcrumb-item active fw-bold"
                        style="color: #FFD700;">
                        {{ session('lang') == 'en' ? 'Gallery' : 'ইতিহাস ' }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>


    {{-- Gallery Section --}}
    <div class="container-fluid custom-container-size py-5">
        <div class="row g-4">
            @foreach ($rows as $row)
                <div class="col-sm-6 col-lg-4">
                    <a href="{{ route('gallerydetails', ['id' => $row->id]) }}" class="gallery-card d-block position-relative overflow-hidden rounded-4 shadow-lg">

                        <!-- Image -->
                        <img src="{{ asset($row->image) }}"
                            alt="{{ $row->title }}"
                            class="img-fluid gallery-img w-100 h-100">

                        <!-- Hover Overlay -->
                        <div class="gallery-overlay d-flex flex-column justify-content-center align-items-center text-center p-4">
                            <h3 class="fw-bold text-white gallery-title">
                                @if(session('lang'))
                                    @if(session('lang') == 'en')
                                        {{ $row->title }}
                                    @else
                                        {{ getTranslatedValue('gallery_sections', 'title', $row->id) }}
                                    @endif
                                @endif
                            </h3>
                        </div>

                        <!-- Bottom Caption -->
                        <div class="gallery-caption text-center py-3">
                            <h5 class="mb-0 text-dark fw-semibold">
                                @if(session('lang'))
                                    @if(session('lang') == 'en')
                                        {{ $row->title }}
                                    @else
                                        {{ getTranslatedValue('gallery_sections', 'title', $row->id) }}
                                    @endif
                                @endif
                            </h5>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center" style="margin-top: 3rem !important;">
            {{ $rows->links() }}
        </div>
    </div>


@endsection
