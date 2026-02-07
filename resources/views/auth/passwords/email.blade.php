@extends('frontend.app')
@section('content')

<section id="forget-password">
    <div class="container">
      <div class="row">
        <div class="col-lg-7 m-auto">
            @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
          <div class="forget-password">
            <form method="POST" action="{{ route('password.email') }}">
                @csrf
              <div class="form-group">
                <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="Enter Email Address" value="{{ old('email') }}" required autocomplete="email" autofocus>
                @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror  
            </div>
              <div class="sign-btn text-center">
                <button type="submit" class="btn btn-primary">Send Password Reset Link</button>
              </div>
            </form>
            <div @if (Auth::user()) class="d-none" @else class="account text-center" @endif style="margin-bottom: 0;">
              <a href="{{ route('login') }}" class="mr9">Login</a>
              <a href="{{ route('register') }}" class="mr10">Register</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


@endsection
