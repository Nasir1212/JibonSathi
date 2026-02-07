<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;  
use App\Models\Package; 
use Illuminate\Support\Facades\Auth;
class PackageController extends Controller
{
  public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // অ্যাডমিন এবং এডিটর চেক
        if (Auth::check() && in_array(Auth::user()->user_type, [1, 2])) {
            $package = Package::all();
            $coupon = Coupon::latest()->get(); // নতুন কুপনগুলো আগে দেখাবে
            return view('backend.package_n_coupon.package', compact('package', 'coupon'));
        }
        
        return redirect()->route('home');
    }

    public function packageUpdate(Request $request, Package $package) // Route Model Binding
    {


        
        if (Auth::check() && in_array(Auth::user()->user_type, [1, 2])) {
            
            // ভ্যালিডেশন (নিরাপত্তার জন্য জরুরি)
            $request->validate([
                'price' => 'required|numeric|min:0',
                'valid' => 'required|integer|min:1',
                'views' => 'required|integer|min:0',
                'name' => 'required|string|min:1|max:100',

            ]);

            $package->update([
                'price' => $request->price,
                'valid' => $request->valid,
                'views' => $request->views,
                'name' => $request->name,
            ]);

            return redirect()->back()->with('success', 'Successfully package updated');
        }

        return redirect()->route('home');
    }
       public function packageStore(Request $request) // Route Model Binding
    {

    
        
        if (Auth::check() && in_array(Auth::user()->user_type, [1, 2])) {
            
            // ভ্যালিডেশন (নিরাপত্তার জন্য জরুরি)
            $request->validate([
                'price' => 'required|numeric|min:0',
                'valid' => 'required|integer|min:1',
                'views' => 'required|integer|min:0',
                'name' => 'required|string|min:1|max:100',

            ]);

            Package::create([
                'price' => $request->price,
                'valid' => $request->valid,
                'views' => $request->views,
                'name' => $request->name,
            ]);

            return redirect()->back()->with('success', 'Successfully package Added');
        }

        return redirect()->route('home');
    }
}
