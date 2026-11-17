{{-- V3.0.0 — Layout full-page SkillPath app: porting include layout.php V2.6.6 (header→sidebar→app_header→[content]→footer) --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="color-scheme" content="light dark">
  <meta name="theme-color" content="#F8FAFC" id="themeColorMeta">
  <title>@yield('page_title', 'SkillPath')</title>
  <meta name="description" content="@yield('meta_description', 'SkillPath — platform eksplorasi profesi, asesmen kompetensi dasar, dan rencana belajar untuk mahasiswa Sistem Informasi. Buatan Tim SkillPath UMN.')">
  <link rel="icon" type="image/png" sizes="32x32" href="/assets/images/favicon-32.png">
  <link rel="apple-touch-icon" sizes="180x180" href="/assets/images/favicon-180.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <script src="/assets/js/theme-init.js"></script>
  <link rel="stylesheet" href="/assets/css/styles.css">
  <link rel="stylesheet" href="/assets/css/feedback.css">
  @if (!empty($enableIntroLoader))
  <link rel="preload" as="image" href="/assets/images/skillpath-logo-horizontal-transparent.png">
  <link rel="stylesheet" href="/assets/css/intro-loader.css">
  <script>
  (function(){try{
    if(window.matchMedia('(prefers-reduced-motion: reduce)').matches)return;
    var p=new URLSearchParams(location.search);
    if(p.get('intro')==='1'||(p.get('intro')!=='0'&&!sessionStorage.getItem('skillpath_intro_velocity_85s_seen_v1'))){document.documentElement.classList.add('sp-intro-pending')}
  }catch(e){document.documentElement.classList.add('sp-intro-pending')}})();
  </script>
  @endif
</head>
<body>
<a href="#main-content" class="sp-skip-link">Lewati ke konten utama</a>
<section class="app-view">
@if (session('flash_type'))
<div class="sp-server-flash alert alert-{{ session('flash_type') }} alert-dismissible fade show" role="alert">
  {{ session('flash_message') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
</div>
@endif

{{-- ===== SIDEBAR (porting persis dari layout.php 'sidebar') ===== --}}
@php
    $current = request()->path();
    $sidebarUser = auth()->user();
@endphp
<aside class="sidebar d-flex flex-column" id="appSidebar">
  <div class="sidebar-logo-wrap px-3 pt-3 pb-4">
    <a href="{{ route('dashboard') }}"><img src="/assets/images/skillpath-logo-horizontal-transparent.png" alt="SkillPath" class="sidebar-logo"></a>
  </div>
  <nav class="nav flex-column gap-1 px-2" aria-label="Menu utama SkillPath">
    <a class="nav-link nav-item {{ $current === 'dashboard' ? 'active' : '' }}" href="{{ route('dashboard') }}"><span class="nav-icon"><i class="bi bi-house-door"></i></span><span>Beranda</span></a>
    <a class="nav-link nav-item {{ in_array($current,['professions','saved-professions','compare'],true) ? 'active' : '' }}" href="{{ route('professions') }}"><span class="nav-icon"><i class="bi bi-compass"></i></span><span>Jelajahi Profesi</span></a>
    <a class="nav-link nav-item {{ in_array($current,['assessment','assessment.take','assessment.result'],true)?'active':'' }}" href="{{ route('assessment') }}"><span class="nav-icon"><i class="bi bi-clipboard-check"></i></span><span>Asesmen &amp; Hasil</span></a>
    <a class="nav-link nav-item {{ in_array($current,['assignments','plans'],true)?'active':'' }}" href="{{ route('assignments') }}"><span class="nav-icon"><i class="bi bi-list-check"></i></span><span>Rencana Belajar</span></a>
    <a class="nav-link nav-item {{ in_array($current,['learning','lesson','resources'],true)?'active':'' }}" href="{{ route('learning') }}"><span class="nav-icon"><i class="bi bi-book"></i></span><span>Materi Belajar</span></a>
    <a class="nav-link nav-item {{ in_array($current,['profile','experience.form','mapping'],true)?'active':'' }}" href="{{ route('profile') }}"><span class="nav-icon"><i class="bi bi-person"></i></span><span>Profil &amp; Riwayat</span></a>
    <a class="nav-link nav-item {{ $current === 'help' ? 'active' : '' }}" href="{{ route('help') }}"><span class="nav-icon"><i class="bi bi-question-circle"></i></span><span>Pusat Bantuan</span></a>
  </nav>
  <a class="nav-link nav-item logout-item mt-auto mx-2 mb-3" href="#" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><span class="nav-icon"><i class="bi bi-box-arrow-right"></i></span><span>Keluar</span></a>
  <form id="logout-form" method="POST" action="{{ route('logout') }}">@csrf</form>
</aside>

{{-- ===== APP HEADER (porting persis dari layout.php 'app_header') ===== --}}
<div class="app-main">
<header class="app-header bg-white border-bottom d-flex justify-content-between align-items-center px-3 px-lg-4 sticky-top" aria-label="Kontrol akun dan tampilan">
  <div class="d-flex align-items-center">
    <button class="mobile-menu-button d-lg-none" type="button" id="mobileMenuToggle" aria-label="Buka menu"><i class="bi bi-list"></i></button>
  </div>
  <div class="d-flex align-items-center gap-2">
    <a href="{{ route('notifications') }}" class="theme-toggle d-inline-flex align-items-center justify-content-center" aria-label="Lihat notifikasi" title="Notifikasi"><i class="bi bi-bell"></i></a>
    <button class="theme-toggle" type="button" data-theme-toggle aria-label="Ganti tema"><i class="bi bi-moon-stars-fill theme-icon-dark"></i><i class="bi bi-sun-fill theme-icon-light"></i></button>
    <div class="dropdown">
      <button class="account-chip account-profile-button dropdown-toggle-no-caret" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        @if (!empty($sidebarUser->profile_photo))<img src="{{ asset('assets/images/uploads/profiles/'.$sidebarUser->profile_photo) }}" alt="Foto profil" class="avatar avatar-image">@else<span class="avatar">{{ strtoupper(substr($sidebarUser->name ?? 'A', 0, 1)) }}</span>@endif
        <span>{{ $sidebarUser->name ?? 'User' }}</span><i class="bi bi-chevron-down account-chevron" aria-hidden="true"></i>
      </button>
      <ul class="dropdown-menu dropdown-menu-end profile-dropdown shadow-sm">
        <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="bi bi-person me-2"></i>Profil Saya</a></li>
        <li><a class="dropdown-item" href="{{ route('profile') }}?edit=1"><i class="bi bi-pencil-square me-2"></i>Edit Profil</a></li><li><a class="dropdown-item" href="{{ route('help') }}"><i class="bi bi-question-circle me-2"></i>Pusat Bantuan</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item text-danger" href="#" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
      </ul>
    </div>
  </div>
</header>
<main id="main-content" tabindex="-1" class="container-fluid p-3 p-lg-4 @if(request()->routeIs('dashboard'))sp-new-dashboard @endif">
  @yield('content')
</main>
</div>

{{-- ===== FOOTER (porting persis dari layout.php 'footer') ===== --}}
</div>
</section>
<footer class="sp-site-footer" role="contentinfo"><div class="container-fluid px-3 px-lg-4">© 2026 SkillPath</div></footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/feedback.js"></script>
<script src="/assets/js/app.js"></script>

{{-- ===== Tutorial pengguna (gaya game: menggandeng user berpindah halaman) ===== --}}
@if (auth()->check())
<div class="modal fade sp-onboarding-modal" id="spOnboardingModal" tabindex="-1" aria-labelledby="spOnboardingTitle" aria-hidden="true"
     data-onboarding-modal
     data-onboarding-auto="{{ $onboardingAuto ? '1' : '0' }}"
     data-onboarding-status="{{ $onboardingState->status }}"
     data-onboarding-step="{{ (int)$onboardingState->current_step }}"
     data-onboarding-href-professions="{{ route('professions') }}"
     data-onboarding-href-assessment="{{ url('/assessment') }}"
     data-onboarding-href-assignments="{{ route('assignments') }}"
     data-onboarding-href-profile="{{ route('profile') }}"
     data-onboarding-csrf="{{ csrf_token() }}">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-body">
        <div class="sp-onboarding-head">
          <div class="sp-onboarding-mascot-wrap">
            <img src="/assets/images/pathy/curious.png" data-onboarding-mascot alt="Pathy menemanimu" style="width:120px;">
            <div class="sp-onboarding-bubble" data-onboarding-bubble>Halo! Aku Pathy, panduanmu di SkillPath.</div>
          </div>
          <div>
            <span class="sp-eyebrow">PANDUAN PENGGUNAAN SKILLPATH</span>
            <h2 class="h4 fw-bold mb-2" id="spOnboardingTitle" data-onboarding-title>Kenalan dulu dengan SkillPath?</h2>
            <p class="text-secondary mb-0" data-onboarding-intro>Ikuti lima langkah singkat untuk mengenal fitur utama. Tutorial ini opsional dan bisa kamu ulang kapan saja.</p>
          </div>
        </div>
        <div data-onboarding-welcome>
          <div class="sp-onboarding-stage">
            <h3>Mulai dari kebutuhanmu</h3>
            <p>Di tiap langkah, SkillPath akan membawamu langsung ke halaman yang ditunjuk.</p>
          </div>
          <div class="sp-onboarding-footer">
            <button type="button" class="btn btn-link text-secondary" data-onboarding-skip>Nanti saja</button>
            <button type="button" class="btn btn-primary" data-onboarding-start>Mulai tutorial <i class="bi bi-arrow-right ms-1"></i></button>
          </div>
        </div>
        <div data-onboarding-steps hidden>
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="sp-onboarding-step-count" data-onboarding-count>LANGKAH 1 DARI 5</span>
            <span class="small text-secondary" data-onboarding-menu>Jelajahi Profesi</span>
          </div>
          <div class="sp-onboarding-progress mb-3"><span data-onboarding-progress style="width:20%"></span></div>
          <div class="sp-onboarding-stage">
            <h3 data-onboarding-step-title></h3>
            <p data-onboarding-step-description></p>
          </div>
          <div class="sp-onboarding-footer">
            <button type="button" class="btn btn-link text-secondary" data-onboarding-skip>Lewati tutorial</button>
            <div class="sp-onboarding-actions">
              <button type="button" class="btn btn-outline-secondary" data-onboarding-prev disabled>Kembali</button>
              <a class="btn btn-outline-primary" data-onboarding-open hidden>Buka halaman <i class="bi bi-box-arrow-up-right ms-1"></i></a>
              <button type="button" class="btn btn-primary" data-onboarding-next>Lanjut <i class="bi bi-arrow-right ms-1"></i></button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endif
<script src="/assets/js/onboarding.js"></script>
@stack('scripts')
</body>
</html>
