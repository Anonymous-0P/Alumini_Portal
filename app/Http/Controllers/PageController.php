<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display Help Center page
     */
    public function helpCenter()
    {
        return view('pages.help-center');
    }

    /**
     * Display Contact Us page
     */
    public function contactUs()
    {
        return view('pages.contact-us');
    }

    /**
     * Handle Contact Form submission
     */
    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10|max:2000',
        ]);

        // In a real application, you would send an email or save to database
        // For now, just flash a success message
        
        return back()->with('success', 'Thank you for contacting us! We will get back to you within 24-48 hours.');
    }

    /**
     * Display Privacy Policy page
     */
    public function privacyPolicy()
    {
        return view('pages.privacy-policy');
    }

    /**
     * Display Terms of Service page
     */
    public function termsOfService()
    {
        return view('pages.terms-of-service');
    }
}
