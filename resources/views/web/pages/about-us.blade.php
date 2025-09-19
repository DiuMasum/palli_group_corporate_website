@extends('web.layouts.master')
@section('content')
    <style>
        .board-row>.col-md-4:nth-child(n+4) {
            margin-top: 150px;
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
                {{ session('lang') == 'en' ? 'Our Team' : 'আমাদের সম্পর্কে ' }}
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
                        {{ session('lang') == 'en' ? 'Our Team' : 'ইতিহাস ' }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>


    <!-- Chairman Message Section -->
    @php
        $chairmanContent = \App\Models\Section::where('slug','chairman_message')->first();
    @endphp

    <section class="chairman-message-section py-5" style="background: linear-gradient(135deg, #fceeee 0%, #e4e5e6 100%);">
        <div class="container-fluid custom-container-size">
            <div class="row align-items-center g-4">

                <!-- Chairman Image -->
                <div class="col-lg-5 text-center wow fadeInLeft" data-wow-delay="0.2s">
                    <div class="position-relative">
                        <img src="{{ asset('/uploads/chairman_message/' . $chairman_message->image_path) }}"
                            alt="Chairman"
                            class="img-fluid rounded-3 shadow-lg chairman-img">
                    </div>
                </div>

                <!-- Chairman Content -->
                <div class="col-lg-7 wow fadeInRight" data-wow-delay="0.3s"">
                    <div class="p-4">
                        {{-- <p class="lead text-muted mb-4">
                            {{ $chairmanContent->description }}
                        </p> --}}

                        <h5 class="fw-semibold">
                            @if(session('lang'))
                                @if(session('lang') == 'en')
                                    {{ $chairman_message->title }}
                                @else
                                    {{ getTranslatedValue('chairman_messages', 'title', $chairman_message->id) }}
                                @endif
                            @endif
                        </h5>

                        <h5 class="text-primary mb-3">
                            @if(session('lang'))
                                @if(session('lang') == 'en')
                                    {{ $chairman_message->designation }}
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
                                        {{ \Illuminate\Support\Str::words(strip_tags($chairman_message->description), 80) }}
                                    @else
                                        {!! \Illuminate\Support\Str::words(strip_tags(getTranslatedValue('chairman_messages', 'description', $chairman_message->id)), 80) !!}
                                    @endif
                                @endif
                            </p>

                            <p class="full-description text-secondary" style="display:none; text-align: justify;">
                                @if(session('lang'))
                                    @if(session('lang') == 'en')
                                        {{ strip_tags($chairman_message->description) }}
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


    <!-- board of directory -->
    <div class="container-fluid custom-container-size team pb-2 boardofdirectory-margin-top">
        <div class="pb-5">

            <div class="mt-5 text-center" style="margin-top: 3rem !important;">
                <div class="heading-wrapper">
                    <h3 class="premium-title">
                        {{ session('lang') == 'en'
                            ? 'Company Leadership and Department Heads'
                            : 'ডিরেক্টরি বোর্ড মেম্বার' }}
                    </h3>
                    <p class="premium-subtitle">
                        {{ session('lang') == 'en'
                            ? 'Meet the visionaries guiding our success'
                            : 'আমাদের সাফল্যের পেছনের পথপ্রদর্শকদের সাথে পরিচিত হন' }}
                    </p>
                </div>
            </div>

            <div class="total-boarddirectory-content">
                <div class="red-bg-boardofdirectory"></div>
                <div class="px-4 combined-row-boardofdirectory">
                    <div class="row g-4 mt-4 board-row">
                        @foreach ($members as $member)
                            <div class="col-md-4 col-lg-4 col-xl-4 wow fadeInUp" data-wow-delay="0.2s">
                                <div class="text-center position-relative">
                                    <div class="board-dicrescotry-sm-text rounded-3 position-relative mx-auto">
                                        <!-- Image positioned at the top -->
                                        <div class="aboutus-image-container position-absolute top-0 start-50 translate-middle">
                                            <img src="{{ asset('/uploads/member/' . $member->image_path) }}"
                                                class="img-fluid rounded-circle border-white" alt=""
                                                style="width: 323px; height: auto; border: 5px solid white; object-fit: cover;" />
                                        </div>

                                        <!-- Text content centered at the bottom -->
                                        <div class="text-content-sec d-flex flex-column justify-content-center align-items-center h-100">
                                            <h6 class="text-white">
                                                @if(session('lang'))
                                                         @if(session('lang') == 'en')
                                                            {{ $member->title }}
                                                        @else
                                                           {{ getTranslatedValue('members', 'title', $member->id) }}
                                                        @endif
                                                @endif
                                                <!--{{ $member->title }}-->
                                            </h6>
                                            <h5 class="mb-0 text-white">
                                                @if(session('lang'))
                                                    @if(session('lang') == 'en')
                                                        {{ designationName($member->designation_id) }}
                                                    @else
                                                        {{ getTranslatedValue('designations', 'title', $member->id) }}
                                                    @endif
                                                @endif
                                                <!--{{ designationName($member->designation_id) }}-->
                                            </h5>

                                            <!-- Short Description -->
                                            <p class="mb-0 text-white short-text">
                                                @if(session('lang'))
                                                         @if(session('lang') == 'en')
                                                            {!! \Illuminate\Support\Str::words(strip_tags($member->description, '<b><i><u><br>'), 20) !!}
                                                        @else
                                                            {!! \Illuminate\Support\Str::words(strip_tags(getTranslatedValue('members', 'description', $member->id), '<b><i><u><br>'), 20) !!}
                                                        @endif
                                                @endif
                                                <!--{!! \Illuminate\Support\Str::words(strip_tags($member->description, '<b><i><u><br>'), 20) !!}-->
                                            </p>

                                            <!-- Read More Button -->
                                            <div class="py-3">
                                                <button
                                                    class="btn buynow-btn rounded-pill py-2 px-4 my-3 my-lg-0 flex-shrink-0 read-more-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#memberModal"
                                                    data-id="{{ $member->id }}"
                                                    data-title="{{ session('lang') == 'en' ? $member->title : getTranslatedValue('members', 'title', $member->id) }}"
                                                    data-designation="{{ session('lang') == 'en' ? designationName($member->designation_id) : getTranslatedValue('members', 'title', $member->id) }}"
                                                    data-image="{{ asset('/uploads/member/' . $member->image_path) }}"
                                                    data-description="{{ session('lang') == 'en' ? $member->description : getTranslatedValue('members', 'description', $member->id) }}">
                                                    {{ session('lang') == 'en' ? 'READ MORE' : 'আরো পড়ুন' }}
                                                </button>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="memberModal" tabindex="-1" aria-labelledby="memberModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="memberModalLabel"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <img id="memberImage" src="" class="img-fluid rounded-circle mb-3" style="width: 200px; height: 200px; object-fit: cover;" alt="Member Image">
                    </div>
                    <p id="memberDescription"></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const memberModal = document.getElementById("memberModal");

            memberModal.addEventListener("show.bs.modal", function (event) {
                const button = event.relatedTarget; // Button that triggered the modal
                const title = button.getAttribute("data-title");
                const designation = button.getAttribute("data-designation");
                const image = button.getAttribute("data-image");
                const description = button.getAttribute("data-description");

                // Update the modal content
                memberModal.querySelector(".modal-title").textContent = `${title} - ${designation}`;
                memberModal.querySelector("#memberImage").src = image;
                memberModal.querySelector("#memberDescription").innerHTML = description;
            });
        });
    </script>

@endsection
