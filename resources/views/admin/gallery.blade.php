<!DOCTYPE html>
<html lang="en">
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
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
      aspect-ratio: 3 / 2;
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
        <a href="{{ route('admin.dashboard') }}" class="nav-link">Home</a>
      </li>
    </ul>
  </nav>

  <!-- Sidebar -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('admin.dashboard') }}" class="brand-link">
     <img src="https://adminlte.io/themes/v3/dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">AdminLTE 3</span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{ asset('adminlte/images/logo DigiSpraks.jpg') }}" class="img-circle elevation-2" alt="DigiSparks Logo">
        </div>
        <div class="info">
          <a href="#" class="d-block">DigiSparks</a>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
          <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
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
            <a href="{{ route('admin.gallery.index') }}" class="nav-link {{ request()->is('admin/gallery*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-images"></i>
              <p>Gallery</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.reasons.index') }}" class="nav-link {{ request()->is('admin/reasons*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-question-circle"></i>
              <p>Reasons</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.testimonials.index') }}" class="nav-link {{ request()->is('admin/testimonials*') ? 'active' : '' }}">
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
              <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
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
                @foreach($galleries as $gallery)
                <div class="gallery-item" data-id="{{ $gallery->id }}">
                  <img class="gallery-image" 
                       src="{{ asset('adminlte/images/' . $gallery->image) }}" 
                       alt="{{ $gallery->image_alt }}" 
                       onclick="openLightbox(this.src, '{{ $gallery->image_alt }}')">
                  <div class="gallery-info">
                    <h5>{{ $gallery->image_alt }}</h5>
                    <p>{{ $gallery->description }}</p>
                    <div class="gallery-actions">
                      <button type="button" class="btn btn-edit btn-sm" 
                              data-toggle="modal" 
                              data-target="#modal-edit-photo" 
                              onclick="editPhoto({{ $gallery->id }}, '{{ addslashes($gallery->image_alt) }}', '{{ addslashes($gallery->description) }}', '{{ $gallery->image }}')">
                        <i class="fas fa-edit"></i> Edit
                      </button>
                      <button type="button" class="btn btn-delete btn-sm" 
                              onclick="deletePhoto({{ $gallery->id }})">
                        <i class="fas fa-trash"></i> Delete
                      </button>
                    </div>
                  </div>
                </div>
                @endforeach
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
            <label>Judul (image_alt)</label>
            <input type="text" class="form-control" name="image_alt" id="edit_photo_image_alt" required>
          </div>
          <div class="form-group">
            <label>Deskripsi</label>
            <textarea class="form-control" name="description" id="edit_photo_description" rows="3" required></textarea>
          </div>
          <div class="form-group">
            <label>URL Gambar</label>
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

<!-- Scripts - PERBAIKAN: Hapus spasi di akhir URL -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
$(document).ready(function() {
    console.log('Gallery scripts loaded and ready.');

    // Lightbox Functions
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

    window.openLightbox = openLightbox;
    window.closeLightbox = closeLightbox;

 window.editPhoto = function(id, image_alt, description, image) {
  $('#edit_photo_id').val(id);
  $('#edit_photo_image_alt').val(image_alt);
  $('#edit_photo_description').val(description);
  $('#edit_photo_image').val(image);
  $('#modal-edit-photo').modal('show');
};

window.deletePhoto = function(id) {
  if (!confirm('Yakin ingin menghapus foto ini?')) return;

  $.ajax({
    url: '/admin/gallery/' + id,
    type: 'DELETE',
    data: {
      _token: $('meta[name="csrf-token"]').attr('content')
    },
    success: function(response) {
      if (response.success) {
        $('.gallery-item[data-id="' + id + '"]').fadeOut(300, function() {
          $(this).remove();
        });
        alert('Foto berhasil dihapus!');
      }
    },
    error: function(xhr) {
      alert('Gagal menghapus foto.');
      console.error(xhr.responseText);
    }
  });
};

window.savePhoto = function(type) {
  let url, method, formData;

  if (type === 'add') {
    let image_alt = $('#form-add-photo [name="image_alt"]').val();
    let description = $('#form-add-photo [name="description"]').val();
    let image = $('#form-add-photo [name="image"]').val();

    url = '/admin/gallery';
    method = 'POST';
    formData = {
      _token: $('meta[name="csrf-token"]').attr('content'),
      image_alt: image_alt,
      description: description,
      image: image
    };
  } else {
    let id = $('#edit_photo_id').val();
    let image_alt = $('#edit_photo_image_alt').val();
    let description = $('#edit_photo_description').val();
    let image = $('#edit_photo_image').val();

    url = '/admin/gallery/' + id;
    method = 'POST';
    formData = {
      _token: $('meta[name="csrf-token"]').attr('content'),
      _method: 'PUT',
      image_alt: image_alt,
      description: description,
      image: image
    };
  }

  $.ajax({
    url: url,
    type: method,
    data: formData,
    success: function(response) {
      if (response.success) {
        alert('Berhasil disimpan!');
        location.reload();
      }
    },
    error: function(xhr) {
      alert('Gagal menyimpan data.');
      console.error(xhr.responseText);
    }
  });
};

    // Global CSRF Token Setup for AJAX
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
});
</script>
</body>
</html>