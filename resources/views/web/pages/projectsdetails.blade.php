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
                {{ session('lang') == 'en' ? 'Sister Concern Details' : 'আমাদের সম্পর্কে ' }}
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
                        <a href="{{ url('/projects') }}" class="text-white text-decoration-none fw-semibold"
                            style="transition: color 0.3s;">
                            {{ session('lang') == 'en' ? 'Sister Concern' : 'হোম' }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active fw-bold" style="color: #FFD700;">
                        {{ session('lang') == 'en' ? 'Sister Concern Details' : 'ইতিহাস ' }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>


    <!-- Project Details -->
    <div class="container-fluid custom-container-size py-5">
        <div class="row align-items-center g-5">
            <!-- Left Side Images -->
            <div class="col-lg-6">
                <div class="row g-3">
                    @php
                        $images = json_decode($project->multiple_images, true);
                    @endphp
                    @if (!empty($images) && is_array($images))
                        @foreach ($images as $index=>$image)
                            <div class="col-6">
                                <img src="{{ asset('/uploads/project/' . $image) }}" alt=""
                                    class="img-fluid rounded-4 shadow-sm wow fadeInUp"
                                    data-wow-delay="{{ $index * 0.2 }}s"
                                    style="object-fit: cover; height: 250px; width:100%;">
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Right Side Content -->
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4" style="color:#2F4F4F;">
                    {{ session('lang') == 'en' ? $project->title : getTranslatedValue('projects', 'title', $project->id) }}
                </h2>
                <p class="text-muted" style="text-align: justify;">
                    {{ session('lang') == 'en' ? $project->description : getTranslatedValue('projects', 'description', $project->id) }}
                </p>
            </div>
        </div>
    </div>

    <!-- Project Aims -->
    <div class="container-fluid custom-container-size py-5 bg-light rounded-4 shadow-sm my-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="mb-4">
                    <h3 class="fw-bold text-success border-start border-4 ps-3">
                        {{ session('lang') == 'en' ? 'Project Aims' : 'প্রকল্পের লক্ষ্য' }}
                    </h3>
                </div>
                <p class="text-muted">
                    {{ session('lang') == 'en' ? $project->description2 : getTranslatedValue('projects', 'description2', $project->id) }}
                </p>
                <h5 class="fw-bold mt-4">{{ session('lang') == 'en' ? 'Objectives:' : 'উদ্দেশ্য:' }}</h5>
                <ul class="list-unstyled mt-3">
                    @foreach(explode(',', session('lang') == 'en' ? $project->objectives : getTranslatedValue('projects','objectives',$project->id)) as $objective)
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>{!! $objective !!}</li>
                    @endforeach
                </ul>
            </div>

            <div class="col-lg-6 text-center">
                @if ($project->projects_aim_photo)
                    <div class="position-relative">
                        <img src="{{ asset('uploads/project/' . $project->projects_aim_photo) }}"
                            alt="Project Aims"
                            class="img-fluid rounded-4 shadow-lg wow fadeInRight"
                            style="max-height: 500px; object-fit: cover;">
                        <div class="position-absolute top-0 start-50 translate-middle-x bg-success text-white rounded-pill px-4 py-2 shadow">
                            <h5 class="mb-0">
                                {{ session('lang') == 'en' ? $project->projects_aim_title : getTranslatedValue('projects','projects_aim_title',$project->id) }}
                            </h5>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Partnerships & Key Sections -->
    <div class="container-fluid custom-container-size py-5">
        @php
            $sections = [
                ['title' => session('lang') == 'en' ? 'Partnerships' : 'অংশীদারিত্ব', 'content' => session('lang') == 'en' ? $project->partnership : getTranslatedValue('projects','partnership',$project->id)],
                ['title' => session('lang') == 'en' ? 'Key Information Delivery' : 'মূল তথ্য সরবরাহ', 'content' => session('lang') == 'en' ? $project->key_info : getTranslatedValue('projects','key_info',$project->id)],
                ['title' => session('lang') == 'en' ? 'Key Highlights of Activities' : 'কার্যক্রমের মূল বিষয়গুলি', 'content' => session('lang') == 'en' ? $project->key_highlight : getTranslatedValue('projects','key_highlight',$project->id)],
                ['title' => session('lang') == 'en' ? 'Key Achievements' : 'মূল অর্জনসমূহ', 'content' => session('lang') == 'en' ? $project->key_achievement : getTranslatedValue('projects','key_achievement',$project->id)],
            ];
        @endphp

        <div class="row g-4">
            @foreach($sections as $s)
            <div class="col-lg-6">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100 wow fadeInUp">
                    <h4 class="fw-bold text-success border-start border-4 ps-3 mb-3">{{ $s['title'] }}</h4>
                    <div class="text-muted" style="text-align: justify;">{!! $s['content'] !!}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

@endsection
