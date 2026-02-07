  <!-- Contact Part Start -->
  <section id="contact">
    <div class="container contact-bg">
      <div class="row">
        <div class="col-lg-3 col-sm-6">
          <div class="cont-content wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.5s">
            <h5>Need Help?</h5>
            <div class="cont-span">
              @if (!Auth::user())
              <span><i class="fas fa-angle-double-right"></i><a data-toggle="modal" data-target="#login" class="text-white">Member Login</a></span>
              <span><i class="fas fa-angle-double-right"></i><a href="{{ route('register') }}">Sign Up</a></span>
              @endif
              <span><i class="fas fa-angle-double-right"></i><a href="{{ url('/partner_search_policy') }}">Partner Search</a></span>
              <span><i class="fas fa-angle-double-right"></i><a href="{{ url('/premium_membership') }}">Premium Memberships</a></span>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="cont-content wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.6s">
            <h5>Company</h5>
            <div class="cont-span">
              <span><i class="fas fa-angle-double-right"></i><a href="{{ url('/aboutus') }}">About Us</a></span>
              <span><i class="fas fa-angle-double-right"></i><a href="{{ url('/allBlog') }}">Zibonshathi Blog</a></span>
              @if (Auth::user())
              <span><i class="fas fa-angle-double-right"></i><a href="{{ route('all_testimonial') }}">Success Stories</a></span>
              <span><i class="fas fa-angle-double-right"></i><a data-toggle="modal" data-target="#feedback" role="button" class="text-white">Submit Story</a></span>
              @else
              <span><i class="fas fa-angle-double-right"></i><a href="{{ route('login') }}" data-toggle="modal" data-target="#login" class="text-white">Success Stories</a></span>
              <span><i class="fas fa-angle-double-right"></i><a href="{{ route('login') }}" data-toggle="modal" data-target="#login" class="text-white">Submit Story</a></span>
              @endif
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="cont-content wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.7s">
            <h5>Privacy & You</h5>
            <div class="cont-span">
              <span><i class="fas fa-angle-double-right"></i><a href="{{ url('/termsof_us') }}">Terms Of Use</a></span>
              <span><i class="fas fa-angle-double-right"></i><a href="{{ url('/privacy_policy') }}">Privacy Policy</a></span>
              <span><i class="fas fa-angle-double-right"></i><a href="{{ url('/contactus') }}">Contact Us</a></span>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="cont-content wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.8s">
            <h5>Contacts</h5>
            <div class="cont-span">

              <span><i class="fas fa-phone-alt"></i><a href="#">(+880)1912-969081</a></span>
              <span><i class="fas fa-phone-alt"></i><a href="#">+1 (203) 536-8846 <br/> (Direct & Whatsapp)</a></span>
              <span><i class="fas fa-envelope"></i><a href="#">info@zibonshathi.com</a></span>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
  <!-- Contact Part End -->

