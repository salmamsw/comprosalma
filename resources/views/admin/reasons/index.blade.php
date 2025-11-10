<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>DigiSparks</title>

<!-- Google Font -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

<!-- Font Awesome -->
<link rel="stylesheet" href="/adminlte/plugins/fontawesome-free/css/all.min.css">

<!-- AdminLTE -->
<link rel="stylesheet" href="/adminlte/dist/css/adminlte.min.css">

<style>
/* -------- Reason Section Styling -------- */
.reason-header {
  text-align: center;
  margin-bottom: 30px;
  padding: 15px;
  background: linear-gradient(135deg,#547792,#213448);
  color:#fff;
  border-radius:12px;
  box-shadow:0 6px 20px rgba(0,0,0,0.1);
}
.reason-header h1{margin:0;font-size:2rem;font-weight:700;letter-spacing:-0.5px;}
.reason-header p{margin-top:8px;font-size:1.1rem;opacity:0.9;}

.reasons-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
  gap:15px;
  margin-top:8px;
}

.reason-card{
  background:#fff;
  border-radius:12px;
  padding:20px;
  margin-bottom:20px;
  box-shadow:0 2px 8px rgba(0,0,0,0.06);
  border:1px solid #f0f0f0;
  transition:all 0.3s ease;
  position:relative;
  text-align:center;
  display:flex;
  flex-direction:column;
  justify-content:center;
  align-items:center;
}
.reason-card:hover{transform:translateY(-5px);box-shadow:0 8px 20px rgba(0,0,0,0.1);border-color:#e0e0e0;}
.reason-card::before{
  content:'';
  position:absolute;top:0;left:0;width:100%;height:4px;
  background:linear-gradient(90deg,#547792,#213448);
  transform:scaleX(0);transform-origin:left;transition:transform 0.3s ease;
}
.reason-card:hover::before{transform:scaleX(1);}

.reason-icon{
  font-size:3.2rem;color:#547792;margin-bottom:12px;
  background:rgba(84,119,146,0.1);width:70px;height:70px;
  border-radius:50%;display:flex;align-items:center;justify-content:center;
  box-shadow:0 3px 8px rgba(84,119,146,0.15);
}
.reason-title{font-size:1.4rem;font-weight:700;margin-bottom:10px;color:#213448;line-height:1.3;}
.reason-desc{font-size:0.95rem;line-height:1.6;color:#555;margin-bottom:15px;flex-grow:1;}

.card-header .btn{margin-left:auto;}

/* Action Buttons Styling */
.reason-actions {
  display: flex;
  gap: 8px;
  margin-top: 10px;
  justify-content: center;
}
.reason-actions .btn {
  padding: 4px 8px;
  font-size: 0.8rem;
}

@media(max-width:768px){
  .reason-header h1{font-size:1.8rem;}
  .reason-header p{font-size:1rem;}
  .reason-title{font-size:1.3rem;}
  .reason-icon{font-size:2.8rem;width:60px;height:60px;}
  .reason-desc{font-size:0.9rem;}
  .reasons-grid{grid-template-columns:1fr;}
}
</style>
</head>
<body class="hold-transition sidebar-mini">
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
<a href="/admin/dashboard" class="brand-link">
   <img src="https://adminlte.io/themes/v3/dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
  <span class="brand-text font-weight-light">AdminLTE 3</span>
</a>

<div class="sidebar">
  <div class="user-panel mt-3 pb-3 mb-3 d-flex">
    <div class="image">
      <img src="/adminlte/images/logo DigiSpraks.jpg" class="img-circle elevation-2">
    </div>
    <div class="info">
      <a href="#" class="d-block">DigiSparks</a>
    </div>
  </div>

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
</aside>

<!-- Content Wrapper -->
<div class="content-wrapper">
  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="/admin/dashboard">Home</a></li>
            <li class="breadcrumb-item active">Reason</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Hero Section -->
  <div class="reason-header">
    <h1>Kami Bukan Sekedar Agency</h1>
    <p>Kami adalah mitra strategis yang berkomitmen mendorong pertumbuhan bisnis Anda — bukan sekadar menjual layanan.</p>
  </div>

  <!-- Reasons Card -->
  <div class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header d-flex align-items-center">
          <h3 class="card-title"><i class="fas fa-question-circle mr-2"></i>Why Choose DigiSparks?</h3>
          <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modal-add-reason">
            <i class="fas fa-plus mr-1"></i> Add New Reason
          </button>
        </div>
        <div class="card-body">
          <div class="reasons-grid" id="reasonsContainer">
            <!-- Reasons will be rendered here by JavaScript -->
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Add Reason -->
  <div class="modal fade" id="modal-add-reason">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-primary">
          <h4 class="modal-title">Add New Reason</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <form id="form-add-reason">
            <input type="hidden" name="id">
            <div class="form-group">
              <label>Title</label>
              <input type="text" class="form-control" name="title" required>
            </div>
            <div class="form-group">
              <label>Description</label>
              <textarea class="form-control" name="description" rows="4" required></textarea>
            </div>
            <div class="form-group">
              <label>Icon Class (e.g., fas fa-chart-line)</label>
              <input type="text" class="form-control" name="icon" required>
            </div>
          </form>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" onclick="saveReason()">Save Reason</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Edit Reason (hidden by default) -->
  <div class="modal fade" id="modal-edit-reason">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-warning">
          <h4 class="modal-title">Edit Reason</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <form id="form-edit-reason">
            <input type="hidden" name="id">
            <div class="form-group">
              <label>Title</label>
              <input type="text" class="form-control" name="title" required>
            </div>
            <div class="form-group">
              <label>Description</label>
              <textarea class="form-control" name="description" rows="4" required></textarea>
            </div>
            <div class="form-group">
              <label>Icon Class (e.g., fas fa-chart-line)</label>
              <input type="text" class="form-control" name="icon" required>
            </div>
          </form>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-warning" onclick="updateReason()">Update Reason</button>
        </div>
      </div>
    </div>
  </div>

</div>

<script src="/adminlte/plugins/jquery/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
<script src="/adminlte/dist/js/adminlte.js"></script>

<script>
// Load reasons from localStorage or use default
let reasons = JSON.parse(localStorage.getItem('reasons')) || [
  { id: 1, title: "Data-Driven Strategy", description: "Kami menganalisis data real-time untuk strategi digital yang terukur dan berdampak nyata.", icon: "fas fa-chart-line" },
  { id: 2, title: "Fast & Efficient Results", description: "Tim ahli kami mempercepat rilis kampanye tanpa mengorbankan kualitas.", icon: "fas fa-bolt" },
  { id: 3, title: "Transparent Communication", description: "Laporan mingguan yang jelas dan rekomendasi tindakan yang konkret.", icon: "fas fa-handshake" },
  { id: 4, title: "Reliable & Trusted", description: "150+ bisnis percaya pada kami karena menepati janji dan menjaga reputasi.", icon: "fas fa-shield-alt" },
  { id: 5, title: "Dedicated Team", description: "Tim khusus SEO, desainer, copywriter, dan analis data bekerja eksklusif untuk Anda.", icon: "fas fa-users-cog" },
  { id: 6, title: "Scalable Growth", description: "Strategi kami berkembang seiring bisnis Anda, dari landing page hingga ekosistem digital lengkap.", icon: "fas fa-rocket" },
  { id: 7, title: "Innovative Solutions", description: "Kreativitas tinggi untuk menghasilkan solusi digital unik yang membedakan bisnis Anda.", icon: "fas fa-lightbulb" },
  { id: 8, title: "Client-Centric Approach", description: "Pendekatan yang menempatkan kebutuhan dan kepuasan klien sebagai prioritas utama.", icon: "fas fa-users" }
];

// Save to localStorage
function saveToStorage() {
  localStorage.setItem('reasons', JSON.stringify(reasons));
}

// Render all reasons
function renderReasons() {
  const container = document.getElementById('reasonsContainer');
  container.innerHTML = '';
  
  reasons.forEach(reason => {
    const card = document.createElement('div');
    card.className = 'reason-card';
    card.innerHTML = `
      <div class="reason-icon"><i class="${reason.icon}"></i></div>
      <h3 class="reason-title">${reason.title}</h3>
      <p class="reason-desc">${reason.description}</p>
      <div class="reason-actions">
        <button class="btn btn-warning btn-sm" onclick="editReason(${reason.id})">
          <i class="fas fa-edit"></i> Edit
        </button>
        <button class="btn btn-danger btn-sm" onclick="deleteReason(${reason.id})">
          <i class="fas fa-trash"></i> Delete
        </button>
      </div>
    `;
    container.appendChild(card);
  });
}

// Create or Update Reason
function saveReason() {
  const form = document.getElementById('form-add-reason');
  if (!form.checkValidity()) {
    form.reportValidity();
    return;
  }

  const id = form.querySelector('[name="id"]').value || Date.now();
  const title = form.querySelector('[name="title"]').value.trim();
  const description = form.querySelector('[name="description"]').value.trim();
  const icon = form.querySelector('[name="icon"]').value.trim();

  if (!title || !description || !icon) {
    alert("Please fill in all fields!");
    return;
  }

  const existingIndex = reasons.findIndex(r => r.id == id);
  if (existingIndex >= 0) {
    // Update
    reasons[existingIndex] = { id: parseInt(id), title, description, icon };
  } else {
    // Create
    reasons.push({ id: parseInt(id), title, description, icon });
  }

  saveToStorage();
  renderReasons();
  $('#modal-add-reason').modal('hide');
  form.reset();
}

// Edit Reason
function editReason(id) {
  const reason = reasons.find(r => r.id == id);
  if (!reason) return;

  const form = document.getElementById('form-add-reason');
  form.querySelector('[name="id"]').value = reason.id;
  form.querySelector('[name="title"]').value = reason.title;
  form.querySelector('[name="description"]').value = reason.description;
  form.querySelector('[name="icon"]').value = reason.icon;

  $('#modal-add-reason .modal-title').text('Edit Reason');
  $('#modal-add-reason .btn-primary').text('Update Reason');
  $('#modal-add-reason').modal('show');
}

// Update Reason (alias for saveReason, since we reuse the same modal)
function updateReason() {
  saveReason();
}

// Delete Reason
function deleteReason(id) {
  if (confirm('Are you sure you want to delete this reason?')) {
    reasons = reasons.filter(r => r.id != id);
    saveToStorage();
    renderReasons();
  }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
  renderReasons();
  
  // Reset modal title and button when modal is closed
  $('#modal-add-reason').on('hidden.bs.modal', function () {
    document.getElementById('form-add-reason').reset();
    document.querySelector('#modal-add-reason .modal-title').textContent = 'Add New Reason';
    document.querySelector('#modal-add-reason .btn-primary').textContent = 'Save Reason';
  });
});
</script>

</body>
</html>