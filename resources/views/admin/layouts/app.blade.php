<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Testimonials</title>
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="/adminlte/plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="/adminlte/dist/css/adminlte.min.css">

  <!-- Custom styling for modern testimonial cards (LIGHT BACKGROUND) -->
  <style>
    .testimonial-card {
      background-color: #ffffff;
      border-radius: 12px;
      padding: 24px;
      margin-bottom: 24px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.06);
      border: 1px solid #e9ecef;
      transition: box-shadow 0.3s ease;
    }

    .testimonial-card:hover {
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    .testimonial-card .avatar {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #e9ecef;
    }

    .testimonial-card h5 {
      margin: 0;
      font-weight: 600;
      font-size: 1.1rem;
      color: #212529;
    }

    .testimonial-card .title {
      margin: 0;
      font-size: 0.85rem;
      color: #6c757d;
      font-weight: 500;
    }

    .testimonial-card p.quote {
      margin: 12px 0 0;
      font-style: italic;
      color: #495057;
      line-height: 1.6;
      font-size: 0.95rem;
    }

    .testimonial-card .rating {
      margin: 12px 0;
      color: #ffc107;
    }

    .testimonial-card .actions {
      margin-top: 16px;
    }

    .testimonial-header {
      display: flex;
      align-items: center;
      margin-bottom: 16px;
    }

    .testimonial-header .info {
      margin-left: 16px;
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
        <a href="/admin/dashboard" class="nav-link">Home</a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="/admin/dashboard" class="brand-link">
      <img src="/adminlte/dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">AdminLTE 3</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="/adminlte/images/logo DigiSpraks.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">DigiSparks</a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="/admin/dashboard" class="nav-link">
              <i class="nav-icon fas fa-home"></i>
              <p>Home</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/profile" class="nav-link">
              <i class="nav-icon fas fa-user"></i>
              <p>Profile</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/services" class="nav-link">
              <i class="nav-icon fas fa-concierge-bell"></i>
              <p>Services</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/gallery" class="nav-link">
              <i class="nav-icon fas fa-images"></i>
              <p>Gallery</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/reason" class="nav-link">
              <i class="nav-icon fas fa-question-circle"></i>
              <p>Reason</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/testimonials" class="nav-link active">
              <i class="nav-icon fas fa-comments"></i>
              <p>Testimonials</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Testimonials</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="/admin/dashboard">Home</a></li>
              <li class="breadcrumb-item active">Testimonials</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Testimonial List</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-add-testimonial">
                    Add New Testimonial
                  </button>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="row">

                  <!-- Testimonial 1 -->
                  <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                      <div class="testimonial-header">
                        <img src="/adminlte/images/rina.jpg" alt="Rina Suryani" class="avatar">
                        <div class="info">
                          <h5>Rina Suryani</h5>
                          <p class="title">Marketing Director, PT Digital Growth</p>
                        </div>
                      </div>
                      <p class="quote">"Sejak bekerja sama, traffic organik kami naik 150% dalam 6 bulan. Tim mereka responsif dan sangat strategis."</p>
                      <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                      </div>
                      <div class="actions d-flex justify-content-between">
                        <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modal-edit-testimonial">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Delete</button>
                      </div>
                    </div>
                  </div>

                  <!-- Testimonial 2 -->
                  <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                      <div class="testimonial-header">
                        <img src="/adminlte/images/pria 1.jpg" alt="Andi Pratama" class="avatar">
                        <div class="info">
                          <h5>Andi Pratama</h5>
                          <p class="title">Founder, TokoKita.id</p>
                        </div>
                      </div>
                      <p class="quote">"Website e-commerce yang dibangun meningkatkan konversi hingga 42%. Sekarang orderan datang tanpa promosi terus-menerus."</p>
                      <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                      </div>
                      <div class="actions d-flex justify-content-between">
                        <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modal-edit-testimonial">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Delete</button>
                      </div>
                    </div>
                  </div>

                  <!-- Testimonial 3 -->
                  <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                      <div class="testimonial-header">
                        <img src="/adminlte/images/linda.png" alt="Linda Wijaya" class="avatar">
                        <div class="info">
                          <h5>Linda Wijaya</h5>
                          <p class="title">Head of Sales, JasaPacking.com</p>
                        </div>
                      </div>
                      <p class="quote">"Optimasi landing page mereka naikkan lead generation 78% dalam 3 bulan. Kami kini fokus ke closing, bukan marketing yang tidak efektif."</p>
                      <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                      </div>
                      <div class="actions d-flex justify-content-between">
                        <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modal-edit-testimonial">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Delete</button>
                      </div>
                    </div>
                  </div>

                  <!-- Testimonial 4 -->
                  <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                      <div class="testimonial-header">
                        <img src="/adminlte/images/pria 2.jpg" alt="Axel" class="avatar">
                        <div class="info">
                          <h5>Axel</h5>
                          <p class="title">CEO, EduTech.id</p>
                        </div>
                      </div>
                      <p class="quote">"SEO mereka bener-bener nendang! Keyword utama kami sekarang di halaman 1 Google — traffic naik 220% dalam 4 bulan."</p>
                      <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                      </div>
                      <div class="actions d-flex justify-content-between">
                        <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modal-edit-testimonial">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Delete</button>
                      </div>
                    </div>
                  </div>

                  <!-- Testimonial 5 -->
                  <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                      <div class="testimonial-header">
                        <img src="/adminlte/images/harry-vaughan.jpg" alt="Harry Vaughan" class="avatar">
                        <div class="info">
                          <h5>Harry Vaughan</h5>
                          <p class="title">Owner, KafeKita</p>
                        </div>
                      </div>
                      <p class="quote">"Dari nol sampai viral di Instagram — campaign influencer mereka bawa 500+ pelanggan baru dalam 2 minggu. Worth every penny!"</p>
                      <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                      </div>
                      <div class="actions d-flex justify-content-between">
                        <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modal-edit-testimonial">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Delete</button>
                      </div>
                    </div>
                  </div>

                  <!-- Testimonial 6 -->
                  <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                      <div class="testimonial-header">
                        <img src="/adminlte/images/pria 03.jpg" alt="Matthew" class="avatar">
                        <div class="info">
                          <h5>Matthew</h5>
                          <p class="title">CTO, FinansialPro</p>
                        </div>
                      </div>
                      <p class="quote">"Tim tech mereka solid. Web app yang dibangun scalable, cepat, dan minim bug. Maintenance juga responsif — sangat direkomendasikan!"</p>
                      <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                      </div>
                      <div class="actions d-flex justify-content-between">
                        <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modal-edit-testimonial">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Delete</button>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->

    <!-- Modal Add Testimonial -->
    <div class="modal fade" id="modal-add-testimonial">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Add New Testimonial</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form>
              <div class="form-group">
                <label>Client Name</label>
                <input type="text" class="form-control" placeholder="Enter client's full name" required>
              </div>
              <div class="form-group">
                <label>Client Title/Company</label>
                <input type="text" class="form-control" placeholder="e.g., CEO, Company A" required>
              </div>
              <div class="form-group">
                <label>Testimonial</label>
                <textarea class="form-control" rows="3" placeholder="Enter the testimonial quote" required></textarea>
              </div>
              <div class="form-group">
                <label>Upload Client Photo</label>
                <div class="input-group">
                  <div class="custom-file">
                    <input type="file" class="custom-file-input" id="exampleInputFile3">
                    <label class="custom-file-label" for="exampleInputFile3">Choose file</label>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label>Background Color</label>
                <select class="form-control">
                  <option value="bg-gradient-primary">Blue Gradient</option>
                  <option value="bg-gradient-success">Green Gradient</option>
                  <option value="bg-gradient-warning">Yellow Gradient</option>
                  <option value="bg-gradient-danger">Red Gradient</option>
                  <option value="bg-gradient-info">Light Blue Gradient</option>
                  <option value="bg-gradient-teal">Teal Gradient</option>
                </select>
              </div>
            </form>
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary">Save Testimonial</button>
          </div>
        </div>
        <!-- /.modal-content -->
      </div>
      <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

    <!-- Modal Edit Testimonial -->
    <div class="modal fade" id="modal-edit-testimonial">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Edit Testimonial</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form>
              <div class="form-group">
                <label>Client Name</label>
                <input type="text" class="form-control" value="Rina Suryani" required>
              </div>
              <div class="form-group">
                <label>Client Title/Company</label>
                <input type="text" class="form-control" value="Marketing Director, PT Digital Growth" required>
              </div>
              <div class="form-group">
                <label>Testimonial</label>
                <textarea class="form-control" rows="3" required>Sejak bekerja sama, traffic organik kami naik 150% dalam 6 bulan. Tim mereka responsif dan sangat strategis.</textarea>
              </div>
              <div class="form-group">
                <label>Upload Client Photo</label>
                <div class="input-group">
                  <div class="custom-file">
                    <input type="file" class="custom-file-input" id="exampleInputFile4">
                    <label class="custom-file-label" for="exampleInputFile4">Choose new file (optional)</label>
                  </div>
                </div>
                <small class="form-text text-muted">Leave blank if you don't want to change the image.</small>
              </div>
              <div class="form-group">
                <label>Background Color</label>
                <select class="form-control">
                  <option value="bg-gradient-primary" selected>Blue Gradient</option>
                  <option value="bg-gradient-success">Green Gradient</option>
                  <option value="bg-gradient-warning">Yellow Gradient</option>
                  <option value="bg-gradient-danger">Red Gradient</option>
                  <option value="bg-gradient-info">Light Blue Gradient</option>
                  <option value="bg-gradient-teal">Teal Gradient</option>
                </select>
              </div>
            </form>
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary">Update Testimonial</button>
          </div>
        </div>
        <!-- /.modal-content -->
      </div>
      <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->

  <!-- Main Footer -->
  <footer class="main-footer">
    <strong>Copyright &copy; 2014-2021 <a href="https://adminlte.io">AdminLTE.io</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 3.1.0
    </div>
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<script src="/adminlte/plugins/jquery/jquery.min.js"></script>
<script src="/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/adminlte/dist/js/adminlte.js"></script>

<!-- Custom JS for file input label -->
<script>
  $(document).ready(function () {
    bsCustomFileInput.init();
  });
</script>
</body>
</html>