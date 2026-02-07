<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; 
use Illuminate\Support\Facades\Auth;
class TestimonialController extends Controller
{
    public function testimonial()
    {
        
        if (Auth::check() && in_array(Auth::user()->user_type, [1, 2])) {
          
            $testimonial = User::whereNotNull('testimonial')->latest()->get();
            return view('backend.testimonial', compact('testimonial'));
        }
        
        return redirect()->route('home');
    }

    /**
     * Delete a testimonial (actually sets it to NULL)
     */
    public function testimonialDelete($id)
    {
        if (Auth::check() && in_array(Auth::user()->user_type, [1, 2])) {
            User::where('id', $id)->update(['testimonial' => null]);
            
            session()->flash('success', 'Testimonial removed successfully');
            return back();
        }

        return redirect()->route('home');
    }

    /**
     * Frontend View: Display all testimonials to users
     */
    public function all_testimonial()
    {
        $testimonial = User::whereNotNull('testimonial')->latest()->get();
        return view('frontend.pages.all_testimonial', compact('testimonial'));
    }
}
