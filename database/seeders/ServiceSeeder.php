<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run()
    {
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
            ],
            [
                'title' => 'Email Marketing',
                'name' => 'Email Marketing',
                'description' => 'Membuat kampanye email personal dan efektif untuk meningkatkan retensi pelanggan dan dorong konversi.',
                'price' => 2500000,
                'price_unit' => 'bulan',
                'icon' => 'fas fa-envelope',
                'image' => 'email-marketing.jpg'
            ],
            [
                'title' => 'PPC Advertising',
                'name' => 'PPC Advertising',
                'description' => 'Iklan berbayar di Google & media sosial yang dioptimalkan harian untuk ROI tertinggi.',
                'price' => 5000000,
                'price_unit' => 'bulan',
                'icon' => 'fas fa-bullhorn',
                'image' => 'ppc-advertising.jpg'
            ],
            [
                'title' => 'Website Development',
                'name' => 'Website Development',
                'description' => 'Website cepat, responsif, dan dioptimalkan untuk konversi — dari e-commerce hingga landing page.',
                'price' => 7000000,
                'price_unit' => 'proyek',
                'icon' => 'fas fa-code',
                'image' => 'website-development.jpg'
            ],
            [
                'title' => 'Analisis Web & Pelaporan',
                'name' => 'Analisis Web & Pelaporan',
                'description' => 'Laporan bulanan jelas tentang traffic, konversi, dan performa kampanye Anda menggunakan Google Analytics & dashboard khusus.',
                'price' => 2000000,
                'price_unit' => 'bulan',
                'icon' => 'fas fa-chart-line',
                'image' => 'web-analytics.jpg'
            ],
            [
                'title' => 'Reputation Management',
                'name' => 'Reputation Management',
                'description' => 'Memantau ulasan, merespons feedback, dan membangun citra positif di Google, Tokopedia, Shopee, dan media sosial.',
                'price' => 3000000,
                'price_unit' => 'bulan',
                'icon' => 'fas fa-star',
                'image' => 'reputation-management.jpg'
            ],
            [
                'title' => 'Influencer Marketing',
                'name' => 'Influencer Marketing',
                'description' => 'Kolaborasi dengan influencer mikro/makro untuk membangun kepercayaan dan jangkau audiens baru.',
                'price' => 6000000,
                'price_unit' => 'kampanye',
                'icon' => 'fas fa-users',
                'image' => 'influencer-marketing.jpg'
            ],
            [
                'title' => 'Video Marketing',
                'name' => 'Video Marketing',
                'description' => 'Video promosi, unboxing, testimonial yang menarik perhatian dan mudah dibagikan di Instagram Reels hingga YouTube.',
                'price' => 5500000,
                'price_unit' => 'video',
                'icon' => 'fas fa-video',
                'image' => 'video-marketing.jpg'
            ],
            [
                'title' => 'Conversion Rate Optimization',
                'name' => 'Conversion Rate Optimization',
                'description' => 'Optimasi elemen website (tombol, formulir, layout) untuk meningkatkan konversi pengunjung jadi pelanggan.',
                'price' => 4000000,
                'price_unit' => 'bulan',
                'icon' => 'fas fa-mouse-pointer',
                'image' => 'conversion-optimization.jpg'
            ],
            [
                'title' => 'Marketing Automation',
                'name' => 'Marketing Automation',
                'description' => 'Otomatisasi follow-up email, pengiriman konten, segmentasi audiens pakai Mailchimp, HubSpot, atau WhatsApp Business.',
                'price' => 4500000,
                'price_unit' => 'bulan',
                'icon' => 'fas fa-robot',
                'image' => 'marketing-automation.jpg'
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}