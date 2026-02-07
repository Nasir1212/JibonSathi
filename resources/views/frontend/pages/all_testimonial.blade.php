@extends('frontend.app')
@section('content')

@include('frontend.menu')

  <!-- View All Success Stories Start -->
  <section id="view-all-stories">
    <div class="container">
      <div class="row">
        @foreach ($testimonial as $testimonial)
        <div class="col-lg-6">
          <div class="str-contents text-center mr8">

            @if ($testimonial->avatar == NULL)
              <img src="{{ asset('frontend/images/avatar-default.png') }}" alt="img" class="img-border">
            @else
              <img src="{{ asset($testimonial->avatar) }}" alt="img" class="img-border">
            @endif

            <p>{{ $testimonial->testimonial }}</p>
            <h3>{{ $testimonial->name }}</h3>
          </div>
        </div>
        @endforeach
        {{-- <div class="col-lg-12">
          <div class="sub-story-btn">
            <a class="btn btn-primary" href="./submitstory.html" role="button">Submit Stroy</a>
          </div>
        </div> --}}
      </div>
    </div>
  </section>
  <!-- View All Success Stories End -->


@include('frontend.footer')
@include('frontend.copyright')
@endsection
