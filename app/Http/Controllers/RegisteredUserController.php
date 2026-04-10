<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;  
use App\Models\Package; 
use App\Models\User;   
use App\Models\MyPurchase;   
use App\Mail\InvoiceMail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\File; 
use Stripe\Stripe;
use Stripe\Charge;
use App\Models\AssignConnection;
class RegisteredUserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Update User Header (With Avatar Upload)
     */
    public function update_user_header(Request $request, $id)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:25'],
            'gender' => ['required'],
            'age' => ['required'],
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = User::findOrFail($id);
        
        // সব ডেটা একসাথে নেওয়া
        $data = $request->only([
            'name', 'email', 'gender', 'age', 'height', 'location', 
            'religion', 'mothertongue', 'occupation', 'maritalstatus'
        ]);

        if ($request->hasFile('avatar')) {
            $avatarUpload = $request->file('avatar');
            $avatarName = time() . '.' . $avatarUpload->getClientOriginalExtension();
            
            // ফাইল মুভ করা
            $avatarUpload->move(public_path('frontend/images/users'), $avatarName);
            $data['avatar'] = 'frontend/images/users/' . $avatarName;

            // পুরানো ইমেজ ডিলিট করা
            if ($user->avatar && File::exists(public_path($user->avatar))) {
                File::delete(public_path($user->avatar));
            }
        }

        $user->update($data);
        session()->flash('success', 'Your profile successfully updated');
        return redirect()->route('viewProfile');
    }


    public function myPurchase()
    {
        $user = User::with('myPurchases')->where('id', Auth::id())->firstOrFail();
        return view('frontend.pages.my_purchase', compact('user'));
    }

    /**
     * Stripe Charge Logic
     */
    public function stripeCharge(Request $request)
    {

    
        
        $totalCharge = $request->totalCharge;
        $packagePrice = Package::where('id', $totalCharge)->first();
      
        if (!$packagePrice) {
            session()->flash('danger', 'Select a valid package');
            return redirect()->route('myPurchase');
        }

        Stripe::setApiKey(env('STRIPE_SECRET'));

        try {
            $token = $request->stripeToken;
            $finalAmount = $packagePrice->price * 100; // Cents
            $discountValue = 0;

            if ($request->coupon) {
                $coupon = Coupon::where('coupon', $request->coupon)->where('coupon_status', 1)->first();
             
                if ($coupon) {
                    $discountValue = $coupon->discount;
                    $finalAmount = ($packagePrice->price - $discountValue) * 100;
                    
                } else {
                    session()->flash('danger', 'Your coupon is not valid');
                    return redirect()->route('myPurchase');
                }
            }

            $charge = Charge::create([
                'amount' => $finalAmount,
                'currency' => 'usd',
                'description' => 'Payment for ' . Auth::user()->name,
                'source' => $token,
            ]);

    
                MyPurchase::create([
                'user_id'          => auth()->id(),
                'package_id'       => $packagePrice->id,
                'payment_id'       => $charge->id,
                'paying_amount'    => $charge->amount / 100, 
                'currency'         => 'usd',
                'blnc_transection' => $charge->balance_transaction,
                'method'           => 'Stripe',
                'payment_date'     => now(),
                'status'           => $charge->status,
                ]);

            session()->flash('success', 'Your payment successfully accepted');
            return redirect()->route('myPurchase');

        } catch (\Exception $e) {
            session()->flash('danger', 'Error: ' . $e->getMessage());
            // return redirect()->back();
            return " Error: " . $e->getMessage(); // For debugging
        }
    }

       //payment
    public function payment(Request $request)
    {
       
        $payment = $request->payment;
        if ($payment == 'stripe') {
            $package_price = Package::all();
            $p_type = $request->p_type;
            return view('frontend.pages.stripe',compact('package_price','p_type'));
        } elseif ($payment == 'mastercard') {
            echo "I am from master card";
        } elseif ($payment == 'visa') {
            echo "I am form visa card";
        }
        else{
            return redirect()->back();
        }
    }

    /**
     * Admin Functions: User Management
     */
    public function registeredUserDelete($id)
    {
       
        if (Auth::user()->user_type == 1 || Auth::user()->user_type == 2) {
            $user = User::findOrFail($id);
            
            // ইমেজ থাকলে ডিলিট করুন
            if ($user->avatar && File::exists(public_path($user->avatar))) {
                File::delete(public_path($user->avatar));
            }
            
            $user->delete();
            session()->flash('danger', 'User successfully deleted');
            return redirect()->back();
        }
        return redirect()->route('home');
    }


    //Edit Profile step by step

    public function update_user_delails(Request $request, $id)
    {
       
        $data = $request->validate([
            'details' => ['required', 'string', 'min:25', 'max:500'],
        ]);
       
        $data['details'] = $request->details;
        $update = User::where('id', '=', $id)->update($data);
        session()->flash('success', 'Your profile successfully updated');
        return Redirect()->route('viewProfile');
    }

    public function update_user_basics(Request $request, $id)
    {
        $data = $request->validate([
            'weight' => ['required'],
            'bodytype' => ['required'],
            'blood' => ['required'],
            'smoke' => ['required'],
            'complexion' => ['required'],
            'dob' => ['required'],
            'country' => ['required'],
            'grewup' => ['required'],
        ]);
        $data = array();
        $data['weight'] = $request->weight;
        $data['bodytype'] = $request->bodytype;
        $data['blood'] = $request->blood;
        $data['smoke'] = $request->smoke;
        $data['complexion'] = $request->complexion;
        $data['dob'] = $request->dob;
        $data['country'] = $request->country;
        $data['grewup'] = $request->grewup;

        $update = User::where('id', '=', $id)->update($data);
        session()->flash('success', 'Your profile successfully updated');
        return Redirect()->route('viewProfile');
    }

    public function update_user_education(Request $request, $id)
    {
        $data = $request->validate([
            'education' => ['required'],
            'university' => ['required'],
            'income' => ['required'],
            'workingwith' => ['required'],
            'profession' => ['required']
        ]);
        $data = array();
        $data['education'] = $request->education;
        $data['university'] = $request->university;
        $data['income'] = $request->income;
        $data['workingwith'] = $request->workingwith;
        $data['profession'] = $request->profession;

        $update = User::where('id', '=', $id)->update($data);
        session()->flash('success', 'Your profile successfully updated');
        return Redirect()->route('viewProfile');
    }

    public function update_user_family(Request $request, $id)
    {
        $data = $request->validate([
            'fatherstatus' => ['required'],
            'motherstatus' => ['required'],
            'brothers' => ['required'],
            'sisters' => ['required'],
            'familystatus' => ['required'],
            'familytype' => ['required']
        ]);
        $data = array();
        $data['fatherstatus'] = $request->fatherstatus;
        $data['motherstatus'] = $request->motherstatus;
        $data['brothers'] = $request->brothers;
        $data['sisters'] = $request->sisters;
        $data['familystatus'] = $request->familystatus;
        $data['familytype'] = $request->familytype;

        $update = User::where('id', '=', $id)->update($data);
        session()->flash('success', 'Your profile successfully updated');
        return Redirect()->route('viewProfile');
    }

    public function update_user_contact(Request $request, $id)
    {
        $data = $request->validate([
            'userphone' => ['required'],
            'userfacebook' => ['required']
        ]);
        $data = array();
        $data['userphone'] = $request->userphone;
        $data['userfacebook'] = $request->userfacebook;

        $update = User::where('id', '=', $id)->update($data);
        session()->flash('success', 'Your profile successfully updated');
        return Redirect()->route('viewProfile');
    }
    
    public function preferred_partner(Request $request, $id)
    {
        $data = $request->validate([
            'pregender' => ['required'],
            'premaritalstatus' => ['required'],
            'prereligion' => ['required'],
            'preage' => ['required'],
            'preeducation' => ['required'],
            'preoccupation' => ['required'],
            'preheight' => ['required'],
            'preweight' => ['required'],
            'presmoke' => ['required'],
            'prebodytype' => ['required'],
            'precomplexion' => ['required'],
            'prediet' => ['required'],
        ]);
        $data = array();
        $data['pregender'] = $request->pregender;
        $data['premaritalstatus'] = $request->premaritalstatus;
        $data['prereligion'] = $request->prereligion;
        $data['preage'] = $request->preage;
        $data['preeducation'] = $request->preeducation;
        $data['preoccupation'] = $request->preoccupation;
        $data['preheight'] = $request->preheight;
        $data['preweight'] = $request->preweight;
        $data['presmoke'] = $request->presmoke;
        $data['prebodytype'] = $request->prebodytype;
        $data['precomplexion'] = $request->precomplexion;
        $data['prediet'] = $request->prediet;
        $data['aboutpartner'] = $request->aboutpartner;

        $update = User::where('id', '=', $id)->update($data);
        session()->flash('success', 'Your partner prefrred successfully updated');
        return Redirect()->route('viewProfile');
    }

    public function update_gimage1(Request $request, $id)
    {
        $data = $request->validate([
            'gimage1' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);
        $data = array();

        $avatarUpload = request()->file('gimage1');
        $avatarName = time() . '.' . $avatarUpload->getClientOriginalExtension();
        $avatarPath = public_path('/frontend/images/users');
        $avatarUpload->move($avatarPath, $avatarName);
        $data['gimage1'] = 'frontend/images/users/' . $avatarName;
        $user = User::find($id);
        $gimage1 = $user->gimage1;
        if ($gimage1) {
            unlink($gimage1);
        }
        $update = User::where('id', '=', $id)->update($data);
        session()->flash('success', 'Your profile successfully updated');
        return Redirect()->route('viewProfile');
    }
    public function update_gimage2(Request $request, $id)
    {
        $data = $request->validate([
            'gimage2' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);
        $data = array();

        $avatarUpload = request()->file('gimage2');
        $avatarName = time() . '.' . $avatarUpload->getClientOriginalExtension();
        $avatarPath = public_path('/frontend/images/users');
        $avatarUpload->move($avatarPath, $avatarName);
        $data['gimage2'] = 'frontend/images/users/' . $avatarName;
        $user = User::find($id);
        $gimage2 = $user->gimage2;
        if ($gimage2) {
            unlink($gimage2);
        }
        $update = User::where('id', '=', $id)->update($data);
        session()->flash('success', 'Your profile successfully updated');
        return Redirect()->route('viewProfile');
    }
    public function update_gimage3(Request $request, $id)
    {
        $data = $request->validate([
            'gimage3' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);
        $data = array();

        $avatarUpload = request()->file('gimage3');
        $avatarName = time() . '.' . $avatarUpload->getClientOriginalExtension();
        $avatarPath = public_path('/frontend/images/users');
        $avatarUpload->move($avatarPath, $avatarName);
        $data['gimage3'] = 'frontend/images/users/' . $avatarName;
        $user = User::find($id);
        $gimage3 = $user->gimage3;
        if ($gimage3) {
            unlink($gimage3);
        }
        $update = User::where('id', '=', $id)->update($data);
        session()->flash('success', 'Your profile successfully updated');
        return Redirect()->route('viewProfile');
    }
    public function update_gimage4(Request $request, $id)
    {
        $data = $request->validate([
            'gimage4' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);
        $data = array();

        $avatarUpload = request()->file('gimage4');
        $avatarName = time() . '.' . $avatarUpload->getClientOriginalExtension();
        $avatarPath = public_path('/frontend/images/users');
        $avatarUpload->move($avatarPath, $avatarName);
        $data['gimage4'] = 'frontend/images/users/' . $avatarName;
        $user = User::find($id);
        $gimage4 = $user->gimage4;
        if ($gimage4) {
            unlink($gimage4);
        }
        $update = User::where('id', '=', $id)->update($data);
        session()->flash('success', 'Your profile successfully updated');
        return Redirect()->route('viewProfile');
    }

    public function viewProfile()
    {
        $user = User::where('id', Auth::id())->first();
        return view('frontend.pages.logged_user_profile', compact('user'));
    }

    public function detailsProfile($id)
    {
        $id = Crypt::decrypt($id);
        $user = User::where('id', '=', $id)->first();
        $priority = User::where('id', '=', $id)->first();
        $value = ($priority->priority) + 1;
        User::where('id', $id)->update(['priority' => $value]);
        return view('frontend.pages.details_profile', compact('user'));
    }
    public function allMaleProfile()
    {
        $maleFeatured = User::orderBy('priority', 'desc')->get();
        return view('frontend.pages.all_male_profile', compact('maleFeatured'));
    }
    public function allFemaleProfile()
    {
        $maleFeatured = User::orderBy('priority', 'desc')->get();
        return view('frontend.pages.all_female_profile', compact('maleFeatured'));
    }
    public function testimonial(Request $request, $id)
    {
        $testimonial = User::findorfail($id);
        $testimonial->testimonial = $request->testimonial;
        $testimonial->save();
        session()->flash('success', 'Your feedback successfully accepted');
        return back();
    }

 
  

    //For Admin panel
    function index()
    {
        $registeredUser = User::all();
        if (Auth::user()->user_type == 1 || Auth::user()->user_type == 2) {
            return view('backend.registered_user.registered_user', compact('registeredUser'));
        }
        return Redirect()->route('home');
    }
    function active($id)
    {
        if (Auth::user()->user_type == 1 || Auth::user()->user_type == 2) {
            $changeValue = User::where('id', $id)->update(['status' => 1]);
            session()->flash('success', 'User successsfully activated');
            return back();
        }
        return Redirect()->route('home');
    }
    function deactive($id)
    {
        if (Auth::user()->user_type == 1 || Auth::user()->user_type == 2) {
            $changeValue = User::where('id', $id)->update(['status' => 0]);
            session()->flash('danger', 'User successsfully deactivated');
            return back();
        }
        return Redirect()->route('home');
    }
    public function pendingUser()
    {
        if (Auth::user()->user_type == 1 || Auth::user()->user_type == 2) {
            $pendingUser = User::all();
            return view('backend.registered_user.pending_user', compact('pendingUser'));
        }
        return Redirect()->route('home');
    }
    public function registeredGardian()
    {
        if (Auth::user()->user_type == 1 || Auth::user()->user_type == 2) {
            $registeredGardian = User::all();
            return view('backend.registered_user.registered_guardian', compact('registeredGardian'));
        }
        return Redirect()->route('home');
    }
    function approveUser($id)
    {
        if (Auth::user()->user_type == 1 || Auth::user()->user_type == 2) {
            $changeValue = User::where('id', $id)->update(['pending' => 1]);
            session()->flash('success', 'User successsfully approved');
            return back();
        }
        return Redirect()->route('home');
    }

    public function registeredUserView($id)
    {
        if (Auth::user()->user_type == 1 || Auth::user()->user_type == 2) {
            $registeredUser = User::where('id', $id)->first();
            return view('backend.registered_user.view_user', compact('registeredUser'));
        }
        return Redirect()->route('home');
    }

    public function pendingUserView($id)
    {
        if (Auth::user()->user_type == 1 || Auth::user()->user_type == 2) {
            $registeredUser = User::where('id', $id)->first();
            return view('backend.registered_user.view_user', compact('registeredUser'));
        }
        return Redirect()->route('home');
    }

   
    public function pendingUserDelete($id)
    {
        if (Auth::user()->user_type == 1 || Auth::user()->user_type == 2) {
            $user = User::find($id);
            $user->delete();
            session()->flash('danger', 'User successsfully deleted');
            return Redirect()->back();
        }
        return Redirect()->route('home');
    }
    public function registeredGardianDelete($id)
    {
        if (Auth::user()->user_type == 1 || Auth::user()->user_type == 2) {
            $user = User::find($id);
            $user->delete();
            session()->flash('danger', 'User successsfully deleted');
            return Redirect()->back();
        }
        return Redirect()->route('home');
    }

    public function getContactInfo(Request $request, $id)
    {
        $biodataId = $request->input('biodata_id');
        $userId = $request->input('user_id');

        // চেক করা হচ্ছে যে ইউজারটি ইতিমধ্যে কানেক্টেড কিনা
        if (Auth::user()->hasConnectedWith($biodataId)) {
            session()->flash('info', 'You have already connected with this user.');
            return redirect()->back();
        }

        // AssignConnection এ নতুন রেকর্ড তৈরি করা হচ্ছে
        \App\Models\AssignConnection::create([
            'user_id' => $userId,
            'biodata_id' => $biodataId,
            'package_purchase_id' => $request->input('package_purchase_id'),
           
        ]);

        session()->flash('success', 'You have successfully connected with the user. Contact information will be available soon.');
        return redirect()->back();
    }
    public function regetContactInfo(Request $request)
    {
       
        $biodataId = $request->input('biodata_id');
        $userId = $request->input('user_id');

        // চেক করা হচ্ছে যে ইউজারটি ইতিমধ্যে কানেক্টেড কিনা
        if (Auth::user()->hasConnectedWith($biodataId)) {
          AssignConnection::where(['biodata_id'=>$biodataId, 'user_id'=>$userId])->delete();

      AssignConnection::create([
            'user_id' => $userId,
            'biodata_id' => $biodataId,
            'package_purchase_id' => $request->input('package_purchase_id'),
           
        ]);

        session()->flash('success', 'You have successfully reconnected with the user. Contact information will be available soon.');
        return redirect()->back();
    }
    }

    public function myPurchaseBiodata(Request $request, $id){
            $purchasedItems = AssignConnection::where('user_id', Auth::id())->where('package_purchase_id',$id)
            ->latest()
            ->paginate(15); 

        return view('frontend.pages.my_purchase_biodata', compact('purchasedItems'));
    }

    
    
}
