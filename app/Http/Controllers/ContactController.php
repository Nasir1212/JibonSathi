<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact; 
//use App\Mail\ReplyMail;
use Illuminate\Support\Facades\Auth;
//use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
class ContactController extends Controller
{
   public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of messages for Admin.
     */
    public function index()
    {
        if (Auth::user()->user_type == 1) {
            $contact = Contact::latest()->get(); // latest() দিলে নতুন মেসেজ আগে দেখাবে
            return view('backend.contact', compact('contact'));
        }
        return redirect()->route('home');
    }

    /**
     * Store a message from the contact form.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'fname'   => ['required', 'string', 'max:25'],
            'lname'   => ['required', 'string', 'max:15'],
            'email'   => ['required', 'email', 'max:50'], // 'email' রুল ব্যবহার করা ভালো
            'message' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        // Modern way to create record
        Contact::create($validatedData);

        session()->flash('success', 'Successfully message sent');
        return redirect()->back();
    }

    /**
     * Display a specific message details.
     */
    public function show($id)
    {
        // Admin (1) and Editor (2) roles check
        if (in_array(Auth::user()->user_type, [1, 2])) {
            $contact = Contact::findOrFail($id);
            return view('backend.admin_contact_view', compact('contact'));
        }
        return redirect()->route('home');
    }

    /**
     * Delete a message.
     */
    public function destroy($id)
    {
        if (in_array(Auth::user()->user_type, [1, 2])) {
            $contact = Contact::findOrFail($id);
            $contact->delete();

            session()->flash('danger', 'Successfully message deleted');
            return redirect()->back();
        }
        return redirect()->route('home');
    }

    /**
     * Send email reply to the contact person.
     */
    public function replypeople(Request $request, $id)
    {
        $request->validate([
            'replypeople' => 'required|string|min:5'
        ]);

        $contact = Contact::findOrFail($id);
        $email = $contact->email;
        $replyMessage = $request->replypeople;

        try {
            Mail::to($email)->send(new ReplyMail($replyMessage));
            session()->flash('success', 'Reply sent successfully!');
        } catch (\Exception $e) {
            session()->flash('danger', 'Failed to send mail. Please check your SMTP settings.');
        }

        return redirect()->back();
    }
}
