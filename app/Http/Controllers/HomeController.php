<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Service;
use App\Models\User;
use App\Models\VisitorModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
  
 

    public function index()
    {
        // ১. ভিজিটর ট্র্যাকিং লজিক (Simplified)
        $userIP = VisitorModel::get_ip();
        $exists = VisitorModel::where('ip_address', $userIP)->exists();

        if (!$exists) {
            VisitorModel::create([
                'ip_address' => $userIP,
                'visit_time' => now()->timezone('Asia/Dhaka'),
                'getbrowser' => VisitorModel::get_browsers(),
                'getdevice'  => VisitorModel::get_device(),
                'getos'      => VisitorModel::get_os()
            ]);
        }

        // ২. অ্যাডমিন এবং ইউজার ড্যাশবোর্ড লজিক পৃথক করা
        if (in_array(Auth::user()->user_type, [1, 2])) {
            return $this->adminDashboard();
        }

        return $this->userDashboard();
    }

    /**
     * অ্যাডমিন ড্যাশবোর্ড ডেটা
     */
    private function adminDashboard()
    {
        $stats = [
            'male'        => User::where('gender', 'Male')->count(),
            'female'      => User::where('gender', 'Female')->count(),
            'parents'     => User::where('user_type', 5)->count(),
            'active'      => User::where('status', 1)->count(),
            'pending'     => User::where('status', 0)->where('user_type', 0)->count(),
            'payment'     => User::whereNotNull('payment_id')->count(),
            'payment_exp' => User::whereNotNull('payment_exp')->where('payment_exp', '<', now())->count(),
            'payment_act' => User::whereNotNull('payment_exp')->where('payment_exp', '>', now())->count(),
        ];

        return view('admin', $stats);
    }

    /**
     * সাধারণ ইউজার হোমপেজ ডেটা
     */
    private function userDashboard()
    {
        $data = [
            'maleFeatured'   => User::where('gender', 'Male')->where('user_type', 0)->orderBy('priority', 'desc')->limit(4)->get(),
            'femaleFeatured' => User::where('gender', 'Female')->where('user_type', 0)->orderBy('priority', 'desc')->limit(4)->get(),
            'service'        => Service::limit(4)->get(),
            'testimonial'    => User::whereNotNull('testimonial')->limit(2)->get(),
            'blog'           => Blog::latest()->get(),
        ];

        return view('home', $data);
    }

    /**
     * ডাইনামিক মাল্টি-সার্চ (এক কোডেই সব ফিল্টার)
     */
    public function search(Request $request)
    {
        $query = User::query();

        // ইউজার যা যা ইনপুট দিবে শুধু সেগুলোই ফিল্টার হবে
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }
        if ($request->filled('religion')) {
            $query->where('religion', $request->religion);
        }
        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }
        if ($request->filled('ageFrom') && $request->filled('ageTo')) {
            $query->whereBetween('age', [$request->ageFrom, $request->ageTo]);
        }

        $users = $query->get();

        if ($users->isNotEmpty()) {
            return view('frontend.pages.searched_user', compact('users'));
        }

        return view('frontend.pages.not_found');
    }
}
