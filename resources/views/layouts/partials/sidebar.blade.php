<!-- Sidebar -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="/admin/dashboard" class="brand-link">
    <img src="/adminlte/dist/img/AdminLTELogo.png" 
         alt="AdminLTE Logo" 
         class="brand-image img-circle elevation-3" 
         style="opacity:.8">
    <span class="brand-text font-weight-light">AdminLTE 3</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="/adminlte/images/logo DigiSpraks.jpg" class="img-circle elevation-2" alt="DigiSparks Logo">
      </div>
      <div class="info">
        <a href="#" class="d-block">DigiSparks</a>
      </div>
    </div>

    <!-- Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
        <li class="nav-item">
          <a href="/admin/dashboard" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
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
          <a href="/admin/testimonials" class="nav-link {{ request()->is('admin/testimonials*') ? 'active' : '' }}">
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
