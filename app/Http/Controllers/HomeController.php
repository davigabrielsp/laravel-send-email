<?php

namespace App\Http\Controllers;

use App\Notifications\SendContactForm;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function contact()
    {
        return view('contact');
    }

    public function thanks()
    {
        return view('thanks');
    }

    public function sendEmail(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'phone' => 'required|string|max:50',
            'message' => 'required|string|max:255',
        ]);
    
        \Notification::route('mail', 'davigabriel.tec@gmail.com')->notify(new SendContactForm($data));
        
        return redirect()->route('contact.thanks');
    }
    
}
