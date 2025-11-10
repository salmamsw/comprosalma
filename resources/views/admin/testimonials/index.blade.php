<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>DigiSparks | Testimonials</title>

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
  <a href="dashboard.html" class="brand-link">
      <img src="https://adminlte.io/themes/v3/dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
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
        <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
          <li class="nav-item">
            <a href="/admin/dashboard" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
              <i class="nav-icon fas fa-home"></i>
              <p>Home</p>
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
              <p>Reasons</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="/admin/testimonials" class="nav-link active">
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
                <h3 class="card-title">Testimonials List</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-add-testimonial">
                    Add New Testimonial
                  </button>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="row" id="testimonialsContainer">
                  <!-- Testimonials will be rendered here by JavaScript -->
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
            <form id="form-add-testimonial">
              <input type="hidden" name="id">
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
                <div class="input-group">
                  <div class="custom-file">
                    <input type="file" class="custom-file-input" id="addTestimonialImage" accept="image/*">
                    <label class="custom-file-label" for="addTestimonialImage">Choose file</label>
                  </div>
                </div>
                <small class="form-text text-muted">If no image selected, default avatar will be used.</small>
              </div>
              <div class="form-group">
                <label>Rating (Stars)</label>
                <div class="rating-input d-flex">
                  <span class="star" data-value="1"><i class="far fa-star"></i></span>
                  <span class="star" data-value="2"><i class="far fa-star"></i></span>
                  <span class="star" data-value="3"><i class="far fa-star"></i></span>
                  <span class="star" data-value="4"><i class="far fa-star"></i></span>
                  <span class="star" data-value="5"><i class="far fa-star"></i></span>
                  <input type="hidden" name="rating" value="5">
                </div>
              </div>
            </form>
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" onclick="saveTestimonial()">Save Testimonial</button>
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
            <form id="form-edit-testimonial">
              <input type="hidden" name="id">
              <div class="form-group">
                <label>Client Name</label>
                <input type="text" class="form-control" name="name" required>
              </div>
              <div class="form-group">
                <label>Client Title/Company</label>
                <input type="text" class="form-control" name="title" required>
              </div>
              <div class="form-group">
                <label>Testimonial</label>
                <textarea class="form-control" name="quote" rows="3" required></textarea>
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
                  <input type="hidden" name="rating" value="5">
                </div>
              </div>
            </form>
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" onclick="updateTestimonial()">Update Testimonial</button>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
<script src="/adminlte/dist/js/adminlte.js"></script>

<script>
// Default testimonials data
const defaultTestimonials = [
  {
    id: 1,
    name: "Rina Suryani",
    title: "Marketing Director, PT Digital Growth",
    quote: "Sejak bekerja sama, traffic organik kami naik 150% dalam 6 bulan. Tim mereka responsif dan sangat strategis.",
    image: "/adminlte/images/rina.jpg",
    rating: 5
  },
  {
    id: 2,
    name: "Andi Pratama",
    title: "Founder, TokoKita.id",
    quote: "Website e-commerce yang dibangun meningkatkan konversi hingga 42%. Sekarang orderan datang tanpa promosi terus-menerus.",
    image: "/adminlte/images/pria 1.jpg",
    rating: 5
  },
  {
    id: 3,
    name: "Linda Wijaya",
    title: "Head of Sales, JasaPacking.com",
    quote: "Optimasi landing page mereka naikkan lead generation 78% dalam 3 bulan. Kami kini fokus ke closing, bukan marketing yang tidak efektif.",
    image: "/adminlte/images/linda.png",
    rating: 5
  },
  {
    id: 4,
    name: "Axel",
    title: "CEO, EduTech.id",
    quote: "SEO mereka bener-bener nendang! Keyword utama kami sekarang di halaman 1 Google — traffic naik 220% dalam 4 bulan.",
    image: "/adminlte/images/pria 2.jpg",
    rating: 5
  },
  {
    id: 5,
    name: "Harry Vaughan",
    title: "Owner, KafeKita",
    quote: "Dari nol sampai viral di Instagram — campaign influencer mereka bawa 500+ pelanggan baru dalam 2 minggu. Worth every penny!",
    image: "/adminlte/images/harry-vaughan.jpg",
    rating: 5
  },
  {
    id: 6,
    name: "Matthew",
    title: "CTO, FinansialPro",
    quote: "Tim tech mereka solid. Web app yang dibangun scalable, cepat, dan minim bug. Maintenance juga responsif — sangat direkomendasikan!",
    image: "/adminlte/images/pria 03.jpg",
    rating: 5
  }
];

// Load testimonials from localStorage or use default
let testimonials = JSON.parse(localStorage.getItem('testimonials')) || [...defaultTestimonials];

// Save to localStorage
function saveToStorage() {
  localStorage.setItem('testimonials', JSON.stringify(testimonials));
}

// Render all testimonials
function renderTestimonials() {
  const container = document.getElementById('testimonialsContainer');
  container.innerHTML = '';
  
  testimonials.forEach(testimonial => {
    const col = document.createElement('div');
    col.className = 'col-md-6 col-lg-4';
    col.innerHTML = `
      <div class="testimonial-card">
        <div class="testimonial-header">
          <img src="${testimonial.image || '/adminlte/images/default-avatar.png'}" alt="${testimonial.name}" class="avatar" onerror="this.src='/adminlte/images/default-avatar.png'">
          <div class="info">
            <h5>${testimonial.name}</h5>
            <p class="title">${testimonial.title}</p>
          </div>
        </div>
        <p class="quote">"${testimonial.quote}"</p>
        <div class="rating">
          ${'<i class="fas fa-star"></i>'.repeat(testimonial.rating)}
          ${'<i class="far fa-star"></i>'.repeat(5 - testimonial.rating)}
        </div>
        <div class="actions d-flex justify-content-between">
          <button type="button" class="btn btn-warning btn-sm" onclick="editTestimonial(${testimonial.id})">Edit</button>
          <button type="button" class="btn btn-danger btn-sm" onclick="deleteTestimonial(${testimonial.id})">Delete</button>
        </div>
      </div>
    `;
    container.appendChild(col);
  });
}

// Create or Update Testimonial
function saveTestimonial() {
  const form = document.getElementById('form-add-testimonial');
  if (!form.checkValidity()) {
    form.reportValidity();
    return;
  }

  const idInput = form.querySelector('[name="id"]');
  const id = idInput.value ? parseInt(idInput.value) : Date.now();
  const name = form.querySelector('[name="name"]').value.trim();
  const title = form.querySelector('[name="title"]').value.trim();
  const quote = form.querySelector('[name="quote"]').value.trim();
  const ratingInput = form.querySelector('[name="rating"]');
  const rating = parseInt(ratingInput.value) || 5;

  if (!name || !title || !quote) {
    alert("Please fill in all required fields!");
    return;
  }

  // Handle image upload (simulated)
  let imageUrl = "/adminlte/images/default-avatar.png";
  const fileInput = document.getElementById('addTestimonialImage');
  if (fileInput.files && fileInput.files[0]) {
    // In real app, you would upload to server
    // Here we just use a default image
    imageUrl = URL.createObjectURL(fileInput.files[0]);
  }

  const existingIndex = testimonials.findIndex(t => t.id === id);
  if (existingIndex >= 0) {
    // Update
    testimonials[existingIndex] = { 
      id, 
      name, 
      title, 
      quote, 
      image: fileInput.files && fileInput.files[0] ? imageUrl : testimonials[existingIndex].image,
      rating 
    };
  } else {
    // Create
    testimonials.push({ id, name, title, quote, image: imageUrl, rating });
  }

  saveToStorage();
  renderTestimonials();
  $('#modal-add-testimonial').modal('hide');
  form.reset();
  idInput.value = '';
  fileInput.value = '';
  document.querySelector('#addTestimonialImage + .custom-file-label').textContent = 'Choose file';
  
  // Reset stars
  document.querySelectorAll('#modal-add-testimonial .star').forEach(star => {
    star.querySelector('i').className = 'far fa-star';
  });
  document.querySelectorAll('#modal-add-testimonial .star').forEach(star => {
    if (parseInt(star.dataset.value) <= 5) {
      star.querySelector('i').className = 'fas fa-star';
    }
  });
}

// Edit Testimonial
function editTestimonial(id) {
  const testimonial = testimonials.find(t => t.id === id);
  if (!testimonial) return;

  const form = document.getElementById('form-edit-testimonial');
  form.querySelector('[name="id"]').value = testimonial.id;
  form.querySelector('[name="name"]').value = testimonial.name;
  form.querySelector('[name="title"]').value = testimonial.title;
  form.querySelector('[name="quote"]').value = testimonial.quote;
  form.querySelector('[name="rating"]').value = testimonial.rating;

  // Set current image
  const imagePreview = document.getElementById('currentImagePreview');
  if (testimonial.image) {
    imagePreview.src = testimonial.image;
    imagePreview.style.display = 'block';
  } else {
    imagePreview.style.display = 'none';
  }

  // Set stars
  const stars = document.querySelectorAll('#editRating .star');
  stars.forEach(star => {
    const value = parseInt(star.dataset.value);
    star.querySelector('i').className = value <= testimonial.rating ? 'fas fa-star' : 'far fa-star';
  });

  $('#modal-edit-testimonial').modal('show');
}

// Update Testimonial
function updateTestimonial() {
  const form = document.getElementById('form-edit-testimonial');
  if (!form.checkValidity()) {
    form.reportValidity();
    return;
  }

  const id = parseInt(form.querySelector('[name="id"]').value);
  const name = form.querySelector('[name="name"]').value.trim();
  const title = form.querySelector('[name="title"]').value.trim();
  const quote = form.querySelector('[name="quote"]').value.trim();
  const rating = parseInt(form.querySelector('[name="rating"]').value) || 5;

  if (!name || !title || !quote) {
    alert("Please fill in all required fields!");
    return;
  }

  // Handle image upload
  let imageUrl = testimonials.find(t => t.id === id)?.image || "/adminlte/images/default-avatar.png";
  const fileInput = document.getElementById('editTestimonialImage');
  if (fileInput.files && fileInput.files[0]) {
    imageUrl = URL.createObjectURL(fileInput.files[0]);
  }

  const existingIndex = testimonials.findIndex(t => t.id === id);
  if (existingIndex >= 0) {
    testimonials[existingIndex] = { id, name, title, quote, image: imageUrl, rating };
  }

  saveToStorage();
  renderTestimonials();
  $('#modal-edit-testimonial').modal('hide');
}

// Delete Testimonial
function deleteTestimonial(id) {
  if (confirm('Are you sure you want to delete this testimonial?')) {
    testimonials = testimonials.filter(t => t.id !== id);
    saveToStorage();
    renderTestimonials();
  }
}

// Initialize star rating functionality
function initStarRating() {
  // For Add Modal
  document.querySelectorAll('#modal-add-testimonial .star').forEach(star => {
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

  // For Edit Modal
  document.querySelectorAll('#modal-edit-testimonial .star').forEach(star => {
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

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
  renderTestimonials();
  initStarRating();
  
  // Handle file input labels
  $('.custom-file-input').on('change', function() {
    let fileName = $(this).val().split('\\').pop();
    $(this).siblings('.custom-file-label').addClass("selected").html(fileName);
  });
  
  // Reset modals
  $('#modal-add-testimonial').on('hidden.bs.modal', function () {
    document.getElementById('form-add-testimonial').reset();
    document.querySelector('[name="id"]').value = '';
    document.querySelector('#addTestimonialImage + .custom-file-label').textContent = 'Choose file';
    // Reset stars to 5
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
});
</script>

</body>
</html>