  <!-- Service Part Start -->
  <section id="service">
    <div class="container service-contents">
      <div class="row">
        <div class="col-lg-12">
          <div class="title text-center wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.8s">
            <h2>Zibonshathi Supports</h2>
            <p>Our Best Supports</p>
          </div>
        </div>
        @foreach ($service as $services)
      @if ($services->status == 1)
        <div class="col-lg-3 col-sm-6">
          <div class="service-content text-center wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.5s">
            {!! $services->icon !!}
            <h3>{{ $services->title }}</h3>
            <p>{{ $services->description}}</p>
          </div>
        </div>
        @endif
        @endforeach
      </div>
    </div>
  </section>
  <!-- Service Part End -->

    <!-- Common part Start -->
    <section id="common" @if (Auth::user()) class="d-none" @endif>
      <div class="container">
        <div class="row">
          <div class="col-lg-10 mx-auto">
            <div class="row">
              <div class="col-lg-9 col-12 col-md-9 wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.5s">
                <h3 class="text-center">Register Free to find your Perfect Match!</h3>
              </div>
              <div class="col-lg-3 col-12 col-md-3 wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.5s">
                <div class="cmn-btn">
                  <a class="btn btn-primary" href="{{ route('register') }}" role="button">Register Now</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Common part End -->

