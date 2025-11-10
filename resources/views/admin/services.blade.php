<!DOCTYPE html>
<html lang="en">
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>DigiSparks | Services</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">

  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">

  <style>
    .content-wrapper { padding-bottom: 30px; }
    .card { margin-bottom: 25px; }
    .card-header { padding: 15px 20px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 15px; }
    .card-title { margin: 0; }
    .card-tools { display: flex; flex-wrap: wrap; align-items: center; gap: 15px; margin-left: auto; }
    .card-body { padding: 20px; }
    .modal-content { border-radius: 8px; }
    .modal-body { padding: 25px; }
    .modal-footer { padding: 20px; }
    .form-group { margin-bottom: 20px; }
    .btn-sm { margin-right: 5px; }
    .action-buttons { white-space: nowrap; display: flex; gap: 8px; }
    .search-container { min-width: 220px; }
    @media (max-width: 768px) {
      .card-header { flex-direction: column; align-items: stretch; }
      .card-tools { width: 100%; justify-content: flex-end; margin-left: 0; }
      .search-container { width: 100%; max-width: 220px; }
      .description { text-align: center; }
    }
    .nav-link .nav-icon { transition: none !important; }
    .nav-link:hover .nav-icon { color: inherit !important; }
    .nav-treeview { display: block !important; }
  </style>
</head>
<body class="hold-transition sidebar-mini">
@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
@endif
@if($errors->any())
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <ul class="mb-0">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
@endif
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button">
          <i class="fas fa-bars"></i>
        </a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="{{ route('admin.dashboard') }}" class="nav-link">Home</a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('admin.dashboard') }}" class="brand-link">
      <img src="https://adminlte.io/themes/v3/dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">AdminLTE 3</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{ asset('adminlte/images/logo DigiSpraks.jpg') }}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">DigiSparks</a>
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
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-4">
          <div class="col-sm-6">
            <h1 class="m-0">Services</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
              <li class="breadcrumb-item active">Services</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <!-- Card Services -->
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Service List</h3>
                <div class="card-tools">
                  <!-- Search -->
                  <div class="search-container">
                    <div class="input-group input-group-sm">
                      <input type="text" name="table_search" class="form-control" placeholder="Search services..." id="searchInput">
                      <div class="input-group-append">
                        <button type="button" class="btn btn-default">
                          <i class="fas fa-search"></i>
                        </button>
                      </div>
                    </div>
                  </div>

                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>

                  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-add-service">
                    <i class="fas fa-plus mr-1"></i> Add New Services
                  </button>
                </div>
              </div>
              <!-- /.card-header -->

              <div class="card-body p-0">
                <div class="table-responsive">
                  <table class="table table-striped table-hover" id="servicesTable">
                    <thead class="bg-light">
                      <tr>
                        <th style="width: 50px" class="text-center">No</th>
                        <th>Service Name</th>
                        <th>Description</th>
                        <th style="width: 100px" class="text-center">Icon</th>
                        <th style="width: 180px" class="text-center">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($services as $index => $service)
                      <tr>
                        <td class="text-center align-middle">{{ $service['id'] }}</td>
                        <td class="align-middle">{{ $service['name'] }}</td>
                        <td class="align-middle">{{ $service['description'] }}</td>
                        <td class="text-center align-middle"><i class="{{ $service['icon'] }} fa-lg text-primary"></i></td>
                        <td class="text-center align-middle">
                          <div class="action-buttons">
                            <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modal-edit-service" onclick="editService({{ $service['id'] }}, '{{ addslashes($service['name']) }}', '{{ addslashes($service['description']) }}', '{{ $service['icon'] }}')">
                              <i class="fas fa-edit"></i> Edit
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteService({{ $service['id'] }})">
                              <i class="fas fa-trash"></i> Delete
                            </button>
                          </div>
                        </td>
                      </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>
      </div>
    </div>
    <!-- /.content -->

    <!-- Modal Add Service -->
    <div class="modal fade" id="modal-add-service">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-primary">
            <h4 class="modal-title">Add New Service</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form id="form-add-service" method="POST" action="{{ route('admin.services.store') }}">
              @csrf
              <div class="form-group">
                <label for="serviceName">Service Name</label>
                <input type="text" class="form-control" id="serviceName" name="name" placeholder="Enter service name" required>
              </div>
              <div class="form-group">
                <label for="serviceDescription">Description</label>
                <textarea class="form-control" id="serviceDescription" name="description" rows="4" placeholder="Enter description" required></textarea>
              </div>
              <div class="form-group">
                <label for="servicePrice">Price</label>
                <input type="number" class="form-control" id="servicePrice" name="price" placeholder="Enter price" min="0">
              </div>
              <div class="form-group">
                <label for="serviceIcon">Icon Class (e.g., fas fa-code)</label>
                <input type="text" class="form-control" id="serviceIcon" name="icon" placeholder="Enter Font Awesome icon class" required>
              </div>
              <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">
                  <i class="fas fa-save mr-1"></i> Save Service
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Edit Service -->
    <div class="modal fade" id="modal-edit-service">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-warning">
            <h4 class="modal-title">Edit Service</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form id="form-edit-service">
              <input type="hidden" name="service_id" id="edit_service_id">
              <div class="form-group">
                <label for="editServiceName">Service Name</label>
                <input type="text" class="form-control" id="editServiceName" name="service_name" required>
              </div>
              <div class="form-group">
                <label for="editServiceDescription">Description</label>
                <textarea class="form-control" id="editServiceDescription" name="description" rows="4" required></textarea>
              </div>
              <div class="form-group">
                <label for="editServiceIcon">Icon Class</label>
                <input type="text" class="form-control" id="editServiceIcon" name="icon_class" required>
              </div>
            </form>
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-warning" onclick="saveService('edit')">
              <i class="fas fa-sync mr-1"></i> Update Service
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark"></aside>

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
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

<script>
$(document).ready(function() {
  $("#searchInput").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#servicesTable tbody tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});

function editService(id, name, description, icon) {
  $('#edit_service_id').val(id);
  $('#editServiceName').val(name);
  $('#editServiceDescription').val(description);
  $('#editServiceIcon').val(icon);
}

function deleteService(id) {
  if (confirm('Are you sure you want to delete this service?')) {
    fetch(`{{ route('admin.services.destroy', ['service' => ':id']) }}`.replace(':id', id), {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('Service deleted successfully!');
        location.reload();
      } else {
        alert('Error: ' + (data.message || 'Unknown error'));
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('An error occurred while deleting the service.');
    });
  }
}

function saveService(mode) {
  if (mode === 'add') {
    document.getElementById('form-add-service').submit();
  } else if (mode === 'edit') {
    const form = document.getElementById('form-edit-service');
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    const id = document.getElementById('edit_service_id').value;
    const name = document.getElementById('editServiceName').value;
    const description = document.getElementById('editServiceDescription').value;
    const icon = document.getElementById('editServiceIcon').value;

    fetch(`{{ route('admin.services.update', ['service' => ':id']) }}`.replace(':id', id), {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      },
      body: JSON.stringify({
        name: name,
        description: description,
        icon: icon
      })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('Service updated successfully!');
        // Tutup modal dengan fallback
        try {
          $('#modal-edit-service').modal('hide');
        } catch (e) {
          // Fallback manual
          document.getElementById('modal-edit-service').classList.remove('show');
          document.body.classList.remove('modal-open');
          const backdrop = document.querySelector('.modal-backdrop');
          if (backdrop) backdrop.remove();
        }
        // Reload setelah delay kecil
        setTimeout(() => {
          location.reload();
        }, 300);
      } else {
        alert('Error: ' + (data.message || 'Unknown error'));
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('An error occurred while updating the service.');
    });
  }
}
</script>
</body>
</html>