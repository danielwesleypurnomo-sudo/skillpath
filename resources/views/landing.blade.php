@extends('layouts.landing')

@section('content')
<section class="landing-view">
  <div class="ambient-background" aria-hidden="true">
    <span class="ambient-orb orb-blue" data-parallax="0.08"></span>
    <span class="ambient-orb orb-sky" data-parallax="-0.05"></span>
    <span class="ambient-orb orb-green" data-parallax="0.12"></span>
    <span class="ambient-grid"></span>
  </div>

  <nav class="navbar navbar-expand-lg border-bottom sticky-top sp-navbar landing-navbar" aria-label="Navigasi utama">
    <div class="container-fluid px-lg-5 px-3">
      <a class="navbar-brand" href="/" aria-label="SkillPath, kembali ke beranda">
        <img src="/images/skillpath-logo-horizontal-transparent.png" alt="SkillPath" class="brand-logo">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar"
              aria-controls="publicNavbar" aria-expanded="false" aria-label="Buka navigasi">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="publicNavbar">
        <ul class="navbar-nav align-items-lg-center gap-lg-3">
          <li class="nav-item"><a class="nav-link" href="#features">Fitur</a></li>
          <li class="nav-item"><a class="nav-link" href="#how">Cara Kerja</a></li>
          <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
          <li class="nav-item"><button class="theme-toggle" type="button" data-theme-toggle aria-label="Ganti mode terang atau gelap" title="Ganti tampilan"><i class="bi bi-moon-stars-fill theme-icon-dark" aria-hidden="true"></i><i class="bi bi-sun-fill theme-icon-light" aria-hidden="true"></i></button></li>
          @if ($isLoggedIn)
            <li class="nav-item"><a class="btn btn-primary rounded-pill px-4 landing-nav-cta" href="{{ $ctaHref }}"><i class="bi {{ $ctaIcon }} me-2"></i>{{ $ctaText }}</a></li>
          @else
            <li class="nav-item"><a class="nav-link" href="{{ url('/login') }}">Masuk</a></li>
            <li class="nav-item"><a class="btn btn-primary rounded-pill px-4 landing-nav-cta" href="{{ url('/register') }}">Mulai Gratis</a></li>
          @endif
        </ul>
      </div>
    </div>
  </nav>

  <main id="main-content">
    <section class="hero container-xxl py-5" aria-labelledby="landing-hero-heading">
      <div class="row align-items-center gy-5 py-lg-5">
        <div class="col-lg-7">
          <span class="brand-tagline d-inline-flex px-3 py-2 rounded-pill mb-4">Jelajahi • Uji • Pelajari • Tingkatkan</span>
          <h1 id="landing-hero-heading" class="display-2 fw-bold hero-title landing-hero-title">Kenali kemampuan dasarmu.<span class="gradient-text d-block">Tentukan langkah belajar berikutnya.</span></h1>
          <p class="lead text-secondary mt-4 hero-copy">Pilih profesi, kerjakan Asesmen Awal, lalu pelajari materi sesuai hasilmu.</p>
          <div class="d-flex flex-wrap gap-3 mt-4 landing-actions">
            <a class="btn btn-primary btn-lg rounded-pill px-4" href="{{ $ctaHref }}"><i class="bi {{ $ctaIcon }} me-2"></i>{{ $ctaText }}</a>
            <a class="btn btn-light btn-lg rounded-pill px-4 border" href="{{ $secondaryHref }}">{{ $secondaryText }}</a>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="hero-preview-wrap">
            <article class="card border-0 shadow-lg hero-preview-card" aria-label="Contoh kompetensi yang dinilai">
              <div class="card-body p-4">
                <span class="preview-eyebrow">CONTOH PROFESI</span>
                <h2 class="h3 mt-2 mb-2">{{ $landingPreview->title ?? 'Jelajahi Profesi' }}</h2>
                <p class="text-secondary preview-intro">Pelajari tiga kompetensi dasar sebelum atau sesudah asesmen awal.</p>
                @foreach ($previewSkills as $skill)
                  <div class="preview-skill-item"><span class="preview-icon" aria-hidden="true"><i class="bi bi-diagram-3"></i></span><div><strong>{{ $skill }}</strong><span class="d-block small text-secondary">Materi dan latihan tersedia</span></div></div>
                @endforeach
                @if (! $previewSkills)<p class="text-secondary small">Katalog kompetensi akan segera tersedia.</p>@endif
              </div>
            </article>
            <aside class="sp-pathy-card" aria-label="Pesan dari Pathy" data-pathy-expression="greeting">
              <span class="sp-pathy-picture"><img class="sp-pathy-art" src="/images/pathy/greeting.png" alt="Pathy, maskot SkillPath"></span>
              <div class="sp-pathy-copy">
                @if ($isAdmin)
                  <p>Hai, Admin! Kamu bisa memperbarui konten dari panel admin.</p>
                @elseif ($isLoggedIn)
                  <p>Lanjutkan materi atau lihat hasil asesmen terakhirmu.</p>
                  <a class="sp-pathy-link" href="{{ $ctaHref }}">Lanjutkan Belajar <i class="bi bi-arrow-right"></i></a>
                @else
                  <p>Hai, aku Pathy! Pilih profesi yang ingin kamu pelajari.</p>
                  <a class="sp-pathy-link" href="{{ $ctaHref }}">Mulai di SkillPath <i class="bi bi-arrow-right"></i></a>
                @endif
              </div>
            </aside>
          </div>
        </div>
      </div>
    </section>

    <section class="container-xxl sp-landing-metrics" aria-label="Informasi katalog SkillPath">
      <div class="row g-3">
        @foreach ([['Profesi', 'Tentukan bidang yang ingin dipelajari.', 'bi-briefcase'], ['Asesmen', 'Uji kompetensi dasar lewat soal berbobot.', 'bi-clipboard-check'], ['Materi', 'Pelajari panduan dan latihan mandiri.', 'bi-book']] as $m)
          <div class="col-md-4"><div class="sp-landing-metric"><i class="bi {{ $m[2] }} text-primary"></i><strong class="sp-metric-heading">{{ $m[0] }}</strong><p>{{ $m[1] }}</p></div></div>
        @endforeach
      </div>
    </section>

    <section class="container-xxl py-5 sp-landing-professions" aria-labelledby="landing-professions-heading">
      <span class="section-kicker">KATALOG PROFESI</span>
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div><h2 id="landing-professions-heading" class="landing-section-heading fw-bold mt-3">Pilih profesi untuk memulai</h2><p class="text-secondary mb-0">Tiap profesi memiliki tiga kompetensi dasar dengan materi dan soal masing-masing.</p></div>
        <a class="btn btn-outline-primary rounded-pill px-4" href="{{ $ctaHref }}">{{ $isLoggedIn ? 'Lanjutkan' : 'Lihat Semua Profesi' }}</a>
      </div>
      @if ($landingFeatured->count())
        <div class="row g-3">
          @foreach ($landingFeatured as $job)
            <div class="col-md-6 col-lg-4"><article class="sp-career-card">
              <span class="sp-career-meta">{{ $job->category_name }}</span>
              <h3 class="fw-bold mt-2 mb-2">{{ $job->title }}</h3>
              <p class="mb-3">{{ $job->description }}</p>
              <a href="{{ $isLoggedIn && ! $isAdmin ? '/professions?id='.$job->profession_id : '/register' }}" class="small fw-semibold text-decoration-none">{{ $isLoggedIn ? 'Lihat detail' : 'Mulai dengan profesi ini' }} <i class="bi bi-arrow-right"></i></a>
            </article></div>
          @endforeach
        </div>
      @else
        <p class="sp-landing-empty">Katalog profesi belum berisi data. Administrator dapat menambahkan profesi dari panel admin.</p>
      @endif
    </section>

    <section id="features" class="container-xxl py-5 landing-info-section" aria-labelledby="features-heading">
      <span class="section-kicker">KENAPA SKILLPATH?</span>
      <div class="row g-4 align-items-center landing-benefit-intro">
        <div class="col-lg-7"><h2 id="features-heading" class="landing-section-heading fw-bold">Ketahui posisimu sekarang, lalu tumbuh dari sana.</h2></div>
        <div class="col-lg-5"><p class="landing-benefit-copy mb-0">Pilih profesi, lihat hasil Asesmen Awal, dan pelajari materi yang direkomendasikan sebelum mencoba Tes Ulang.</p></div>
      </div>
      <div class="row g-3 mt-4 landing-feature-grid">
        <div class="col-md-4"><div class="landing-feature-item h-100"><span class="landing-feature-icon"><i class="bi bi-compass"></i></span><h3 class="h6 fw-bold">Jelajahi</h3><p class="small mb-0">Kenali profesi pilihanmu dan kompetensi dasarnya.</p></div></div>
        <div class="col-md-4"><div class="landing-feature-item h-100"><span class="landing-feature-icon"><i class="bi bi-clipboard-check"></i></span><h3 class="h6 fw-bold">Uji</h3><p class="small mb-0">Kerjakan Asesmen Awal dan lihat skor per kompetensi.</p></div></div>
        <div class="col-md-4"><div class="landing-feature-item h-100"><span class="landing-feature-icon"><i class="bi bi-book"></i></span><h3 class="h6 fw-bold">Pelajari</h3><p class="small mb-0">Tuntaskan materi yang direkomendasikan, tandai selesai.</p></div></div>
      </div>
    </section>

    <section id="how" class="container-xxl py-5 landing-workflow-section" aria-labelledby="how-heading">
      <div class="workflow-shell p-4 p-lg-5 rounded-5">
        <div class="text-center mb-5 workflow-heading mx-auto"><span class="section-kicker">CARA KERJA</span><h2 id="how-heading" class="landing-workflow-heading fw-bold mt-3">Empat langkah sederhana</h2></div>
        <div class="row g-4">
          @foreach ([['01', 'Jelajahi Profesi', 'Pilih bidang yang ingin kamu pelajari.'], ['02', 'Asesmen Awal', 'Coba tes awal, atau pelajari materi terlebih dahulu.'], ['03', 'Hasil & Rencana Belajar', 'Lihat skor dan materi yang disarankan.'], ['04', 'Belajar & Tes Ulang', 'Pelajari materi dan kerjakan soal baru untuk melihat perkembangan.']] as $step)
            <div class="col-md-6 col-xl-3"><div class="card border-0 h-100 workflow-card"><div class="card-body"><span class="workflow-number">{{ $step[0] }}</span><h3 class="h6 fw-bold mt-2">{{ $step[1] }}</h3><p class="small text-secondary mb-0">{{ $step[2] }}</p></div></div></div>
          @endforeach
        </div>
      </div>
    </section>

    <section id="faq" class="container-xxl py-5 mb-4 landing-faq-section" aria-labelledby="faq-heading">
      <div class="row g-4 align-items-start">
        <div class="col-lg-5"><span class="section-kicker">FAQ</span><h2 id="faq-heading" class="landing-faq-heading fw-bold">Pertanyaan yang sering muncul</h2></div>
        <div class="col-lg-7"><div class="accordion landing-faq-accordion" id="publicFaq">
          @foreach ([['Apa yang bisa saya lakukan di SkillPath?', 'Kamu bisa memilih profesi, belajar melalui materi SkillPath, mengikuti Asesmen Awal, lalu mendapat rekomendasi belajar dari hasilmu.'], ['Apakah SkillPath memberikan sertifikasi resmi IBM?', 'Tidak. Nilai berasal dari ujian internal SkillPath yang mengacu pada topik pembelajaran IBM SkillsBuild. Hasil bukan sertifikasi IBM atau prediksi kesiapan kerja.'], ['Apakah saya harus memiliki pengalaman kerja?', 'Tidak. Kamu dapat mengikuti materi dan ujian dasar meskipun belum pernah magang. Pengalaman dan refleksi tetap fitur tambahan, bukan sumber nilai ujian.'], ['Apa yang dilakukan setelah ujian?', 'SkillPath menampilkan skor tiap kompetensi, menugaskan materi sesuai kelemahan, lalu menyediakan Tes Ulang dengan soal berbeda.']] as $i => $faq)
            <div class="accordion-item"><h3 class="accordion-header" id="public-faq-heading-{{ $i }}"><button class="accordion-button {{ $i === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#public-faq-{{ $i }}" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="public-faq-{{ $i }}">{{ $faq[0] }}</button></h3><div id="public-faq-{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" aria-labelledby="public-faq-heading-{{ $i }}" data-bs-parent="#publicFaq"><div class="accordion-body">{{ $faq[1] }}</div></div></div>
          @endforeach
        </div></div>
      </div>
    </section>
  </main>

      <footer class="sp-site-footer" role="contentinfo"><div class="container-fluid px-3 px-lg-4">© 2026 SkillPath</div></footer>
</section>
@endsection
