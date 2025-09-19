@extends('web.layouts.master')
@section('content')
    {{-- top image section --}}
    <div class="container-fluid bredcrumb-bg-image"
        style="background: url('{{ asset('uploads/section/' . $section->image_path) }}'); position: relative; overflow: hidden; width: auto; height: 637px; background-position: center center; background-repeat: no-repeat; background-size: cover; padding: 140px 0 60px 0; transition: 0.5s;">
        <div class="container text-center py-5 bredcrumb-bg-img-text" style="max-width: 900px">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">
                {{ session('lang') == 'en' ? 'Farmer`s Success Story' : 'কৃষকদের সাফল্যের গল্প'}}
            </h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ session('lang') == 'en' ? 'Home' : 'হোম' }}</a></li>
                <li class="breadcrumb-item"><a href="#">{{ session('lang') == 'en' ? 'Farmer' : 'কৃষক' }}</a></li>
                <li class="breadcrumb-item"><a href="#">{{ session('lang') == 'en' ? 'Success Stories' : 'সাফল্যের গল্প' }}</a></li>
            </ol>
        </div>
        <div class="bredcrumb-bottom-img-div">
            <img class="bredcrumb-bottom-img" src="{{ asset('/web/img/Group 52 (1).png') }}" alt=""
                style="width: 100%;">
        </div>
    </div>

    {{-- research and development area --}}
    <div class="container-fluid" style="margin-top: 70px">
        <div class="row">
            <div class="col-md-6">
                <div class="rd-details-research-fourimg">
                    <div class="row d-flex flex-column">
                        @php
                            $images = json_decode(@$data->multiple_images, true); // Decode the JSON string to an array
                        @endphp
                        @if (!empty($images) && is_array($images))
                            @forelse ($images as $index=>$image)
                                @if ($index == 0 || $index == 1)
                                    <div class="col-md-6 d-flex flex-row">
                                        @if ($index == 0)
                                            <img src="{{ asset('/uploads/farmer/' . $image) }}" alt=""
                                                class="img-fluid rd-details-research-img1"
                                                style="width: 294px; height: 357px">
                                        @elseif ($index == 1)
                                            <img src="{{ asset('/uploads/farmer/' . $image) }}" alt=""
                                                class="img-fluid rd-details-research-img2"
                                                style="width: 361px; height: 241px">
                                        @endif
                                    </div>
                                @endif
                                @if ($index == 2 || $index == 3)
                                    <div class="col-md-6 d-flex flex-row">
                                        @if ($index == 2)
                                            <img src="{{ asset('/uploads/farmer/' . $image) }}" alt=""
                                                class="img-fluid rd-details-research-img3"
                                                style="width: 297px; height: 215px">
                                        @elseif ($index == 3)
                                            <img src="{{ asset('/uploads/farmer/' . $image) }}" alt=""
                                                class="img-fluid rd-details-research-img4"
                                                style="width: 410px; height: 265px">
                                        @endif
                                    </div>
                                @endif
                            @empty
                            @endforelse
                        @endif
                    </div>
                </div>
                <div class="">
                    <img src="{{ asset('/web/img/Ellipse 4.png') }}" alt=""
                        class="img-fluid rd-details-research-bg">
                </div>
            </div>
            <div class="col-md-6 rd-details-research-textcontent">
                <div class="">
                    <div class="mb-3 d-flex flex-row justify-content-between align-items-center m-Leaves-responsiveness-farmerdetails">
                                    <div>
                                        <img src="{{ asset('/web/img/loader 2.png') }}" alt=""
                                                class="img-fluid">
                                    </div>
                                    <div class="px-2">
                                        <h2 class="text-success rd-details-research-textcontent-h2">
                                            @if(session('lang'))
                                                @if(session('lang') == 'en')
                                                    {{ \Illuminate\Support\Str::limit($data->title, 35) }}
                                                @else
                                                    {{ \Illuminate\Support\Str::limit(getTranslatedValue('farmers', 'title', $data->id), 35) }}
                                                @endif
                                            @endif
                                        </h2>
                                    </div>
                                    <div>
                                        <img src="{{ asset('/web/img/loader 2.png') }}" alt=""
                                                class="img-fluid">
                                    </div>
                    </div>
                </div>
                <p style="text-align: justify !important;">
                    @if(session('lang'))
                        @if(session('lang') == 'en')
                            {{ strip_tags(@$data->description2) }}
                        @else
                            {{ strip_tags(getTranslatedValue('farmers', 'description2', $data->id)) }}
                        @endif
                    @endif
                    <!--{{ strip_tags(@$data->description2) }}-->
                </p>
            </div>
        </div>
    </div>

    {{-- ESTABLISHMENT OF SALINE R&D CENTER AT RAMPAL, BAGERHAT --}}
    <div class="container-fluid" style="margin-top: 100px">
        <div class="row px-4 align-items-stretch equal-height farmers-second-part-sec">
            <!-- First Column -->
            <div class="col-md-6 about-org-content d-flex">
                <div class="w-100">
                    <div class="wow fadeInLeft">
                        <div class="d-flex flex-column">
                            <div>
                                <h2 class="">
                                    @if(session('lang'))
                                         @if(session('lang') == 'en')
                                            {{ $data->title2 }}
                                        @else
                                           {{ getTranslatedValue('farmers', 'title2', $data->id) }}
                                        @endif
                                    @endif
                                    <!--{{ @$data->title2 }}-->
                                </h2>
                            </div>
                        </div>
                    </div>
                    <div class="wow fadeInLeft">
                        <div style="text-align: justify !important;">
                            <p>
                                @if(session('lang'))
                                         @if(session('lang') == 'en')
                                            {{ strip_tags(@$data->description) }}
                                        @else
                                            {{ strip_tags(getTranslatedValue('farmers', 'title2', $data->id)) }}
                                        @endif
                                @endif
                                <!--{{ strip_tags(@$data->description) }}-->
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Second Column -->
            <div class="col-md-6 wow fadeInRight d-flex justify-content-center align-items-center">
                <img src="{{ asset('uploads/farmer/' . @$data->image_path) }}" alt="" class="img-fluid"
                    style="width: 803px; height: 635px; border-radius: 30px;" />
            </div>
        </div>

    </div>
@endsection
