<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProfileSeeder extends Seeder
{

    public function run(): void
    {
        DB::table('profiles')->truncate();

        DB::table('profiles')->insert([
            'name' => 'DigiSparks',
            'email' => 'digisparks@gmail.com',
            'about' => 'DigiSparks adalah perusahaan digital agency yang fokus pada layanan SEO, Social Media, dan Content Creation untuk membantu brand berkembang lebih cepat di era digital.',
            'vision' => 'Menjadi agensi digital terdepan yang membantu bisnis berkembang melalui strategi digital yang inovatif dan efektif.',
            'mission' => 'Memberikan solusi digital marketing yang tepat sasaran untuk membantu brand mencapai target bisnis mereka.',
            'avatar' => 'logo-digisparks.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}

