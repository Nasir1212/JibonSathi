<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog; // Namespace updated
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File; // File facade for safe deletion
class BlogController extends Controller
{
    /**
     * Middleware setup
     */
    public function __construct()
    {
        $this->middleware('auth')->except(['allBlog']);
    }

    /**
     * Admin Index
     */
    public function index()
    {
        if ($this->isAdmin()) {
            $blog = Blog::latest()->get();
            return view('backend.blog.blog', compact('blog'));
        }
        return redirect()->route('home');
    }

    public function show(Blog $blog) // সরাসরি Blog মডেল টাইপ হিন্টিং
{
    // অথরাইজেশন চেক (In_array ব্যবহার করা ক্লিন)
    if (Auth::check() && in_array(Auth::user()->user_type, [1, 2])) {
        return view('backend.blog.blog_show', compact('blog'));
    }else{
        return view('frontend.pages.blog_details', compact('blog'));
    }

    return redirect()->route('home');
}

/**
 * Show the form for editing the specified blog.
 */
public function edit(Blog $blog) // সরাসরি Blog মডেল ব্যবহার করা হয়েছে
{
    // ইউজার টাইপ ১ (Admin) অথবা ২ (Editor) চেক করা হচ্ছে
    if (Auth::check() && in_array(Auth::user()->user_type, [1, 2])) {
        return view('backend.blog.blog_edit', compact('blog'));
    }

    return redirect()->route('home');
}

    /**
     * Store Blog with Image
     */
    public function store(Request $request)
    {
        if (!$this->isAdmin()) return redirect()->route('home');

        $request->validate([
            'image' => ['required', 'image', 'mimes:png,jpg,jpeg,svg', 'max:5000'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required'],
        ]);

        $blog = new Blog();
        if ($request->hasFile('image')) {
            $imageUpload = $request->file('image');
            $imageName = time() . '.' . $imageUpload->getClientOriginalExtension();
            $imageUpload->move(public_path('backend/images/blog'), $imageName);
            $blog->image = 'backend/images/blog/' . $imageName;
        }

        $blog->title = $request->title;
        $blog->description = $request->description;
        $blog->save();

        return redirect()->route('blog.index')->with('success', 'Blog added successfully');
    }

    /**
     * Update Blog logic
     */
    public function update(Request $request, $id)
    {
        if (!$this->isAdmin()) return redirect()->route('home');

        $blog = Blog::findOrFail($id);
        
        $request->validate([
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,svg', 'max:5000'],
            'title' => ['required', 'string'],
            'description' => ['required'],
        ]);

        if ($request->hasFile('image')) {
            // পুরনো ইমেজ ডিলিট করা
            $this->deleteImage($blog->image);

            $imageUpload = $request->file('image');
            $imageName = time() . '.' . $imageUpload->getClientOriginalExtension();
            $imageUpload->move(public_path('backend/images/blog'), $imageName);
            $blog->image = 'backend/images/blog/' . $imageName;
        }

        $blog->title = $request->title;
        $blog->description = $request->description;
        $blog->save();

        return redirect()->route('blog.index')->with('success', 'Blog updated successfully');
    }

    /**
     * Force Delete with Image Cleanup
     */
    public function blogForceDelete($id)
    {
        if ($this->isAdmin()) {
            $blog = Blog::onlyTrashed()->findOrFail($id);
            $this->deleteImage($blog->image);
            $blog->forceDelete();
            
            return redirect()->back()->with('danger', 'Blog permanently deleted');
        }
        return redirect()->route('home');
    }


    /**
 * Deactivate a blog post.
 */
public function deactive(Blog $blog) // ID এর বদলে সরাসরি Blog মডেল
{
    if (Auth::check() && in_array(Auth::user()->user_type, [1, 2])) {
        $blog->update(['status' => 0]);
        return redirect()->back()->with('success', 'Blog deactivated successfully!');
    }

    return redirect()->route('home');
}

public function addBlog()
{
    // Auth::check() যোগ করা নিরাপদ যাতে ইউজার লগআউট থাকলেও এরর না আসে
    if (Auth::check() && in_array(Auth::user()->user_type, [1, 2])) {
        return view('backend.blog.blog_add');
    }

    return redirect()->route('home');
}

/**
 * Activate a blog post.
 */
public function active(Blog $blog) // সরাসরি Blog মডেল ব্যবহার করা হয়েছে
{
    // অথরাইজেশন চেক
    if (Auth::check() && in_array(Auth::user()->user_type, [1, 2])) {
        
        // স্ট্যাটাস আপডেট
        $blog->update(['status' => 1]);
        
        // সাকসেস মেসেজসহ ফিরে যাওয়া
        return redirect()->back()->with('success', 'Blog activated successfully!');
    }

    return redirect()->route('home');
}

/**
 * Soft delete a blog post.
 */
public function blogDelete($id)
{
    // অথরাইজেশন চেক
    if (Auth::check() && in_array(Auth::user()->user_type, [1, 2])) {
        
        // find এর বদলে findOrFail ব্যবহার করা নিরাপদ
        $blog = Blog::findOrFail($id);
        $blog->delete();

        return redirect()->back()->with('success', 'Blog moved to trash!');
    }

    return redirect()->route('home');
}


/**
 * Display a listing of the soft-deleted blogs.
 */
public function trash_blog()
{
    // Auth::check() ব্যবহার করা নিরাপদ
    if (Auth::check() && in_array(Auth::user()->user_type, [1, 2])) {
        
        // ট্রাশড ব্লগগুলো লেটেস্ট থেকে ওল্ডেস্ট ক্রমানুসারে আনা
        $trash = Blog::onlyTrashed()->latest()->get();
        
        return view('backend.blog.trash_blog', compact('trash'));
    }

    return redirect()->route('home');
}
    /**
     * Helper Function for Admin Check
     */
    private function isAdmin()
    {
        return Auth::check() && (Auth::user()->user_type == 1 || Auth::user()->user_type == 2);
    }

    /**
     * Helper Function for Safe Image Deletion
     */
    private function deleteImage($path)
    {
        if ($path && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }

    public function allBlog()
    {
        $blog = Blog::where('status', 1)->latest()->get();
        return view('frontend.pages.blog', compact('blog'));
    }

    /**
 * Restore a soft-deleted blog.
 */
public function blogRestore($id)
{
    // অথরাইজেশন চেক
    if (Auth::check() && in_array(Auth::user()->user_type, [1, 2])) {
        
        // শুধুমাত্র ট্রাশড ডাটা থেকে খুঁজে বের করা
        $blog = Blog::onlyTrashed()->findOrFail($id);
        
        // রিস্টোর করা
        $blog->restore();

        return redirect()->back()->with('success', 'Blog restored successfully!');
    }

    return redirect()->route('home');
}
}
