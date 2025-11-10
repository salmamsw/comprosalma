<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gallery;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $galleries = [
            ['image' => 'gallery1.jpg', 'title' => 'Proyek Website'],
            ['image' => 'gallery2.jpg', 'title' => 'Mobile Apps'],
            ['image' => 'gallery3.jpg', 'title' => 'UI/UX Design'],
        ];

        foreach ($galleries as $gallery) {
            Gallery::create($gallery);
        }
    }
}
