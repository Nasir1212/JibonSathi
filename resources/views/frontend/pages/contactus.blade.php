@extends('frontend.app')
@section('content')
@include('frontend.menu')

  <!-- Contact Us Part Start -->
  <section id="cont">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 mx-auto">
          <div class="c-form">
            <h5>Conatct Us</h5>
            <p>If you have any request or query then please write to us.</p>
            <form action="{{ url('/contact') }}" method="POST">
                @csrf
              <div class="form-group">
                <label>First Name:</label>
                <input type="text" class="form-control @error('fname') is-invalid @enderror" name="fname" placeholder="First Name">
                @error('fname')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror  
            </div>
              <div class="form-group">
                <label>Last Name:</label>
                <input type="text" class="form-control @error('lname') is-invalid @enderror" name="lname" placeholder="Last Name">
                @error('lname')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror  
            </div>
              <div class="form-group">
                <label>Email Address :</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="Email Address">
                @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
              <div class="form-group">
                <label>Your Message :</label>
                <textarea class="form-control @error('message') is-invalid @enderror" name="message" rows="3"></textarea>
                @error('message')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
              <div class="sub-form">
                <button type="submit" class="btn btn-primary">Send Message</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Contact Us Part End -->

  @include('frontend.footer')
  @include('frontend.copyright')
  @endsection
  
