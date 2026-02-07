<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User; 
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
   use RegistersUsers;

    /**
     * রেজিস্ট্রেশনের পর ইউজারকে কোথায় রিডাইরেক্ট করা হবে।
     */
   protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * ডিফল্ট রেজিস্ট্রেশন ভ্যালিডেশন।
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'userphone' => ['required', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * ডিফল্ট ইউজার তৈরি।
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'userphone' => $data['userphone'],
            'password' => Hash::make($data['password']),
        ]);
    }

    /**
     * গার্জিয়ান বা বিশেষ ইউজারের জন্য রেজিস্ট্রেশন পেজ।
     */
    public function register_as_p_g()
    {
        return view('frontend.pages.register_as_p_g');
    }

    /**
     * বিশেষ ইউজার (user_type = 5) স্টোর করার মেথড।
     */
    public function register_as_p_g_store(Request $request)
    {
        // ১. ভ্যালিডেশন
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'userphone' => ['required', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // ২. ইউজার তৈরি
        $user = User::create([
            'name' => $request->name,
            'userphone' => $request->userphone,
            'email' => $request->email,
            'user_type' => 5, // আপনার লজিক অনুযায়ী টাইপ ৫
            'password' => Hash::make($request->password),
        ]);

        // ৩. অটো লগইন (ঐচ্ছিক - আপনি চাইলে রেজিস্ট্রেশনের পর লগইন করিয়ে দিতে পারেন)
        // auth()->login($user);

        return redirect()->route('home')->with('success', 'Registration successful!');
    }
}
