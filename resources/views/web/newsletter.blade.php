<div class="container-fluid custom-container-size news-section py-5">
    <div class="text-center crops-margin mb-5 wow fadeInUp">
        @php
            $section_data = \App\Models\Section::where('slug', 'subscribe')->first();
        @endphp

        {{-- <h3 class="text-gold fw-bold">{{ $section_data->title }}</h3> --}}
        <h3 class="text-gold fw-bold">Blog</h3>
        <h2 class="section-subtitle">{!! $section_data->description !!}</h2>
    </div>

    <div class="row row-cols-1 row-cols-md-4 g-4 wow fadeInUp">
        @foreach ($articles as $blog)
            <div class="col">
                <div class="card news-card border-0 shadow-lg overflow-hidden position-relative">
                    <!-- Card Image -->
                    <img src="{{ asset('/uploads/article/' . $blog->image_path) }}"
                         class="img-fluid news-img" alt="{{ $blog->title }}">

                    <!-- Hover Overlay -->
                    <div class="news-hover-content d-flex flex-column justify-content-center align-items-center text-center">
                        <p class="news-date">
                            {{ \Carbon\Carbon::parse($blog->date)->format('d') }} <br>
                            {{ \Carbon\Carbon::parse($blog->date)->format('M') }}
                        </p>
                        <p class="news-category">
                            <i class="bi bi-camera me-2"></i>
                            {{ session('lang') == 'en' ? 'News' : 'খবর'}}
                        </p>
                        <h6 class="news-title">
                            @if(session('lang'))
                                @if(session('lang') == 'en')
                                    {{ $blog->title }}
                                @else
                                    {{ getTranslatedValue('articles', 'title', $blog->id) }}
                                @endif
                            @endif
                        </h6>
                        <p class="news-desc">
                            @if(session('lang'))
                                @if(session('lang') == 'en')
                                    {{ implode(' ', array_slice(explode(' ', strip_tags($blog->description)), 0, 10)) }}{{ strlen($blog->description) > 10 ? '...' : '' }}
                                @else
                                    {{ implode(' ', array_slice(explode(' ', strip_tags(getTranslatedValue('articles', 'title', $blog->id))), 0, 10)) }}{{ strlen(getTranslatedValue('articles', 'title', $blog->id)) > 10 ? '...' : '' }}
                                @endif
                            @endif
                        </p>
                        <a href="{{ route('newsletterdetails', $blog->id) }}"
                           class="btn buynow-btn mt-3">
                            <i class="bi bi-arrow-right me-2"></i>
                            {{ session('lang') == 'en' ? 'READ MORE' : 'আরো পড়ুন' }}
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>


<section class="company-video-premium py-5">
    <div class="container-fluid custom-container-size">
        <div class="row align-items-center justify-content-center">
            <!-- Heading -->
            <div class="col-lg-8 text-center mb-4">
                <h2 class="section-title text-white fw-bold mb-3">Discover Our Company</h2>
                <p class="section-subtitle text-light fs-5">
                    Watch this video to explore our mission, vision, and innovative solutions.
                    Get inspired by our journey and values.
                </p>
            </div>

            <!-- Video -->
            <div class="col-lg-10">
                <div class="video-wrapper shadow-lg rounded-4 overflow-hidden position-relative">
                    <iframe class="w-100" style="height: 500px; border:0; border-radius:12px;"
                        src="https://www.youtube.com/embed/2WLd1zCVX9g?rel=0"
                        title="Company Intro Video"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

