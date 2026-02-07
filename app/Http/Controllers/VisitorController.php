<?php

namespace App\Http\Controllers;
use App\Models\VisitorModel; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class VisitorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of visitors.
     */
    public function visitorIndex()
    {
       
        if (Auth::check() && in_array(Auth::user()->user_type, [1, 2])) {
            
           
            $visitorData = VisitorModel::latest('id')->get(); 
            
          
            return view('backend.visitor', compact('visitorData'));
        }

        return redirect()->route('home');
    }
}
