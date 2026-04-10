@extends('frontend.app')
@section('content')


@include('frontend.menu')
  <!-- Membership Part Start -->
  <section id="membership">
    <div class="container member-bg">
      <div class="row">
        @foreach ($packages as $package)
        <div class="col-lg-4 col-md-8 mx-auto">
          <div class="plan-content">
            <div class="plan-img">
              <img src="{{ asset('frontend/images/p1.png') }}" alt="img">
            </div>
            <h3 class="text-center">{{ $package->name }}</h3>
            <h4 class="text-center"> ${{ $package->price }}.00</h4>
            <div class="body text-center">
              <span><i class="far fa-check-circle"></i>Duration {{ $package->valid }} Days</span>
              <span><i class="far fa-check-circle"></i>See Contact Details</span>
              <span><i class="far fa-check-circle"></i>Contact View Limit {{$package->views}}</span>
              <span><i class="far fa-check-circle"></i>24/7 Customer Support</span>
            </div>
            {{-- <p @if (Auth::user()) class="d-none" @else class="text-center" @endif>Looking for additional discount?</p> --}}
            <div class="cmn-btn text-center pt-3">
              @if (Auth::user())
              <a class="btn btn-primary text-white" data-toggle="modal" data-p="{{$package->id}}" data-target="#contactUser"  role="button">Pay Now</a>
              @else
              <a class="btn btn-primary" href="{{ route('register') }}" role="button">Register Now</a>
              @endif
            </div>
          </div>
        </div>
        @endforeach

        {{-- <div class="col-lg-4 col-md-8 mx-auto">
          <div class="plan-content">
            <h5>Recommended</h5>
            <div class="plan-img">
              <img src="{{ asset('frontend/images/p2.png') }}" alt="img">
            </div>
            <h3 class="text-center">Standard</h3>
            <h4 class="text-center">BDT 3500.00</h4>
            <div class="body text-center">
              <span><i class="far fa-check-circle"></i>Duration 90 Days</span>
              <span><i class="far fa-check-circle"></i>See Contact Details</span>
              <span><i class="far fa-check-circle"></i>Contact View Limit 180</span>
              <span><i class="far fa-check-circle"></i>24/7 Customer Support</span>
            </div>
            <div class="cmn-btn text-center pt-3">
              @if (Auth::user())
              <a class="btn btn-primary text-white" data-toggle="modal" data-target="#contactUser" role="button">Pay Now</a>
              @else
              <a class="btn btn-primary" href="{{ route('register') }}" role="button">Register Now</a>
              @endif
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-8 mx-auto">
          <div class="plan-content">
            <div class="plan-img">
              <img src="{{ asset('frontend/images/p3.png') }}" alt="img">
            </div>
            <h3 class="text-center">Premium</h3>
            <h4 class="text-center">BDT 5500.00</h4>
            <div class="body text-center">
              <span><i class="far fa-check-circle"></i>Duration 180 Days</span>
              <span><i class="far fa-check-circle"></i>See Contact Details</span>
              <span><i class="far fa-check-circle"></i>Contact View Limit Unlimited</span>
              <span><i class="far fa-check-circle"></i>24/7 Customer Support</span>
            </div>
            <div class="cmn-btn text-center pt-3">
              @if (Auth::user())
              <a class="btn btn-primary text-white" data-toggle="modal" data-target="#contactUser" role="button">Pay Now</a>
              @else
              <a class="btn btn-primary" href="{{ route('register') }}" role="button">Register Now</a>
              @endif
            </div>
          </div>
        </div> --}}

        
      </div>
    </div>
  </section>
  <!-- Membership Part End -->

<!-- PayFirst Modal Start -->
<div class="pro-edit-modal">
  <div class="modal fade" id="contactUser" tabindex="-1" role="dialog" aria-labelledby="contactUserLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="contactUserLabel">Payment Method</h5>
          
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body pt-5">
          <form action="{{ route('payment.process') }}" method="post">
              @csrf
            <div class="form-check">
              <input class="form-check-input" type="radio" name="payment" value="stripe" id="exampleRadios1">
              <input type="hidden" name="p_type" value="">
              <label class="form-check-label" for="exampleRadios1">
                <div class="pay-img">
                  <img src="{{ asset('frontend/images/stripe.png') }}" style="width: 200px" alt="">
                </div>
              </label>
            </div>
            <div class="pro-edit-modal-btn text-center">
              <button type="submit" class="btn btn-primary">Submit</button>
            </div>   
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- PayFirst Modal End -->
@include('frontend.footer')
@include('frontend.copyright')

<script>
  document.querySelectorAll('[data-toggle="modal"]').forEach(button => {
    button.addEventListener('click', function() {
        // data-p এর ভ্যালু ধরুন
        const packageId = this.dataset.p; 
        document.querySelectorAll('[name="p_type"]')[0].value=packageId;
        console.log("Selected Package ID:", packageId);

        // এখন এই আইডিটি মডালের কোনো ইনপুট ফিল্ডে বসাতে চাইলে:
        // document.getElementById('package_id_input').value = packageId;
    });
});
</script>

@endsection
