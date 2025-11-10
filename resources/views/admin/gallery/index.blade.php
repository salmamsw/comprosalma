<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Gallery</title>

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- AdminLTE -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

  <style>
    .content-wrapper {
      padding-bottom: 30px;
    }

    .card {
      margin-bottom: 30px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      border-radius: 12px;
    }

    .card-header {
      padding: 20px 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #547792;
      color: white;
      border-bottom: none;
    }

    .card-header .card-title {
      margin: 0;
      font-weight: 700;
      font-size: 1.3rem;
    }

    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }

    .gallery-item {
      border: 1px solid #e9ecef;
      border-radius: 10px;
      overflow: hidden;
      transition: all 0.3s ease;
      background: white;
    }

    .gallery-item:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    .gallery-image {
      width: 100%;
      aspect-ratio: 3 / 2; /* Perbaikan utama: foto tidak lonjong */
      object-fit: cover;
      display: block;
      cursor: pointer;
      transition: filter 0.2s ease;
    }

    .gallery-item:hover .gallery-image {
      filter: brightness(0.9);
    }

    .gallery-info {
      padding: 15px;
    }

    .gallery-info h5 {
      margin: 0 0 8px;
      font-size: 1.1rem;
      color: #333;
    }

    .gallery-info p {
      margin: 0;
      font-size: 0.9rem;
      color: #666;
      line-height: 1.5;
    }

    .gallery-actions {
      display: flex;
      justify-content: space-between;
      margin-top: 12px;
    }

    .gallery-actions button {
      padding: 5px 12px;
      font-size: 0.85rem;
      border-radius: 4px;
      font-weight: 600;
      transition: all 0.2s ease;
    }

    .btn-edit {
      background-color: #ffc107;
      border-color: #e0a800;
      color: #333;
    }

    .btn-delete {
      background-color: #dc3545;
      border-color: #c82333;
      color: white;
    }

    .btn-edit:hover {
      background-color: #e0a800;
    }

    .btn-delete:hover {
      background-color: #c82333;
    }

    /* Lightbox */
    .lightbox {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.9);
      z-index: 9999;
      justify-content: center;
      align-items: center;
      flex-direction: column;
    }

    .lightbox img {
      max-width: 90%;
      max-height: 80vh;
      border-radius: 8px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.5);
    }

    .lightbox-caption {
      color: white;
      margin-top: 15px;
      font-size: 1.1rem;
      text-align: center;
      padding: 0 20px;
    }

    .lightbox-close {
      position: absolute;
      top: 20px;
      right: 30px;
      color: white;
      font-size: 2rem;
      cursor: pointer;
      z-index: 10000;
    }

    @media (max-width: 768px) {
      .gallery-grid {
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 15px;
      }
      .gallery-image {
        aspect-ratio: 3 / 2;
      }
    }
  </style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="dashboard.html" class="nav-link">Home</a>
      </li>
    </ul>
  </nav>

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
  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-4">
          <div class="col-sm-6">
            <h1 class="m-0">Gallery Management</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="dashboard.html">Home</a></li>
              <li class="breadcrumb-item active">Gallery</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header d-flex align-items-center">
              <h3 class="card-title mb-0">Photo Gallery</h3>
              <button type="button" class="btn btn-primary ml-auto" data-toggle="modal" data-target="#modal-add-photo">
                <i class="fas fa-plus mr-1"></i> Add New Photo
              </button>
            </div>
            <div class="card-body">
              <div class="gallery-grid">
                <!-- Photo Item 1 -->
                <div class="gallery-item" data-id="1">
                  <img class="gallery-image" src="{{ asset('adminlte/images/seo1.jpg') }}" alt="SEO Campaign Result" onclick="openLightbox(this.src, 'SEO Campaign Result')">
                  <div class="gallery-info">
                    <h5>SEO Organization</h5>
                    <p>SEO bukan cuma kata kunci,tapi struktur. Kami susun website Anda agar mesin pencari ‘membaca’ bisnis Anda dengan benar, sehingga konten unggulan muncul di hasil teratas secara konsisten. </p>
                    <div class="gallery-actions">
                      <button type="button" class="btn btn-edit btn-sm" data-toggle="modal" data-target="#modal-edit-photo" onclick="editPhoto(1, 'SEO Campaign Result', 'Before & after traffic growth...', '{{ asset('adminlte/images/seo1.jpg') }}')">
                        <i class="fas fa-edit"></i> Edit
                      </button>
                      <button type="button" class="btn btn-delete btn-sm" onclick="deletePhoto(1)">
                        <i class="fas fa-trash"></i> Delete
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Photo Item 2 -->
                <div class="gallery-item" data-id="2">
                  <img class="gallery-image" src="{{ asset('adminlte/images/webdev.jpg') }}" alt="Website Development" onclick="openLightbox(this.src, 'Website Development')">
                  <div class="gallery-info">
                    <h5>Website Development</h5>
                    <p>Kumpulan proyek pengembangan web: mulai dari company profile, e-commerce, hingga web app — semua dibangun dengan kode bersih, UX optimal, dan performa tinggi.</p>
                    <div class="gallery-actions">
                      <button type="button" class="btn btn-edit btn-sm" data-toggle="modal" data-target="#modal-edit-photo" onclick="editPhoto(2, 'Website Development', 'Modern website design...', '{{ asset('adminlte/images/webdev.jpg') }}')">
                        <i class="fas fa-edit"></i> Edit
                      </button>
                      <button type="button" class="btn btn-delete btn-sm" onclick="deletePhoto(2)">
                        <i class="fas fa-trash"></i> Delete
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Photo Item 3 -->
                <div class="gallery-item" data-id="3">
                  <img class="gallery-image" src="{{ asset('adminlte/images/pelaporan.jpg') }}" alt="Analisis Web & Pelaporan" onclick="openLightbox(this.src, 'Analisis Web & Pelaporan')">
                  <div class="gallery-info">
                    <h5>Analisis Web & Pelaporan</h5>
                    <p>Data jadi cerita yang bisa Anda andalkan. Kami ubah statistik kompleks jadi insight praktis dan laporan jelas — supaya tim Anda bisa ambil keputusan lebih cepat, lebih cerdas, dan lebih tepat sasaran.</p>
                    <div class="gallery-actions">
                      <button type="button" class="btn btn-edit btn-sm" data-toggle="modal" data-target="#modal-edit-photo" onclick="editPhoto(3, 'Analisis Web & Pelaporan', 'Data visualization...', '{{ asset('adminlte/images/pelaporan.jpg') }}')">
                        <i class="fas fa-edit"></i> Edit
                      </button>
                      <button type="button" class="btn btn-delete btn-sm" onclick="deletePhoto(3)">
                        <i class="fas fa-trash"></i> Delete
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Photo Item 4 -->
                <div class="gallery-item" data-id="4">
                  <img class="gallery-image" src="{{ asset('adminlte/images/influencer.jpg') }}" alt="Influencer Marketing" onclick="openLightbox(this.src, 'Influencer Marketing')">
                  <div class="gallery-info">
                    <h5>Influencer Marketing</h5>
                    <p>Campaign yang bukan cuma viral — tapi konversi. Eksplor kemitraan influencer yang kami rancang untuk tingkatkan awareness, kepercayaan, dan penjualan brand Anda.  </p>
                    <div class="gallery-actions">
                      <button type="button" class="btn btn-edit btn-sm" data-toggle="modal" data-target="#modal-edit-photo" onclick="editPhoto(4, 'Influencer Marketing', 'Influencer collab...', '{{ asset('adminlte/images/influencer.jpg') }}')">
                        <i class="fas fa-edit"></i> Edit
                      </button>
                      <button type="button" class="btn btn-delete btn-sm" onclick="deletePhoto(4)">
                        <i class="fas fa-trash"></i> Delete
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Photo Item 5 -->
                <div class="gallery-item" data-id="5">
                  <img class="gallery-image" src="{{ asset('adminlte/images/content creation.jpg') }}" alt="Content Creation" onclick="openLightbox(this.src, 'Content Creation')">
                  <div class="gallery-info">
                    <h5>Content Creation</h5>
                    <p>Dari ide mentah jadi konten memikat — lihat bagaimana kami ubah pesan brand Anda jadi cerita yang relevan, estetik, dan berdampak.</p>
                    <div class="gallery-actions">
                      <button type="button" class="btn btn-edit btn-sm" data-toggle="modal" data-target="#modal-edit-photo" onclick="editPhoto(5, 'Content Creation', 'Behind the scenes...', '{{ asset('adminlte/images/content creation.jpg') }}')">
                        <i class="fas fa-edit"></i> Edit
                      </button>
                      <button type="button" class="btn btn-delete btn-sm" onclick="deletePhoto(5)">
                        <i class="fas fa-trash"></i> Delete
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Photo Item 6 -->
                <div class="gallery-item" data-id="6">
                  <img class="gallery-image" src="{{ asset('adminlte/images/reputation.jpg') }}" alt="Reputation Management" onclick="openLightbox(this.src, 'Reputation Management')">
                  <div class="gallery-info">
                    <h5>Reputation Management</h5>
                    <p>Strategi terukur untuk mengelola reputasi online: monitoring sentimen, respons krisis, hingga kampanye pemulihan — semua dirancang agar brand Anda selalu dipandang positif.</p>
                    <div class="gallery-actions">
                      <button type="button" class="btn btn-edit btn-sm" data-toggle="modal" data-target="#modal-edit-photo" onclick="editPhoto(6, 'Reputation Management', 'Crisis response...', '{{ asset('adminlte/images/reputation.jpg') }}')">
                        <i class="fas fa-edit"></i> Edit
                      </button>
                      <button type="button" class="btn btn-delete btn-sm" onclick="deletePhoto(6)">
                        <i class="fas fa-trash"></i> Delete
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Photo Item 7 -->
                <div class="gallery-item" data-id="7">
                  <img class="gallery-image" src="{{ asset('adminlte/images/video marketing.jpg') }}" alt="Video Marketing" onclick="openLightbox(this.src, 'Video Marketing')">
                  <div class="gallery-info">
                    <h5>Video Marketing</h5>
                    <p>Video yang bukan cuma dilihat — tapi diingat, dibagikan, dan mengubah audiens jadi pelanggan. Eksplor karya kami yang bikin brand Anda hidup di layar.</p>
                    <div class="gallery-actions">
                      <button type="button" class="btn btn-edit btn-sm" data-toggle="modal" data-target="#modal-edit-photo" onclick="editPhoto(7, 'Video Marketing', 'Video storyboard...', '{{ asset('adminlte/images/video marketing.jpg') }}')">
                        <i class="fas fa-edit"></i> Edit
                      </button>
                      <button type="button" class="btn btn-delete btn-sm" onclick="deletePhoto(7)">
                        <i class="fas fa-trash"></i> Delete
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Photo Item 8 -->
                <div class="gallery-item" data-id="8">
                  <img class="gallery-image" src="{{ asset('adminlte/images/sosmed marketing.jpg') }}" alt="Social Media Marketing" onclick="openLightbox(this.src, 'Social Media Marketing')">
                  <div class="gallery-info">
                    <h5>Social Media Marketing</h5>
                    <p>Bukan cuma posting — tapi impact. Eksplor kampanye yang kami rancang untuk bikin brand Anda ngobrol sama audiens, bukan cuma ngomong ke audiens. </p>
                    <div class="gallery-actions">
                      <button type="button" class="btn btn-edit btn-sm" data-toggle="modal" data-target="#modal-edit-photo" onclick="editPhoto(8, 'Social Media Marketing', 'Engagement campaign...', '{{ asset('adminlte/images/sosmed marketing.jpg') }}')">
                        <i class="fas fa-edit"></i> Edit
                      </button>
                      <button type="button" class="btn btn-delete btn-sm" onclick="deletePhoto(8)">
                        <i class="fas fa-trash"></i> Delete
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Photo Item 9 -->
                <div class="gallery-item" data-id="9">
                  <img class="gallery-image" src="{{ asset('adminlte/images/email marketing.jpg') }}" alt="Email Marketing" onclick="openLightbox(this.src, 'Email Marketing')">
                  <div class="gallery-info">
                    <h5>Email Marketing</h5>
                    <p>Email yang kerja keras: membangun hubungan, memicu aksi, dan dorong penjualan — tanpa terasa seperti spam. Eksplor desain, copy, dan strategi yang kami buat untuk ROI maksimal.</p>
                    <div class="gallery-actions">
                      <button type="button" class="btn btn-edit btn-sm" data-toggle="modal" data-target="#modal-edit-photo" onclick="editPhoto(9, 'Email Marketing', 'Newsletter design...', '{{ asset('adminlte/images/email marketing.jpg') }}')">
                        <i class="fas fa-edit"></i> Edit
                      </button>
                      <button type="button" class="btn btn-delete btn-sm" onclick="deletePhoto(9)">
                        <i class="fas fa-trash"></i> Delete
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Photo Item 10 -->
                <div class="gallery-item" data-id="10">
                  <img class="gallery-image" src="{{ asset('adminlte/images/marketing auuutomation.jpg') }}" alt="Marketing Automation" onclick="openLightbox(this.src, 'Marketing Automation')">
                  <div class="gallery-info">
                    <h5>Marketing Automation</h5>
                    <p>Studi kasus alur otomatis: email drip, chatbot, scoring lead, dan personalisasi real-time — semua dirancang untuk meningkatkan efisiensi dan ROI pemasaran Anda.</p>
                    <div class="gallery-actions">
                      <button type="button" class="btn btn-edit btn-sm" data-toggle="modal" data-target="#modal-edit-photo" onclick="editPhoto(10, 'Marketing Automation', 'Automation workflow...', '{{ asset('adminlte/images/marketing auuutomation.jpg') }}')">
                        <i class="fas fa-edit"></i> Edit
                      </button>
                      <button type="button" class="btn btn-delete btn-sm" onclick="deletePhoto(10)">
                        <i class="fas fa-trash"></i> Delete
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Photo Item 11 -->
                <div class="gallery-item" data-id="11">
                  <img class="gallery-image" src="{{ asset('adminlte/images/ppc.jpg') }}" alt="Pay-Per-Click (PPC) Advertising" onclick="openLightbox(this.src, 'Pay-Per-Click (PPC) Advertising')">
                  <div class="gallery-info">
                    <h5>Pay-Per-Click (PPC) Advertising</h5>
                    <p>Iklan yang kerja, bukan cuma jalan. Eksplor strategi bidding, targeting, dan copywriting kami yang bikin anggaran iklan Anda balik modal — bahkan berlipat.</p>
                    <div class="gallery-actions">
                      <button type="button" class="btn btn-edit btn-sm" data-toggle="modal" data-target="#modal-edit-photo" onclick="editPhoto(11, 'Pay-Per-Click (PPC) Advertising', 'Ad campaign...', '{{ asset('adminlte/images/ppc.jpg') }}')">
                        <i class="fas fa-edit"></i> Edit
                      </button>
                      <button type="button" class="btn btn-delete btn-sm" onclick="deletePhoto(11)">
                        <i class="fas fa-trash"></i> Delete
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Photo Item 12 -->
                <div class="gallery-item" data-id="12">
                  <img class="gallery-image" src="{{ asset('adminlte/images/cro.jpg') }}" alt="Conversion Rate Optimization (CRO)" onclick="openLightbox(this.src, 'Conversion Rate Optimization (CRO)')">
                  <div class="gallery-info">
                    <h5>Conversion Rate Optimization (CRO)</h5>
                    <p>Bukan cari lebih banyak pengunjung — tapi bikin yang sudah datang nggak pergi sia-sia. Eksplor optimasi nyata yang dorong klik, daftar, beli — lebih banyak, lebih sering.</p>
                    <div class="gallery-actions">
                      <button type="button" class="btn btn-edit btn-sm" data-toggle="modal" data-target="#modal-edit-photo" onclick="editPhoto(12, 'Conversion Rate Optimization (CRO)', 'A/B testing result...', '{{ asset('adminlte/images/cro.jpg') }}')">
                        <i class="fas fa-edit"></i> Edit
                      </button>
                      <button type="button" class="btn btn-delete btn-sm" onclick="deletePhoto(12)">
                        <i class="fas fa-trash"></i> Delete
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Add -->
  <div class="modal fade" id="modal-add-photo">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-primary">
          <h4 class="modal-title">Add New Photo</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <form id="form-add-photo">
            <div class="form-group">
              <label>Title</label>
              <input type="text" class="form-control" name="title" required>
            </div>
            <div class="form-group">
              <label>Description</label>
              <textarea class="form-control" name="description" rows="3" required></textarea>
            </div>
            <div class="form-group">
              <label>Image URL</label>
              <input type="url" class="form-control" name="image" placeholder="https://example.com/image.jpg" required>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" onclick="savePhoto('add')">Save Photo</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Edit -->
  <div class="modal fade" id="modal-edit-photo">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-warning">
          <h4 class="modal-title">Edit Photo</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <form id="form-edit-photo">
            <input type="hidden" name="id" id="edit_photo_id">
            <div class="form-group">
              <label>Title</label>
              <input type="text" class="form-control" name="title" id="edit_photo_title" required>
            </div>
            <div class="form-group">
              <label>Description</label>
              <textarea class="form-control" name="description" id="edit_photo_description" rows="3" required></textarea>
            </div>
            <div class="form-group">
              <label>Image URL</label>
              <input type="url" class="form-control" name="image" id="edit_photo_image" required>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-warning" onclick="savePhoto('edit')">Update Photo</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Lightbox -->
  <div class="lightbox" id="lightbox">
    <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
    <img id="lightbox-img" src="" alt="Gallery Image">
    <div class="lightbox-caption" id="lightbox-caption"></div>
  </div>

  <!-- Footer -->
  <footer class="main-footer">
    <strong>Copyright &copy; 2014-2021 <a href="https://adminlte.io">AdminLTE.io</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 3.2.0
    </div>
  </footer>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
$(document).ready(function() {
  function openLightbox(src, caption) {
    $('#lightbox-img').attr('src', src);
    $('#lightbox-caption').text(caption);
    $('#lightbox').fadeIn(300);
    $('body').css('overflow', 'hidden');
  }

  function closeLightbox() {
    $('#lightbox').fadeOut(300);
    $('body').css('overflow', 'auto');
  }

  $('#lightbox').click(function(e) {
    if (e.target !== this) return;
    closeLightbox();
  });

  function editPhoto(id, title, description, image) {
    $('#edit_photo_id').val(id);
    $('#edit_photo_title').val(title);
    $('#edit_photo_description').val(description);
    $('#edit_photo_image').val(image);
  }

  function deletePhoto(id) {
    if (confirm('Are you sure?')) {
      $('.gallery-item[data-id="' + id + '"]').fadeOut(300, function() {
        $(this).remove();
      });
      alert('Deleted!');
    }
  }

  function savePhoto(type) {
    if (type === 'add') {
      var title = $('#form-add-photo [name="title"]').val();
      var description = $('#form-add-photo [name="description"]').val();
      var image = $('#form-add-photo [name="image"]').val();

      if (!title || !description || !image) {
        alert("Please fill all fields!");
        return;
      }

      var newId = Date.now();
      var $newItem = $(`
        <div class="gallery-item" data-id="${newId}">
          <img class="gallery-image" src="${image}" alt="${title}" onclick="openLightbox(this.src, '${title}')">
          <div class="gallery-info">
            <h5>${title}</h5>
            <p>${description}</p>
            <div class="gallery-actions">
              <button type="button" class="btn btn-edit btn-sm" data-toggle="modal" data-target="#modal-edit-photo" onclick="editPhoto(${newId}, '${title.replace(/'/g, "\\'")}', '${description.replace(/'/g, "\\'")}', '${image}')">
                <i class="fas fa-edit"></i> Edit
              </button>
              <button type="button" class="btn btn-delete btn-sm" onclick="deletePhoto(${newId})">
                <i class="fas fa-trash"></i> Delete
              </button>
            </div>
          </div>
        </div>
      `);

      $('.gallery-grid').prepend($newItem);
      alert("Added!");
      $('#modal-add-photo').modal('hide');
      $('#form-add-photo')[0].reset();
    } else if (type === 'edit') {
      var id = $('#edit_photo_id').val();
      var title = $('#edit_photo_title').val();
      var description = $('#edit_photo_description').val();
      var image = $('#edit_photo_image').val();

      if (!title || !description || !image) {
        alert("Please fill all fields!");
        return;
      }

      var $item = $('.gallery-item[data-id="' + id + '"]');
      $item.find('.gallery-image').attr('src', image).attr('alt', title).attr('onclick', `openLightbox('${image}', '${title}')`);
      $item.find('h5').text(title);
      $item.find('p').text(description);
      $item.find('.btn-edit').attr('onclick', `editPhoto(${id}, '${title.replace(/'/g, "\\'")}', '${description.replace(/'/g, "\\'")}', '${image}')`);
      $item.find('.btn-delete').attr('onclick', `deletePhoto(${id})`);

      alert("Updated!");
      $('#modal-edit-photo').modal('hide');
    }
  }

  window.editPhoto = editPhoto;
  window.deletePhoto = deletePhoto;
  window.savePhoto = savePhoto;
  window.openLightbox = openLightbox;
  window.closeLightbox = closeLightbox;
});
</script>
</body>
</html>