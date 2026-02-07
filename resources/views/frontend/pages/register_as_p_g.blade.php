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
              <form method="POST" action="{{ route('register_as_p_g_store') }}" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="name">{{ __('Full Name') }}</label>

                        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Write your full name" autofocus>

                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror

                </div>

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
                    <label for="userphone">{{ __('Phone Number') }}</label>

                        <input id="userphone" type="tel" class="form-control @error('userphone') is-invalid @enderror" name="userphone" value="{{ old('userphone') }}" placeholder="Phone Number" required autocomplete="userphone">

                        @error('userphone')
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

                <div class="form-group">
                    <label for="password-confirm">{{ __('Confirm Password') }}</label>


                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation" placeholder="Re-type password" required autocomplete="new-password">

                </div>

                <div class="regis-btn text-center">

                        <button type="submit" class="btn btn-primary">
                            {{ __('Register') }}
                        </button>

                </div>
            </form>
            <div class="already text-center">
              <h6>Already a Member?</h6>
              <a href="{{ route('login') }}" data-toggle="modal"
              data-target="#login" class="w-100">Login</a>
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



