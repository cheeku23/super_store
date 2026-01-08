<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StoreController extends Controller
{
    /**
     * Show the home / landing page
     */
    public function index()
    {
        return view('store.home');
    }

    /**
     * Show products listing
     */
    public function products()
    {
        return view('store.products');
    }

    /**
     * Show about page
     */
    public function aboutPage()
    {
        return view('store.about');
    }

    /**
     * Show contact page (GET)
     */
    public function contactPage()
    {
        return view('store.contact');
    }

    /**
     * Handle contact form submission (POST)
     */
    public function contact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // TODO: process the message (store in DB, send email, etc.)

        return redirect()->back()->with('success', 'Your message has been sent!');
    }

    /**
     * Handle contact update (PATCH)
     */
    public function contactUpdate(Request $request)
    {
        // TODO: validate and update contact info
        return redirect()->back()->with('success', 'Your contact information has been updated!');
    }
}
