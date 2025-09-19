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
                {{ session('lang') == 'en' ? 'Sister Concern' : 'আমাদের সম্পর্কে ' }}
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
                        {{ session('lang') == 'en' ? 'Sister Concern' : 'ইতিহাস ' }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>


    <div class="container-fluid custom-container-size" style="margin-top: 3rem !important; margin-bottom: 3rem !important;">
        <div class="row g-4">
            @foreach ($data as $item)
                <div class="col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="project-card shadow-lg rounded-4 overflow-hidden h-100 d-flex flex-column">

                        <!-- Image -->
                        <div class="project-img position-relative">
                            <img src="{{ asset('uploads/project/' . $item->image_path) }}"
                                alt="{{ $item->title }}"
                                class="img-fluid w-100"
                                style="height: 450px; object-fit: cover;">

                            <div class="project-title-bar bg-gradient position-absolute bottom-0 start-0 w-100 py-2 px-3">
                                <h5 class="text-white mb-0 fw-bold">
                                    @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ \Illuminate\Support\Str::limit($item->title, 35) }}
                                        @else
                                            {{ \Illuminate\Support\Str::limit(getTranslatedValue('projects', 'title', $item->id), 35) }}
                                        @endif
                                    @endif
                                </h5>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-4 d-flex flex-column justify-content-between flex-grow-1">
                            <p class="text-muted mb-3" style="text-align: justify;">
                                @if(session('lang'))
                                    @if(session('lang') == 'en')
                                        {{ \Illuminate\Support\Str::words(strip_tags($item->description2), 35) }}
                                    @else
                                        {{ \Illuminate\Support\Str::words(strip_tags(getTranslatedValue('projects', 'description2', $item->id)), 35) }}
                                    @endif
                                @endif
                            </p>

                            <a href="{{ route('projectsdetails', $item->slug) }}"
                            class="btn btn-gradient rounded-pill px-4 align-self-start">
                            {{ session('lang') == 'en' ? 'SEE DETAILS' : 'আরও পড়ুন'}}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center" style="margin-top: 3rem !important;">
            <div class="pagination-wrapper">
                {{ $data->links() }}
            </div>
        </div>
    </div>

    <!-- CSS -->
    <style>
        /* Card */
        .project-card {
            transition: all 0.35s ease-in-out;
            background: #fff;
        }

        .project-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        /* Image */
        .project-img img {
            transition: transform 0.4s ease;
        }

        .project-card:hover .project-img img {
            transform: scale(1.05);
        }

        /* Gradient title bar */
        .project-title-bar {
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            border-top-right-radius: 15px;
        }

        /* Button */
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

        /* Pagination */
        .pagination-wrapper nav ul {
            display: flex;
            gap: 8px;
        }

        .pagination-wrapper nav ul li a,
        .pagination-wrapper nav ul li span {
            border-radius: 50%;
            padding: 10px 15px;
            background: #f8f9fa;
            border: none;
            transition: all 0.3s;
            font-weight: 500;
        }

        .pagination-wrapper nav ul li.active span,
        .pagination-wrapper nav ul li a:hover {
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            color: #fff !important;
        }

        @media(max-width: 768px) {
            .project-card {
                margin-bottom: 20px;
            }
        }
    </style>

@endsection
