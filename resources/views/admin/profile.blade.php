<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>DigiSparks | Profile</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">

  <style>
  /* --- GENERAL STYLING (sama seperti Reasons) --- */
  body {
    background-color: #f8f9fa;
    color: #212529;
    font-family: 'Source Sans Pro', sans-serif;
  }

  .card {
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    border-radius: 8px;
    border: 1px solid #dee2e6;
  }

  .card-header {
    background-color: #ffffff;
    border-bottom: 2px solid #dee2e6;
    padding: 1rem 1.25rem;
  }

  .card-title {
    font-weight: 600;
    font-size: 1.1rem;
    color: #212529;
  }

  /* --- PROFILE HEADER (disesuaikan agar tetap menarik tapi konsisten) --- */
  .profile-header {
    background: linear-gradient(135deg, #1e3c72, #2a5298); /* Sama seperti Reasons */
    color: white;
    padding: 2rem 1.5rem;
    text-align: center;
    margin-bottom: 1.5rem;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  }

  .profile-avatar {
    width: 140px;
    height: 140px;
    object-fit: contain;
    background: white;
    border-radius: 50%;
    border: 4px solid white;
    margin: 0 auto 20px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  }

  .profile-name {
    font-size: 2rem;
    font-weight: 700;
    margin: 0;
    text-shadow: 0 1px 2px rgba(0,0,0,0.2);
  }

  /* --- FORM & BUTTON STYLING (selaras dengan Reasons) --- */
  .form-group {
    margin-bottom: 1rem;
  }

  .form-group label {
    font-weight: 600;
    color: #333;
    font-size: 1rem;
  }

  .form-control {
    border-radius: 6px;
    padding: 0.6rem 0.75rem;
    font-size: 1rem;
    border: 1px solid #ced4da;
  }

  .btn-digi {
    background-color: #3b82f6;
    border-color: #3b82f6;
    padding: 0.6rem 1.25rem;
    font-weight: 600;
    border-radius: 6px;
    transition: all 0.25s ease;
    font-size: 1rem;
  }

  .btn-digi:hover {
    background-color: #2563eb;
    border-color: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
  }

  .logo-preview {
    margin-top: 12px;
    max-width: 120px;
    max-height: 120px;
    object-fit: contain;
    background: #f8fafc;
    padding: 8px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
  }

  .card-body {
    padding: 2rem;
  }

  @media (max-width: 768px) {
    .profile-avatar { width: 110px; height: 110px; }
    .profile-name { font-size: 1.6rem; }
    .card-body { padding: 1.25rem; }
    .profile-header {
      padding: 1.5rem 1rem;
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
        <a class="nav-link" data-widget="pushmenu" href="#" role="button">
          <i class="fas fa-bars"></i>
        </a>
      </li>
    </ul>
  </nav>

  <!-- Sidebar -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('admin.dashboard') }}" class="brand-link">
      <img src="https://adminlte.io/themes/v3/dist/img/AdminLTELogo.png" alt="DigiSparks Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">DigiSparks Admin</span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{ asset('adminlte/images/default-avatar.png') }}" class="img-circle elevation-2" alt="Logo">
        </div>
        <div class="info">
          <a href="#" class="d-block">{{ $profile ? $profile->company_name : 'DigiSparks' }}</a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
          <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active':'' }}">
              <i class="nav-icon fas fa-home"></i><p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.profile.index') }}" class="nav-link {{ request()->is('admin/profile*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-user"></i><p>Profile</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->is('admin/services*')?'active':'' }}">
              <i class="nav-icon fas fa-concierge-bell"></i><p>Services</p>
            </a>
          </li>
          
          <li class="nav-item">
            <a href="{{ route('admin.reasons.index') }}" class="nav-link {{ request()->is('admin/reasons*')?'active':'' }}">
              <i class="nav-icon fas fa-comments"></i><p>Reasons</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.testimonials.index') }}" class="nav-link {{ request()->is('admin/testimonials*')?'active':'' }}">
              <i class="nav-icon fas fa-comments"></i><p>Testimonials</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.faq.index') }}" class="nav-link {{ request()->is('admin/faq*')?'active':'' }}">
              <i class="nav-icon fas fa-question"></i><p>FAQ</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Content -->
  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6"><h1 class="m-0">Profile</h1></div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
              <li class="breadcrumb-item active">Profile</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Full-width content -->
    <div class="content">
      <div class="row">
        <div class="col-12">
          <div class="card profile-card">
            <div class="profile-header">
              <img 
                src="{{ $profile && $profile->logo ? asset('storage/' . $profile->logo) : asset('adminlte/images/default-avatar.png') }}" 
                alt="Logo" 
                class="profile-avatar"
              >
              <h3 class="profile-name">{{ $profile ? $profile->company_name : 'DigiSparks' }}</h3>
            </div>
            <div class="card-body">
              @if($profile)
                <form action="{{ route('admin.profile.update', $profile->id) }}" method="POST" enctype="multipart/form-data" id="profileForm">
                  @csrf
                  @method('PATCH')
                  <div class="form-group mb-4">
                    <label for="company_name">Nama Perusahaan</label>
                    <input type="text" class="form-control" id="company_name" name="company_name" value="{{ old('company_name', $profile->company_name) }}" required>
                  </div>
                  <div class="form-group mb-4">
                    <label for="description">Deskripsi</label>
                    <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description', $profile->description) }}</textarea>
                  </div>
                  <div class="form-group mb-4">
                    <label for="logo">Logo Perusahaan</label>
                    <input type="file" class="form-control-file" id="logo" name="logo" accept="image/*">
                    <div id="logoPreviewContainer">
                      @if($profile->logo)
                        <img 
                          src="{{ asset('storage/' . $profile->logo) }}" 
                          alt="Logo Preview" 
                          class="logo-preview"
                        >
                      @endif
                    </div>
                  </div>
                  <button type="submit" class="btn btn-digi" id="saveBtn">
                    <span id="spinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                    <span id="btnText">Simpan Perubahan</span>
                  </button>
                </form>
              @else
                <div class="text-center py-4">
                  <p class="text-muted">Belum ada data profil. Silakan tambahkan data pertama kali.</p>
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="main-footer">
    <strong>Copyright &copy; {{ date('Y') }} <a href="https://digisparks.id">DigiSparks</a>.</strong>
    All rights reserved.
  </footer>
</div>

<!-- Toast Container -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div id="successToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">Profil berhasil diperbarui!</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.js') }}"></script>

<script>
// Preview logo
document.getElementById('logo').addEventListener('change', function(e) {
  const container = document.getElementById('logoPreviewContainer');
  container.innerHTML = '';
  const [file] = e.target.files;
  if (file) {
    const reader = new FileReader();
    reader.onload = (event) => {
      const img = document.createElement('img');
      img.src = event.target.result;
      img.className = 'logo-preview';
      container.appendChild(img);
    };
    reader.readAsDataURL(file);
  }
});

// Form submit with loading & toast
document.getElementById('profileForm')?.addEventListener('submit', function() {
  const btn = document.getElementById('saveBtn');
  const spinner = document.getElementById('spinner');
  const btnText = document.getElementById('btnText');
  
  btn.disabled = true;
  spinner.classList.remove('d-none');
  btnText.textContent = 'Menyimpan...';
});

// Show success toast
@if(session('success'))
  document.addEventListener('DOMContentLoaded', () => {
    const toast = new bootstrap.Toast(document.getElementById('successToast'));
    toast.show();
  });
@endif
</script>

</body>
</html>