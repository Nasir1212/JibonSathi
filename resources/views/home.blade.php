@extends('frontend.app')
<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/5f063d5667771f3813c0aebd/default';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
@section('content')
@include('frontend.menu')
@include('frontend.banner')
@include('frontend.howItWorks')
@include('frontend.services')

@include('frontend.maleFeatured')
@include('frontend.femaleFeatured')
@include('frontend.testimonial')
@include('frontend.footer')
@include('frontend.copyright')

{{--  @include('Frontend.Counter')

@include('Frontend.Blogs')
@include('Frontend.Video')  --}}


@endsection


