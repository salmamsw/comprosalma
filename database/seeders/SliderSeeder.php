<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Slider;

class SliderSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['title'=>'SEO', 'subtitle'=>'Search Engine Optimization', 'link'=>null, 'image'=>null, 'is_active'=>1],
            ['title'=>'CRO', 'subtitle'=>'Conversion Rate Optimization', 'link'=>null, 'image'=>null, 'is_active'=>1],
            ['title'=>'PPC', 'subtitle'=>'Pay-Per-Click Advertising', 'link'=>null, 'image'=>null, 'is_active'=>1],
            ['title'=>'Email Marketing', 'subtitle'=>'Kampanye Email Efektif', 'link'=>null, 'image'=>null, 'is_active'=>1],
            ['title'=>'Social Media Marketing', 'subtitle'=>'Strategi Media Sosial', 'link'=>null, 'image'=>null, 'is_active'=>1],
            ['title'=>'Website Development', 'subtitle'=>'Website Modern & Responsif', 'link'=>null, 'image'=>null, 'is_active'=>1],
            ['title'=>'Analisis Web & Pelaporan', 'subtitle'=>'Insight & Laporan Mendalam', 'link'=>null, 'image'=>null, 'is_active'=>1],
            ['title'=>'Reputation Management', 'subtitle'=>'Kelola Reputasi Online', 'link'=>null, 'image'=>null, 'is_active'=>1],
            ['title'=>'Influencer Marketing', 'subtitle'=>'Kampanye dengan Influencer', 'link'=>null, 'image'=>null, 'is_active'=>1],
            ['title'=>'Video Marketing', 'subtitle'=>'Video Promosi & Testimonial', 'link'=>null, 'image'=>null, 'is_active'=>1],
            ['title'=>'Marketing Automation', 'subtitle'=>'Automasi Pemasaran', 'link'=>null, 'image'=>null, 'is_active'=>1],
        ];

        foreach ($items as $item) {
            Slider::create($item);
        }
    }
}
