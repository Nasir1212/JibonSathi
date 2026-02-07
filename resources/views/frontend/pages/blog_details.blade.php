@extends('frontend.app')
@section('content')
@include('frontend.menu')

<section id="blog-details" style="padding: 60px 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="text-center mb-4">
                    <img src="{{ asset($blog->image) }}" class="img-fluid" style="border-radius: 15px; width: 100%; max-height: 500px; object-fit: cover;">
                </div>

                <h1 class="font-weight-bold mb-3">{{ $blog->title }}</h1>
                <hr>

                <div class="blog-content" style="line-height: 1.8; font-size: 18px; color: #444;">
                    {!! $blog->description !!} 
                    {{-- যদি ডেসক্রিপশনে HTML ট্যাগ থাকে তবে {!! !!} ব্যবহার করবেন --}}
                </div>
                
                <div class="mt-5">
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">Back to Blogs</a>
                </div>
            </div>
        </div>
    </div>
</section>

@include('frontend.footer')
@endsection