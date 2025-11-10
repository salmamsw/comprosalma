<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $profile->company_name ?? 'DigiSparks' }} - Profil Perusahaan</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #0f172a, #1e293b);
      color: #e2e8f0;
    }
    .glass-box {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 1rem;
      backdrop-filter: blur(12px);
      transition: all 0.3s ease;
    }
    .glass-box:hover {
      border-color: rgba(99, 102, 241, 0.6);
      transform: translateY(-4px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.5);
    }
  </style>
</head>
<body class="pt-10">

  <!-- Hero -->
  <section class="text-center py-16 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/30 via-blue-500/20 to-purple-600/30 blur-3xl"></div>
    <img 
      src="{{ file_exists(public_path('images/' . ($profile->logo ?? 'logo-DigiSparks.jpg'))) 
             ? asset('images/' . ($profile->logo ?? 'logo-DigiSparks.jpg')) 
             : asset('images/logo-DigiSparks.jpg') }}" 
      alt="Logo {{ $profile->company_name ?? 'Perusahaan' }}"
      class="mx-auto mb-6 w-28 h-28 object-contain rounded-lg relative z-10"
    >
    <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4 relative z-10" data-aos="fade-up">
      {{ $profile->company_name ?? 'DigiSparks' }}
    </h1>
    <p class="max-w-3xl mx-auto text-gray-300 relative z-10" data-aos="fade-up" data-aos-delay="200">
      {{ $profile->about ?? 'DigiSparks adalah perusahaan digital agency untuk membantu brand anda berkembang lebih cepat di era digital. Dengan strategi terukur dan konten kreatif yang relevan, DigiSparks hadir sebagai mitra terpercaya bagi bisnis yang ingin meningkatkan visibilitas online, menjangkau audiens lebih luas, serta membangun citra merek yang kuat dan berdaya saing.' }}
    </p>
  </section>

<!-- Gallery -->
<section class="max-w-6xl mx-auto px-6 py-16">
  <h2 class="text-3xl md:text-4xl font-bold text-center text-white mb-12">Product Gallery</h2>

  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

<!-- Produk tambahan manual -->

<!-- SEO Optimization -->
<div class="glass-box overflow-hidden flex flex-col justify-between hover:border-indigo-400 transition duration-300" data-aos="fade-up">
  <img src="{{ asset('images/seo.jpg') }}" class="w-full h-40 object-cover" alt="SEO Optimization">
  <div class="p-6">
    <h3 class="text-lg font-semibold text-white mb-2">SEO Optimization</h3>
  </div>
</div>

<!-- Email Marketing -->
<div class="glass-box overflow-hidden flex flex-col justify-between hover:border-pink-400 transition duration-300" data-aos="fade-up" data-aos-delay="100">
  <img src="{{ asset('images/Email Marketing.png') }}" class="w-full h-40 object-cover" alt="Email Marketing">
  <div class="p-6">
    <h3 class="text-lg font-semibold text-white mb-2">Email Marketing</h3>
  </div>
</div>

<!-- Content Creation -->
<div class="glass-box overflow-hidden flex flex-col justify-between hover:border-yellow-400 transition duration-300" data-aos="fade-up" data-aos-delay="200">
  <img src="{{ asset('images/Content Creation.jpg') }}" class="w-full h-40 object-cover" alt="Content Creation">
  <div class="p-6">
    <h3 class="text-lg font-semibold text-white mb-2">Content Creation</h3>
  </div>
</div>

<!-- Social Media Marketing -->
<div class="glass-box overflow-hidden flex flex-col justify-between hover:border-sky-400 transition duration-300" data-aos="fade-up" data-aos-delay="300">
  <img src="{{ asset('images/Social Media Marketing.jpg') }}" class="w-full h-40 object-cover" alt="Social Media Marketing">
  <div class="p-6">
    <h3 class="text-lg font-semibold text-white mb-2">Social Media Marketing</h3>
  </div>
</div>


    <!-- Pay-Per-Click (PPC) Advertising -->
<div class="glass-box overflow-hidden flex flex-col justify-between hover:border-red-400 transition duration-300" data-aos="fade-up">
  <img src="{{ asset('images/ppc.jpg') }}" class="w-full h-40 object-cover" alt="images/ppc.jpg">
  <div class="p-6">
    <h3 class="text-lg font-semibold text-white mb-2">Pay-Per-Click (PPC) Advertising</h3>
  </div>
</div>

<!-- Website Development -->
<div class="glass-box overflow-hidden flex flex-col justify-between hover:border-blue-400 transition duration-300" data-aos="fade-up" data-aos-delay="100">
  <img src="{{ asset('images/webdev.jpg') }}" class="w-full h-40 object-cover" alt="images/webdev.jpg">
  <div class="p-6">
    <h3 class="text-lg font-semibold text-white mb-2">Website Development</h3>
  </div>
</div>

<!-- Analisis Web & Pelaporan -->
<div class="glass-box overflow-hidden flex flex-col justify-between hover:border-cyan-400 transition duration-300" data-aos="fade-up" data-aos-delay="200">
  <img src="{{ asset('images/pelaporan.jpg') }}" class="w-full h-40 object-cover" alt="images/pelaporan">
  <div class="p-6">
    <h3 class="text-lg font-semibold text-white mb-2">Analisis Web & Pelaporan</h3>
  </div>
</div>

<!-- Reputation Management -->
<div class="glass-box overflow-hidden flex flex-col justify-between hover:border-orange-400 transition duration-300" data-aos="fade-up" data-aos-delay="300">
  <img src="{{ asset('images/reputation.jpg') }}" class="w-full h-40 object-cover" alt="images/reputation.jpg">
  <div class="p-6">
    <h3 class="text-lg font-semibold text-white mb-2">Reputation Management</h3>
  </div>
</div>

<!-- Influencer Marketing -->
<div class="glass-box overflow-hidden flex flex-col justify-between hover:border-purple-400 transition duration-300" data-aos="fade-up" data-aos-delay="400">
  <img src="{{ asset('images/influencer-marketing.jpg') }}" class="w-full h-40 object-cover" alt="images/influencer-marketing.jpg">
  <div class="p-6">
    <h3 class="text-lg font-semibold text-white mb-2">Influencer Marketing</h3>
  </div>
</div>

<!-- Video Marketing -->
<div class="glass-box overflow-hidden flex flex-col justify-between hover:border-rose-400 transition duration-300" data-aos="fade-up" data-aos-delay="500">
  <img src="{{ asset('images/video-marketing.jpg') }}" class="w-full h-40 object-cover" alt="images/video-marketing.jpg">
  <div class="p-6">
    <h3 class="text-lg font-semibold text-white mb-2">Video Marketing</h3>
  </div>
</div>

<!-- Conversion Rate Optimization (CRO) -->
<div class="glass-box overflow-hidden flex flex-col justify-between hover:border-teal-400 transition duration-300" data-aos="fade-up" data-aos-delay="600">
  <img src="{{ asset('images/cro.jpg') }}" class="w-full h-40 object-cover" alt="images/cro.jpg">
  <div class="p-6">
    <h3 class="text-lg font-semibold text-white mb-2">Conversion Rate Optimization (CRO)</h3>
  </div>
</div>

<!-- Marketing Automation -->
<div class="glass-box overflow-hidden flex flex-col justify-between hover:border-lime-400 transition duration-300" data-aos="fade-up" data-aos-delay="700">
  <img src="{{ asset('images/marketing-automation.jpg') }}" class="w-full h-40 object-cover" alt="images/marketing-automation.jpg">
  <div class="p-6">
    <h3 class="text-lg font-semibold text-white mb-2">Marketing Automation</h3>
  </div>
</div>
  </div>
</section>


  <!-- Testimonials -->
  <section class="max-w-5xl mx-auto px-6 py-16">
    <h2 class="text-3xl md:text-4xl font-bold text-center text-white mb-12">Testimonials</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      @forelse($testimonials as $testimonial)
        <div class="glass-box p-6" data-aos="fade-up">
          <div class="flex items-center mb-4">
            <img src="{{ asset('images/' . $testimonial['photo']) }}" class="w-12 h-12 rounded-full mr-4 object-cover" alt="{{ $testimonial['name'] }}">
            <div>
              <h6 class="text-lg font-semibold text-white">{{ $testimonial['name'] }}</h6>
              <small class="text-gray-400">{{ $testimonial['position'] }}</small>
            </div>
          </div>
          <p class="text-gray-300">"{{ $testimonial['message'] }}"</p>
        </div>
      @empty
        <p class="text-center col-span-full text-gray-400">Belum ada testimoni tersedia.</p>
      @endforelse
    </div>
  </section>

  
  <!-- Info Section -->
  <section class="max-w-4xl mx-auto px-6 py-12">
    <div class="space-y-6">

      <div class="flex items-center glass-box p-6" data-aos="fade-right">
        <div class="flex-shrink-0 w-14 h-14 flex items-center justify-center rounded-xl bg-indigo-600/20 mr-6">
          📍
        </div>
        <div>
          <h3 class="text-xl font-semibold text-white mb-1">Address</h3>
          <p class="text-gray-300">{{ $profile->address ?? 'Jl.Mayor SL Tobing Sambongpari Tasikmalaya' }}</p>
        </div>
      </div>

      <div class="flex items-center glass-box p-6" data-aos="fade-right" data-aos-delay="100">
        <div class="flex-shrink-0 w-14 h-14 flex items-center justify-center rounded-xl bg-pink-600/20 mr-6">
          📧
        </div>
        <div>
          <h3 class="text-xl font-semibold text-white mb-1">Email</h3>
          <p><a href="mailto:{{ $profile->email ?? 'digisparks@gmail.com' }}" class="text-indigo-300 hover:underline">{{ $profile->email ?? 'digisparks@gmail.com' }}</a></p>
        </div>
      </div>

      <div class="flex items-center glass-box p-6" data-aos="fade-right" data-aos-delay="200">
        <div class="flex-shrink-0 w-14 h-14 flex items-center justify-center rounded-xl bg-green-600/20 mr-6">
          📞
        </div>
        <div>
          <h3 class="text-xl font-semibold text-white mb-1">Contact</h3>
          <p><a href="tel:{{ $profile->phone ?? '+62 811-222-000' }}" class="text-green-300 hover:underline">{{ $profile->phone ?? '+62 811-222-000' }}</a></p>
        </div>
      </div>

    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gray-900 py-8 mt-10 text-center text-gray-400">
    <p>&copy; {{ date('Y') }} {{ $profile->company_name ?? 'DigiSparks' }}. All rights reserved.</p>
  </footer>

  <script>
    AOS.init({ duration: 800, once: true });
  </script>
</body>
</html>
