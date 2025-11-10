<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Profile;
use App\Models\Faq;
use App\Models\Reason; // ✅ Tambahkan ini

class DashboardController extends Controller
{
    public function index()
    {
        // Load data from database
        $services = Service::all();
        $testimonials = Testimonial::latest()->take(6)->get();
        $profiles = Profile::first();
        $faqs = Faq::where('is_active', true)->get();
        $reasons = Reason::all(); // ✅ Ambil data reasons

        // Data untuk chart visitors
        $visitorsData = [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            'thisWeek' => [60, 80, 140, 180, 170, 180],
            'lastWeek' => [50, 70, 80, 90, 80, 90],
            'total' => 820,
            'growth' => 12.5
        ];

        // Data untuk chart sales
        $salesData = [
            'labels' => ['Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
            'thisYear' => [50, 70, 85, 80, 70, 80],
            'lastYear' => [40, 60, 70, 60, 50, 60],
            'total' => 18230,
            'growth' => 33.1
        ];

        // Data untuk overview
        $overviewData = [
            'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            'conversionRate' => [0.5, 0.6, 0.7, 0.8, 0.9, 1.0, 1.1],
            'conversionRateValue' => 12,
            'abandonedCartValue' => 0.8
        ];

        // Convert services to products format for dashboard
        $products = $services->map(function($service) {
            return [
                'id' => $service->id,
                'name' => $service->name,
                'title' => $service->title ?? $service->name,
                'price' => $service->price ?? 0,
                'price_unit' => $service->price_unit ?? 'bulan',
                'description' => $service->description,
                'icon' => $service->icon ?? 'fas fa-cog',
                'image' => $service->image,
                'sales' => rand(100, 600),
                'growth' => rand(10, 50),
            ];
        })->take(6);

        // Statistics — ✅ Tambahkan total_reasons
        $stats = [
            'total_services' => $services->count(),
            'total_testimonials' => $testimonials->count(),
            'total_faqs' => $faqs->count(),
            'total_reasons' => $reasons->count(), // ✅ Ini yang kurang!
        ];

        return view('admin.dashboard', compact(
            'visitorsData', 
            'salesData', 
            'overviewData', 
            'products',
            'services',
            'testimonials',
            'profiles',
            'faqs',
            'reasons', // ✅ Kirim ke view jika perlu
            'stats'
        ));
    }
}