<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Service;
use App\Models\User;
use App\Models\VisitorModel;
use App\Models\Package;
use Illuminate\Support\Facades\Hash;

use Illuminate\View\View; 

class AnyController extends Controller
{
    /**
     * Home Page Index
     */
    public function index(): View
    {
        // IP এবং Visitor tracking logic
        $userIp = VisitorModel::get_ip();
        
        // PHP 8.2 এবং Laravel স্টাইলে টাইম হ্যান্ডলিং
        $timeDate = now()->setTimezone('Asia/Dhaka')->format('Y-m-d h:i:sa');
        
        $getbrowser = VisitorModel::get_browsers();
        $getdevice = VisitorModel::get_device();
        $getos = VisitorModel::get_os();

        $ipExists = VisitorModel::where('ip_address', $userIp)->exists();

        if (!$ipExists) {
            VisitorModel::create([
                'ip_address' => $userIp, 
                'visit_time' => $timeDate, 
                'getbrowser' => $getbrowser, 
                'getdevice' => $getdevice, 
                'getos' => $getos
            ]);
        }

        // ডাটা ফেচিং
        $maleFeatured = User::where('gender', 'Male')
                            ->where('user_type', '0')
                            ->orderBy('priority', 'desc')
                            ->limit(4)
                            ->get();

        $femaleFeatured = User::where('gender', 'Female')
                              ->where('user_type', '0')
                              ->orderBy('priority', 'desc')
                              ->limit(4)
                              ->get();

        $service = Service::limit(4)->get();
        $testimonial = User::whereNotNull('testimonial')->limit(2)->get();
        $blog = Blog::all();

        return view('home', compact('maleFeatured', 'service', 'blog', 'femaleFeatured', 'testimonial'));
    }

    // নিচের সবগুলোকে public function হিসেবে ডিফাইন করা হয়েছে যা modern PHP এর স্ট্যান্ডার্ড
    public function aboutus(): View
    {
        return view('frontend.pages.aboutus');
    }

    public function privacy_policy(): View
    {
        return view('frontend.pages.privacy_policy');
    }

    public function termsof_us(): View
    {
        return view('frontend.pages.termsof_us');
    }

    public function premium_membership(): View
    {
        $packages = Package::all();
        return view('frontend.pages.premium_membership', compact('packages'));
    }

    public function partner_search_policy(): View
    {
        return view('frontend.pages.partner_search_policy');
    }

    public function helpdesk(): View
    {
        return view('frontend.pages.helpdesk');
    }

    public function contactus(): View
    {
        return view('frontend.pages.contactus');
    }
}
