{{-- V3.0.0 M4 — Layout Admin: porting 1:1 dari includes/layout.php bagian admin_header/admin_footer V2.6.6 --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="color-scheme" content="light dark">
  <meta name="theme-color" content="#F8FAFC" id="themeColorMeta">
  <title>@yield('page_title', 'SkillPath Admin')</title>
  <link rel="icon" type="image/png" href="/assets/images/favicon-32.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <script src="/assets/js/theme-init.js"></script>
  <link rel="stylesheet" href="/assets/css/styles.css">
  <link rel="stylesheet" href="/assets/css/feedback.css">
</head>
<body>
@if (session('flash_type'))
<div class="sp-server-flash alert alert-{{ session('flash_type') }} alert-dismissible fade show" role="alert">
  {{ session('flash_message') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
</div>
@elseif (session('flash_success'))
<div class="sp-server-flash alert alert-success alert-dismissible fade show" role="alert">
  {{ session('flash_success') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
</div>
@elseif (session('flash_warning'))
<div class="sp-server-flash alert alert-warning alert-dismissible fade show" role="alert">
  {{ session('flash_warning') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
</div>
@elseif (session('flash_danger'))
<div class="sp-server-flash alert alert-danger alert-dismissible fade show" role="alert">
  {{ session('flash_danger') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
</div>
@elseif (session('flash_info'))
<div class="sp-server-flash alert alert-info alert-dismissible fade show" role="alert">
  {{ session('flash_info') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
</div>
@endif
<section class="admin-app-view">
<aside class="admin-sidebar d-flex flex-column" id="appSidebar">
  <div class="admin-brand-wrap"><a href="{{ route('admin.dashboard') }}"><img src="/assets/images/skillpath-logo-horizontal-transparent.png" alt="SkillPath" class="sidebar-logo"></a><span class="admin-panel-label">ADMIN PANEL</span></div>
  <nav class="nav flex-column gap-1 px-2" aria-label="Menu administrasi">
    <a class="nav-link nav-item {{ $adminSection === 'dashboard' ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><span class="nav-icon"><i class="bi bi-grid"></i></span><span>Beranda Admin</span></a>
    <a class="nav-link nav-item {{ $adminSection === 'professions' ? 'active' : '' }}" href="{{ route('admin.professions') }}"><span class="nav-icon"><i class="bi bi-briefcase"></i></span><span>Profesi</span></a>
    <a class="nav-link nav-item {{ in_array($adminSection, ['categories', 'activities', 'tools', 'skills'], true) ? 'active' : '' }}" href="{{ route('admin.master', ['type' => 'categories']) }}"><span class="nav-icon"><i class="bi bi-collection"></i></span><span>Master Data</span></a>
    <a class="nav-link nav-item {{ in_array($adminSection, ['profession_skills', 'activity_skills'], true) ? 'active' : '' }}" href="{{ route('admin.mappings') }}"><span class="nav-icon"><i class="bi bi-diagram-3"></i></span><span>Relasi</span></a>
    <a class="nav-link nav-item {{ $adminSection === 'resources' ? 'active' : '' }}" href="{{ route('admin.resources') }}"><span class="nav-icon"><i class="bi bi-link-45deg"></i></span><span>Sumber Karier</span></a>
    <a class="nav-link nav-item {{ $adminSection === 'assessment' ? 'active' : '' }}" href="{{ route('admin.assessments') }}"><span class="nav-icon"><i class="bi bi-journal-check"></i></span><span>Materi &amp; Bank Soal</span></a>
    <a class="nav-link nav-item {{ $adminSection === 'results' ? 'active' : '' }}" href="{{ route('admin.results') }}"><span class="nav-icon"><i class="bi bi-clipboard-data"></i></span><span>Hasil Ujian</span></a>
    <a class="nav-link nav-item {{ $adminSection === 'analytics' ? 'active' : '' }}" href="{{ route('admin.analytics') }}"><span class="nav-icon"><i class="bi bi-bar-chart"></i></span><span>Analitik</span></a>
    <a class="nav-link nav-item {{ $adminSection === 'achievements' ? 'active' : '' }}" href="{{ route('admin.achievements') }}"><span class="nav-icon"><i class="bi bi-award"></i></span><span>Lencana</span></a>
    <a class="nav-link nav-item {{ $adminSection === 'users' ? 'active' : '' }}" href="{{ route('admin.users') }}"><span class="nav-icon"><i class="bi bi-people"></i></span><span>Pengguna</span></a>
  </nav>
  <div class="mt-auto px-2 pb-3"><a class="nav-link nav-item" href="{{ url('/') }}"><span class="nav-icon"><i class="bi bi-box-arrow-up-right"></i></span><span>Lihat Website</span></a><a class="nav-link nav-item" href="#" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><span class="nav-icon"><i class="bi bi-box-arrow-right"></i></span><span>Keluar</span></a></div>
  <form id="logout-form" method="POST" action="{{ route('logout') }}">@csrf</form>
</aside>
<div class="admin-main">
<header class="admin-header d-flex justify-content-between align-items-center px-3 px-lg-4 sticky-top">
  <div class="d-flex align-items-center gap-2"><button class="mobile-menu-button d-lg-none" type="button" id="mobileMenuToggle" aria-label="Buka menu admin"><i class="bi bi-list"></i></button></div>
  <div class="d-flex align-items-center gap-2"><button class="theme-toggle" type="button" data-theme-toggle aria-label="Ganti tema"><i class="bi bi-moon-stars-fill theme-icon-dark"></i><i class="bi bi-sun-fill theme-icon-light"></i></button><div class="dropdown"><button class="account-chip account-profile-button dropdown-toggle-no-caret" data-bs-toggle="dropdown"><span class="avatar">{{ strtoupper(substr(($adminUser->name ?? 'A'), 0, 1)) }}</span><span>{{ $adminUser->name ?? 'Admin' }}</span><i class="bi bi-chevron-down account-chevron"></i></button><ul class="dropdown-menu dropdown-menu-end profile-dropdown shadow-sm"><li><a class="dropdown-item" href="{{ route('profile') }}"><i class="bi bi-person me-2"></i>Profil Saya</a></li><li><a class="dropdown-item" href="{{ url('/') }}"><i class="bi bi-globe me-2"></i>Lihat Website</a></li><li><hr class="dropdown-divider"></li><li><a class="dropdown-item text-danger" href="#" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li></ul></div></div>
</header>
<main class="container-fluid p-3 p-lg-4">
  @yield('content')
</main>
</div>
</section>
<footer class="sp-site-footer sp-site-footer-admin" role="contentinfo"><div class="container-fluid px-3 px-lg-4">© 2026 SkillPath</div></footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/feedback.js"></script>
<script src="/assets/js/app.js"></script>
</body>
</html>
