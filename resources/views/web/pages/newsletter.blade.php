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
                {{ session('lang') == 'en' ? 'Blog' : 'আমাদের সম্পর্কে ' }}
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
                        {{ session('lang') == 'en' ? 'Blog' : 'ইতিহাস ' }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>


    <!-- News & Blogs Section -->
    <div class="container-fluid custom-container-size" style="margin-top: 60px;">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-dark display-6">
                {{ session('lang') == 'en' ? 'News & Blogs' : 'সংবাদ ও ব্লগ' }}
            </h2>
            <p class="text-muted mt-2">
                {{ session('lang') == 'en'
                    ? 'Stay updated with our latest articles, news and stories'
                    : 'আমাদের সর্বশেষ নিবন্ধ, সংবাদ এবং গল্পগুলি সম্পর্কে আপডেট থাকুন' }}
            </p>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach ($articles as $blog)
                <div class="col">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 blog-card">
                        <!-- Blog Image -->
                        <div class="position-relative overflow-hidden">
                            <img src="{{ asset('/uploads/article/' . $blog->image_path) }}"
                                class="img-fluid blog-card-img"
                                alt="{{ $blog->title }}">
                            <span class="badge bg-success position-absolute top-0 start-0 m-3 px-3 py-2 shadow">
                                {{ \Carbon\Carbon::parse($blog->date)->format('d M, Y') }}
                            </span>
                        </div>

                        <!-- Blog Content -->
                        <div class="card-body text-start p-4 d-flex flex-column">
                            <span class="text-muted small mb-2">
                                <i class="bi bi-newspaper me-1"></i>
                                {{ session('lang') == 'en' ? 'News' : 'খবর' }}
                            </span>

                            <!-- Title -->
                            <h5 class="card-title fw-bold text-dark mb-3">
                                @if(session('lang') == 'en')
                                    {{ $blog->title }}
                                @else
                                    {{ getTranslatedValue('articles', 'title', $blog->id) }}
                                @endif
                            </h5>

                            <!-- Short Description -->
                            <p class="card-text text-muted flex-grow-1">
                                @if(session('lang') == 'en')
                                    {{ implode(' ', array_slice(explode(' ', strip_tags($blog->description)), 0, 20)) }}...
                                @else
                                    {{ implode(' ', array_slice(explode(' ', strip_tags(getTranslatedValue('articles', 'title', $blog->id))), 0, 20)) }}...
                                @endif
                            </p>

                            <!-- Read More Button -->
                            <a href="{{ route('newsletterdetails', $blog->id) }}"
                                class="btn btn-gradient rounded-pill mt-3 align-self-start px-4 py-2">
                                {{ session('lang') == 'en' ? 'Read More' : 'আরো পড়ুন' }}
                                <i class="bi bi-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center" style="margin-top: 3rem !important;">
            {{ $articles->withQueryString()->links() }}
        </div>
    </div>


    <!-- Extra Styling -->
    <style>
        .blog-card {
            transition: transform 0.35s ease, box-shadow 0.35s ease;
        }
        .blog-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }
        .blog-card-img {
            height: 260px;
            width: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .blog-card:hover .blog-card-img {
            transform: scale(1.08);
        }
        .btn-gradient {
            background: linear-gradient(90deg, #198754, #0dcaf0);
            color: #fff;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-gradient:hover {
            background: linear-gradient(90deg, #0dcaf0, #198754);
            transform: translateY(-2px);
        }
    </style>

@endsection
