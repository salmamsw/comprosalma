<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>DigiSparks | Services</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="/adminlte/plugins/fontawesome-free/css/all.min.css">

  <!-- Theme style -->
  <link rel="stylesheet" href="/adminlte/dist/css/adminlte.min.css">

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
            <a href="/admin/dashboard" class="nav-link {{ request()->is('admin/dashboard') ? 'active':'' }}">
              <i class="nav-icon fas fa-home"></i><p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/profile" class="nav-link {{ request()->is('admin/profile*')?'active':'' }}">
              <i class="nav-icon fas fa-user"></i><p>Profile</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/services" class="nav-link {{ request()->is('admin/services*')?'active':'' }}">
              <i class="nav-icon fas fa-concierge-bell"></i><p>Services</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/gallery" class="nav-link {{ request()->is('admin/gallery*')?'active':'' }}">
              <i class="nav-icon fas fa-images"></i><p>Gallery</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/reasons" class="nav-link {{ request()->is('admin/reasons*')?'active':'' }}">
              <i class="nav-icon fas fa-comments"></i><p>Reasons</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/testimonials" class="nav-link {{ request()->is('admin/testimonials*')?'active':'' }}">
              <i class="nav-icon fas fa-comments"></i><p>Testimonials</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/faq" class="nav-link {{ request()->is('admin/faq*')?'active':'' }}">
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
              <li class="breadcrumb-item"><a href="/admin/dashboard">Home</a></li>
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
  <tr>
    <td class="text-center align-middle">1</td>
    <td class="align-middle">Web Development</td>
    <td class="align-middle">Kami buat website yang tidak hanya cantik, tapi juga cepat, responsif, dan dioptimalkan untuk konversi. Dari toko online (e-commerce) hingga landing page promosi, setiap situs dibangun dengan teknologi terkini dan fokus pada pengalaman pengguna yang mulus.</td>
    <td class="text-center align-middle"><i class="fas fa-code fa-lg text-primary"></i></td>
    <td class="text-center align-middle">
      <div class="action-buttons">
        <button type="button" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</button>
        <button type="button" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button>
      </div>
    </td>
  </tr>
  <tr>
    <td class="text-center align-middle">2</td>
    <td class="align-middle">Social Media Marketing</td>
    <td class="align-middle">Kami membangun kehadiran digital yang kuat di platform seperti Instagram, Facebook, TikTok, dan LinkedIn. Strategi konten kami membangun engagement dan komunitas loyal.</td>
    <td class="text-center align-middle"><i class="fas fa-hashtag fa-lg text-success"></i></td>
    <td class="text-center align-middle">
      <div class="action-buttons">
        <button type="button" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</button>
        <button type="button" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button>
      </div>
    </td>
  </tr>
  <tr>
    <td class="text-center align-middle">3</td>
    <td class="align-middle">Content Creation</td>
    <td class="align-middle">Konten visual dan tulisan yang menarik untuk meningkatkan engagement, membangun kepercayaan, dan mendorong konversi.</td>
    <td class="text-center align-middle"><i class="fas fa-pencil-alt fa-lg text-warning"></i></td>
    <td class="text-center align-middle">
      <div class="action-buttons">
        <button type="button" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</button>
        <button type="button" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button>
      </div>
    </td>
  </tr>
  <tr>
    <td class="text-center align-middle">4</td>
    <td class="align-middle">Email Marketing</td>
    <td class="align-middle">Kampanye email personal dan efektif untuk meningkatkan interaksi dan konversi, dengan segmentasi audiens dan desain responsif.</td>
    <td class="text-center align-middle"><i class="fas fa-envelope fa-lg text-info"></i></td>
    <td class="text-center align-middle">
      <div class="action-buttons">
        <button type="button" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</button>
        <button type="button" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button>
      </div>
    </td>
  </tr>
  <tr>
    <td class="text-center align-middle">5</td>
    <td class="align-middle">PPC Advertising</td>
    <td class="align-middle">Iklan berbayar di Google, YouTube, dan media sosial, dengan optimasi untuk ROI tertinggi.</td>
    <td class="text-center align-middle"><i class="fas fa-mouse-pointer fa-lg text-danger"></i></td>
    <td class="text-center align-middle">
      <div class="action-buttons">
        <button type="button" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</button>
        <button type="button" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button>
      </div>
    </td>
  </tr>
  <tr>
    <td class="text-center align-middle">6</td>
    <td class="align-middle">Web Analytics & Reporting</td>
    <td class="align-middle">Mengukur performa website dan kampanye dengan tools seperti Google Analytics dan memberikan laporan bulanan yang jelas.</td>
    <td class="text-center align-middle"><i class="fas fa-chart-line fa-lg text-primary"></i></td>
    <td class="text-center align-middle">
      <div class="action-buttons">
        <button type="button" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</button>
        <button type="button" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button>
      </div>
    </td>
  </tr>
  <tr>
    <td class="text-center align-middle">7</td>
    <td class="align-middle">Reputation Management</td>
    <td class="align-middle">Memantau ulasan dan feedback pelanggan untuk membangun citra positif online.</td>
    <td class="text-center align-middle"><i class="fas fa-star fa-lg text-warning"></i></td>
    <td class="text-center align-middle">
      <div class="action-buttons">
        <button type="button" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</button>
        <button type="button" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button>
      </div>
    </td>
  </tr>
  <tr>
    <td class="text-center align-middle">8</td>
    <td class="align-middle">Influencer Marketing</td>
    <td class="align-middle">Kerja sama dengan influencer untuk menjangkau audiens baru dan meningkatkan kepercayaan brand.</td>
    <td class="text-center align-middle"><i class="fas fa-user-friends fa-lg text-success"></i></td>
    <td class="text-center align-middle">
      <div class="action-buttons">
        <button type="button" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</button>
        <button type="button" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button>
      </div>
    </td>
  </tr>
  <tr>
    <td class="text-center align-middle">9</td>
    <td class="align-middle">Video Marketing</td>
    <td class="align-middle">Membuat video promosi, testimonial, dan edukasi untuk menarik perhatian dan meningkatkan engagement.</td>
    <td class="text-center align-middle"><i class="fas fa-video fa-lg text-danger"></i></td>
    <td class="text-center align-middle">
      <div class="action-buttons">
        <button type="button" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</button>
        <button type="button" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button>
      </div>
    </td>
  </tr>
  <tr>
    <td class="text-center align-middle">10</td>
    <td class="align-middle">Conversion Rate Optimization</td>
    <td class="align-middle">Analisis perilaku pengunjung dan pengujian A/B untuk meningkatkan konversi website.</td>
    <td class="text-center align-middle"><i class="fas fa-percentage fa-lg text-info"></i></td>
    <td class="text-center align-middle">
      <div class="action-buttons">
        <button type="button" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</button>
        <button type="button" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button>
      </div>
    </td>
  </tr>
  <tr>
    <td class="text-center align-middle">11</td>
    <td class="align-middle">SEO Optimization</td>
    <td class="align-middle">Optimasi website untuk muncul di halaman pertama Google, termasuk riset kata kunci, teknis SEO, dan backlink berkualitas.</td>
    <td class="text-center align-middle"><i class="fas fa-search fa-lg text-primary"></i></td>
    <td class="text-center align-middle">
      <div class="action-buttons">
        <button type="button" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</button>
        <button type="button" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button>
      </div>
    </td>
  </tr>
  <tr>
    <td class="text-center align-middle">12</td>
    <td class="align-middle">Marketing Automation</td>
    <td class="align-middle">Otomatisasi proses pemasaran menggunakan tools seperti Mailchimp, HubSpot, atau WhatsApp Business untuk efisiensi dan konsistensi.</td>
    <td class="text-center align-middle"><i class="fas fa-robot fa-lg text-success"></i></td>
    <td class="text-center align-middle">
      <div class="action-buttons">
        <button type="button" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</button>
        <button type="button" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button>
      </div>
    </td>
  </tr>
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
            <form id="form-add-service">
              <div class="form-group">
                <label for="serviceName">Service Name</label>
                <input type="text" class="form-control" id="serviceName" name="service_name" placeholder="Enter service name" required>
              </div>
              <div class="form-group">
                <label for="serviceDescription">Description</label>
                <textarea class="form-control" id="serviceDescription" name="description" rows="4" placeholder="Enter description" required></textarea>
              </div>
              <div class="form-group">
                <label for="serviceIcon">Icon Class (e.g., fas fa-code)</label>
                <input type="text" class="form-control" id="serviceIcon" name="icon_class" placeholder="Enter Font Awesome icon class" required>
              </div>
            </form>
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" onclick="saveService('add')">
              <i class="fas fa-save mr-1"></i> Save Service
            </button>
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
              <input type="hidden" name="service_id" value="1">
              <div class="form-group">
                <label for="editServiceName">Service Name</label>
                <input type="text" class="form-control" id="editServiceName" name="service_name" value="Web Development" required>
              </div>
              <div class="form-group">
                <label for="editServiceDescription">Description</label>
                <textarea class="form-control" id="editServiceDescription" name="description" rows="4" required>Creating and maintaining websites.</textarea>
              </div>
              <div class="form-group">
                <label for="editServiceIcon">Icon Class</label>
                <input type="text" class="form-control" id="editServiceIcon" name="icon_class" value="fas fa-code" required>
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
    <strong>Copyright &copy; 2014-2021 <a href="  https://adminlte.io  ">AdminLTE.io</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 3.1.0
    </div>
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<script src="/adminlte/plugins/jquery/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.2/js/bootstrap.bundle.min.js  "></script>
<script src="/adminlte/dist/js/adminlte.js"></script>

<script>
$(document).ready(function() {
  $("#searchInput").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#servicesTable tbody tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>

<!-- SCRIPT CRUD UNTUK SERVICES -->
<script>
// Simpan data services dalam array (simulasi database lokal)
let services = Array.from(document.querySelectorAll("#servicesTable tbody tr")).map(tr => {
  const tds = tr.querySelectorAll("td");
  return {
    id: parseInt(tds[0].textContent.trim()),
    name: tds[1].textContent.trim(),
    description: tds[2].textContent.trim(),
    icon: tds[3].querySelector("i").className
  };
});

let nextId = services.length > 0 ? Math.max(...services.map(s => s.id)) + 1 : 1;

// Fungsi untuk merender ulang tabel
function renderTable() {
  const tbody = document.querySelector("#servicesTable tbody");
  tbody.innerHTML = '';
  services.forEach((service, index) => {
    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td class="text-center align-middle">${service.id}</td>
      <td class="align-middle">${service.name}</td>
      <td class="align-middle">${service.description}</td>
      <td class="text-center align-middle"><i class="${service.icon} fa-lg"></i></td>
      <td class="text-center align-middle">
        <div class="action-buttons">
          <button type="button" class="btn btn-sm btn-warning" onclick="editService(${service.id})"><i class="fas fa-edit"></i> Edit</button>
          <button type="button" class="btn btn-sm btn-danger" onclick="deleteService(${service.id})"><i class="fas fa-trash"></i> Delete</button>
        </div>
      </td>
    `;
    tbody.appendChild(tr);
  });
}

// Fungsi Save Service (Create & Update)
function saveService(mode) {
  if (mode === 'add') {
    const form = document.getElementById('form-add-service');
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    const newService = {
      id: nextId++,
      name: document.getElementById('serviceName').value.trim(),
      description: document.getElementById('serviceDescription').value.trim(),
      icon: document.getElementById('serviceIcon').value.trim()
    };

    services.push(newService);
    renderTable();
    $('#modal-add-service').modal('hide');
    form.reset();

  } else if (mode === 'edit') {
    const form = document.getElementById('form-edit-service');
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    const id = parseInt(document.querySelector("#form-edit-service input[name='service_id']").value);
    const serviceIndex = services.findIndex(s => s.id === id);

    if (serviceIndex !== -1) {
      services[serviceIndex] = {
        id: id,
        name: document.getElementById('editServiceName').value.trim(),
        description: document.getElementById('editServiceDescription').value.trim(),
        icon: document.getElementById('editServiceIcon').value.trim()
      };

      renderTable();
      $('#modal-edit-service').modal('hide');
    }
  }
}

// Fungsi Edit Service
function editService(id) {
  const service = services.find(s => s.id === id);
  if (service) {
    document.querySelector("#form-edit-service input[name='service_id']").value = service.id;
    document.getElementById('editServiceName').value = service.name;
    document.getElementById('editServiceDescription').value = service.description;
    document.getElementById('editServiceIcon').value = service.icon;
    $('#modal-edit-service').modal('show');
  }
}

// Fungsi Delete Service
function deleteService(id) {
  if (confirm('Are you sure you want to delete this service?')) {
    services = services.filter(s => s.id !== id);
    renderTable();
  }
}

// Inisialisasi ulang tabel agar tombol edit/delete berfungsi
renderTable();
</script>

</body>
</html>