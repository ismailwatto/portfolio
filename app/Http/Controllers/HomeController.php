<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    
    public function index()
    {
        return view('welcome');
    }
    
    public function contact(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required',
        ]);

        Mail::to('mismailwatto195@gmail.com')->queue(new ContactMail($request->all()));

        return response()->json(['message' => 'Your message has been sent! We will contact you shortly.']);
    }
    
}
