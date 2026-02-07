<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File; 

class AddUserByAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function adduser_byadmin()
    {
        if (Auth::user()->user_type == 1) {
            return view('backend.adduser_byadmin');
        }
        return redirect()->route('home');
    }

    public function adduser_byadmin_store(Request $request)
    {
        if (Auth::user()->user_type == 1) {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'user_type' => ['required'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);

            User::create([
                'name'      => $request->name,
                'email'     => $request->email,
                'user_type' => $request->user_type,
                'password'  => Hash::make($request->password),
            ]);

            return redirect()->route('userrole')->with('success', 'Successfully user created');
        }
        return redirect()->route('home');
    }

    public function userrole()
    {
        if (Auth::user()->user_type == 1) {
            $registeredUser = User::latest()->get(); // নতুন ইউজাররা আগে আসবে
            return view('backend.view_userrole', compact('registeredUser'));
        }
        return redirect()->route('home');
    }

    public function userroleDelete($id)
    {
        if (Auth::user()->user_type == 1) {
            $user = User::findOrFail($id);
            
            // ফাইল ডিলিট করার নিরাপদ পদ্ধতি
            if ($user->avatar && File::exists(public_path($user->avatar))) {
                File::delete(public_path($user->avatar));
            }

            $user->delete();
            return back()->with('danger', 'User successfully deleted');
        }
        return redirect()->route('home');
    }
}
