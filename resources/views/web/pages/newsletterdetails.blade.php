@extends('web.layouts.master')

@section('content')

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
                {{ session('lang') == 'en' ? 'Blog Details' : 'আমাদের সম্পর্কে ' }}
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
                        <a href="{{ route('newsletterdetails', $article->id) }}" class="text-white text-decoration-none fw-semibold"
                        style="transition: color 0.3s;">
                        {{ session('lang') == 'en' ? 'Blog' : 'হোম' }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active fw-bold"
                        style="color: #FFD700;">
                        {{ $article->title }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>


    {{-- Article Details Section --}}
    <div class="container-fluid custom-container-size" style="margin-top: 3rem !important; margin-bottom: 3rem !important;">
        <div class="row justify-content-center">
            <div class="col-md-12">

                <!-- Blog Card -->
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

                    <!-- Blog Image -->
                    <div class="position-relative">
                        <img src="{{ asset('/uploads/article/' . $article->image_path) }}"
                            alt="{{ $article->title }}"
                            class="img-fluid w-100"
                            style="object-fit: cover;">
                        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-25"></div>
                    </div>

                    <!-- Blog Content -->
                    <div class="card-body p-5">

                        <!-- Title -->
                        <h1 class="fw-bold text-dark mb-4 text-center" style="line-height: 1.4;">
                            @if(session('lang'))
                                @if(session('lang') == 'en')
                                    {{ $article->title }}
                                @else
                                    {{ getTranslatedValue('articles', 'title', $article->id) }}
                                @endif
                            @endif
                        </h1>

                        <!-- Meta Info -->
                        <div class="d-flex justify-content-center align-items-center mb-4 text-muted small">
                            <i class="bi bi-calendar3 me-2"></i>
                            {{ \Carbon\Carbon::parse($article->date)->format('d M, Y') }}
                            <span class="mx-3">|</span>
                            <i class="bi bi-person-circle me-2"></i>
                            {{ session('lang') == 'en' ? 'Admin' : 'অ্যাডমিন' }}
                        </div>

                        <!-- Blog Description -->
                        <div class="article-content text-muted fs-6" style="line-height: 1.8;">
                            @if(session('lang'))
                                @if(session('lang') == 'en')
                                    {!! $article->description !!}
                                @else
                                    {!! getTranslatedValue('articles', 'description', $article->id) !!}
                                @endif
                            @endif
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Extra Styling -->
    <style>
        .article-content p {
            margin-bottom: 1.2rem;
        }
        .article-content img {
            max-width: 100%;
            border-radius: 10px;
            margin: 20px 0;
        }
        .article-content h2,
        .article-content h3,
        .article-content h4 {
            margin-top: 2rem;
            margin-bottom: 1rem;
            font-weight: bold;
            color: #2c3e50;
        }
    </style>


@endsection
