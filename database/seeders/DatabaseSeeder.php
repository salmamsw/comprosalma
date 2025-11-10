<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ProfileSeeder::class,
            ServiceSeeder::class,
            GallerySeeder::class,
            TestimonialSeeder::class,
            SliderSeeder::class,
            FaqSeeder::class,
        ]);
    }
}
