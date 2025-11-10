<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Faq; 
use App\Models\Reason; 

class WelcomeController extends Controller
{
    public function index()
    {
        return view('welcome', [
            'profile' => Profile::first(),
            'services' => Service::all(),
            'reasons' => Reason::orderBy('id')->get(), 
            'testimonials' => Testimonial::all(),
            'faqs' => Faq::orderBy('created_at', 'desc')->get(), 
        ]);
    }
}