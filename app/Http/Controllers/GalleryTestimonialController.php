<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GalleryTestimonialController extends Controller
{
    public function index()
    {
        $galleries = [
            ['title' => 'SEO Optimization', 'image' => 'SEO Optimization.jpg'],
            ['title' => 'Social Media Marketing', 'image' => 'Social Media Marketing.jpg'],
            ['title' => 'Content Creation', 'image' => 'Content Creation.jpg'],
            ['title' => 'Email Marketing', 'image' => 'Email Marketing.png'],
        ];

        $testimonials = [
            ['name' => 'Andi Pratama', 'position' => 'CEO Startup', 'message' => 'Layanan DigiSparks membantu scale bisnis kami!', 'photo' => 'andi.jpg'],
            ['name' => 'Rina Kusuma', 'position' => 'Marketing Manager', 'message' => 'Tim responsif & hasil memuaskan.', 'photo' => 'rina.jpg'],
            ['name' => 'Budi Santoso', 'position' => 'Owner UMKM', 'message' => 'Penjualan naik setelah kampanye.', 'photo' => 'budi.jpg'],
            ['name' => 'Siti Aisyah', 'position' => 'Head of Brand', 'message' => 'Konten kreatif & strategi rapi.', 'photo' => 'siti.jpg'],
        ];

        return view('gallery_testimonial.index', compact('galleries', 'testimonials'));
    }
}
