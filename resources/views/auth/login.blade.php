@extends('frontend.app')
@section('content')
@include('frontend.menu')
  <!-- Registration Part Start -->
  <section id="registration">
    <div class="container member-bg">
      <div class="row">
        <div class="col-lg-7 col-md-10 mx-auto">
          <div class="regis-form">
            <div class="regis-img text-center">
              <img src="{{ asset('frontend/images/logo2.png') }}" alt="logo" style="height: 100px;">
            </div>
            <h3>Welcome back! Please Login</h3>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="email">{{ __('E-Mail Address') }}</label>

                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="Write your email address" required autocomplete="email">

                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                </div>

                <div class="form-group">
                    <label for="password">{{ __('Password') }}</label>


                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Password" required autocomplete="new-password">

                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror

                </div>

                <div class="form-group row">
                    <div class="col-md-6 offset-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                {{ old('remember') ? 'checked' : '' }}>

                            <label class="form-check-label" for="remember">
                                {{ __('Remember Me') }}
                            </label>
                        </div>
                    </div>
                </div>

                <div class="regis-btn text-center">

                        <button type="submit" class="btn btn-primary">
                            {{ __('Login') }}
                        </button>

                        @if (Route::has('password.request'))
                                <a class="btn btn-link mt-3" href="{{ route('password.request') }}">
                                    {{ __('Forgot Your Password?') }}
                                </a>
                                @endif

                </div>
            </form>
            <div class="regis-free">
              <p>By clicking on 'Registration', you confirm that you accept the <span>Terms of Use</span> and <span>Privacy Policy</span></p>
            </div>
            <!--<div class="or">-->
            <!--  <h6>Or</h6>-->
            <!--</div>-->
            <!--<div class="row">-->
            <!--  <div class="col-lg-6">-->
            <!--    <div class="cmn-part">-->
            <!--      <a href="{{ url('/auth/redirect/facebook') }}"><i class="fab fa-facebook-f"></i> <span>Facebook</span></a>-->
            <!--    </div>-->
            <!--  </div>-->
            <!--  <div class="col-lg-6">-->
            <!--    <div class="cmn-part mr5">-->
            <!--      <a href="{{ url('/auth/redirect/google') }}"><i class="fab fa-google-plus-g"></i> <span>Google</span></a>-->
            <!--    </div>-->
            <!--  </div>-->
            <!--</div>-->
            <div class="already text-center">
              <h6>New To Zibonshathi?</h6>
              <a href="{{ route('register') }}" class="w-100">Register Now</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Registration Part End -->

@include('frontend.footer')
@include('frontend.copyright')
@endsection

