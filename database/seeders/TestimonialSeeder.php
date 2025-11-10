<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Testimonial;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'author_name' => 'Andi Saputra',
                'author_position' => 'CEO',
                'company' => 'StartupX',
                'message' => 'Layanan dari DigiSparks sangat memuaskan dan profesional. Website kami naik ke halaman pertama Google dalam 3 bulan!',
                'rating' => 5,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'author_name' => 'Budi Santoso',
                'author_position' => 'Marketing Manager',
                'company' => 'TechCorp',
                'message' => 'Tim yang responsif dan hasil kerja berkualitas tinggi. ROI kampanye digital kami meningkat 300%!',
                'rating' => 5,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'author_name' => 'Sarah Wijaya',
                'author_position' => 'Founder',
                'company' => 'Fashion Brand',
                'message' => 'DigiSparks membantu brand kami viral di Instagram. Followers naik dari 1K ke 50K dalam 6 bulan!',
                'rating' => 5,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'author_name' => 'Rizki Pratama',
                'author_position' => 'Owner',
                'company' => 'Restoran Nusantara',
                'message' => 'Layanan SEO mereka luar biasa. Restoran kami sekarang muncul di pencarian Google Maps dengan rating tinggi.',
                'rating' => 5,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'author_name' => 'Maya Sari',
                'author_position' => 'Marketing Director',
                'company' => 'E-commerce Store',
                'message' => 'Website yang dibuat DigiSparks sangat user-friendly. Conversion rate kami naik 250%!',
                'rating' => 5,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'author_name' => 'Ahmad Fauzi',
                'author_position' => 'CEO',
                'company' => 'Property Developer',
                'message' => 'Kampanye PPC mereka sangat efektif. Leads properti kami meningkat drastis dengan budget yang efisien.',
                'rating' => 5,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }
    }
}
