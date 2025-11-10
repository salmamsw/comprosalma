<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>DigiSparks | Profile</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="/adminlte/plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="/adminlte/dist/css/adminlte.min.css">

  <style>
    .profile-card {
      border: 1px solid #213448;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }
    .profile-header {
      background: #547792;
      color: #fff;
      padding: 30px 20px;
      text-align: center;
    }
    .profile-avatar {
      width: 150px;
      height: 150px;
      object-fit: cover;
      border-radius: 50%;
      border: 5px solid white;
      margin: 0 auto 20px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.15);
    }
    .profile-name {
      font-size: 2rem;
      font-weight: 700;
      margin: 0;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
    }
    .profile-email {
      color: #fff;
      font-size: 1.1rem;
      margin: 8px 0;
    }
    .profile-bio {
      color: #213448;
      font-size: 1.05rem;
      line-height: 1.7;
      margin: 20px 0;
      text-align:left;
      padding: 0 20px;
    }
    .profile-bio h4 {
      margin-top: 20px;
      font-weight: 700;
      color: #213448;
    }
    .profile-bio ul {
      list-style: none;
      padding: 0;
      margin: 10px 0;
    }
    .profile-bio ul li::before {
      content: "✔ ";
      color: #547792;
    }
    .profile-stats {
      display: flex;
      justify-content: space-around;
      margin: 30px 0;
      padding: 20px;
      background: #fff; 
      border-top: 1px solid #dee2e6;
      border-bottom: 1px solid #dee2e6;
    }
    .stat-item {
      text-align: center;
    }
    .stat-number {
      font-size: 2.2rem;
      font-weight: 700;
      color: #213448;
    }
    .stat-label {
      font-size: 0.95rem;
      color: #555;
      margin-top: 5px;
    }
    .social-links {
      display: flex;
      justify-content: center;
      gap: 20px;
      margin: 25px 0;
    }
    .social-link {
      color: #444;
      font-size: 1.4rem;
      transition: all 0.3s ease;
      width: 45px;
      height: 45px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      background: #94B4C1;
    }
    .social-link:hover {
      color: #94B4C1;
      background: #213448;
      transform: translateY(-5px);
      box-shadow: 0 5px 15px rgba(0,123,255,0.3);
    }
    .btn-primary {
      background-color: #547792;
      border-color: #213448;
      padding: 12px 25px;
      font-weight: 600;
      border-radius: 6px;
      transition: all 0.3s ease;
    }
    .btn-primary:hover {
      background-color: #547792;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,123,255,0.3);
    }
    .btn-secondary {
      background-color: #213448;
      border-color: #6c757d;
      padding: 12px 25px;
      font-weight: 600;
      border-radius: 6px;
      transition: all 0.3s ease;
    }
    .btn-secondary:hover {
      background-color: #545b62;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(108,117,125,0.3);
    }
    .ml-2 {
      margin-left: 10px;
    }
    .profile-card .card-body {
      background-color: #fff;
    }

    /* Prevent AdminLTE from changing icons or collapsing menu */
    .nav-link .nav-icon {
      transition: none !important;
    }
    .nav-link:hover .nav-icon {
      color: inherit !important;
    }
    .nav-treeview {
      display: block !important;
    }
  </style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button">
          <i class="fas fa-bars"></i>
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Sidebar -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="/admin/dashboard" class="brand-link">
     <img src="https://adminlte.io/themes/v3/dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">AdminLTE 3</span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="/adminlte/images/logo DigiSpraks.jpg" class="img-circle elevation-2" alt="DigiSparks Logo">
        </div>
        <div class="info">
          <a href="#" class="d-block">DigiSparks</a>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
          <li class="nav-item">
            <a href="/admin/dashboard" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-header">CONTENT MANAGEMENT</li>
          <li class="nav-item">
            <a href="/admin/profile" class="nav-link {{ request()->is('admin/profile*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-user"></i>
              <p>Profile</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/services" class="nav-link {{ request()->is('admin/services*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-concierge-bell"></i>
              <p>Services</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/gallery" class="nav-link {{ request()->is('admin/gallery*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-images"></i>
              <p>Gallery</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/reasons" class="nav-link {{ request()->is('admin/reasons*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-question-circle"></i>
              <p>reasons</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/testimonials" class="nav-link {{ request()->is('admin/testimonials*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-comments"></i>
              <p>Testimonials</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/faq" class="nav-link {{ request()->is('admin/faq*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-question"></i>
              <p>FAQ</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>
  <!-- /.sidebar -->

  <!-- Content -->
  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6"><h1 class="m-0">Profile</h1></div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="/admin/dashboard">Home</a></li>
              <li class="breadcrumb-item active">Profile</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card profile-card">
              <div class="profile-header">
                <img src="/adminlte/images/logo DigiSpraks.jpg" alt="DigiSparks Logo" class="profile-avatar">
                <h3 class="profile-name">DigiSparks</h3>
                <p class="profile-email">digisparks@gmail.com</p>
              </div>
              <div class="card-body">
                <div class="profile-bio">
                  <h4>Tentang DigiSparks</h4>
                  <p>
                    DigiSparks hadir untuk menjadi mitra strategis bagi bisnis yang ingin berkembang di era digital. 
                    Kami percaya bahwa setiap brand memiliki potensi besar untuk bersinar, dan tugas kami adalah 
                    menyalakan percikan itu melalui strategi marketing yang tepat, kreatif, dan efektif.
                  </p>
                  <p>
                    Dengan tim yang berpengalaman di bidang SEO, paid advertising, content creation, desain, hingga branding, 
                    DigiSparks memberikan solusi menyeluruh untuk membantu perusahaan meningkatkan visibilitas, memperkuat identitas merek, 
                    serta meraih konversi yang optimal.
                  </p>
                  <p>
                    Kami selalu mengedepankan pendekatan berbasis data dan tren terkini agar setiap langkah kampanye digital lebih terarah, 
                    efisien, dan berdampak nyata. Tidak hanya fokus pada angka, kami juga berkomitmen membangun koneksi yang kuat 
                    antara brand dan audiens.
                  </p>
                  <h4>Visi</h4>
                  <p>Menjadi partner digital marketing terpercaya yang mampu mendorong pertumbuhan bisnis di berbagai industri.</p>
                  <h4>Misi</h4>
                  <ul>
                    <li>Membantu bisnis menjangkau audiens yang tepat melalui strategi digital yang efektif.</li>
                    <li>Menghadirkan konten kreatif yang relevan dan menarik.</li>
                    <li>Mengoptimalkan teknologi dan data untuk mendukung keputusan marketing.</li>
                    <li>Membangun brand yang kuat dan berkelanjutan di dunia digital.</li>
                  </ul>
                </div>

                <!-- Stats -->
                <div class="profile-stats">
                  <div class="stat-item">
                    <div class="stat-number">150+</div>
                    <div class="stat-label">Projects Completed</div>
                  </div>
                  <div class="stat-item">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Happy Clients</div>
                  </div>
                  <div class="stat-item">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Client Satisfaction</div>
                  </div>
                </div>

                <!-- Social Links -->
                <div class="social-links">
                  <a href="https://facebook.com/yourpage" class="social-link" target="_blank"><i class="fab fa-facebook-f"></i></a>
                  <a href="https://twitter.com/yourhandle" class="social-link" target="_blank"><i class="fab fa-twitter"></i></a>
                  <a href="https://instagram.com/yourprofile" class="social-link" target="_blank"><i class="fab fa-instagram"></i></a>
                  <a href="https://linkedin.com/company/yourcompany" class="social-link" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                </div>

                <!-- CTA -->
                <div class="text-center mt-4">
                  <a href="https://wa.me/+62-2000-5000-00" class="btn btn-primary">
                    <i class="fab fa-whatsapp mr-2"></i> Get in Touch
                  </a>
                  <a href="/admin/services" class="btn btn-secondary ml-2">
                    <i class="fas fa-briefcase mr-2"></i> Our Services
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="main-footer">
    <strong>Copyright &copy; 2025 <a href="#">DigiSparks</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 3.1.0
    </div>
  </footer>
</div>
<!-- ./wrapper -->

<!-- Scripts -->
<script src="/adminlte/plugins/jquery/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
<script src="/adminlte/dist/js/adminlte.js"></script>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

</body>
</html>