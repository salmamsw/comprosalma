<!DOCTYPE html>
<html lang="en">
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>DigiSparks | Testimonials</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">

  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">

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

    /* Styling for table */
    .table th,
    .table td {
      vertical-align: middle;
      padding: 1rem 0.75rem; /* Memberi jarak lebih lega */
      font-size: 0.95rem; /* Ukuran font standar AdminLTE */
      line-height: 1.5;
    }

    .table th {
      font-weight: 600;
      font-size: 0.95rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: #495057;
    }

    .table img.avatar {
      width: 45px;
      height: 45px;
      border-radius: 50%;
      object-fit: cover;
      border: 1px solid #ddd;
    }

    .rating-stars i {
      font-size: 18px;
      margin-right: 2px;
    }

    .action-buttons .btn {
      padding: 0.35rem 0.6rem;
      font-size: 0.875rem;
      margin: 0 2px;
    }

    /* Make quote column wrap properly */
    .quote-column {
  max-width: 300px;
  word-wrap: break-word;
  white-space: normal;
  font-size: 1.15rem;
  color: #212529;
    }

    /* Slightly increase row height for readability */
    .table tbody tr {
      height: auto;
    }

    /* Optional: Add hover effect for rows */
    .table tbody tr:hover {
      background-color: #f8f9fa;
    }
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
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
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
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
              <i class="nav-icon fas fa-home"></i>
              <p>Home</p>
            </a>
          </li>

          <li class="nav-header">CONTENT MANAGEMENT</li>

          <li class="nav-item">
            <a href="{{ route('admin.profile.index') }}" class="nav-link {{ request()->is('admin/profile*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-user"></i>
              <p>Profile</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->is('admin/services*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-concierge-bell"></i>
              <p>Services</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('admin.reasons.index') }}" class="nav-link {{ request()->is('admin/reasons*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-question-circle"></i>
              <p>Reasons</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('admin.testimonials.index') }}" class="nav-link active">
              <i class="nav-icon fas fa-comments"></i>
              <p>Testimonials</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('admin.faq.index') }}" class="nav-link {{ request()->is('admin/faq*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-question"></i>
              <p>FAQ</p>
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
              <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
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
                <h3 class="card-title">Testimonials List</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-add-testimonial">
                    Add New Testimonial
                  </button>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-striped table-hover">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>position</th>
                        <th>Testimonials</th>
                        <th>Rating</th>
                        <th>Image</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody id="testimonialsContainer">
                      @forelse($testimonials as $index => $testimonial)
                      <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $testimonial->name }}</strong></td>
                        <td>{{ $testimonial->title }}</td>
                        <td class="quote-column">
                          <span>"{{ Str::limit($testimonial->quote, 120, '...') }}"</span>
                        </td>
                        <td>
                          <div class="rating-stars">
                            @for($i = 1; $i <= 5; $i++)
                              @if($i <= $testimonial->rating)
                                <i class="fas fa-star text-warning"></i>
                              @else
                                <i class="far fa-star text-secondary"></i>
                              @endif
                            @endfor
                          </div>
                        </td>
                        <td>
                          <img src="{{ asset('adminlte/images/' . $testimonial->image) }}" 
                               alt="{{ $testimonial->name }}" 
                               class="avatar" 
                               onerror="this.src='{{ asset('adminlte/images/default-avatar.png') }}'">
                        </td>
                        <td class="action-buttons">
                          <button type="button" class="btn btn-warning btn-sm" 
                                  data-toggle="modal" 
                                  data-target="#modal-edit-testimonial" 
                                  onclick="editTestimonial({{ $testimonial->id }}, '{{ addslashes($testimonial->name) }}', '{{ addslashes($testimonial->title) }}', '{{ addslashes($testimonial->quote) }}', '{{ $testimonial->image }}', {{ $testimonial->rating }})">
                            <i class="fas fa-edit"></i> Edit
                          </button>
                          <button type="button" class="btn btn-danger btn-sm" 
                                  onclick="deleteTestimonial({{ $testimonial->id }})">
                            <i class="fas fa-trash"></i> Delete
                          </button>
                        </td>
                      </tr>
                      @empty
                      <tr>
                        <td colspan="7" class="text-center">No testimonials found.</td>
                      </tr>
                      @endforelse
                    </tbody>
                  </table>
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
            <form id="form-add-testimonial" method="POST" action="{{ route('admin.testimonials.store') }}" enctype="multipart/form-data">
              @csrf
              <div class="form-group">
                <label>Client Name</label>
                <input type="text" class="form-control" name="name" placeholder="Enter client's full name" required>
              </div>
              <div class="form-group">
                <label>Client Title/Company</label>
                <input type="text" class="form-control" name="title" placeholder="e.g., CEO, Company A" required>
              </div>
              <div class="form-group">
                <label>Testimonial</label>
                <textarea class="form-control" name="quote" rows="3" placeholder="Enter the testimonial quote" required></textarea>
              </div>
              <div class="form-group">
                <label>Upload Client Photo</label>
                <input type="file" class="form-control" name="image" accept="image/*" required>
                <small class="form-text text-muted">Image is required.</small>
              </div>
              <div class="form-group">
                <label>Rating (Stars)</label>
                <input type="number" class="form-control" name="rating" min="1" max="5" value="5" required>
              </div>
              <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save Testimonial</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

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
            <form id="form-edit-testimonial">
              <input type="hidden" name="id" id="edit_testimonial_id">
              <div class="form-group">
                <label>Client Name</label>
                <input type="text" class="form-control" name="name" id="edit_testimonial_name" required>
              </div>
              <div class="form-group">
                <label>Client Title/Company</label>
                <input type="text" class="form-control" name="title" id="edit_testimonial_title" required>
              </div>
              <div class="form-group">
                <label>Testimonial</label>
                <textarea class="form-control" name="quote" id="edit_testimonial_quote" rows="3" required></textarea>
              </div>
              <div class="form-group">
                <label>Upload Client Photo</label>
                <div class="input-group">
                  <div class="custom-file">
                    <input type="file" class="custom-file-input" id="editTestimonialImage" accept="image/*">
                    <label class="custom-file-label" for="editTestimonialImage">Choose new file (optional)</label>
                  </div>
                </div>
                <small class="form-text text-muted">Leave blank if you don't want to change the image.</small>
                <div class="mt-2">
                  <img id="currentImagePreview" src="" alt="Current Image" style="max-width: 100px; display: none;">
                </div>
              </div>
              <div class="form-group">
                <label>Rating (Stars)</label>
                <div class="rating-input d-flex" id="editRating">
                  <span class="star" data-value="1"><i class="far fa-star"></i></span>
                  <span class="star" data-value="2"><i class="far fa-star"></i></span>
                  <span class="star" data-value="3"><i class="far fa-star"></i></span>
                  <span class="star" data-value="4"><i class="far fa-star"></i></span>
                  <span class="star" data-value="5"><i class="far fa-star"></i></span>
                  <input type="hidden" name="rating" id="edit_testimonial_rating" value="5">
                </div>
              </div>
            </form>
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" onclick="saveTestimonial('edit')">
              Update Testimonial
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
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

<script>
// Fungsi untuk edit testimonial
function editTestimonial(id, name, title, quote, image, rating) {
  $('#edit_testimonial_id').val(id);
  $('#edit_testimonial_name').val(name);
  $('#edit_testimonial_title').val(title);
  $('#edit_testimonial_quote').val(quote);
  $('#edit_testimonial_rating').val(rating);

  // Set current image
  const imagePreview = document.getElementById('currentImagePreview');
  if (image) {
    imagePreview.src = '{{ asset('adminlte/images/') }}/' + image;
    imagePreview.style.display = 'block';
  } else {
    imagePreview.style.display = 'none';
  }

  // Set stars
  const stars = document.querySelectorAll('#editRating .star');
  stars.forEach(star => {
    const value = parseInt(star.dataset.value);
    star.querySelector('i').className = value <= rating ? 'fas fa-star' : 'far fa-star';
  });
}

// Fungsi untuk delete testimonial
function deleteTestimonial(id) {
  if (confirm('Are you sure you want to delete this testimonial?')) {
    fetch(`{{ route('admin.testimonials.destroy', ['testimonial' => ':id']) }}`.replace(':id', id), {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('Testimonial deleted successfully!');
        location.reload();
      } else {
        alert('Error: ' + (data.message || 'Delete failed'));
      }
    })
    .catch(error => {
      console.error('Delete error:', error);
      alert('An error occurred while deleting testimonial.');
    });
  }
}

// Fungsi untuk save testimonial
function saveTestimonial(mode) {
  if (mode === 'add') {
    const form = document.getElementById('form-add-testimonial');
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    form.submit(); // Biarkan form submit biasa

  } else if (mode === 'edit') {
    const form = document.getElementById('form-edit-testimonial');
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    const id = document.getElementById('edit_testimonial_id').value;
    const name = document.getElementById('edit_testimonial_name').value;
    const title = document.getElementById('edit_testimonial_title').value;
    const quote = document.getElementById('edit_testimonial_quote').value;
    const rating = document.getElementById('edit_testimonial_rating').value;
    const imageInput = document.getElementById('editTestimonialImage');

    const formData = new FormData();
    formData.append('name', name);
    formData.append('title', title);
    formData.append('quote', quote);
    formData.append('rating', rating);
    formData.append('_method', 'PUT');
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

    if (imageInput.files.length > 0) {
      formData.append('image', imageInput.files[0]);
    }

    fetch(`{{ route('admin.testimonials.update', ['testimonial' => ':id']) }}`.replace(':id', id), {
      method: 'POST',
      body: formData,
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('Testimonial updated successfully!');
        $('#modal-edit-testimonial').modal('hide');
        location.reload();
      } else {
        alert('Error: ' + (data.message || 'Update failed'));
      }
    })
    .catch(error => {
      console.error('Update error:', error);
      alert('An error occurred while updating testimonial.');
    });
  }
}

// Initialize star rating functionality
function initStarRating() {
  const addStars = document.querySelectorAll('#modal-add-testimonial .star');
  if (addStars.length > 0) {
    addStars.forEach(star => {
      star.addEventListener('click', function() {
        const value = parseInt(this.dataset.value);
        const stars = this.parentElement.querySelectorAll('.star');
        stars.forEach(s => {
          const starValue = parseInt(s.dataset.value);
          s.querySelector('i').className = starValue <= value ? 'fas fa-star' : 'far fa-star';
        });
        this.parentElement.querySelector('input[name="rating"]').value = value;
      });
    });
  }

  const editStars = document.querySelectorAll('#modal-edit-testimonial .star');
  if (editStars.length > 0) {
    editStars.forEach(star => {
      star.addEventListener('click', function() {
        const value = parseInt(this.dataset.value);
        const stars = this.parentElement.querySelectorAll('.star');
        stars.forEach(s => {
          const starValue = parseInt(s.dataset.value);
          s.querySelector('i').className = starValue <= value ? 'fas fa-star' : 'far fa-star';
        });
        this.parentElement.querySelector('input[name="rating"]').value = value;
      });
    });
  }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
  console.log("Page loaded. Initializing...");

  // Cek jQuery dan Bootstrap
  if (typeof $ === 'undefined') {
    console.error('jQuery is not loaded!');
    alert('jQuery is not loaded. Please check your script tags.');
    return;
  }

  if (typeof $.fn.modal === 'undefined') {
    console.error('Bootstrap Modal is not loaded!');
    alert('Bootstrap Modal is not loaded. Please check your script tags.');
    return;
  }

  initStarRating();

  // Handle file input labels
  if (typeof $ !== 'undefined') {
    $('.custom-file-input').on('change', function() {
      let fileName = $(this).val().split('\\').pop();
      $(this).siblings('.custom-file-label').addClass("selected").html(fileName);
    });

    // Reset modals
    $('#modal-add-testimonial').on('hidden.bs.modal', function () {
      document.getElementById('form-add-testimonial').reset();
      document.querySelector('[name="id"]').value = '';
      document.querySelector('#addTestimonialImage + .custom-file-label').textContent = 'Choose file';
      const stars = document.querySelectorAll('#modal-add-testimonial .star');
      stars.forEach(star => {
        star.querySelector('i').className = 'far fa-star';
      });
      stars.forEach(star => {
        if (parseInt(star.dataset.value) <= 5) {
          star.querySelector('i').className = 'fas fa-star';
        }
      });
      document.querySelector('[name="rating"]').value = '5';
    });
  } else {
    console.warn('jQuery not available for file input handling.');
  }
});
</script>

</body>
</html>