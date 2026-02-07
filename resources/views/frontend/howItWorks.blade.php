<!-- Work Part Start -->
<section id="work">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="title text-center wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.8s">
          <h2>How Zibonshathi Works</h2>
          <p>Get Started in 3 Easy Steps</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="work-content text-center wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.5s">
          <i class="fas fa-user"></i>
          <span>1st Step</span>
          <h3>Create Your Profile</h3>
          <p>Create your detailed profile, add photos and describe your partner preference</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="work-content text-center wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.6s">
          <i class="fas fa-search-plus"></i>
          <span>2nd Step</span>
          <h3>Search Your Partner</h3>
          <p>Search your preferred partner by location, age, religion and so on</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-7 mx-auto">
        <div class="work-content text-center wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.7s">
          <i class="far fa-comments"></i>
          <span>3rd Step</span>
          <h3>Start Communication</h3>
          <p>Start communicating with suitable profiles by sending message & emails</p>
        </div>
      </div>
      <div @if (Auth::user()) class="d-none" @else class="col-lg-12" @endif>
        <div class="get-started text-center">
          <a href="{{ route('register') }}"><button type="submit" class="btn btn-primary">Get Started</button></a>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Work Part End -->