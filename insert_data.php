<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Profile;
use App\Models\Faq;

// Insert Services
$services = [
    [
        'title' => 'SEO Optimization',
        'name' => 'SEO Optimization',
        'description' => 'Kami membantu website Anda muncul di halaman pertama Google dengan strategi optimasi mesin pencari yang berkelanjutan.',
        'price' => 3000000,
        'price_unit' => 'bulan',
        'icon' => 'fas fa-search',
        'image' => 'seo-optimization.jpg'
    ],
    [
        'title' => 'Social Media Marketing',
        'name' => 'Social Media Marketing',
        'description' => 'Membangun kehadiran digital yang kuat di Instagram, Facebook, TikTok, dan LinkedIn dengan konten konsisten dan kampanye terukur.',
        'price' => 4500000,
        'price_unit' => 'bulan',
        'icon' => 'fab fa-instagram',
        'image' => 'social-media-marketing.jpg'
    ],
    [
        'title' => 'Content Creation',
        'name' => 'Content Creation',
        'description' => 'Menciptakan konten visual dan tulisan yang menarik, informatif, dan mudah dibagikan untuk meningkatkan engagement dan konversi.',
        'price' => 3500000,
        'price_unit' => 'bulan',
        'icon' => 'fas fa-pen-fancy',
        'image' => 'content-creation.jpg'
    ]
];

foreach ($services as $service) {
    Service::create($service);
}

// Insert Testimonials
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
    ]
];

foreach ($testimonials as $testimonial) {
    Testimonial::create($testimonial);
}

// Insert Profile
Profile::create([
    'name' => 'DigiSparks',
    'email' => 'digisparks@gmail.com',
    'about' => 'DigiSparks adalah perusahaan digital agency yang fokus pada layanan SEO, Social Media, dan Content Creation untuk membantu brand berkembang lebih cepat di era digital.',
    'vision' => 'Menjadi agensi digital terdepan yang membantu bisnis berkembang melalui strategi digital yang inovatif dan efektif.',
    'mission' => 'Memberikan solusi digital marketing yang tepat sasaran untuk membantu brand mencapai target bisnis mereka.',
    'avatar' => 'logo-digisparks.jpg',
    'created_at' => now(),
    'updated_at' => now()
]);

// Insert FAQs
$faqs = [
    [
        'question' => 'Apa itu SEO dan mengapa penting untuk bisnis saya?',
        'answer' => 'SEO (Search Engine Optimization) membantu website Anda muncul di hasil pencarian Google. Ini meningkatkan visibilitas dan mendatangkan lebih banyak pelanggan.',
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now()
    ],
    [
        'question' => 'Apakah DigiSparks menyediakan layanan pembuatan konten?',
        'answer' => 'Ya, kami menyediakan layanan content creation mulai dari artikel, caption media sosial, hingga video promosi.',
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now()
    ]
];

foreach ($faqs as $faq) {
    Faq::create($faq);
}

echo "Data inserted successfully!\n";
echo "Services: " . Service::count() . "\n";
echo "Testimonials: " . Testimonial::count() . "\n";
echo "Profiles: " . Profile::count() . "\n";
echo "FAQs: " . Faq::count() . "\n";
