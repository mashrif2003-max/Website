<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function send(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email',
            'message' => 'required|string|min:10',
        ]);

        Mail::raw(
            "From: {$request->name} ({$request->email})\n\n{$request->message}",
            function ($mail) {
                $mail->to('mashrif2003@gmail.com')
                     ->subject('New Contact Message - E-Learning Hub');
            }
        );

        return back()->with('success', 'Message sent successfully!');
    }
}
