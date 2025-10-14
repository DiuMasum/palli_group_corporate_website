<section class="chairman-section py-5">
  <div class="container-fluid custom-container-size">
    <div class="row align-items-center">

      <!-- Chairman Image -->
      <div class="col-md-5 mb-4 mb-md-0 wow fadeInLeft">
        <div class="chairman-img-wrapper shadow-lg rounded-4 overflow-hidden">
          <img src="{{ asset('/uploads/chairman_message/' . $chairman_message->image_path) }}"
               alt="Chairman" class="img-fluid chairman-img">
        </div>
      </div>

      <!-- Chairman Message -->
      <div class="col-md-7 wow fadeInRight">
        <div class="chairman-title mb-3">
          <h2 class="section-heading fw-bold text-white">
            {{$chairman_message->title}}
          </h2>
        </div>
        <p class="chairman-desc text-light">
          {{$chairman_message->description}}
        </p>
      </div>

    </div>
  </div>
</section>



<!-- Quick Links Section -->
<section class="quick-links py-5">
  <div class="container-fluid custom-container-size">
    <div class="row text-center">
      <div class="col-md-4 mb-4">
        <a href="{{ route('projects') }}" class="link-card d-block p-4 rounded-3 h-100">
          <div class="icon-circle mx-auto mb-3">
            <i class="fas fa-building"></i>
          </div>
          <h5 class="fw-bold">Sister Concerns</h5>
          <p class="mb-0">Explore our group of companies and business units.</p>
        </a>
      </div>

      <div class="col-md-4 mb-4">
        <a href="{{ route('aboutushistory') }}" class="link-card d-block p-4 rounded-3 h-100">
          <div class="icon-circle mx-auto mb-3">
            <i class="fas fa-info-circle"></i>
          </div>
          <h5 class="fw-bold">About Us</h5>
          <p class="mb-0">Learn more about our mission, vision, and values.</p>
        </a>
      </div>

      <div class="col-md-4 mb-4">
        <a href="{{ route('contactus') }}" class="link-card d-block p-4 rounded-3 h-100">
          <div class="icon-circle mx-auto mb-3">
            <i class="fas fa-envelope"></i>
          </div>
          <h5 class="fw-bold">Contact</h5>
          <p class="mb-0">Get in touch with us for inquiries and support.</p>
        </a>
      </div>
    </div>
  </div>
</section>
