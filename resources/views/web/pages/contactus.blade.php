@extends('web.layouts.master')
@section('content')
    <style>
        iframe {
            width: 100% !important;
            /* Make iframe fill the container */
            height: 554px;
            /* Set a fixed height */
        }

        .contact-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }

        .contact-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 28px rgba(0,0,0,0.12);
        }

        .icon-wrapper {
            width: 80px;
            height: 80px;
            /* background: linear-gradient(135deg, #e63946, #06d6a0); */
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }

        .contact-text {
            font-size: 1rem;
            font-weight: 500;
            color: #333;
            line-height: 1.6;
        }

        .gradient-text {
        background: linear-gradient(90deg, #006241, #00b65e);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        }

        .contact-card {
        background: #fff;
        border: 1px solid rgba(0,0,0,0.05);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
        }
        .contact-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.15);
        }

        .social-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: linear-gradient(135deg, #006241, #00b65e);
        color: #fff;
        font-size: 18px;
        transition: 0.3s;
        }
        .social-btn:hover {
        transform: scale(1.1);
        background: linear-gradient(135deg, #00b65e, #006241);
        }

        .btn-gradient {
        background: linear-gradient(135deg, #006241, #00b65e);
        color: #fff;
        box-shadow: 0 4px 12px rgba(0, 182, 94, 0.4);
        transition: all 0.3s ease;
        }
        .btn-gradient:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 18px rgba(0, 182, 94, 0.6);
        color: #fff;
        }

        .location-heading {
        background: linear-gradient(90deg, #198754, #0d6efd);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        letter-spacing: 1px;
        }

        .location-divider {
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #198754, #0d6efd);
        border-radius: 10px;
        margin-top: 10px;
        }

        .map-wrapper {
        /* max-width: 1000px; */
        height: 600px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .map-wrapper:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.25);
        }

        .map-iframe {
        width: 100%;
        height: 100%;
        border: none;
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
                {{ session('lang') == 'en' ? 'Contact Us' : 'আমাদের সম্পর্কে ' }}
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
                        {{ session('lang') == 'en' ? 'Contact Us' : 'ইতিহাস ' }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>


    {{-- address, phone, email --}}
    <div class="container-fluid custom-container-size contact-section py-5">
        <div class="row g-4">
            <!-- Address -->
            <div class="col-md-4">
                <div class="contact-card text-center p-4 h-100">
                    <div class="icon-wrapper mx-auto mb-3">
                        <img src="{{ asset('/web/img/contact-us3.png') }}" alt="Address" class="img-fluid">
                    </div>
                    <p class="mb-0 contact-text">
                        @if(session('lang'))
                            @if(session('lang') == 'en')
                                {{ $setting->contact_address }}
                            @else
                                {{ getTranslatedValue('settings', 'contact_address', $setting->id) }}
                            @endif
                        @endif
                    </p>
                </div>
            </div>

            <!-- Phone -->
            <div class="col-md-4">
                <div class="contact-card text-center p-4 h-100">
                    <div class="icon-wrapper mx-auto mb-3">
                        <img src="{{ asset('/web/img/contact-us2.png') }}" alt="Phone" class="img-fluid">
                    </div>
                    <p class="mb-0 contact-text">
                        @if(session('lang'))
                            @if(session('lang') == 'en')
                                {{ $setting->phone_one }}
                            @else
                                {{ getTranslatedValue('settings', 'phone_one', $setting->id) }}
                            @endif
                        @endif
                    </p>
                </div>
            </div>

            <!-- Email -->
            <div class="col-md-4">
                <div class="contact-card text-center p-4 h-100">
                    <div class="icon-wrapper mx-auto mb-3">
                        <img src="{{ asset('/web/img/contact-us1.png') }}" alt="Email" class="img-fluid">
                    </div>
                    <p class="mb-0 contact-text">
                        @if(session('lang'))
                            @if(session('lang') == 'en')
                                {{ $setting->email_one }}
                            @else
                                {{ getTranslatedValue('settings', 'email_one', $setting->id) }}
                            @endif
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>


    {{-- get in touch --}}
    <div class="container-fluid custom-container-size py-5">
        <div class="row align-items-center g-5">
            <!-- Left side -->
            <div class="col-lg-5">
                <h1 class="fw-bold display-4 mb-4 gradient-text">
                    {{ session('lang') == 'en' ? 'Get in Touch With Us' : 'আমাদের সাথে যোগাযোগ করুন'}}
                </h1>
                <p class="text-muted fs-5 mb-4">
                    {{ session('lang') == 'en'
                        ? "Have a question about our programs, getting involved, or anything else? We’re just an email away."
                        : "আমাদের প্রোগ্রাম, কীভাবে অংশগ্রহণ করবেন, অথবা অন্য কিছু সম্পর্কে আপনার কোনো প্রশ্ন আছে? আমরা কেবল একটি ইমেল দূরে।"
                    }}
                </p>

                <div class="d-flex gap-3">
                    <a class="social-btn" href="{{ $social->facebook }}"><i class="fab fa-facebook-f"></i></a>
                    <a class="social-btn" href="{{ $social->twitter }}"><i class="fab fa-twitter"></i></a>
                    <a class="social-btn" href="{{ $social->instagram }}"><i class="fab fa-instagram"></i></a>
                    <a class="social-btn" href="{{ $social->linkedin }}"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Right side -->
            <div class="col-lg-7">
                <div class="contact-card p-5 shadow-lg rounded-4">
                    <form action="{{ route('contactusstore') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text" class="form-control form-control-lg rounded-3" name="name"
                                    placeholder="Your Name" required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" class="form-control form-control-lg rounded-3" name="email"
                                    placeholder="E-mail Address" required>
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control form-control-lg rounded-3" name="phone"
                                    placeholder="Phone Number" required>
                            </div>
                            <div class="col-md-6">
                                <select class="form-select form-select-lg rounded-3" name="subject" required>
                                    <option value="" disabled selected>Select Subject</option>
                                    @foreach ($rows as $row)
                                        <option value="{{ $row->id }}">{{ $row->subject_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <textarea class="form-control form-control-lg rounded-3" rows="5" name="message"
                                    placeholder="Write your message" required></textarea>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-gradient rounded-pill px-5 py-3 fw-bold">
                                    {{ session('lang') == 'en' ? 'SEND US A MESSAGE' : 'আমাদের একটি বার্তা পাঠান'}}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    {{-- Dynamic Google Map --}}
    <div class="container-fluid custom-container-size py-5" style="background: #f9fafc;">
        <div class="text-center mb-5">
            <h2 class="fw-bold display-5 location-heading">
                {{ session('lang') == 'en' ? 'Our Location' : 'আমাদের অবস্থান'}}
            </h2>
            <div class="location-divider mx-auto"></div>
        </div>

        @if (!empty($settings->google_map))
            <div class="map-wrapper shadow-lg rounded-4 overflow-hidden mx-auto">
                <iframe src="{{ $settings->google_map }}"
                    class="map-iframe"
                    style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        @else
            <p class="text-center text-muted">Google Map is not available. Please update your settings.</p>
        @endif
    </div>
    

@endsection
