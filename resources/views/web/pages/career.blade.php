@extends('web.layouts.master')
@section('content')
    <style>
        .custom-gap-career {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: -30px;
        }

        .custom-gap-career>div {
            margin-right: 310px;
        }

        .custom-gap-career>div:last-child {
            margin-right: 0;
        }
    </style>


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
                {{ session('lang') == 'en' ? 'Career' : 'আমাদের সম্পর্কে ' }}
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
                    <li class="breadcrumb-item active fw-bold" style="color: #FFD700;">
                        {{ session('lang') == 'en' ? 'Career' : 'ইতিহাস ' }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>


    <div class="container-fluid custom-container-size" style="margin-top: 3rem !important;">
        <div class="text-center wow fadeInUp">
            @foreach ($rows as $row)
                <h2 class="fw-bold mb-3" style="color: #2C3E50;">
                    @if (session('lang') == 'en')
                        {{ $row->short_desc }}
                    @else
                        {{ getTranslatedValue('career_indices', 'short_desc', $row->id) }}
                    @endif
                </h2>
                <p class="text-muted w-75 mx-auto">
                    @if (session('lang') == 'en')
                        {{ strip_tags($row->long_desc) }}
                    @else
                        {{ strip_tags(getTranslatedValue('career_indices', 'long_desc', $row->id)) }}
                    @endif
                </p>
            @endforeach
        </div>

        @php
            $careers = \App\Models\Career::get();
        @endphp

        <div class="container-fluid custom-container-size" style="margin-bottom: 3rem !important; margin-top: 2rem !important;">
            <div class="text-center mb-4 wow fadeInUp">
                <h3 class="text-success fw-bold">
                    @if (session('lang') == 'en')
                        {{ $row->title_two }}
                    @else
                        {{ getTranslatedValue('career_indices', 'title_two', $row->id) }}
                    @endif
                </h3>
                <div class="divider mx-auto my-3"></div>
            </div>

            <div class="card shadow-lg border-0 rounded-4 p-4 wow fadeInUp" data-wow-delay="0.2s"
                style="background: #ffffff; backdrop-filter: blur(10px);">
                <div class="table-responsive">
                    <table class="table align-middle text-center">
                        <thead class="bg-success text-white rounded-top">
                            <tr>
                                <th>{{ session('lang') == 'en' ? 'Job Title' : 'পদের নাম' }}</th>
                                <th>{{ session('lang') == 'en' ? 'Department' : 'বিভাগ' }}</th>
                                <th>{{ session('lang') == 'en' ? 'Location' : 'স্থান' }}</th>
                                <th>{{ session('lang') == 'en' ? 'Type' : 'টাইপ' }}</th>
                                <th>{{ session('lang') == 'en' ? 'Action' : 'অ্যাকশন' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($careers as $key => $career)
                                <tr class="career-row">
                                    <td>
                                        <a href="{{ route('careerjobdetails', $career->id) }}"
                                            class="text-decoration-none fw-semibold text-dark">
                                            @if (session('lang') == 'en')
                                                {{ $career->title }}
                                            @else
                                                {{ getTranslatedValue('careers', 'title', $career->id) }}
                                            @endif
                                        </a>
                                    </td>
                                    <td>
                                        @if (session('lang') == 'en')
                                            {{ $career->department }}
                                        @else
                                            {{ getTranslatedValue('careers', 'department', $career->id) }}
                                        @endif
                                    </td>
                                    <td>
                                        @if (session('lang') == 'en')
                                            {{ $career->location }}
                                        @else
                                            {{ getTranslatedValue('careers', 'location', $career->id) }}
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-success px-3 py-2 shadow-sm">
                                            @if (session('lang') == 'en')
                                                {{ $career->type }}
                                            @else
                                                {{ getTranslatedValue('careers', 'type', $career->id) }}
                                            @endif
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('apply-now', $career->slug) }}"
                                            class="btn btn-danger btn-sm rounded-pill px-4 shadow-sm">
                                            {{ session('lang') == 'en' ? 'APPLY' : 'আবেদন করুন' }}
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <style>
        .divider {
            width: 80px;
            height: 3px;
            background: #d70000;
            border-radius: 10px;
        }

        .career-row:nth-child(even) {
            background: #f9f9f9;
        }

        .career-row:hover {
            background: #f1f1f1;
            transition: all 0.3s ease;
        }

        thead th {
            font-size: 15px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-danger {
            background: linear-gradient(45deg, #d70000, #b80000);
            border: none;
            font-weight: 600;
        }

        .btn-danger:hover {
            background: linear-gradient(45deg, #b80000, #900000);
        }
    </style>




    @endsection
