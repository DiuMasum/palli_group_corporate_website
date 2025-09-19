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
                {{ session('lang') == 'en' ? 'About Us' : 'আমাদের সম্পর্কে ' }}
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
                        {{ session('lang') == 'en' ? 'About Us' : 'ইতিহাস ' }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>


    {{-- Company Overview --}}
    <div class="container-fluid custom-container-size py-5"
        style="background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);">
        <div class="px-4">
            <div class="row align-items-center g-5">

                <!-- Left Content -->
                <div class="col-md-6 wow fadeInLeft" data-wow-delay="0.2s">
                    <!-- Title with gold dividers -->
                    <div class="d-flex align-items-center justify-content-center justify-content-md-start mb-4">
                        <div class="flex-grow-1 border-top border-2 border-warning"></div>
                        <h2 class="mx-3 text-success fw-bold text-uppercase mb-0">
                            {{ session('lang') == 'en' ? 'Company Overview' : 'কোম্পানির ইতিহাস'}}
                        </h2>
                        <div class="flex-grow-1 border-top border-2 border-warning"></div>
                    </div>

                    <!-- Subtitle -->
                    <h2 class="mb-4 custom-letter-spacing fw-semibold"
                        style="color:#222; letter-spacing:1px;">
                        @if(session('lang'))
                            @if(session('lang') == 'en')
                                {{ $history->title }}
                            @else
                                {{ getTranslatedValue('company_histories', 'title', $history->id) }}
                            @endif
                        @endif
                    </h2>

                    <!-- Description -->
                    <p class="mb-4 fs-5 text-muted" style="text-align: justify;">
                        @if(session('lang'))
                            @if(session('lang') == 'en')
                                {{ strip_tags(@$history->description) }}
                            @else
                                {{ strip_tags(getTranslatedValue('company_histories', 'description', $history->id)) }}
                            @endif
                        @endif
                    </p>

                    <!-- CTA Button -->
                    <a href="{{ url('/about') }}"
                    class="btn btn-success px-4 py-2 rounded-pill shadow-sm"
                    style="font-weight: 500; transition: 0.3s;">
                        {{ session('lang') == 'en' ? 'Learn More' : 'আরও জানুন' }}
                    </a>
                </div>

                <!-- Right Image -->
                <div class="col-md-6 wow fadeInRight d-flex justify-content-center" data-wow-delay="0.3s">
                    <div class="shadow-lg rounded-4 overflow-hidden"
                        style="max-width: 700px; border: 6px solid #fff;">
                        <img src="{{ asset('/uploads/history/' . @$history->image_path) }}"
                            alt="Company Overview"
                            class="img-fluid"
                            style="object-fit: cover; width:100%; height:auto;">
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- Vision & Mission Section --}}
    <section class="py-5" style="background: linear-gradient(135deg, #fceeee 0%, #e4e5e6 100%);">
        <div class="container-fluid custom-container-size">
            <!-- Section Title -->
            <div class="text-center mb-5 wow fadeInDown" data-wow-delay="0.1s">
                <h2 class="fw-bold text-success text-uppercase">Our Vision & Mission</h2>
                <p class="text-muted mt-2 fs-5">Building a better future with clear purpose and direction</p>
                <div class="mx-auto mt-3" style="width: 80px; height: 3px; background: #28a745; border-radius: 2px;"></div>
            </div>

            <div class="row g-4 align-items-stretch">
                <!-- Vision Card -->
                <div class="col-md-6 wow fadeInLeft" data-wow-delay="0.2s">
                    <div class="card border-0 shadow-lg h-100 rounded-4 p-4">
                        <div class="card-body text-center">
                            <div class="mb-4">
                                <i class="fas fa-eye fa-3x text-success"></i>
                            </div>
                            <h4 class="fw-bold text-dark mb-3">Our Vision</h4>
                            <p class="text-muted fs-5" style="text-align: justify;">
                                To become a leading organization recognized for innovation, excellence, and positive impact
                                in society, creating sustainable growth and empowering future generations.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Mission Card -->
                <div class="col-md-6 wow fadeInRight" data-wow-delay="0.3s">
                    <div class="card border-0 shadow-lg h-100 rounded-4 p-4">
                        <div class="card-body text-center">
                            <div class="mb-4">
                                <i class="fas fa-bullseye fa-3x text-success"></i>
                            </div>
                            <h4 class="fw-bold text-dark mb-3">Our Mission</h4>
                            <p class="text-muted fs-5" style="text-align: justify;">
                                To deliver high-quality solutions and services with integrity, commitment, and innovation,
                                ensuring customer satisfaction and contributing to the progress of our community and nation.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Chairman Message Section -->
    @php
        $chairmanContent = \App\Models\Section::where('slug','chairman_message')->first();
    @endphp

    <section class="chairman-message-section py-5">
        <div class="container-fluid custom-container-size">
            <div class="row align-items-center g-4">

                <!-- Chairman Image -->
                <div class="col-lg-5 text-center wow fadeInLeft" data-wow-delay="0.2s">
                    <div class="position-relative">
                        <img src="{{ asset('/uploads/chairman_message/' . $data['chairman_message']->image_path) }}"
                            alt="Chairman"
                            class="img-fluid rounded-3 shadow-lg chairman-img">
                    </div>
                </div>

                <!-- Chairman Content -->
                <div class="col-lg-7 wow fadeInRight" data-wow-delay="0.3s"">
                    <div class="p-4">
                        <h2 class="fw-bold mb-3 text-dark">
                            {{ $chairmanContent->title }}
                        </h2>
                        {{-- <p class="lead text-muted mb-4">
                            {{ $chairmanContent->description }}
                        </p> --}}

                        <h5 class="fw-semibold">
                            @if(session('lang'))
                                @if(session('lang') == 'en')
                                    {{ $data['chairman_message']->title }}
                                @else
                                    {{ getTranslatedValue('chairman_messages', 'title', $chairman_message->id) }}
                                @endif
                            @endif
                        </h5>

                        <h5 class="text-primary mb-3">
                            @if(session('lang'))
                                @if(session('lang') == 'en')
                                    {{ $data['chairman_message']->designation }}
                                @else
                                    {{ getTranslatedValue('chairman_messages', 'designation', $chairman_message->id) }}
                                @endif
                            @endif
                        </h5>

                        <!-- Description -->
                        <div class="chairman-description">
                            <p class="short-description text-secondary" style="text-align: justify;">
                                @if(session('lang'))
                                    @if(session('lang') == 'en')
                                        {{ \Illuminate\Support\Str::words(strip_tags($data['chairman_message']->description), 80) }}
                                    @else
                                        {!! \Illuminate\Support\Str::words(strip_tags(getTranslatedValue('chairman_messages', 'description', $chairman_message->id)), 80) !!}
                                    @endif
                                @endif
                            </p>

                            <p class="full-description text-secondary" style="display:none; text-align: justify;">
                                @if(session('lang'))
                                    @if(session('lang') == 'en')
                                        {{ strip_tags($data['chairman_message']->description) }}
                                    @else
                                        {!! strip_tags(getTranslatedValue('chairman_messages', 'description', $chairman_message->id)) !!}
                                    @endif
                                @endif
                            </p>
                        </div>

                        <!-- Read More Button -->
                        <a href="javascript:void(0);" id="read-more-btn"
                        class="btn btn-success rounded-pill px-4 mt-3 shadow-sm">
                            READ MORE
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- JS -->
    <script>
        document.getElementById('read-more-btn').addEventListener('click', function() {
            var shortDesc = document.querySelector('.short-description');
            var fullDesc = document.querySelector('.full-description');

            if (shortDesc.style.display === 'none') {
                shortDesc.style.display = 'block';
                fullDesc.style.display = 'none';
                this.textContent = 'READ MORE';
            } else {
                shortDesc.style.display = 'none';
                fullDesc.style.display = 'block';
                this.textContent = 'READ LESS';
            }
        });
    </script>

    <!-- CSS -->
    <style>
        .chairman-message-section {
            background: #ffffff;
        }

        .chairman-img {
            max-width: 100%;
            border-radius: 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .chairman-img:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .chairman-description p {
            font-size: 1rem;
            line-height: 1.7;
        }

        @media (max-width: 767px) {
            .chairman-message-section {
                text-align: center;
            }
            .chairman-img {
                max-width: 240px;
            }
        }
    </style>


    <!-- Timeline / History Section -->
    <section class="timeline-section py-5">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold text-dark">Our Journey</h2>
                <p class="text-muted">Milestones that shaped our vision and growth</p>
            </div>

            <div class="timeline">
                <!-- Timeline Item -->
                <div class="timeline-item left" data-aos="fade-right" data-aos-duration="1000">
                    <div class="timeline-content shadow-lg rounded-3 p-4">
                        <h4 class="fw-semibold text-primary">1990 - Company Founded</h4>
                        <p class="text-secondary mb-0">
                            Our humble beginnings started with a small team of passionate individuals
                            dedicated to innovation and excellence.
                        </p>
                    </div>
                </div>

                <!-- Timeline Item -->
                <div class="timeline-item right" data-aos="fade-left" data-aos-duration="1000">
                    <div class="timeline-content shadow-lg rounded-3 p-4">
                        <h4 class="fw-semibold text-primary">2005 - Expansion</h4>
                        <p class="text-secondary mb-0">
                            Expanded operations internationally, reaching new markets and customers worldwide.
                        </p>
                    </div>
                </div>

                <!-- Timeline Item -->
                <div class="timeline-item left" data-aos="fade-right" data-aos-duration="1000">
                    <div class="timeline-content shadow-lg rounded-3 p-4">
                        <h4 class="fw-semibold text-primary">2015 - Innovation Award</h4>
                        <p class="text-secondary mb-0">
                            Recognized globally for outstanding contribution to technology and innovation.
                        </p>
                    </div>
                </div>

                <!-- Timeline Item -->
                <div class="timeline-item right" data-aos="fade-left" data-aos-duration="1000">
                    <div class="timeline-content shadow-lg rounded-3 p-4">
                        <h4 class="fw-semibold text-primary">2023 - Future Vision</h4>
                        <p class="text-secondary mb-0">
                            Moving forward with cutting-edge solutions, aiming to transform industries and
                            empower communities.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CSS -->
    <style>
        .timeline-section {
            background: #f9fafc;
            overflow: hidden;
        }

        .timeline {
            position: relative;
            max-width: 900px;
            margin: auto;
            padding: 20px 0;
        }

        .timeline::after {
            content: '';
            position: absolute;
            width: 4px;
            background: linear-gradient(180deg, #0f2027, #203a43, #2c5364);
            top: 0;
            bottom: 0;
            left: 50%;
            margin-left: -2px;
            border-radius: 2px;
        }

        .timeline-item {
            padding: 20px 30px;
            position: relative;
            width: 50%;
        }

        .timeline-item.left {
            left: 0;
            text-align: right;
        }

        .timeline-item.right {
            left: 50%;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            top: 20px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #fff;
            border: 4px solid #2c5364;
            z-index: 1;
        }

        .timeline-item.left::before {
            right: -12px;
        }

        .timeline-item.right::before {
            left: -12px;
        }

        .timeline-content {
            background: #fff;
            border-radius: 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .timeline-content:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .timeline::after {
                left: 8px;
            }

            .timeline-item {
                width: 100%;
                padding-left: 40px;
                padding-right: 25px;
                text-align: left !important;
            }

            .timeline-item.left,
            .timeline-item.right {
                left: 0;
            }

            .timeline-item::before {
                left: 0;
            }
        }
    </style>

    <!-- AOS Library -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            offset: 120,
            duration: 1000,
            easing: 'ease-in-out',
            once: true
        });
    </script>


@endsection
