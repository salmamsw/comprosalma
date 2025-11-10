<!DOCTYPE html>
<html lang="id" id="html-root" class="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="{{ $profile->description ?? 'Solusi digital marketing terbaik untuk bisnis Anda.' }}">
  <title>{{ $profile->company_name ?? 'DigiSparks—Digital Solutions' }}</title>

  @if($profile && $profile->logo)
    <link rel="icon" type="image/png" href="{{ asset('storage/' . $profile->logo) }}" />
  @else
    <link rel="icon" type="image/png" href="{{ asset('favicon.ico') }}" />
  @endif

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- AOS -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    /* Subtle dot pattern (very light) */
    :root {
      --bg-pattern: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='2' cy='2' r='1' fill='%23000000' fill-opacity='0.02'/%3E%3C/svg%3E");
    }
    .dark {
      --bg-pattern: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='2' cy='2' r='1' fill='%23ffffff' fill-opacity='0.02'/%3E%3C/svg%3E");
    }

    /* Light Mode */
    :root {
      --bg-primary: #ffffff;
      --bg-secondary: #fafafa;
      --text-primary: #111827;
      --text-secondary: #4b5563;
      --accent: #3b82f6;
      --accent-green: #10b981;
      --card-bg: #ffffff;
      --border-color: #e5e7eb;
      --shadow-light: 0 1px 2px rgba(0,0,0,0.03);
      --shadow-hover: 0 2px 6px rgba(0,0,0,0.05);
    }

    /* Dark Mode */
    .dark {
      --bg-primary: #0f172a;
      --bg-secondary: #131d30;
      --text-primary: #f1f5f9;
      --text-secondary: #94a8c9;
      --accent: #60a5fa;
      --accent-green: #34d399;
      --card-bg: #1a2234;
      --border-color: #25324a;
      --shadow-light: 0 1px 2px rgba(0,0,0,0.1);
      --shadow-hover: 0 4px 12px rgba(0,0,0,0.15);
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: var(--bg-primary);
      background-image: var(--bg-pattern);
      color: var(--text-primary);
      scroll-behavior: smooth;
      line-height: 1.7;
      font-size: 1.125rem;
      margin: 0;
      padding: 0;
    }

    header {
      position: fixed;
      top: 0;
      width: 100%;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(12px);
      z-index: 50;
      padding: 1.25rem 2rem;
      transition: background 0.3s;
      border-bottom: none;
    }

    .dark header {
      background: rgba(15, 23, 42, 0.9);
    }

    nav a {
      color: var(--text-secondary);
      font-weight: 500;
      font-size: 1.125rem;
      margin: 0 0.875rem;
      text-decoration: none;
      transition: color 0.2s;
    }

    nav a:hover {
      color: var(--accent);
    }

    #home {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding-top: 80px;
      background: var(--bg-primary);
    }

    .hero-title {
      font-size: 3.5rem;
      font-weight: 800;
      margin-bottom: 1.25rem;
      color: var(--text-primary);
    }

    .hero-subtitle {
      font-size: 1.25rem;
      max-width: 600px;
      margin: 0 auto 2.5rem;
      color: var(--text-secondary);
      line-height: 1.6;
    }

    .btn-primary {
      background: var(--accent);
      color: white;
      padding: 1rem 2.25rem;
      border-radius: 0.75rem;
      font-weight: 600;
      font-size: 1.125rem;
      text-decoration: none;
      transition: all 0.25s ease;
      display: inline-block;
    }

    .btn-primary:hover {
      background: #2563eb;
      transform: translateY(-2px);
    }

    section {
      padding: 8rem 0;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 1.5rem;
    }

    h2 {
      font-size: 2.5rem;
      font-weight: 800;
      text-align: center;
      margin-bottom: 1.25rem;
      color: var(--text-primary);
    }

    .section-desc {
      text-align: center;
      max-width: 600px;
      margin: 0 auto 3.5rem;
      color: var(--text-secondary);
      font-size: 1.125rem;
      line-height: 1.7;
    }

    .stat-card, .reason-card, .service-card, .testimonial-card {
      background: var(--card-bg);
      border-radius: 1.25rem;
      padding: 2.25rem;
      transition: all 0.3s ease;
      text-align: center;
    }

    .stat-card:hover,
    .reason-card:hover,
    .service-card:hover,
    .testimonial-card:hover {
      transform: translateY(-4px);
    }

    .stat-number {
      font-size: 3rem;
      font-weight: 800;
      color: var(--accent);
    }

    .stat-label {
      color: var(--text-secondary);
      font-weight: 600;
      font-size: 1.125rem;
    }

    .icon-container {
      width: 64px;
      height: 64px;
      background: linear-gradient(135deg, var(--accent), var(--accent-green));
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1.5rem;
      color: white;
      font-size: 1.5rem;
    }

    .reason-title, .service-title {
      font-size: 1.25rem;
      font-weight: 700;
      margin-bottom: 1rem;
      color: var(--text-primary);
    }

    .reason-desc, .service-desc {
      color: var(--text-secondary);
      line-height: 1.7;
    }

    .price-tag {
      background: var(--accent);
      color: white;
      padding: 0.5rem 1.25rem;
      border-radius: 9999px;
      font-weight: 600;
      display: inline-block;
      margin-top: 1rem;
      font-size: 1rem;
    }

    .quote {
      font-style: italic;
      color: var(--text-secondary);
      margin-bottom: 1.5rem;
      font-size: 1.125rem;
    }

    .client-avatar {
      width: 56px;
      height: 56px;
      border-radius: 50%;
      background: var(--accent);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      font-size: 1.25rem;
    }

    .client-name {
      font-weight: 700;
      color: var(--text-primary);
      font-size: 1.125rem;
    }

    .client-title {
      color: var(--text-secondary);
      font-size: 0.95rem;
    }

    .faq-item {
      background: var(--card-bg);
      border-radius: 1rem;
      margin-bottom: 1rem;
      overflow: hidden;
    }

    .faq-header {
      padding: 1.5rem;
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-weight: 600;
      font-size: 1.125rem;
      color: var(--text-primary);
    }

    .faq-content {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.4s ease;
      background: var(--bg-secondary);
      padding: 0 1.5rem 0;
    }

    .faq-content.show {
      max-height: 300px;
      padding: 0 1.5rem 1.5rem;
    }

    .faq-icon {
      transition: transform 0.3s ease;
      color: var(--accent);
    }

    .faq-icon.rotated {
      transform: rotate(180deg);
    }

    .contact-info-item {
      display: flex;
      align-items: flex-start;
      gap: 1.25rem;
      margin-bottom: 1.75rem;
    }

    .contact-icon {
      width: 52px;
      height: 52px;
      background: var(--accent);
      border-radius: 0.75rem;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      flex-shrink: 0;
      font-size: 1.25rem;
    }

    .contact-form {
      background: var(--card-bg);
      padding: 2.25rem;
      border-radius: 1.25rem;
    }

    .contact-form input,
    .contact-form textarea {
      width: 100%;
      padding: 1rem;
      border: 1px solid var(--border-color);
      border-radius: 0.75rem;
      margin-bottom: 1.25rem;
      background: var(--bg-primary);
      color: var(--text-primary);
      font-size: 1rem;
    }

    .contact-form input:focus,
    .contact-form textarea:focus {
      outline: none;
      border-color: var(--accent);
    }

    footer {
      background: var(--bg-secondary);
      color: var(--text-primary);
      padding: 4rem 0 2rem;
      text-align: center;
      font-size: 1rem;
    }

    #scrollTop {
      position: fixed;
      bottom: 24px;
      right: 24px;
      width: 52px;
      height: 52px;
      background: var(--accent);
      color: white;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
      z-index: 40;
      border: none;
      cursor: pointer;
      font-size: 1.25rem;
    }

    #scrollTop.show {
      opacity: 1;
      visibility: visible;
    }

    @media (max-width: 768px) {
      .hero-title { font-size: 2.5rem; }
      h2 { font-size: 2rem; }
      section { padding: 5rem 0; }
      header { padding: 1rem; }
      nav a { font-size: 1rem; margin: 0 0.5rem; }
    }
  </style>
</head>
<body>

  <button id="scrollTop" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
    <i class="fas fa-arrow-up"></i>
  </button>

  <header>
    <div class="container mx-auto flex justify-between items-center">
      <div class="text-2xl font-bold" style="color: var(--accent);">DigiSparks</div>
      <div class="flex items-center space-x-4">
        <nav class="hidden md:flex">
          <a href="#home">Home</a>
          <a href="#profile">Profile</a>
          <a href="#services">Services</a>
          <a href="#reasons">Reasons</a>
          <a href="#testimonials">Testimonials</a>
          <a href="#faq">FAQ</a>
          <a href="#contact">Contact</a>
        </nav>
        <button id="theme-toggle" class="text-xl focus:outline-none">
          <i class="fas fa-moon dark:hidden"></i>
          <i class="fas fa-sun hidden dark:inline"></i>
        </button>
      </div>
    </div>
  </header>

  <section id="home">
    <h1 class="hero-title" data-aos="fade-up">
      Grow Your Business <span style="color: var(--accent);">🚀</span>
    </h1>
    <p class="hero-subtitle" data-aos="fade-up" data-aos-delay="200">
      Solusi digital modern dengan teknologi cerdas, untuk brand Anda berkembang dengan strategi digital terbaik.
    </p>
    <a href="#profile" class="btn-primary" data-aos="zoom-in" data-aos-delay="400">
      View Profile
    </a>
  </section>

  <!-- Profile -->
  <section id="profile" class="bg-[var(--bg-secondary)] py-20">
    <div class="container mx-auto px-4">
      <div class="flex flex-col md:flex-row items-start gap-12 max-w-5xl mx-auto" data-aos="fade-up" data-aos-delay="200">
        <!-- Kolom Kiri: Gambar/Logo -->
        <div class="flex-shrink-0 w-full md:w-1/3">
          @if($profile && $profile->logo)
            <img 
              src="{{ asset('storage/' . $profile->logo) }}" 
              alt="{{ $profile->company_name ?? 'Company Logo' }}"
              class="rounded-xl w-full shadow-sm object-contain"
              loading="lazy"
            >
          @else
            <div class="bg-[var(--accent)] text-white w-full h-64 rounded-xl flex items-center justify-center text-2xl font-bold">
              {{ substr($profile->company_name ?? 'DigiSparks', 0, 2) }}
            </div>
          @endif
        </div>

        <!-- Kolom Kanan: Info Perusahaan -->
        <div class="w-full md:w-2/3 space-y-10">
          <h3 class="text-2xl md:text-3xl font-bold" style="color: var(--text-primary);">
            {{ $profile->company_name ?? 'DigiSparks' }}
          </h3>

          <div>
            <p class="text-[var(--text-secondary)] text-lg leading-relaxed">
              DigiSparks adalah agensi digital kreatif yang berdiri sejak 2022. Kami berfokus pada solusi digital marketing, pengembangan website, manajemen media sosial, SEO, branding, hingga kampanye iklan digital. Dengan pengalaman lebih dari 300+ proyek, tim kami membantu bisnis lokal maupun nasional tumbuh lebih cepat dengan strategi berbasis data dan teknologi terbaru.
            </p>
          </div>

          <div class="grid grid-cols-3 gap-6 pt-6">
            <div class="text-center">
              <div class="text-3xl font-bold text-[var(--accent)]">{{ $profile->clients ?? '150+' }}</div>
              <div class="mt-2 text-[var(--text-secondary)] font-medium">Klien Puas</div>
            </div>
            <div class="text-center">
              <div class="text-3xl font-bold text-[var(--accent)]">{{ $profile->projects ?? '500+' }}</div>
              <div class="mt-2 text-[var(--text-secondary)] font-medium">Proyek Selesai</div>
            </div>
            <div class="text-center">
              <div class="text-3xl font-bold text-[var(--accent)]">{{ $profile->satisfaction ?? '100%' }}</div>
              <div class="mt-2 text-[var(--text-secondary)] font-medium">Tingkat Kepuasan</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Services Section -->
  <section id="services" class="py-20">
    <div class="container mx-auto px-4">
      <div class="max-w-3xl mx-auto text-center mb-14">
        <h2 class="text-3xl md:text-4xl font-bold mb-4" data-aos="fade-up">Our Services</h2>
        <p class="text-lg text-[var(--text-secondary)]" data-aos="fade-up" data-aos-delay="100">
          Layanan digital terbaik untuk membantu bisnis Anda tumbuh lebih cepat dan efisien.
        </p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse ($services as $service)
          <div 
            class="bg-[var(--card-bg)] rounded-xl p-6 border border-[var(--border-color)] hover:shadow-sm transition-shadow duration-300"
            data-aos="fade-up"
            data-aos-delay="{{ $loop->index * 100 }}"
          >
            <div class="flex justify-center mb-4">
              <div class="w-12 h-12 rounded-lg bg-[var(--accent)]/10 flex items-center justify-center text-[var(--accent)]">
                @if(!empty($service->icon))
                  <i class="{{ $service->icon }} text-2xl"></i>
                @else
                  <i class="fas fa-cogs text-2xl"></i>
                @endif
              </div>
            </div>

            <h3 class="text-lg md:text-xl font-bold mb-2 text-center" style="color: var(--text-primary);">
              {{ $service->name }}
            </h3>
            <p class="text-[var(--text-secondary)] text-sm leading-relaxed text-center mb-4">
              {{ $service->description }}
            </p>

            <div class="text-center">
              <span class="price-tag text-sm py-1 px-3">
                Rp{{ number_format($service->price * 1000000, 0, ',', '.') }} / {{ $service->price_unit ?? 'bulan' }}
              </span>
            </div>
          </div>
        @empty
          <div class="col-span-full text-center py-12">
            <p class="text-[var(--text-secondary)]">Belum ada layanan tersedia.</p>
          </div>
        @endforelse
      </div>
    </div>
  </section>

    <!-- Why Choose Us -->
  <section id="reasons" class="bg-[var(--bg-secondary)] py-20">
    <div class="container mx-auto px-4">
      <div class="max-w-3xl mx-auto text-center mb-16">
        <h2 class="text-3xl md:text-4xl font-bold mb-4" data-aos="fade-up">Why Choose DigiSparks?</h2>
        <p class="text-lg text-[var(--text-secondary)]" data-aos="fade-up" data-aos-delay="100">
          Kami tidak hanya menawarkan layanan — kami menjanjikan hasil nyata untuk bisnis Anda.
        </p>
      </div>

      <div class="max-w-4xl mx-auto space-y-12">
        @forelse ($reasons as $reason)
          <div class="flex flex-col md:flex-row items-start gap-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
            <div class="flex-shrink-0 mt-1">
              <div class="w-14 h-14 rounded-lg bg-[var(--accent)]/10 flex items-center justify-center text-[var(--accent)]">
                @if(!empty($reason->icon))
                  <i class="{{ $reason->icon }} text-2xl"></i>
                @else
                  <i class="fas fa-check-circle text-2xl"></i>
                @endif
              </div>
            </div>

            <div class="flex-1">
              <h3 class="text-2xl md:text-2xl font-bold mb-2" style="color: var(--text-primary);">
                {{ $reason->title }}
              </h3>
              @if(!empty($reason->subtitle))
                <h4 class="text-lg font-medium text-[var(--accent)] mb-3">{{ $reason->subtitle }}</h4>
              @endif
              <p class="text-[var(--text-secondary)] text-lg leading-relaxed">
                {{ $reason->description }}
              </p>
            </div>
          </div>
        @empty
          <div class="text-center py-12">
            <p class="text-[var(--text-secondary)]">Belum ada alasan tersedia.</p>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- Testimonials Section -->
  <section id="testimonials" class="bg-[var(--bg-secondary)] py-20">
    <div class="container mx-auto px-4">
      <div class="max-w-3xl mx-auto text-center mb-16">
        <h2 class="text-3xl md:text-4xl font-bold mb-4" data-aos="fade-up">Client Testimonials</h2>
        <p class="text-lg text-[var(--text-secondary)]" data-aos="fade-up" data-aos-delay="100">
          Apa kata klien kami tentang layanan DigiSparks?
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
        @forelse ($testimonials as $testimonial)
          <div class="text-center" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
            <div class="mb-5 flex justify-center">
              @if($testimonial->image)
                <img 
                  src="{{ asset('storage/testimonials/' . $testimonial->image) }}"
                  alt="{{ $testimonial->name }}"
                  class="w-16 h-16 rounded-full object-cover border-2 border-[var(--border-color)]"
                />
              @else
                <div class="w-16 h-16 rounded-full bg-[var(--accent)] text-white flex items-center justify-center font-bold text-lg">
                  {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                </div>
              @endif
            </div>

            <div class="mb-4 flex justify-center">
              @php
                $rating = $testimonial->rating ?? 5;
                $fullStars = min(5, max(0, floor($rating)));
                $hasHalf = ($rating - $fullStars) >= 0.5;
              @endphp
              @for ($i = 1; $i <= 5; $i++)
                @if ($i <= $fullStars)
                  <i class="fas fa-star text-yellow-400"></i>
                @elseif ($i == $fullStars + 1 && $hasHalf)
                  <i class="fas fa-star-half-alt text-yellow-400"></i>
                @else
                  <i class="far fa-star text-yellow-400"></i>
                @endif
              @endfor
            </div>

            <div class="mb-6">
              <p class="text-[var(--text-secondary)] text-lg leading-relaxed italic">
                “{{ Str::limit($testimonial->quote, 150) }}”
              </p>
              <div class="mt-4 mx-auto w-12 h-0.5" style="background: var(--accent);"></div>
            </div>

            <div>
              <h4 class="font-bold text-lg" style="color: var(--text-primary);">
                {{ $testimonial->name }}
              </h4>
              <p class="text-[var(--text-secondary)] mt-1">
                {{ $testimonial->title }}
              </p>
            </div>
          </div>
        @empty
          <div class="col-span-full text-center py-12">
            <p class="text-[var(--text-secondary)]">Belum ada testimoni tersedia.</p>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- FAQ Section -->
  <section id="faq" class="py-20">
    <div class="container mx-auto px-4">
      <div class="max-w-3xl mx-auto text-center mb-16">
        <h2 class="text-3xl md:text-4xl font-bold mb-4" data-aos="fade-up">Frequently Asked Questions</h2>
        <p class="text-lg text-[var(--text-secondary)]" data-aos="fade-up" data-aos-delay="100">
          Temukan jawaban atas pertanyaan umum Anda di sini.
        </p>
      </div>

      @php
        $total = $faqs->count();
        $half = ceil($total / 2);
        $leftFaqs = $faqs->take($half);
        $rightFaqs = $faqs->skip($half);
      @endphp

      <div class="flex flex-col md:flex-row gap-10 max-w-6xl mx-auto" data-aos="fade-up" data-aos-delay="150">
        <div class="w-full md:w-1/2 space-y-5">
          @forelse ($leftFaqs as $index => $faq)
            <div class="border-b border-[var(--border-color)] pb-5">
              <div class="flex justify-between items-start cursor-pointer" onclick="toggleFAQ(this)">
                <h3 class="text-lg md:text-xl font-semibold pr-4" style="color: var(--text-primary);">
                  {{ $faq->question }}
                </h3>
                <i class="fas fa-chevron-down faq-icon text-[var(--accent)] mt-1 transition-transform duration-300"></i>
              </div>
              <div class="faq-content overflow-hidden transition-all duration-400 ease-in-out max-h-0 mt-3">
                <p class="text-[var(--text-secondary)] leading-relaxed">
                  {!! nl2br(e($faq->answer)) !!}
                </p>
              </div>
            </div>
          @empty
            <p class="text-[var(--text-secondary)]">Tidak ada FAQ tersedia.</p>
          @endforelse
        </div>

        <div class="w-full md:w-1/2 space-y-5">
          @forelse ($rightFaqs as $index => $faq)
            <div class="border-b border-[var(--border-color)] pb-5">
              <div class="flex justify-between items-start cursor-pointer" onclick="toggleFAQ(this)">
                <h3 class="text-lg md:text-xl font-semibold pr-4" style="color: var(--text-primary);">
                  {{ $faq->question }}
                </h3>
                <i class="fas fa-chevron-down faq-icon text-[var(--accent)] mt-1 transition-transform duration-300"></i>
              </div>
              <div class="faq-content overflow-hidden transition-all duration-400 ease-in-out max-h-0 mt-3">
                <p class="text-[var(--text-secondary)] leading-relaxed">
                  {!! nl2br(e($faq->answer)) !!}
                </p>
              </div>
            </div>
          @empty
            @if(count($leftFaqs) === 0)
              <p class="text-[var(--text-secondary)]">Tidak ada FAQ tersedia.</p>
            @endif
          @endforelse
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="bg-[var(--bg-secondary)] py-20">
    <div class="container mx-auto px-4">
      <div class="max-w-3xl mx-auto text-center mb-16">
        <h2 class="text-3xl md:text-4xl font-bold mb-4" data-aos="fade-up">Get In Touch</h2>
        <p class="text-lg text-[var(--text-secondary)]" data-aos="fade-up" data-aos-delay="100">
          Punya pertanyaan? Hubungi kami sekarang!
        </p>
      </div>

      <div class="grid md:grid-cols-2 gap-12 max-w-6xl mx-auto">
        <div class="space-y-8" data-aos="fade-right">
          <div class="contact-info-item flex items-start gap-5">
            <div class="contact-icon flex-shrink-0">
              <i class="fas fa-map-marker-alt"></i>
            </div>
            <div>
              <h3 class="font-bold text-lg mb-1">Address</h3>
              <p class="text-[var(--text-secondary)]">
                {{ $profile->address ?: 'Jl. Mayor SL Tobing Sambongpari, Tasikmalaya, Jawa Barat, Indonesia' }}
              </p>
            </div>
          </div>

          <div class="contact-info-item flex items-start gap-5">
            <div class="contact-icon flex-shrink-0">
              <i class="fas fa-envelope"></i>
            </div>
            <div>
              <h3 class="font-bold text-lg mb-1">Email</h3>
              <p class="text-[var(--text-secondary)]">
                {{ $profile->email ?: 'digisparks@gmail.com' }}
              </p>
            </div>
          </div>

          <div class="contact-info-item flex items-start gap-5">
            <div class="contact-icon flex-shrink-0">
              <i class="fas fa-phone"></i>
            </div>
            <div>
              <h3 class="font-bold text-lg mb-1">Phone</h3>
              <p class="text-[var(--text-secondary)]">
                {{ $profile->phone ?: '+62 811-222-000' }}
              </p>
            </div>
          </div>

          <div class="contact-info-item flex items-start gap-5">
            <div class="contact-icon flex-shrink-0">
              <i class="fas fa-clock"></i>
            </div>
            <div>
              <h3 class="font-bold text-lg mb-1">Working Hours</h3>
              <p class="text-[var(--text-secondary)]">
                Senin – Jumat: 08.00 – 17.00 WIB<br>
                Sabtu: 09.00 – 15.00 WIB<br>
                Minggu: Tutup
              </p>
            </div>
          </div>
        </div>

        <div class="contact-form bg-[var(--card-bg)] p-7 rounded-xl border border-[var(--border-color)]" data-aos="fade-left">
          <form class="space-y-5">
            <input 
              type="text" 
              placeholder="Nama Anda" 
              class="w-full px-4 py-3 rounded-lg border border-[var(--border-color)] bg-[var(--bg-primary)] text-[var(--text-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--accent)]"
              required
            >
            <input 
              type="email" 
              placeholder="Email Anda" 
              class="w-full px-4 py-3 rounded-lg border border-[var(--border-color)] bg-[var(--bg-primary)] text-[var(--text-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--accent)]"
              required
            >
            <textarea 
              placeholder="Pesan Anda" 
              rows="5" 
              class="w-full px-4 py-3 rounded-lg border border-[var(--border-color)] bg-[var(--bg-primary)] text-[var(--text-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--accent)]"
              required
            ></textarea>
            <button type="submit" class="btn-primary w-full py-3">Send Message</button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-[var(--bg-secondary)] py-16">
    <div class="container mx-auto px-4 text-center">
      <h4 class="text-2xl font-bold tracking-tight mb-4" style="color: var(--text-primary);">
        DigiSparks
      </h4>

      <p class="text-[var(--text-secondary)] max-w-lg mx-auto mb-8 text-base">
        Solusi digital terbaik untuk bisnis yang berkembang.
      </p>

      <div class="w-16 h-px mx-auto mb-8" style="background: var(--border-color);"></div>

      <p class="text-[var(--text-secondary)] text-sm opacity-80">
        © {{ date('Y') }} DigiSparks. All rights reserved.
      </p>
    </div>
  </footer>

  <script>
    const html = document.getElementById('html-root');
    const toggleBtn = document.getElementById('theme-toggle');

    const savedTheme = localStorage.getItem('theme') || 'light';
    if (savedTheme === 'dark') html.classList.add('dark');

    toggleBtn.addEventListener('click', () => {
      html.classList.toggle('dark');
      localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
    });

    AOS.init({ duration: 800, once: true });

    window.addEventListener('scroll', () => {
      const btn = document.getElementById('scrollTop');
      btn.classList.toggle('show', window.scrollY > 600);
    });

    function toggleFAQ(header) {
      const content = header.nextElementSibling;
      const icon = header.querySelector('.faq-icon');

      document.querySelectorAll('.faq-content').forEach(c => {
        if (c !== content) c.classList.remove('show');
      });
      document.querySelectorAll('.faq-icon').forEach(i => {
        i.classList.remove('rotated');
      });

      content.classList.toggle('show');
      icon.classList.toggle('rotated');
    }
  </script>
</body>
</html>