<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard - DigiSparks</title>

  <!-- CSRF Token (Laravel) -->
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <!-- AdminLTE CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  
  <!-- Bootstrap CSS (untuk modals dan grid) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom Styles (Adaptasi dari frontend: colors, icons, patterns) -->
  <style>
    :root {
      --accent: #3b82f6;
      --accent-green: #10b981;
      --text-primary: #111827;
      --text-secondary: #4b5563;
      --bg-primary: #ffffff;
      --bg-secondary: #fafafa;
      --card-bg: #ffffff;
      --border-color: #e5e7eb;
      --shadow-light: 0 1px 2px rgba(0,0,0,0.03);
      --shadow-hover: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .dark-mode { 
      --text-primary: #f1f5f9;
      --text-secondary: #94a8c9;
      --bg-primary: #0f172a;
      --bg-secondary: #131d30;
      --card-bg: #1a2234;
      --border-color: #25324a;
    }
    
    .info-box-icon i { color: var(--accent); }
    .card { 
      border: 1px solid var(--border-color); 
      box-shadow: var(--shadow-light); 
      transition: box-shadow 0.3s ease;
    }
    .card:hover { box-shadow: var(--shadow-hover); }
    .btn-primary { 
      background-color: var(--accent); 
      border-color: var(--accent); 
    }
    .btn-primary:hover { 
      background-color: #2563eb; 
      border-color: #2563eb; 
    }
    .btn-success { 
      background-color: var(--accent-green); 
      border-color: var(--accent-green); 
    }
    .table th { 
      background-color: var(--bg-secondary); 
      color: var(--text-primary); 
      font-weight: 600; 
    }
    .form-control:focus { 
      border-color: var(--accent); 
      box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25); 
    }
    .icon-preview { 
      width: 40px; 
      height: 40px; 
      background: linear-gradient(135deg, var(--accent), var(--accent-green)); 
      border-radius: 50%; 
      display: flex; 
      align-items: center; 
      justify-content: center; 
      color: white; 
      font-size: 1.2rem; 
    }
    body { 
      background-image: radial-gradient(circle at 1px 1px, rgba(0,0,0,0.03) 1px, transparent 0); 
      background-size: 50px 50px; 
    }
    .star-rating i { 
      color: #ffc107; 
      cursor: pointer; 
      transition: color 0.2s; 
    }
    .star-rating i:hover { color: #ffca2c; }
    .table-responsive { border-radius: 0.375rem; }
    .alert { border-radius: 0.375rem; }
  </style>
</head><body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="{{ route('public.home') }}" class="nav-link" target="_blank">View Site</a>
      </li>
    </ul>

    <ul class="navbar-nav ms-auto">
      <li class="nav-item dropdown">
        <a class="nav-link" data-bs-toggle="dropdown" href="#">
          <i class="far fa-user"></i>
          <span class="d-none d-sm-inline">Admin</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
          <span class="dropdown-item dropdown-header">DigiSparks Admin</span>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fas fa-cog me-2"></i> Settings
          </a>
          <div class="dropdown-divider"></div>
          <a href="{{ route('logout') }}" class="dropdown-item">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
          </a>
        </div>
      </li>
    </ul>
  </nav>

  <!-- Sidebar -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('admin.dashboard') }}" class="brand-link">
      <img src="{{ asset('adminlte/images/logo-digisparks.jpg') }}" alt="DigiSparks Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">DigiSparks Admin</span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{ asset('adminlte/images/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User  Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">Admin Panel</a>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.profile.index') }}" class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-user"></i>
              <p>Profile</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-concierge-bell"></i>
              <p>Services</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.reasons.index') }}" class="nav-link {{ request()->routeIs('admin.reasons.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-lightbulb"></i>
              <p>Reasons</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.testimonials.index') }}" class="nav-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-comments"></i>
              <p>Testimonials</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.faq.index') }}" class="nav-link {{ request()->routeIs('admin.faq.*') ? 'active' : '' }}">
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
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Session Alerts (untuk success/error dari controller) -->
        @if (session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        @endif
        @if (session('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        @endif        <!-- Stats Cards (dari DB) -->
        <div class="row">
          <div class="col-lg-3 col-6">
            <div class="info-box">
              <span class="info-box-icon bg-info elevation-1"><i class="fas fa-concierge-bell"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Total Services</span>
                <span class="info-box-number">{{ $services->count() ?? 0 }}</span>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <div class="info-box">
              <span class="info-box-icon bg-success elevation-1"><i class="fas fa-lightbulb"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Reasons</span>
                <span class="info-box-number">{{ $reasons->count() ?? 0 }}</span>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <div class="info-box">
              <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-comments"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Testimonials</span>
                <span class="info-box-number">{{ $testimonials->count() ?? 0 }}</span>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <div class="info-box">
              <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-question"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">FAQs</span>
                <span class="info-box-number">{{ $faqs->count() ?? 0 }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Profile Management (Form Update/Create dengan Upload) -->
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fas fa-user me-2"></i>Company Profile</h3>
                <a href="{{ route('admin.profile.index') }}" class="btn btn-primary btn-sm">Edit Full</a>
              </div>
              <form action="{{ route('admin.profile.update', $profile->id ?? 1) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-4">
                      @if($profile && $profile->logo)
                        <img src="{{ asset('storage/' . $profile->logo) }}" alt="Logo" class="img-fluid mb-3 rounded" style="max-height: 150px;">
                      @endif
                      <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/*">
                      @error('logo')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                    <div class="col-md-8">
                      <div class="row">
                        <div class="col-md-6">
                          <div class="form-group mb-3">
                            <label>Company Name</label>
                            <input type="text" name="company_name" value="{{ old('company_name', $profile->company_name ?? '') }}" class="form-control @error('company_name') is-invalid @enderror" required>
                            @error('company_name')
                              <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-group mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3" required>{{ old('description', $profile->description ?? '') }}</textarea>
                            @error('description')
                              <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-4">
                          <div class="form-group mb-3">
                            <label>Clients</label>
                            <input type="number" name="clients" value="{{ old('clients', $profile->clients ?? '') }}" class="form-control @error('clients') is-invalid @enderror">
                            @error('clients')
                              <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group mb-3">
                            <label>Projects</label>
                            <input type="number" name="projects" value="{{ old('projects', $profile->projects ?? '') }}" class="form-control @error('projects') is-invalid @enderror">
                            @error('projects')
                              <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group mb-3">
                            <label>Satisfaction (%)</label>
                            <input type="number" name="satisfaction" value="{{ old('satisfaction', $satisfaction ?? '') }}" class="form-control @error('satisfaction') is-invalid @enderror" max="100">
                            @error('satisfaction')
                              <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                          </div>
                        </div>
                      </div>
                      <div class="form-group mb-3">
                        <label>Address</label>
                        <input type="text" name="address" value="{{ old('address', $profile->address ?? '') }}" class="form-control @error('address') is-invalid @enderror">
                        @error('address')
                          <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                      </div>
                      <div class="form-group mb-3">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email', $profile->email ?? '') }}" class="form-control @error('email') is-invalid @enderror">
                        @error('email')
                          <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                      </div>
                      <div class="form-group mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $profile->phone ?? '') }}" class="form-control @error('phone') is-invalid @enderror">
                        @error('phone')
                          <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                      </div>
                    </div>
                  </div>
                </div>
                <div class="card-footer">
                  <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Update Profile</button>
                  @if($profile)
                    <form action="{{ route('admin.profile.destroy', $profile->id) }}" method="POST" style="display: inline;" class="ms-2">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-danger" onclick="return confirm('Hapus profile? Ini akan menghapus data utama!')"><i class="fas fa-trash me-2"></i>Delete Profile</button>
                    </form>
                  @else
                    <span class="text-muted ms-2">Tidak ada data profile. Isi form di atas untuk create.</span>
                  @endif
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>  <!-- Services Management -->
  <div class="content-wrapper">
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fas fa-concierge-bell me-2"></i>Manage Services</h3>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddService">
                  <i class="fas fa-plus me-1"></i>Add Service
                </button>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>Icon</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($services as $service)
                      <tr>
                        <td>
                          <div class="icon-preview">
                            <i class="{{ $service->icon ?? 'fas fa-cogs' }}"></i>
                          </div>
                        </td>
                        <td>{{ $service->name }}</td>
                        <td>{{ Str::limit($service->description, 50) }}</td>
                        <td>Rp {{ number_format($service->price * 1000000, 0, ',', '.') }} / {{ $service->price_unit ?? 'bulan' }}</td>
                        <td>
                          <button type="button" class="btn btn-warning btn-sm" onclick="editService({{ $service->id }}, '{{ addslashes($service->name) }}', '{{ addslashes($service->description) }}', '{{ $service->icon }}', {{ $service->price ?? 0 }}, '{{ $service->price_unit ?? '' }}')" data-bs-toggle="modal" data-bs-target="#modalEditService">
                            <i class="fas fa-edit"></i> Edit
                          </button>
                          <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" style="display: inline;" class="ms-1">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus service ini?')"><i class="fas fa-trash"></i> Delete</button>
                          </form>
                        </td>
                      </tr>
                      @empty
                      <tr>
                        <td colspan="5" class="text-center">Tidak ada services tersedia.</td>
                      </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal Add Service -->
        <div class="modal fade" id="modalAddService" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header bg-primary text-white">
                <h4 class="modal-title"><i class="fas fa-plus me-2"></i>Add New Service</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <form action="{{ route('admin.services.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                  <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    @error('name')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3" required>{{ old('description') }}</textarea>
                    @error('description')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Icon Class (e.g., fas fa-chart-line)</label>
                    <input type="text" name="icon" class="form-control @error('icon') is-invalid @enderror" value="{{ old('icon') }}" placeholder="fas fa-cogs" required>
                    @error('icon')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label class="form-label">Price (juta Rp)</label>
                        <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}" required>
                        @error('price')
                          <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label class="form-label">Price Unit (e.g., bulan)</label>
                        <input type="text" name="price_unit" class="form-control @error('price_unit') is-invalid @enderror" value="{{ old('price_unit', 'bulan') }}">
                        @error('price_unit')
                          <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                      </div>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save Service</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Modal Edit Service -->
        <div class="modal fade" id="modalEditService" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header bg-warning text-dark">
                <h4 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Service</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <form action="" method="POST" id="formEditService">
                @csrf @method('PUT')
                <input type="hidden" name="id" id="edit_service_id">
                <div class="modal-body">
                  <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" id="edit_service_name" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="edit_service_description" class="form-control @error('description') is-invalid @enderror" rows="3" required></textarea>
                    @error('description')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Icon Class</label>
                    <input type="text" name="icon" id="edit_service_icon" class="form-control @error('icon') is-invalid @enderror" required>
                    @error('icon')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label class="form-label">Price (juta Rp)</label>
                        <input type="number" step="0.01" name="price" id="edit_service_price" class="form-control @error('price') is-invalid @enderror" required>
                        @error('price')
                          <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label class="form-label">Price Unit</label>
                        <input type="text" name="price_unit" id="edit_service_price_unit" class="form-control @error('price_unit') is-invalid @enderror">
                        @error('price_unit')
                          <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                      </div>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-warning"><i class="fas fa-sync me-2"></i>Update Service</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>  <!-- Reasons Management -->
  <div class="content-wrapper">
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fas fa-lightbulb me-2"></i>Manage Reasons (Why Choose Us)</h3>
                <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddReason">
                  <i class="fas fa-plus me-1"></i>Add Reason
                </button>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>Icon</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Order</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($reasons as $reason)
                      <tr>
                        <td>
                          <div class="icon-preview">
                            <i class="{{ $reason->icon ?? 'fas fa-check-circle' }}"></i>
                          </div>
                        </td>
                        <td>{{ $reason->title }}</td>
                        <td>{{ Str::limit($reason->description, 50) }}</td>
                        <td>{{ $reason->order ?? 0 }}</td>
                        <td>
                          <button type="button" class="btn btn-warning btn-sm" onclick="editReason({{ $reason->id }}, '{{ addslashes($reason->title) }}', '{{ addslashes($reason->description) }}', '{{ $reason->icon }}', {{ $reason->order ?? 0 }}, '{{ addslashes($reason->subtitle ?? '') }}')" data-bs-toggle="modal" data-bs-target="#modalEditReason">
                            <i class="fas fa-edit"></i> Edit
                          </button>
                          <form action="{{ route('admin.reasons.destroy', $reason->id) }}" method="POST" style="display: inline;" class="ms-1">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus reason ini?')"><i class="fas fa-trash"></i> Delete</button>
                          </form>
                        </td>
                      </tr>
                      @empty
                      <tr>
                        <td colspan="5" class="text-center">Tidak ada reasons tersedia.</td>
                      </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal Add Reason -->
        <div class="modal fade" id="modalAddReason" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header bg-success text-white">
                <h4 class="modal-title"><i class="fas fa-plus me-2"></i>Add New Reason</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <form action="{{ route('admin.reasons.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                  <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                    @error('title')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3" required>{{ old('description') }}</textarea>
                    @error('description')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Subtitle (Optional)</label>
                    <input type="text" name="subtitle" class="form-control @error('subtitle') is-invalid @enderror" value="{{ old('subtitle') }}" placeholder="Subtitle pendukung">
                    @error('subtitle')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Icon Class (e.g., fas fa-rocket)</label>
                    <input type="text" name="icon" class="form-control @error('icon') is-invalid @enderror" value="{{ old('icon') }}" placeholder="fas fa-check-circle" required>
                    @error('icon')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Order (untuk sorting)</label>
                    <input type="number" name="order" class="form-control @error('order') is-invalid @enderror" value="{{ old('order', 0) }}" min="0">
                    @error('order')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-success"><i class="fas fa-save me-2"></i>Save Reason</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <!-- Modal Edit Reason -->
        <div class="modal fade" id="modalEditReason" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header bg-warning text-dark">
                <h4 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Reason</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <form action="" method="POST" id="formEditReason">
                @csrf @method('PUT')
                <input type="hidden" name="id" id="edit_reason_id">
                <div class="modal-body">
                  <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" id="edit_reason_title" class="form-control @error('title') is-invalid @enderror" required>
                    @error('title')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="edit_reason_description" class="form-control @error('description') is-invalid @enderror" rows="3" required></textarea>
                    @error('description')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Subtitle</label>
                    <input type="text" name="subtitle" id="edit_reason_subtitle" class="form-control @error('subtitle') is-invalid @enderror">
                    @error('subtitle')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Icon Class</label>
                    <input type="text" name="icon" id="edit_reason_icon" class="form-control @error('icon') is-invalid @enderror" required>
                    @error('icon')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Order</label>
                    <input type="number" name="order" id="edit_reason_order" class="form-control @error('order') is-invalid @enderror" min="0">
                    @error('order')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-warning"><i class="fas fa-sync me-2"></i>Update Reason</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>  <!-- Testimonials Management -->
  <div class="content-wrapper">
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fas fa-comments me-2"></i>Manage Testimonials</h3>
                <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddTestimonial">
                  <i class="fas fa-plus me-1"></i>Add Testimonial
                </button>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>Image</th>
                        <th>Name & Title</th>
                        <th>Quote</th>
                        <th>Rating</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($testimonials as $testimonial)
                      <tr>
                        <td>
                          @if($testimonial->image)
                            <img src="{{ asset('storage/testimonials/' . $testimonial->image) }}" alt="{{ $testimonial->name }}" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                          @else
                            <div class="icon-preview" style="font-size: 1rem;">
                              {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                            </div>
                          @endif
                        </td>
                        <td>
                          <strong>{{ $testimonial->name }}</strong><br>
                          <small class="text-muted">{{ $testimonial->title }}</small>
                        </td>
                        <td>{{ Str::limit($testimonial->quote, 50) }}</td>
                        <td>
                          @php $rating = $testimonial->rating ?? 5; @endphp
                          <div class="star-rating">
                            @for ($i = 1; $i <= 5; $i++)
                              @if ($i <= $rating)
                                <i class="fas fa-star"></i>
                              @else
                                <i class="far fa-star"></i>
                              @endif
                            @endfor
                          </div>
                          <small>({{ $rating }}/5)</small>
                        </td>
                        <td>
                          <button type="button" class="btn btn-warning btn-sm" onclick="editTestimonial({{ $testimonial->id }}, '{{ addslashes($testimonial->name) }}', '{{ addslashes($testimonial->quote) }}', {{ $testimonial->rating ?? 5 }}, '{{ addslashes($testimonial->title) }}', '{{ $testimonial->image ?? '' }}')" data-bs-toggle="modal" data-bs-target="#modalEditTestimonial">
                            <i class="fas fa-edit"></i> Edit
                          </button>
                          <form action="{{ route('admin.testimonials.destroy', $testimonial->id) }}" method="POST" style="display: inline;" class="ms-1">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus testimonial ini?')"><i class="fas fa-trash"></i> Delete</button>
                          </form>
                        </td>
                      </tr>
                      @empty
                      <tr>
                        <td colspan="5" class="text-center">Tidak ada testimonials tersedia.</td>
                      </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal Add Testimonial -->
        <div class="modal fade" id="modalAddTestimonial" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header bg-info text-white">
                <h4 class="modal-title"><i class="fas fa-plus me-2"></i>Add New Testimonial</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                  <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    @error('name')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Title (e.g., CEO Company)</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                    @error('title')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Quote</label>
                    <textarea name="quote" class="form-control @error('quote') is-invalid @enderror" rows="3" required>{{ old('quote') }}</textarea>
                    @error('quote')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Rating (1-5)</label>
                    <div class="star-rating mb-2" id="add_rating_stars">
                      @for ($i = 1; $i <= 5; $i++)
                        <i class="far fa-star" data-rating="{{ $i }}" style="cursor: pointer; color: #ffc107; font-size: 1.2rem;"></i>
                      @endfor
                    </div>
                    <input type="hidden" name="rating" id="add_rating_value" value="{{ old('rating', 5) }}">
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Image (Optional)</label>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                    @error('image')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-info"><i class="fas fa-save me-2"></i>Save Testimonial</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Modal Edit Testimonial -->
        <div class="modal fade" id="modalEditTestimonial" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header bg-warning text-dark">
                <h4 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Testimonial</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <form action="" method="POST" enctype="multipart/form-data" id="formEditTestimonial">
                @csrf @method('PUT')
                <input type="hidden" name="id" id="edit_testimonial_id">
                <div class="modal-body">
                  <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" id="edit_testimonial_name" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" id="edit_testimonial_title" class="form-control @error('title') is-invalid @enderror" required>
                    @error('title')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Quote</label>
                    <textarea name="quote" id="edit_testimonial_quote" class="form-control @error('quote') is-invalid @enderror" rows="3" required></textarea>
                    @error('quote')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Rating (1-5)</label>
                    <div class="star-rating mb-2" id="edit_rating_stars">
                      @for ($i = 1; $i <= 5; $i++)
                        <i class="far fa-star" data-rating="{{ $i }}" style="cursor: pointer; color: #ffc107; font-size: 1.2rem;"></i>
                      @endfor
                    </div>
                    <input type="hidden" name="rating" id="edit_rating_value" value="{{ old('rating', 5) }}">
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Current Image</label>
                    <img id="edit_testimonial_image_preview" src="" alt="Current Image" class="img-fluid mb-2 rounded" style="max-height: 100px; display: none;">
                  </div>
                  <div class="mb-3">
                    <label class="form-label">New Image (Optional)</label>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                    @error('image')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-warning"><i class="fas fa-sync me-2"></i>Update Testimonial</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>  <!-- FAQ Management -->
  <div class="content-wrapper">
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fas fa-question me-2"></i>Manage FAQs</h3>
                <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddFaq">
                  <i class="fas fa-plus me-1"></i>Add FAQ
                </button>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>Question</th>
                        <th>Answer</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($faqs as $faq)
                      <tr>
                        <td>{{ $faq->question }}</td>
                        <td>{{ Str::limit(strip_tags($faq->answer), 100) }}...</td>
                        <td>
                          <button type="button" class="btn btn-warning btn-sm" onclick="editFaq({{ $faq->id }}, '{{ addslashes($faq->question) }}', '{{ addslashes($faq->answer) }}')" data-bs-toggle="modal" data-bs-target="#modalEditFaq">
                            <i class="fas fa-edit"></i> Edit
                          </button>
                          <form action="{{ route('admin.faq.destroy', $faq->id) }}" method="POST" style="display: inline;" class="ms-1">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus FAQ ini?')"><i class="fas fa-trash"></i> Delete</button>
                          </form>
                        </td>
                      </tr>
                      @empty
                      <tr>
                        <td colspan="3" class="text-center">Tidak ada FAQs tersedia.</td>
                      </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal Add FAQ -->
        <div class="modal fade" id="modalAddFaq" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header bg-secondary text-white">
                <h4 class="modal-title"><i class="fas fa-plus me-2"></i>Add New FAQ</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <form action="{{ route('admin.faq.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                  <div class="mb-3">
                    <label class="form-label">Question</label>
                    <input type="text" name="question" class="form-control @error('question') is-invalid @enderror" value="{{ old('question') }}" required>
                    @error('question')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Answer</label>
                    <textarea name="answer" class="form-control @error('answer') is-invalid @enderror" rows="4" required>{{ old('answer') }}</textarea>
                    @error('answer')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @                    @enderror
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-secondary"><i class="fas fa-save me-2"></i>Save FAQ</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Modal Edit FAQ -->
        <div class="modal fade" id="modalEditFaq" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header bg-warning text-dark">
                <h4 class="modal-title"><i class="fas fa-edit me-2"></i>Edit FAQ</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <form action="" method="POST" id="formEditFaq">
                @csrf @method('PUT')
                <input type="hidden" name="id" id="edit_faq_id">
                <div class="modal-body">
                  <div class="mb-3">
                    <label class="form-label">Question</label>
                    <input type="text" name="question" id="edit_faq_question" class="form-control @error('question') is-invalid @enderror" required>
                    @error('question')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Answer</label>
                    <textarea name="answer" id="edit_faq_answer" class="form-control @error('answer') is-invalid @enderror" rows="4" required></textarea>
                    @error('answer')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-warning"><i class="fas fa-sync me-2"></i>Update FAQ</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>  <!-- Control Sidebar (Kosong, sesuai AdminLTE) -->
  <aside class="control-sidebar bg-dark">
    <!-- Control sidebar content goes here -->
  </aside>

  <!-- Main Footer -->
  <footer class="main-footer">
    <strong>Copyright &copy; {{ date('Y') }} <a href="#">DigiSparks</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 1.0.0
    </div>
  </footer>
</div> <!-- /.wrapper --><!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- AdminLTE JS -->
<script src="https://cdn.jsdelivr.net/npm/adminlte@3.2/dist/js/adminlte.min.js"></script>

<!-- SweetAlert2 (untuk konfirmasi delete yang lebih baik) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Custom JavaScript untuk CRUD Modals, Edit Functions, Star Rating, dan Delete Confirm -->
<script>
  // Fungsi Edit Service (populate modal update)
  function editService(id, name, description, icon, price, priceUnit) {
    const form = document.getElementById('formEditService');
    form.action = '{{ url("/admin/services") }}/' + id;
    document.getElementById('edit_service_id').value = id;
    document.getElementById('edit_service_name').value = name;
    document.getElementById('edit_service_description').value = description;
    document.getElementById('edit_service_icon').value = icon;
    document.getElementById('edit_service_price').value = price;
    document.getElementById('edit_service_price_unit').value = priceUnit;
  }

  // Fungsi Edit Reason
  function editReason(id, title, description, icon, order, subtitle) {
    const form = document.getElementById('formEditReason');
    form.action = '{{ url("/admin/reasons") }}/' + id;
    document.getElementById('edit_reason_id').value = id;
    document.getElementById('edit_reason_title').value = title;
    document.getElementById('edit_reason_description').value = description;
    document.getElementById('edit_reason_subtitle').value = subtitle;
    document.getElementById('edit_reason_icon').value = icon;
    document.getElementById('edit_reason_order').value = order;
  }

  // Fungsi Edit Testimonial
  function editTestimonial(id, name, quote, rating, title, image) {
    const form = document.getElementById('formEditTestimonial');
    form.action = '{{ url("/admin/testimonials") }}/' + id;
    document.getElementById('edit_testimonial_id').value = id;
    document.getElementById('edit_testimonial_name').value = name;
    document.getElementById('edit_testimonial_quote').value = quote;
    document.getElementById('edit_testimonial_title').value = title;
    document.getElementById('edit_rating_value').value = rating;

    // Update stars untuk edit
    const editStars = document.querySelectorAll('#edit_rating_stars i');
    editStars.forEach((star, index) => {
      if (index < rating) {
        star.className = 'fas fa-star';
      } else {
        star.className = 'far fa-star';
      }
    });

    // Preview gambar saat ini
    const previewImg = document.getElementById('edit_testimonial_image_preview');
    if (image) {
      previewImg.src = '{{ asset("storage/testimonials") }}/' + image;
      previewImg.style.display = 'block';
    } else {
      previewImg.style.display = 'none';
    }
  }

  // Fungsi Edit FAQ
  function editFaq(id, question, answer) {
    const form = document.getElementById('formEditFaq');
    form.action = '{{ url("/admin/faq") }}/' + id;
    document.getElementById('edit_faq_id').value = id;
    document.getElementById('edit_faq_question').value = question;
    document.getElementById('edit_faq_answer').value = answer;
  }

  // Fungsi Star Rating Interaktif (untuk Add/Edit Testimonial)
  function initStarRating(containerId, inputId) {
    const stars = document.querySelectorAll(containerId + ' i');
    stars.forEach(star => {
      star.addEventListener('click', function() {
        const rating = this.getAttribute('data-rating');
        document.getElementById(inputId).value = rating;
        stars.forEach((s, index) => {
          if (index < rating) {
            s.className = 'fas fa-star';
          } else {
            s.className = 'far fa-star';
          }
        });
      });

      // Hover effect
      star.addEventListener('mouseover', function() {
        const rating = this.getAttribute('data-rating');
        stars.forEach((s, index) => {
          if (index < rating) {
            s.style.color = '#ffca2c';
          } else {
            s.style.color = '#ffc107';
          }
        });
      });

      // Reset on mouseout
      const container = document.querySelector(containerId);
      container.addEventListener('mouseout', function() {
        const currentRating = document.getElementById(inputId).value;
        stars.forEach((s, index) => {
          if (index < currentRating) {
            s.className = 'fas fa-star';
            s.style.color = '#ffc107';
          } else {
            s.className = 'far fa-star';
            s.style.color = '#ffc107';
          }
        });
      });
    });
  }

  // Inisialisasi saat halaman dimuat
  document.addEventListener('DOMContentLoaded', function() {
    // Init star rating jika modal testimonial ada
    if (document.getElementById('add_rating_stars')) {
      initStarRating('#add_rating_stars', 'add_rating_value');
    }
    if (document.getElementById('edit_rating_stars')) {
      initStarRating('#edit_rating_stars', 'edit_rating_value');
    }

    // SweetAlert2 untuk delete confirm (ganti JS native confirm)
    const deleteForms = document.querySelectorAll('form[method="POST"] input[name="_method"][value="DELETE"] ~ button[type="submit"]');
    deleteForms.forEach(button => {
      button.addEventListener('click', function(e) {
        e.preventDefault();
        const form = this.closest('form');
        Swal.fire({
          title: 'Apakah Anda yakin?',
          text: 'Data ini akan dihapus permanen!',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#3085d6',
          confirmButtonText: 'Ya, hapus!',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) {
            form.submit();
          }
        });
      });
    });

    // Optional: Auto-hide alerts setelah 5 detik
    setTimeout(() => {
      const alerts = document.querySelectorAll('.alert');
      alerts.forEach(alert => alert.style.transition = 'opacity 0.5s'; alert.style.opacity = '0');
      setTimeout(() => alerts.forEach(alert => alert.remove()), 500);
    }, 5000);
  });

  // Optional: AJAX untuk form submit (contoh untuk Add Service; implementasikan serupa untuk lainnya agar no-reload)
  /*
  document.querySelector('#modalAddService form').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    fetch(this.action, {
      method: 'POST',
      body: formData,
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        Swal.fire('Sukses!', data.message, 'success');
        location.reload(); // Atau update tabel tanpa reload
      } else {
        Swal.fire('Error!', data.message, 'error');
      }
    }).catch(error => Swal.fire('Error!', 'Terjadi kesalahan.', 'error'));
  });
  */
</script>

</body>
</html>