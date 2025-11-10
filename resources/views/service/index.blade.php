<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>DigiSparks — Digital Solutions</title>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- AOS CSS & JS -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #0f172a, #1e293b);
      color: #e2e8f0;
    }
    header {
      position: fixed;
      top: 0; left: 0; right: 0;
      z-index: 50;
      background: rgba(15, 23, 42, 0.8);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    .btn-primary {
      background: linear-gradient(135deg, #6366f1, #3b82f6);
      color: #fff;
      padding: 0.75rem 1.5rem;
      font-weight: 600;
      border-radius: 0.75rem;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(99,102,241,0.4);
    }
    .btn-primary:hover {
      transform: translateY(-3px) scale(1.05);
      box-shadow: 0 6px 20px rgba(99,102,241,0.6);
    }

  </style>
</head>
<body class="pt-20">

  <!-- Header -->
  <header>
    <div class="container mx-auto flex justify-between items-center px-6 py-3">
      <div class="text-2xl font-bold text-indigo-400">DigiSparks</div>
      <nav class="space-x-6 text-gray-200">
        <a href="#services" class="hover:text-indigo-400">Services</a>
        <a href="#about" class="hover:text-indigo-400">About</a>
        <a href="#contact" class="hover:text-indigo-400">Contact</a>
      </nav>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="min-h-screen flex flex-col justify-center items-center text-center px-6 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/30 via-blue-500/20 to-purple-600/30 blur-3xl"></div>
    <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-6 relative z-10" data-aos="fade-up">
      Grow Your Business 🚀
    </h1>
    <p class="text-lg md:text-2xl max-w-2xl text-gray-300 mb-8 relative z-10" data-aos="fade-up" data-aos-delay="200">
      Solusi digital modern dengan teknologi cerdas, untuk brand Anda berkembang dengan strategi digital terbaik dan tumbuh lebih cepat.
    </p>
    <a href="#services" class="btn-primary relative z-10" data-aos="zoom-in" data-aos-delay="400">
      View Services
    </a>
  </section>

<!-- Services Section -->
<section id="services" class="max-w-6xl mx-auto px-6 py-20">
  <h2 class="text-4xl md:text-5xl font-bold text-center text-white mb-16" data-aos="fade-up">
    Our Services
  </h2>

  <div class="flex flex-col gap-8">

    <!-- SEO Optimization -->
    <div class="flex items-center bg-white/5 border border-white/10 rounded-2xl p-6 hover:border-indigo-400 transition duration-300" data-aos="fade-right">
      <div class="flex-shrink-0 w-16 h-16 flex items-center justify-center rounded-xl bg-indigo-600/20 mr-6">
        <svg class="w-8 h-8 text-indigo-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M12 4v16m8-8H4"></path>
        </svg>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-white mb-2">SEO Optimization</h3>
        <p class="text-gray-300 text-sm mb-2">Kami membantu website Anda muncul di halaman pertama Google dengan strategi optimasi mesin pencari yang berkelanjutan. Dari riset kata kunci, optimasi teknis, hingga pembangunan backlink berkualitas, kami memastikan bisnis Anda mudah ditemukan oleh calon pelanggan yang sedang mencari solusi yang Anda tawarkan.</p>
        <span class="text-indigo-300 font-bold">Rp3.000.000 / bulan</span>
      </div>
    </div>

    <!-- Social Media Marketing -->
    <div class="flex items-center bg-white/5 border border-white/10 rounded-2xl p-6 hover:border-pink-400 transition duration-300" data-aos="fade-right" data-aos-delay="100">
      <div class="flex-shrink-0 w-16 h-16 flex items-center justify-center rounded-xl bg-pink-600/20 mr-6">
        <svg class="w-8 h-8 text-pink-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M17 8h2a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2"></path>
          <circle cx="12" cy="4" r="4"></circle>
        </svg>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-white mb-2">Social Media Marketing</h3>
        <p class="text-gray-300 text-sm mb-2">Kami membangun kehadiran digital yang kuat di platform seperti Instagram, Facebook, TikTok, dan LinkedIn. Dengan strategi konten yang konsisten, engagement aktif, dan kampanye yang terukur, kami bantu brand Anda terhubung dengan audiens secara emosional dan membangun komunitas yang loyal.</p>
        <span class="text-pink-300 font-bold">Rp4.500.000 / bulan</span>
      </div>
    </div>

    <!-- Content Creation -->
    <div class="flex items-center bg-white/5 border border-white/10 rounded-2xl p-6 hover:border-green-400 transition duration-300" data-aos="fade-right" data-aos-delay="200">
      <div class="flex-shrink-0 w-16 h-16 flex items-center justify-center rounded-xl bg-green-600/20 mr-6">
        <svg class="w-8 h-8 text-green-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M12 20h9M12 4h9M3 9h18M3 15h18"></path>
        </svg>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-white mb-2">Content Creation</h3>
        <p class="text-gray-300 text-sm mb-2">Konten adalah raja. Kami menciptakan konten visual dan tulisan yang menarik, informatif, dan mudah dibagikan. Dari desain grafis, copywriting, hingga video pendek, setiap konten dirancang untuk meningkatkan engagement, membangun kepercayaan, dan mendorong konversi secara alami.</p>
        <span class="text-green-300 font-bold">Rp3.500.000 / bulan</span>
      </div>
    </div>

    <!-- Email Marketing -->
    <div class="flex items-center bg-white/5 border border-white/10 rounded-2xl p-6 hover:border-yellow-400 transition duration-300" data-aos="fade-right" data-aos-delay="300">
      <div class="flex-shrink-0 w-16 h-16 flex items-center justify-center rounded-xl bg-yellow-600/20 mr-6">
        <svg class="w-8 h-8 text-yellow-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M4 4h16v16H4z"></path>
        </svg>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-white mb-2">Email Marketing</h3>
        <p class="text-gray-300 text-sm mb-2">Kami membuat kampanye email yang personal dan efektif, mulai dari welcome series, newsletter bulanan, hingga follow-up otomatis untuk lead yang belum konversi. Dengan segmentasi audiens dan desain yang responsif, email Anda tidak hanya dibaca, tapi juga mendorong tindakan.</p>
        <span class="text-yellow-300 font-bold">Rp2.500.000 / bulan</span>
      </div>
    </div>

    <!-- Pay-Per-Click (PPC) Advertising -->
    <div class="flex items-center bg-white/5 border border-white/10 rounded-2xl p-6 hover:border-red-400 transition duration-300" data-aos="fade-right" data-aos-delay="400">
      <div class="flex-shrink-0 w-16 h-16 flex items-center justify-center rounded-xl bg-red-600/20 mr-6">
        <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M3 3h18v18H3z"></path>
        </svg>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-white mb-2">Pay-Per-Click (PPC) Advertising</h3>
        <p class="text-gray-300 text-sm mb-2">Percepat pertumbuhan dengan iklan berbayar yang langsung muncul di Google, YouTube, dan media sosial. Kami mengelola kampanye PPC secara profesional — mulai dari riset audiens, pengaturan anggaran, hingga optimasi iklan harian — agar setiap rupiah yang Anda keluarkan memberikan ROI tertinggi.</p>
        <span class="text-red-300 font-bold">Rp5.000.000 / bulan</span>
      </div>
    </div>

    <!-- Website Development -->
    <div class="flex items-center bg-white/5 border border-white/10 rounded-2xl p-6 hover:border-blue-400 transition duration-300" data-aos="fade-right" data-aos-delay="500">
      <div class="flex-shrink-0 w-16 h-16 flex items-center justify-center rounded-xl bg-blue-600/20 mr-6">
        <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-white mb-2">Website Development</h3>
        <p class="text-gray-300 text-sm mb-2">Kami buat website yang tidak hanya cantik, tapi juga cepat, responsif, dan dioptimalkan untuk konversi. Dari toko online (e-commerce) hingga landing page promosi, setiap situs dibangun dengan teknologi terkini dan fokus pada pengalaman pengguna yang mulus.</p>
        <span class="text-blue-300 font-bold">Rp7.000.000 / proyek</span>
      </div>
    </div>

    <!-- Analisis Web & Pelaporan -->
    <div class="flex items-center bg-white/5 border border-white/10 rounded-2xl p-6 hover:border-cyan-400 transition duration-300" data-aos="fade-right" data-aos-delay="600">
      <div class="flex-shrink-0 w-16 h-16 flex items-center justify-center rounded-xl bg-cyan-600/20 mr-6">
        <svg class="w-8 h-8 text-cyan-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path>
        </svg>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-white mb-2">Analisis Web & Pelaporan</h3>
        <p class="text-gray-300 text-sm mb-2">Kami tidak hanya menjalankan strategi — kami mengukurnya. Dengan tools seperti Google Analytics, Google Search Console, dan dashboard khusus, kami memberikan laporan bulanan yang jelas tentang traffic, konversi, dan performa kampanye Anda.</p>
        <span class="text-cyan-300 font-bold">Rp2.000.000 / bulan</span>
      </div>
    </div>

    <!-- Reputation Management -->
    <div class="flex items-center bg-white/5 border border-white/10 rounded-2xl p-6 hover:border-orange-400 transition duration-300" data-aos="fade-right" data-aos-delay="700">
      <div class="flex-shrink-0 w-16 h-16 flex items-center justify-center rounded-xl bg-orange-600/20 mr-6">
        <svg class="w-8 h-8 text-orange-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M12 20l9-16H3l9 16z"></path>
        </svg>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-white mb-2">Reputation Management</h3>
        <p class="text-gray-300 text-sm mb-2">Reputasi online Anda sangat berharga. Kami membantu memantau ulasan, merespons feedback pelanggan, dan membangun citra positif di platform seperti Google, Tokopedia, Shopee, dan media sosial. Kami pastikan brand Anda selalu dilihat dalam cahaya yang terbaik.</p>
        <span class="text-orange-300 font-bold">Rp3.000.000 / bulan</span>
      </div>
    </div>

    <!-- Influencer Marketing -->
    <div class="flex items-center bg-white/5 border border-white/10 rounded-2xl p-6 hover:border-purple-400 transition duration-300" data-aos="fade-right" data-aos-delay="800">
      <div class="flex-shrink-0 w-16 h-16 flex items-center justify-center rounded-xl bg-purple-600/20 mr-6">
        <svg class="w-8 h-8 text-purple-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="10"></circle>
        </svg>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-white mb-2">Influencer Marketing</h3>
        <p class="text-gray-300 text-sm mb-2">Kami bekerja sama dengan influencer yang sesuai dengan niche dan target pasar Anda. Baik mikro atau makro influencer, kampanye kami dirancang untuk membangun kepercayaan, menjangkau audiens baru, dan menghasilkan konversi nyata — bukan sekadar like atau share.</p>
        <span class="text-purple-300 font-bold">Rp6.000.000 / kampanye</span>
      </div>
    </div>

    <!-- Video Marketing -->
    <div class="flex items-center bg-white/5 border border-white/10 rounded-2xl p-6 hover:border-rose-400 transition duration-300" data-aos="fade-right" data-aos-delay="900">
      <div class="flex-shrink-0 w-16 h-16 flex items-center justify-center rounded-xl bg-rose-600/20 mr-6">
        <svg class="w-8 h-8 text-rose-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M5 3l14 9-14 9V3z"></path>
        </svg>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-white mb-2">Video Marketing</h3>
        <p class="text-gray-300 text-sm mb-2">Video adalah konten paling menarik di era digital. Kami membuat video promosi, unboxing, testimonial, dan edukasi yang menarik perhatian dan mudah dibagikan. Dari Instagram Reels hingga YouTube, kami bantu brand Anda “berbicara” lewat visual yang kuat.</p>
        <span class="text-rose-300 font-bold">Rp5.500.000 / video</span>
      </div>
    </div>

    <!-- Conversion Rate Optimization (CRO) -->
    <div class="flex items-center bg-white/5 border border-white/10 rounded-2xl p-6 hover:border-teal-400 transition duration-300" data-aos="fade-right" data-aos-delay="1000">
      <div class="flex-shrink-0 w-16 h-16 flex items-center justify-center rounded-xl bg-teal-600/20 mr-6">
        <svg class="w-8 h-8 text-teal-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M4 12h16M12 4v16"></path>
        </svg>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-white mb-2">Conversion Rate Optimization (CRO)</h3>
        <p class="text-gray-300 text-sm mb-2">Kami analisis perilaku pengunjung website Anda dan lakukan pengujian A/B untuk meningkatkan konversi — seperti pembelian, pendaftaran, atau kontak. Dari desain tombol hingga alur formulir, kami optimalkan setiap elemen agar lebih efektif mengubah pengunjung jadi pelanggan.</p>
        <span class="text-teal-300 font-bold">Rp4.000.000 / bulan</span>
      </div>
    </div>

    <!-- Marketing Automation -->
    <div class="flex items-center bg-white/5 border border-white/10 rounded-2xl p-6 hover:border-lime-400 transition duration-300" data-aos="fade-right" data-aos-delay="1100">
      <div class="flex-shrink-0 w-16 h-16 flex items-center justify-center rounded-xl bg-lime-600/20 mr-6">
        <svg class="w-8 h-8 text-lime-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="10"></circle>
          <path d="M12 6v6l4 2"></path>
        </svg>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-white mb-2">Marketing Automation</h3>
        <p class="text-gray-300 text-sm mb-2">Kami otomatiskan proses pemasaran Anda — dari follow-up email, pengiriman konten, hingga segmentasi audiens — menggunakan tools seperti Mailchimp, HubSpot, atau WhatsApp Business. Hemat waktu, tingkatkan konsistensi, dan dorong penjualan tanpa kerja manual setiap hari.</p>
        <span class="text-lime-300 font-bold">Rp4.500.000 / bulan</span>
      </div>
    </div>

  </div>
</section>

  <!-- About Section -->
  <section id="about" class="py-20 bg-gradient-to-r from-indigo-700/20 via-blue-800/20 to-purple-700/20">
    <div class="container mx-auto px-6 text-center" data-aos="fade-up">
      <h2 class="text-4xl font-bold mb-6 text-white">About Us</h2>
      <p class="text-gray-300 max-w-3xl mx-auto">
           DigiSparks adalah agensi digital marketing yang fokus bantu bisnis tumbuh lewat strategi online yang kreatif dan tepat sasaran. Dari SEO, konten, sampai social media—kami hadir buat nyalain percikan digital yang bikin brand kamu makin bersinar.
      </p>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="container mx-auto px-6 py-20" data-aos="fade-up">
    <h2 class="text-4xl font-bold text-center text-white mb-8">Contact Us</h2>
    <div class="max-w-2xl mx-auto bg-white/5 border border-white/10 rounded-2xl p-8">
      <form class="space-y-5">
        <input type="text" placeholder="Nama Anda" class="w-full bg-transparent border border-gray-500 rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-400">
        <input type="email" placeholder="Email Anda" class="w-full bg-transparent border border-gray-500 rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-400">
        <textarea rows="5" placeholder="Pesan Anda" class="w-full bg-transparent border border-gray-500 rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-400"></textarea>
        <button type="submit" class="btn-primary w-full">Send Message</button>
      </form>
    </div>
  </section>

<!-- Footer -->
<footer class="bg-gray-900 py-10 mt-10">
  <div class="container mx-auto px-6 text-gray-400 text-center">
    <div class="mb-6">
      <h4 class="font-bold text-white text-lg">DigiSparks</h4>
      <p>© 2025 DigiSparks. All rights reserved.</p>
    </div>
    
    </div>
  </footer>

  <!-- AOS Init -->
  <script>
    AOS.init({ duration: 800, once: true });
  </script>
</body>
</html>
