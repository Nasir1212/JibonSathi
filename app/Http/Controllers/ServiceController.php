<?php

namespace App\Http\Controllers;

use App\Models\Service; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class ServiceController extends Controller
{
    public function __construct()
    {
        // মিডলওয়্যার দিয়ে অথেন্টিকেশন নিশ্চিত করা
        $this->middleware('auth');
    }

    // পারমিশন চেক করার জন্য একটি প্রাইভেট ফাংশন (অথবা মিডলওয়্যার ব্যবহার করা শ্রেষ্ঠ)
    private function isAdminOrEditor()
    {
        return Auth::check() && in_array(Auth::user()->user_type, [1, 2]);
    }

       public function serviceAdd(){
        if (Auth::user()->user_type == 1 || Auth::user()->user_type == 2) {
            return view('backend.service.service_add');
        }
        return Redirect()->route('home');
    }

     public function serviceView($id){
        if (Auth::user()->user_type == 1 || Auth::user()->user_type == 2) {
            $service = Service::findorfail($id);
            return view('backend.service.service_show',compact('service'));
        }
        return Redirect()->route('home');
    }
    public function index()
    {
        if (!$this->isAdminOrEditor()) return redirect()->route('home');

        $service = Service::latest()->get(); // latest() দিলে নতুনগুলো আগে আসবে
        return view('backend.service.service', compact('service'));
    }

    public function serviceStore(Request $request)
    {
        if (!$this->isAdminOrEditor()) return redirect()->route('home');

        $request->validate([
            'icon' => ['required', 'min:7', 'max:25'],
            'title' => ['required', 'max:24'],
            'description' => ['required', 'max:35', 'min:10'],
        ]);

        // Eloquent Create method ব্যবহার করা সহজ
        Service::create($request->only(['icon', 'title', 'description']));

        return redirect()->route('service')->with('success', 'Successfully service added');
    }

    public function serviceEdit(Service $service) // Route Model Binding ব্যবহার করা হয়েছে
    {
        if (!$this->isAdminOrEditor()) return redirect()->route('home');

        return view('backend.service.service_edit', compact('service'));
    }

    public function serviceUpdate(Request $request, Service $service)
    {
        if (!$this->isAdminOrEditor()) return redirect()->route('home');

        $request->validate([
            'icon' => ['required', 'min:7', 'max:25'],
            'title' => ['required', 'max:24'],
            'description' => ['required', 'max:35', 'min:10'],
        ]);

        $service->update($request->only(['icon', 'title', 'description']));

        return redirect()->route('service')->with('success', 'Successfully service edited');
    }

    public function serviceDelete(Service $service)
    {
        if (!$this->isAdminOrEditor()) return redirect()->route('home');

        $service->delete();
        return back()->with('danger', 'Successfully service deleted');
    }

    public function active(Service $service)
    {
        if (!$this->isAdminOrEditor()) return redirect()->route('home');

        $service->update(['status' => 1]);
        return back()->with('success', 'Successfully service activated');
    }

    public function deactive(Service $service)
    {
        if (!$this->isAdminOrEditor()) return redirect()->route('home');

        $service->update(['status' => 0]);
        return back()->with('danger', 'Successfully service deactivated');
    }
}
