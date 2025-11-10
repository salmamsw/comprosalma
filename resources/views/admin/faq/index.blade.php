<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>DigiSparks | FAQ</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="/adminlte/plugins/fontawesome-free/css/all.min.css">

  <!-- Theme style -->
  <link rel="stylesheet" href="/adminlte/dist/css/adminlte.min.css">

  <style>
    /* Memberi jarak tambahan antara elemen */
    .content-wrapper {
      padding-bottom: 30px;
    }
    
    .card {
      margin-bottom: 30px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    
    .card-header {
      padding: 20px 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 20px;
      background-color: #f8f9fa;
      border-bottom: 1px solid #dee2e6;
    }
    
    .card-title {
      margin: 0;
      font-weight: 600;
      color: #343a40;
    }
    
    .card-tools {
      display: flex;
      align-items: center;
      gap: 20px;
      margin-left: auto;
    }
    
    .search-container {
      width: 300px;
    }
    
    .input-group-sm .form-control {
      padding: 0.25rem 0.5rem;
      font-size: 0.875rem;
    }
    
    .table {
      margin-bottom: 0;
      font-size: 0.95rem;
    }
    
    .table th,
    .table td {
      padding: 12px 10px;
      vertical-align: middle;
    }
    
    .table th {
      font-weight: 600;
      background-color: #f8f9fa;
      border-top: none;
    }
    
    .btn-link {
      font-weight: 500;
      text-decoration: none;
    }
    
    .btn-link:hover {
      text-decoration: underline;
    }
    
    .action-buttons {
      display: flex;
      gap: 8px;
      justify-content: center;
    }
    
    .card-body {
      padding: 1.5rem;
    }

    /* Tambahkan animasi hover untuk baris tabel */
    .table-hover tbody tr:hover {
      background-color: #f8f9fa;
      transition: background-color 0.2s ease;
    }

    @media (max-width: 768px) {
      .card-header {
        flex-direction: column;
        align-items: stretch;
        gap: 15px;
      }
      
      .card-tools {
        width: 100%;
        justify-content: flex-end;
        margin-left: 0;
      }
      
      .search-container {
        width: 100%;
        max-width: 250px;
      }
    }

    /* Style untuk tools di atas tabel */
    .table-tools {
      display: flex;
      justify-content: flex-end;
      align-items: center;
      gap: 15px;
      margin-bottom: 20px;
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
              <p>Dashboard</p>
            </a>
          </li>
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
            <a href="/admin/reasons" class="nav-link {{ request()->is('admin/reason*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-question-circle"></i>
              <p>Reason</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/testimonials" class="nav-link {{ request()->is('admin/testimonials*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-comments"></i>
              <p>Testimonials</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/faq" class="nav-link active">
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
        <div class="row mb-4">
          <div class="col-sm-6">
            <h1 class="m-0">FAQ</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="/admin/dashboard">Home</a></li>
              <li class="breadcrumb-item active">FAQ</li>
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
            <div class="card card-primary card-outline">
              <div class="card-header">
                <h3 class="card-title">
                  <i class="fas fa-question-circle mr-2"></i>
                  Frequently Asked Question
                </h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <!-- Tools (Search + Add Button) DI ATAS TABEL, SEJAJAR KANAN -->
                <div class="table-tools">
                  <div class="search-container">
                    <div class="input-group input-group-sm">
                      <input type="text" class="form-control" placeholder="Search FAQ..." id="faqSearch">
                      <div class="input-group-append">
                        <button class="btn btn-outline-secondary" type="button">
                          <i class="fas fa-search"></i>
                        </button>
                      </div>
                    </div>
                  </div>
                  <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modal-add-faq">
                    <i class="fas fa-plus mr-1"></i> Add New FAQ
                  </button>
                </div>

                <!-- Tabel FAQ -->
                <div class="table-responsive">
                  <table class="table table-striped table-hover" id="faqTable">
                    <thead>
                      <tr>
                        <th style="width: 50%;">Question</th>
                        <th style="width: 40%;">Answer</th>
                        <th style="width: 10%; text-align: center;">Action</th>
                      </tr>
                    </thead>
                    <tbody id="faqTableBody">
                      <!-- FAQ items will be rendered here by JavaScript -->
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

    <!-- Modal Add FAQ -->
    <div class="modal fade" id="modal-add-faq">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-primary">
            <h4 class="modal-title">Add New FAQ</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form id="form-add-faq">
              <input type="hidden" name="id">
              <div class="form-group">
                <label>Question</label>
                <input type="text" class="form-control" name="question" placeholder="Enter the question" required>
              </div>
              <div class="form-group">
                <label>Answer</label>
                <textarea class="form-control" name="answer" rows="4" placeholder="Enter the detailed answer" required></textarea>
              </div>
            </form>
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" onclick="saveFAQ('add')">Save FAQ</button>
          </div>
        </div>
        <!-- /.modal-content -->
      </div>
      <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

    <!-- Modal Edit FAQ -->
    <div class="modal fade" id="modal-edit-faq">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-warning">
            <h4 class="modal-title">Edit FAQ</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form id="form-edit-faq">
              <input type="hidden" name="id" id="edit_faq_id">
              <div class="form-group">
                <label>Question</label>
                <input type="text" class="form-control" name="question" id="edit_faq_question" required>
              </div>
              <div class="form-group">
                <label>Answer</label>
                <textarea class="form-control" name="answer" id="edit_faq_answer" rows="4" required></textarea>
              </div>
            </form>
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-warning" onclick="saveFAQ('edit')">Update FAQ</button>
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

<!-- fitur search dan CRUD -->
<script>
// Default FAQs data
const defaultFAQs = [
  {
    id: 1,
    question: "Apa itu SEO dan mengapa penting untuk bisnis saya?",
    answer: "SEO meningkatkan visibilitas website Anda di Google dan menarik lebih banyak trafik organik."
  },
  {
    id: 2,
    question: "Apakah DigiSparks menyediakan layanan pembuatan konten?",
    answer: "Ya, kami menyediakan layanan content creation: artikel, caption, dan video promosi."
  },
  {
    id: 3,
    question: "Bagaimana cara kerja email marketing di DigiSparks?",
    answer: "Kami membantu membangun daftar email dan mengirim kampanye yang tepat sasaran."
  },
  {
    id: 4,
    question: "Apakah saya bisa melihat laporan performa kampanye digital saya?",
    answer: "Tentu, kami menyediakan dashboard analitik dan laporan untuk memantau hasil kampanye."
  },
  {
    id: 5,
    question: "Berapa lama waktu yang dibutuhkan untuk melihat hasil dari SEO?",
    answer: "Biasanya 3–6 bulan tergantung kompetisi industri dan kondisi website Anda saat ini."
  },
  {
    id: 6,
    question: "Apakah DigiSparks bisa membantu mengelola reputasi online bisnis saya?",
    answer: "Ya, kami memiliki layanan reputation management untuk memantau dan menjaga citra brand Anda."
  },
  {
    id: 7,
    question: "Apakah saya bisa konsultasi dulu sebelum memilih layanan?",
    answer: "Tentu. Kami menyediakan sesi konsultasi gratis untuk memahami kebutuhan bisnis Anda."
  }
];

// Load FAQs from localStorage or use default
let faqs = JSON.parse(localStorage.getItem('faqs')) || [...defaultFAQs];

// Save to localStorage
function saveToStorage() {
  localStorage.setItem('faqs', JSON.stringify(faqs));
}

// Render all FAQs
function renderFAQs() {
  const tbody = document.getElementById('faqTableBody');
  tbody.innerHTML = '';
  
  faqs.forEach(faq => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td><strong>${faq.question}</strong></td>
      <td>${faq.answer}</td>
      <td class="text-center">
        <div class="action-buttons">
          <button type="button" class="btn btn-warning btn-sm" onclick="editFAQ(${faq.id})">
            <i class="fas fa-edit"></i> Edit
          </button>
          <button type="button" class="btn btn-danger btn-sm" onclick="deleteFAQ(${faq.id})">
            <i class="fas fa-trash"></i> Delete
          </button>
        </div>
      </td>
    `;
    tbody.appendChild(tr);
  });
}

// Search functionality
$(document).ready(function() {
  $("#faqSearch").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#faqTable tbody tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});

// Edit FAQ
function editFAQ(id) {
  const faq = faqs.find(f => f.id === id);
  if (!faq) return;

  $('#edit_faq_id').val(faq.id);
  $('#edit_faq_question').val(faq.question);
  $('#edit_faq_answer').val(faq.answer);
  $('#modal-edit-faq').modal('show');
}

// Delete FAQ
function deleteFAQ(id) {
  if (confirm('Are you sure you want to delete this FAQ?')) {
    faqs = faqs.filter(f => f.id !== id);
    saveToStorage();
    renderFAQs();
  }
}

// Save FAQ (Create or Update)
function saveFAQ(type) {
  if (type === 'add') {
    const form = document.getElementById('form-add-faq');
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    const question = form.querySelector('[name="question"]').value.trim();
    const answer = form.querySelector('[name="answer"]').value.trim();

    if (!question || !answer) {
      alert("Please fill in all fields!");
      return;
    }

    const newFAQ = {
      id: Date.now(),
      question,
      answer
    };

    faqs.push(newFAQ);
    saveToStorage();
    renderFAQs();
    $('#modal-add-faq').modal('hide');
    form.reset();

  } else if (type === 'edit') {
    const form = document.getElementById('form-edit-faq');
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    const id = parseInt($('#edit_faq_id').val());
    const question = $('#edit_faq_question').val().trim();
    const answer = $('#edit_faq_answer').val().trim();

    if (!question || !answer) {
      alert("Please fill in all fields!");
      return;
    }

    const faqIndex = faqs.findIndex(f => f.id === id);
    if (faqIndex !== -1) {
      faqs[faqIndex] = {
        id,
        question,
        answer
      };
      saveToStorage();
      renderFAQs(); 
      $('#modal-edit-faq').modal('hide');
    }
  }
}

// Initial render
renderFAQs();
</script>
</body>
</html>
