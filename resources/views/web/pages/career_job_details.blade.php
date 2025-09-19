@extends('web.layouts.master')
@section('content')

    {{-- breadcrumb section --}}
    <div class="position-relative"
        style="background: url('{{ asset('uploads/section/' . $section->image_path) }}') center center/cover no-repeat;
           height: 550px; display: flex; align-items: center; justify-content: center;">

        <!-- Overlay -->
        <div class="position-absolute top-0 start-0 w-100 h-100"
            style="background: rgba(0, 0, 0, 0.45); backdrop-filter: blur(3px);"></div>

        <!-- Content -->
        <div class="container text-center position-relative z-2">
            <h4 class="text-white display-4 fw-bold mb-3 wow fadeInDown" data-wow-delay="0.1s"
                style="text-shadow: 2px 2px 10px rgba(0,0,0,0.6);">
                {{ session('lang') == 'en' ? 'Job Details' : 'আমাদের সম্পর্কে ' }}
            </h4>

            <!-- Premium Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb d-inline-flex px-4 py-2 rounded-3 wow fadeInDown" data-wow-delay="0.3s"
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
                        <a href="{{ route('career') }}" class="text-white text-decoration-none fw-semibold"
                            style="transition: color 0.3s;">
                            {{ session('lang') == 'en' ? 'Career' : 'হোম' }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active fw-bold" style="color: #FFD700;">
                        {{ session('lang') == 'en' ? 'Job Details' : 'ইতিহাস ' }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>


    <div class="text-center crops-margin mb-3 wow fadeInUp">
        <h3 class="text-success fw-bold pb-2">
            {{ session('lang') == 'en' ? 'Job Details Description' : 'কাজের বিবরণ বিবরণ   '}}
        </h3>
    </div>

    <div class="container mt-3">
        @if(session('lang'))
            @if(session('lang') == 'en')
                {!! $career->job_description !!}
            @else
                {!! getTranslatedValue('careers', 'job_description', $career->id) !!}
            @endif
        @endif
        <!--<p>{!! $career->job_description !!}</p>-->
    </div>

    <div class="text-center mt-4" style="margin-bottom: 3rem !important;">
        <a href="{{route('apply-now',$career->slug)}}" class="btn btn-danger btn-sm ms-2">{{ session('lang') == 'en' ? 'APPLY NOW' : 'আবেদন করুন' }}</a>
    </div>

@endsection
