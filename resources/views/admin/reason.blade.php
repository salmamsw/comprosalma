<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>DigiSparks | Reasons</title>

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

  <!-- AdminLTE -->
  <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">

  <!-- Custom Styling for Table View -->
  <style>
    /* -------- Custom Styling for "Why Choose DigiSparks?" -------- */
    .body-dark {
      background-color: #1a2530;
      color: #fff;
      font-family: 'Source Sans Pro', sans-serif;
    }

    /* Styling for table */
    .table th,
    .table td {
      vertical-align: middle;
      padding: 1rem 0.75rem;
      font-size: 0.95rem;
      line-height: 1.5;
    }

    .table th {
      font-weight: 600;
      font-size: 0.95rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: #495057;
      background-color: #f8f9fa;
    }

    .table img.icon-preview {
      width: 30px;
      height: 30px;
      border-radius: 4px;
      object-fit: contain;
      background: #f0f0f0;
      padding: 4px;
    }

    .action-buttons .btn {
      padding: 0.35rem 0.6rem;
      font-size: 0.875rem;
      margin: 0 2px;
    }

    .description-column {
      max-width: 300px;
      word-wrap: break-word;
      white-space: normal;
    }

    .icon-column {
      text-align: center;
    }

    .order-column {
      text-align: center;
      width: 80px;
    }

    /* Hover effect for rows */
    .table tbody tr:hover {
      background-color: #f8f9fa;
    }

    /* Flash Messages Styling */
    .alert {
      margin-bottom: 20px;
      border-radius: 8px;
    }

    /* Modal Form Groups */
    .form-group {
      margin-bottom: 15px;
    }
    .form-group label {
      font-weight: 600;
      color: #333;
    }

    /* Card Header Buttons */
    .card-header .btn {
      margin-left: auto;
    }

    @media(max-width:768px){
      .table th, .table td {
        padding: 0.75rem 0.5rem;
        font-size: 0.875rem;
      }
      .description-column {
        max-width: 200px;
      }
      .action-buttons .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.8rem;
      }
    }
  </style>
</head>
<body class="hold-transition sidebar-mini body-dark">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Sidebar -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('admin.dashboard') }}" class="brand-link">
      <img src="https://adminlte.io/themes/v3/dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">AdminLTE 3</span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{ asset('adminlte/images/logo-digisparks.jpg') }}" class="img-circle elevation-2" alt="Logo DigiSparks">
        </div>
        <div class="info">
          <a href="#" class="d-block">DigiSparks</a>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
          <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active':'' }}">
              <i class="nav-icon fas fa-home"></i><p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.profile.index') }}" class="nav-link {{ request()->is('admin/profile*')?'active':'' }}">
              <i class="nav-icon fas fa-user"></i><p>Profile</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->is('admin/services*')?'active':'' }}">
              <i class="nav-icon fas fa-concierge-bell"></i><p>Services</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.gallery.index') }}" class="nav-link {{ request()->is('admin/gallery*')?'active':'' }}">
              <i class="nav-icon fas fa-images"></i><p>Gallery</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.reasons.index') }}" class="nav-link active">
              <i class="nav-icon fas fa-lightbulb"></i><p>Reasons</p>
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

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Reasons</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
              <li class="breadcrumb-item active">Reasons</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Flash Messages -->
    @if (session('success'))
      <div class="container-fluid">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('success') }}
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
      </div>
    @endif
    @if (session('error'))
      <div class="container-fluid">
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          {{ session('error') }}
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
      </div>
    @endif

    <!-- Hero Section -->
    <div class="reason-header">
      <h1>Kami Bukan Sekedar Agency</h1>
      <p>Kami adalah mitra strategis yang berkomitmen mendorong pertumbuhan bisnis Anda — bukan sekadar menjual layanan.</p>
    </div>

    <!-- Reasons List as Table -->
    <div class="content">
      <div class="container-fluid">
        <div class="card">
          <div class="card-header d-flex align-items-center">
            <h3 class="card-title"><i class="fas fa-question-circle mr-2"></i>Why Choose DigiSparks?</h3>
            <button type="button" class="btn btn-primary btn-sm ml-auto" data-toggle="modal" data-target="#modal-add-reason">
              <i class="fas fa-plus mr-1"></i> Add New Reason
            </button>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-striped table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Icon</th>
                    <th>Order</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody id="reasonsContainer">
                  @forelse($reasons as $index => $reason)
                  <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $reason->title }}</strong></td>
                    <td class="description-column">{{ Str::limit($reason->description, 80, '...') }}</td>
                    <td class="icon-column">
                      <i class="{{ $reason->icon ?? 'fas fa-check-circle' }}" style="font-size: 1.2rem; color: #4da6ff;"></i>
                    </td>
                    <td class="order-column">{{ $reason->order ?? 0 }}</td>
                    <td class="action-buttons">
                      <button type="button" class="btn btn-warning btn-sm" 
                              data-toggle="modal" 
                              data-target="#modal-edit-reason" 
                              onclick="editReason({{ $reason->id }}, '{{ addslashes($reason->title) }}', '{{ addslashes($reason->description) }}', '{{ $reason->icon }}', {{ $reason->order ?? 0 }})">
                        <i class="fas fa-edit"></i> Edit
                      </button>
                      <button type="button" class="btn btn-danger btn-sm" 
                              onclick="deleteReason({{ $reason->id }})">
                        <i class="fas fa-trash"></i> Delete
                      </button>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="6" class="text-center">No reasons found. Please add one!</td>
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
    <div class="modal fade" id="modal-add-reason">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Add New Reason</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form id="form-add-reason" method="POST" action="{{ route('admin.reasons.store') }}">
              @csrf
              <div class="form-group">
                <label>Title</label>
                <input type="text" class="form-control" name="title" placeholder="Enter reason title" required>
              </div>
              <div class="form-group">
                <label>Description</label>
                <textarea class="form-control" name="description" rows="3" placeholder="Enter detailed description" required></textarea>
              </div>
              <div class="form-group">
                <label>Icon Class (e.g., fas fa-chart-line)</label>
                <input type="text" class="form-control" name="icon" placeholder="fas fa-lightbulb" value="fas fa-check-circle" required>
                <small class="form-text text-muted">Use Font Awesome icon class. <a href="https://fontawesome.com/v5/search" target="_blank">Browse icons</a></small>
              </div>
              <div class="form-group">
                <label>Order (Priority)</label>
                <input type="number" class="form-control" name="order" min="1" value="1" required>
              </div>
              <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save Reason</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Edit Reason -->
    <div class="modal fade" id="modal-edit-reason">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Edit Reason</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form id="form-edit-reason">
              <input type="hidden" name="id" id="edit_reason_id">
              <div class="form-group">
                <label>Title</label>
                <input type="text" class="form-control" name="title" id="edit_reason_title" required>
              </div>
              <div class="form-group">
                <label>Description</label>
                <textarea class="form-control" name="description" id="edit_reason_description" rows="3" required></textarea>
              </div>
              <div class="form-group">
                <label>Icon Class</label>
                <input type="text" class="form-control" name="icon" id="edit_reason_icon" required>
                <small class="form-text text-muted">Example: fas fa-chart-line</small>
              </div>
              <div class="form-group">
                <label>Order</label>
                <input type="number" class="form-control" name="order" id="edit_reason_order" min="1" required>
              </div>
            </form>
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" onclick="saveReason('edit')">
              Update Reason
            </button>
          </div>
        </div>
      </div>
    </div>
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
<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.js') }}"></script>

<script>
// Fungsi untuk edit reason
function editReason(id, title, description, icon, order) {
  $('#edit_reason_id').val(id);
  $('#edit_reason_title').val(title);
  $('#edit_reason_description').val(description);
  $('#edit_reason_icon').val(icon);
  $('#edit_reason_order').val(order);
}

// Fungsi untuk delete reason
function deleteReason(id) {
  if (confirm('Are you sure you want to delete this reason?')) {
    alert('Reason with ID ' + id + ' has been deleted!');
    location.reload();
  }
}

// Fungsi untuk save reason
function saveReason(mode) {
  if (mode === 'add') {
    const form = document.getElementById('form-add-reason');
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    const newReason = {
      title: form.querySelector('[name="title"]').value.trim(),
      description: form.querySelector('[name="description"]').value.trim(),
      icon: form.querySelector('[name="icon"]').value.trim(),
      order: parseInt(form.querySelector('[name="order"]').value) || 1
    };

    alert('New reason added!');
    $('#modal-add-reason').modal('hide');
    form.reset();
    location.reload();

  } else if (mode === 'edit') {
    const form = document.getElementById('form-edit-reason');
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    const id = document.getElementById('edit_reason_id').value;
    
    alert('Reason updated!');
    $('#modal-edit-reason').modal('hide');
    location.reload();
  }
}
</script>

</body>
</html>