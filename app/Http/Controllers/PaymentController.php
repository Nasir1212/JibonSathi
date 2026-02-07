<?php

namespace App\Http\Controllers;

use App\Models\User; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class PaymentController extends Controller
{
   /**
     * Display users who have made payments.
     */
    public function userPayment()
    {
        // শুধুমাত্র সুপার অ্যাডমিন (Type 1) এক্সেস পাবে
        if (Auth::check() && Auth::user()->user_type == 1) {
            
            // যারা পেমেন্ট করেছে তাদের লিস্ট আনা
            $payment = User::whereNotNull('payment_id')->latest()->get();
            
            return view('backend.payment', compact('payment'));
        }

        return redirect()->route('home');
    }

    /**
     * Reset/Delete payment information for a user.
     */
    public function paymentDelete($id)
    {
        if (Auth::check() && Auth::user()->user_type == 1) {
            
            $user = User::findOrFail($id);
            
            // পেমেন্ট ডাটা রিসেট করা
            $user->update([
                'payment_id'       => null,
                'paying_amount'    => null,
                'blnc_transection' => null, // ডুপ্লিকেট নাম ঠিক করা হয়েছে
                'payment_date'     => null,
                'payment_exp'      => null
            ]);

            return back()->with('success', 'Payment record cleared successfully');
        }

        return redirect()->route('home');
    }
}
