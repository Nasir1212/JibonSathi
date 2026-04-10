<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AddUserByAdminController;
use App\Http\Controllers\CouponController;

use App\Models\Blog;

Route::get('/softDelete', function () {
    Blog::find(1)?->delete(); // Null safe operator ব্যবহার করা ভালো
});


Route::get('/', [AnyController::class, 'index']);

Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('verified');
Route::post('find-person', [HomeController::class, 'search'])->name('find-person');

// Payment
Route::match(['get', 'post'],'payment.process', [RegisteredUserController::class, 'payment'])->name('payment.process');
Route::match(['get', 'post'],'stripe.charge', [RegisteredUserController::class, 'stripeCharge'])->name('stripe.charge');

// Profile
Route::get('/viewProfile', [RegisteredUserController::class, 'viewProfile'])->name('viewProfile');
Route::get('/myPurchase', [RegisteredUserController::class, 'myPurchase'])->name('myPurchase');
Route::get('/myPurchaseBiodata/{id}', [RegisteredUserController::class, 'myPurchaseBiodata'])->name('myPurchaseBiodata');
// Update Profile Steps
Route::post('/update_user_header/{id}', [RegisteredUserController::class, 'update_user_header']);
Route::post('/update_user_delails/{id}', [RegisteredUserController::class, 'update_user_delails']);
Route::post('/update_user_basics/{id}', [RegisteredUserController::class, 'update_user_basics']);
Route::post('/update_user_education/{id}', [RegisteredUserController::class, 'update_user_education']);
Route::post('/update_user_family/{id}', [RegisteredUserController::class, 'update_user_family']);
Route::post('/update_user_contact/{id}', [RegisteredUserController::class, 'update_user_contact']);
Route::post('/preferred_partner/{id}', [RegisteredUserController::class, 'preferred_partner']);

// Gallery & Testimonial
Route::post('/update_gimage1/{id}', [RegisteredUserController::class, 'update_gimage1']);
Route::post('/update_gimage2/{id}', [RegisteredUserController::class, 'update_gimage2']);
Route::post('/update_gimage3/{id}', [RegisteredUserController::class, 'update_gimage3']);
Route::post('/update_gimage4/{id}', [RegisteredUserController::class, 'update_gimage4']);
Route::post('/testimonial/{id}', [RegisteredUserController::class, 'testimonial']);

// All Profiles
Route::get('/allMaleProfile', [RegisteredUserController::class, 'allMaleProfile'])->name('allMaleProfile');
Route::get('/allFemaleProfile', [RegisteredUserController::class, 'allFemaleProfile'])->name('allFemaleProfile');
Route::get('/detailsProfile/{id}', [RegisteredUserController::class, 'detailsProfile'])->name('detailsProfile')->middleware('verified');
Route::post('/get-contact-info/{id}', [RegisteredUserController::class, 'getContactInfo'])->name('get-contact-info')->middleware('verified');
Route::post('/re-get-contact-info', [RegisteredUserController::class, 'regetContactInfo'])->name('re-get-contact-info')->middleware('verified');
Route::get('/pendingUser', [RegisteredUserController::class, 'pendingUser'])->name('pendingUser')->middleware('verified');
Route::get('/pendingUserView/{id}', [RegisteredUserController::class, 'pendingUserView'])->name('pendingUserView')->middleware('verified');
Route::get('/registeredUserDeactive/{id}', [RegisteredUserController::class, 'deactive'])->name('deactive')->middleware('verified');
Route::get('/registeredUserView/{id}', [RegisteredUserController::class, 'registeredUserView'])->name('registeredUserView')->middleware('verified');
Route::get('/registeredGardian', [RegisteredUserController::class, 'registeredGardian'])->name('registeredGardian')->middleware('verified');


// শুধুমাত্র অ্যাডমিন (Type 1) এই রাউটগুলো এক্সেস করতে পারবে
Route::middleware(['auth'])->group(function () {
    
    // অ্যাডমিন দ্বারা ইউজার তৈরি
    Route::get('/adduser_byadmin', [AddUserByAdminController::class, 'adduser_byadmin'])->name('adduser_byadmin');
    Route::post('/adduser_byadmin.add', [AddUserByAdminController::class, 'adduser_byadmin_store'])->name('adduser_byadmin.add');
    
    // ইউজার রোল ম্যানেজমেন্ট
    Route::get('/userrole', [AddUserByAdminController::class, 'userrole'])->name('userrole');
    Route::get('/userroleDelete/{user}', [AddUserByAdminController::class, 'userroleDelete'])->name('userrole.delete');
});

// Socialite
Route::get('/auth/redirect/{provider}', [SocialController::class, 'redirect']);
Route::get('/callback/{provider}', [SocialController::class, 'callback']);



// Register as Parent
Route::get('/register_as_p_g', [RegisterController::class, 'register_as_p_g'])->name('register_as_p_g');
Route::post('/register_as_p_g_store', [RegisterController::class, 'register_as_p_g_store'])->name('register_as_p_g_store');



Route::get('/testimonial', [TestimonialController::class, 'testimonial']);
Route::get('/testimonialDelete/{id}', [TestimonialController::class, 'testimonialDelete']);
Route::get('/all_testimonial', [TestimonialController::class, 'all_testimonial'])->name('all_testimonial');


// Static Content
Route::get('/aboutus', [AnyController::class, 'aboutus'])->name('aboutus');
Route::get('/privacy_policy', [AnyController::class, 'privacy_policy'])->name('privacy_policy');
Route::get('/termsof_us', [AnyController::class, 'termsof_us'])->name('termsof_us');
Route::get('/premium_membership', [AnyController::class, 'premium_membership'])->name('premium_membership');
Route::get('/partner_search_policy', [AnyController::class, 'partner_search_policy'])->name('partner_search_policy');
Route::get('/helpdesk', [AnyController::class, 'helpdesk'])->name('helpdesk');
Route::get('/contactus', [AnyController::class, 'contactus'])->name('contactus');

// Blog Resource
// Route::resource('blog', BlogController::class);
// Route::get('/addBlog', [BlogController::class, 'addBlog']);
// Route::get('/allBlog', [BlogController::class, 'allBlog']);

Route::resource('blog', BlogController::class)->names('blog');

// অন্যান্য কাস্টম রাউট (Tuple syntax)
Route::get('/addBlog', [BlogController::class, 'addBlog'])->name('blog.add');
Route::get('/allBlog', [BlogController::class, 'allBlog'])->name('blog.all');
Route::get('/trash_blog', [BlogController::class, 'trash_blog'])->name('blog.trash');

// স্ট্যাটাস এবং ডিলিট অপারেশন
Route::get('/blogActive/{id}', [BlogController::class, 'active'])->name('blog.active');
Route::get('/blogDeactive/{id}', [BlogController::class, 'deactive'])->name('blog.deactive');
Route::get('/blogDelete/{id}', [BlogController::class, 'blogDelete'])->name('blog.delete');
Route::get('/blogForceDelete/{id}', [BlogController::class, 'blogForceDelete'])->name('blog.forceDelete');
Route::get('/blogRestore/{id}', [BlogController::class, 'blogRestore'])->name('blog.restore');

// // Multi Image
// Route::get('multiple-image', [ImageController::class, 'index']);
// Route::post('multiple-save', [ImageController::class, 'save']);
// // Multi-Image Upload
// Route::post('save-image', [ImageController::class, 'save']);

// Resource Routes (L12 format)
Route::resource('contact', ContactController::class);
Route::post('/replypeople/{id}', [ContactController::class, 'replypeople']);



// Service Routes
Route::get('/service', [ServiceController::class, 'index'])->name('service');
Route::get('/serviceAdd', [ServiceController::class, 'serviceAdd'])->name('service.create');
Route::post('/service.add', [ServiceController::class, 'serviceStore'])->name('service.add');

// ID ভিত্তিক রাউট (Model Binding ব্যবহার করা হয়েছে)
Route::get('/serviceView/{service}', [ServiceController::class, 'serviceView'])->name('serviceView');
Route::get('/serviceEdit/{service}', [ServiceController::class, 'serviceEdit'])->name('serviceEdit');
Route::post('/serviceUpdate/{service}', [ServiceController::class, 'serviceUpdate'])->name('serviceUpdate');
Route::get('/serviceDelete/{service}', [ServiceController::class, 'serviceDelete'])->name('service.delete');

// স্ট্যাটাস পরিবর্তনের রাউট
Route::get('/serviceActive/{service}', [ServiceController::class, 'active'])->name('service.active');
Route::get('/serviceDeactive/{service}', [ServiceController::class, 'deactive'])->name('service.deactive');


// Package Routes
Route::get('/package', [PackageController::class, 'index'])->name('package.index');
Route::post('/packageStore', [PackageController::class, 'packageStore'])->name('package.store');
Route::post('/packageUpdate/{package}', [PackageController::class, 'packageUpdate'])->name('packageUpdate');



// Coupon Management Routes
Route::post('/add_coupon', [CouponController::class, 'addcoupon'])->name('coupon.add');
Route::get('/couponActive/{coupon}', [CouponController::class, 'couponActive'])->name('coupon.active');
Route::get('/couponDeactive/{coupon}', [CouponController::class, 'couponDeactive'])->name('coupon.deactive');
Route::get('/couponDelete/{coupon}', [CouponController::class, 'couponDelete'])->name('coupon.delete');


Route::middleware(['auth'])->group(function () {
    
    // অ্যাডমিন দ্বারা ইউজার তৈরি
    Route::get('/adduser_byadmin', [AddUserByAdminController::class, 'adduser_byadmin'])->name('adduser_byadmin');
    Route::post('/adduser_byadmin.add', [AddUserByAdminController::class, 'adduser_byadmin_store'])->name('adduser_byadmin.add');
    
    // ইউজার রোল ম্যানেজমেন্ট
    Route::get('/userrole', [AddUserByAdminController::class, 'userrole'])->name('userrole');
    Route::get('/userroleDelete/{user}', [AddUserByAdminController::class, 'userroleDelete'])->name('userrole.delete');
});

// Payment Management Routes
Route::get('/userPayment', [PaymentController::class, 'userPayment'])->name('payment.index');
Route::get('/paymentDelete/{payment}', [PaymentController::class, 'paymentDelete'])->name('payment.delete');

// Admin Panel Section
// Route::prefix('admin')->group(function () {
    Route::get('/visitor', [VisitorController::class, 'visitorIndex']);
    Route::get('/registeredUser', [RegisteredUserController::class, 'index']);
    Route::get('/registeredUserActive/{id}', [RegisteredUserController::class, 'active']);
    Route::get('/approveUser/{id}', [RegisteredUserController::class, 'approveUser']);
    
// });

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
