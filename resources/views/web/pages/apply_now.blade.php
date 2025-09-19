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
                {{ session('lang') == 'en' ? 'Apply Now' : 'আমাদের সম্পর্কে ' }}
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
                        {{ session('lang') == 'en' ? 'Apply Now' : 'ইতিহাস ' }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>


  <div class="container" style="padding-top:60px;padding-bottom:60px">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                    <div class="card contact_border">
                        <div class="card-header apply_head">
                            <div class="text-center header_text pb-0 make_all_title">Write Here</div>
                        </div>
                      <div class="card shadow-lg rounded-lg">
                        <div class="card-body p-4">
                            <h5 class="card-title text-center text-primary mb-4">Apply Now</h5>
                            <form action="{{ route('applyMail') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <!-- Name -->
                                <div class="form-row row mb-3">
                                    <div class="col-md-12">
                                        <label for="name" class="font-weight-bold text-secondary mb-2">Name:</label>
                                        <input type="text" class="form-control rounded-pill shadow-sm" id="name" name="name"
                                            placeholder="Enter Your Name*" required>
                                    </div>
                                </div>
                                <div class="form-row row mb-3">
                                    <div class="col-md-12">
                                        <label for="applying_for" class="font-weight-bold text-secondary mb-2">Applying For:</label>
                                        <input type="text" class="form-control rounded-pill shadow-sm" id="applying_for" name="applying_for"
                                            value="{{$career->title}}" readonly>
                                    </div>
                                </div>

                                <!-- Email and Phone -->
                                <div class="form-row row mb-3">
                                    <div class="col-md-6">
                                        <label for="email" class="font-weight-bold text-secondary mb-2">Email:</label>
                                        <input type="email" class="form-control rounded-pill shadow-sm" id="email" name="email"
                                            placeholder="Enter Your Email*" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone" class="font-weight-bold text-secondary mb-2">Phone:</label>
                                        <input type="tel" class="form-control rounded-pill shadow-sm" id="phone" name="phone"
                                            placeholder="Enter Your Phone*" required>
                                    </div>
                                </div>

                                <!-- CV Upload -->
                            <div class="form-group mb-4">
                                <label for="cv" class="font-weight-bold text-secondary mb-2">Upload Your Updated CV:</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="cv" name="cv">
                                    <label class="custom-file-label shadow-sm rounded-pill" for="cv">Choose file</label>
                                </div>
                            </div>


                                <!-- Submit Button -->
                                <div class="form-group text-center">
                                    <button type="submit" class="btn btn-danger btn-sm rounded-pill px-4 shadow-sm">
                                        Submit
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>


                    </div>
                </div>
            </div>
        </div>
        <style>
            .custom-file-input {
    visibility: hidden;
    position: absolute;
}

.custom-file-label {
    display: block;
    width: 100%;
    padding: 0.5rem 1rem;
    text-align: center;
    cursor: pointer;
    border: 1px solid #ced4da;
    border-radius: 25px;
    background-color: #f8f9fa;
    transition: background-color 0.2s ease-in-out;
}

.custom-file-label:hover {
    background-color: #e9ecef;
}

        </style>
        @endsection
