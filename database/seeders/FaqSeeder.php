<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Faq;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'Apa itu SEO dan mengapa penting untuk bisnis saya?',
                'answer'   => 'SEO (Search Engine Optimization) membantu website Anda muncul di hasil pencarian Google. Ini meningkatkan visibilitas dan mendatangkan lebih banyak pelanggan.',
                'is_active'=> true,
            ],
            [
                'question' => 'Apakah DigiSparks menyediakan layanan pembuatan konten?',
                'answer'   => 'Ya, kami menyediakan layanan content creation mulai dari artikel, caption media sosial, hingga video promosi.',
                'is_active'=> true,
            ],
            [
                'question' => 'Bagaimana cara kerja email marketing di DigiSparks?',
                'answer'   => 'Kami bantu Anda membangun daftar email, merancang kampanye, dan mengirimkan pesan yang tepat sasaran.',
                'is_active'=> true,
            ],
            [
                'question' => 'Apakah saya bisa melihat laporan performa kampanye digital saya?',
                'answer'   => 'Tentu. Kami menyediakan dashboard analitik dan laporan berkala agar Anda bisa memantau hasil kampanye digital Anda.',
                'is_active'=> true,
            ],
            [
                'question' => 'Berapa lama waktu yang dibutuhkan untuk melihat hasil dari SEO?',
                'answer'   => 'Biasanya 3–6 bulan tergantung kompetisi industri dan kondisi website Anda saat ini.',
                'is_active'=> true,
            ],
            [
                'question' => 'Apakah DigiSparks bisa membantu mengelola reputasi online bisnis saya?',
                'answer'   => 'Ya, kami memiliki layanan reputation management untuk memantau dan menjaga citra brand Anda.',
                'is_active'=> true,
            ],
            [
                'question' => 'Apakah saya bisa konsultasi dulu sebelum memilih layanan?',
                'answer'   => 'Tentu. Kami menyediakan sesi konsultasi gratis untuk memahami kebutuhan bisnis Anda.',
                'is_active'=> true,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::create($faq);
        }
    }
}