<?php

namespace App\Http\Controllers;

use App\Models\Coupon; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CouponController extends Controller
{
   // কনস্ট্রাক্টরে auth মিডলওয়্যার দিলে মেথডের ভেতরে বারবার চেক করতে হয় না
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function addcoupon(Request $request)
    {
        if (Auth::user()->user_type == 1 || Auth::user()->user_type == 2) {
            $request->validate([
                'coupon' => ['required', 'min:5', 'max:25', 'unique:coupons,coupon'],
                'discount' => ['required', 'numeric', 'min:1', 'max:100'],
            ]);

            // প্রফেশনাল পদ্ধতি: সরাসরি create ব্যবহার করা
            Coupon::create([
                'coupon' => strtoupper($request->coupon), // কুপন সবসময় বড় হাতের হওয়া ভালো
                'discount' => $request->discount,
            ]);

            return back()->with('success', 'Successfully coupon added');
        }
        return redirect()->route('home');
    }

    // Route Model Binding ব্যবহার করে আরও সহজে করা যায়
    public function couponActive(Coupon $coupon) 
    {
        if (Auth::user()->user_type == 1 || Auth::user()->user_type == 2) {
            $coupon->update(['coupon_status' => 1]);
            return back()->with('success', 'Successfully Coupon Activated');
        }
        return redirect()->route('home');
    }

    public function couponDeactive(Coupon $coupon)
    {
        if (Auth::user()->user_type == 1 || Auth::user()->user_type == 2) {
            $coupon->update(['coupon_status' => 0]);
            return back()->with('danger', 'Successfully Coupon Deactivated');
        }
        return redirect()->route('home');
    }

    public function couponDelete(Coupon $coupon)
    {
        if (Auth::user()->user_type == 1 || Auth::user()->user_type == 2) {
            $coupon->delete();
            return back()->with('danger', 'Successfully Coupon deleted');
        }
        return redirect()->route('home');
    }
}
