{{-- V3.0.0 M1 — Dashboard: porting HTML persis dari dashboard.php V2.6.6 --}}
@extends('layouts.skillpath')

@section('page_title', 'Beranda | SkillPath')
@section('breadcrumb', 'Beranda')

@section('content')
<section class="app-view">
<div class="app-main">
<main class="container-fluid p-3 p-lg-4 sp-new-dashboard">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div><h1 class="h2 fw-bold mb-1">Halo, {{ $user->name }}</h1><p class="text-secondary mb-0">Lihat hasil terakhirmu dan lanjutkan belajar.</p></div>
    <a class="btn btn-outline-primary sp-onboarding-reopen" href="{{ url('/dashboard?tutorial=1') }}"><i class="bi bi-play-circle me-1"></i>Panduan Singkat</a>
  </div>
  <section class="card sp-panel mb-4"><div class="card-body p-4 p-lg-5">
    <div class="row align-items-center g-4">
      <div class="col-lg-8">
        <span class="sp-eyebrow">LANGKAH BERIKUTNYA</span>
        <h2 class="h3 fw-bold mt-2 mb-2">{{ $nextTitle }}</h2>
        <p class="text-secondary mb-3">{{ $nextDesc }}</p>
        @if ($activeLearning)<p class="mb-3"><span class="sp-code-pill"><i class="bi bi-briefcase me-1"></i>{{ $activeLearning->title }}</span> <a class="small text-decoration-none ms-2" href="{{ route('professions') }}">Ubah profesi</a></p>@elseif($active)<p class="text-secondary small">Profesi lama yang dipilih sudah diarsipkan. Pilih salah satu dari profesi yang tersedia aktif.</p>@endif
        <div class="d-flex gap-2 flex-wrap"><a href="{{ $nextLink }}" class="btn btn-primary">{{ $nextLabel }} <i class="bi bi-arrow-right ms-1"></i></a><a href="{{ route('learning') }}" class="btn btn-outline-primary">Materi Belajar</a>@if($lastAssessment)<a class="btn btn-outline-secondary" href="{{ url('/assessment-result?id='.$lastAssessment->attempt_id) }}">Hasil Terakhir</a>@endif</div>
      </div>
      <div class="col-lg-4 text-center"><img src="/assets/images/pathy/focus.png" alt="Pathy sedang fokus" style="width: 180px; max-width: 100%;"></div>
    </div>
  </div></section>
  <div class="row g-3 mb-4 sp-new-stat">
    @foreach ([['clipboard-check','', $assessmentCount,'Asesmen selesai'],['book','sky',$lessonCount,'Materi ditandai selesai'],['list-check','green',$pendingAssignments,'Tugas belajar aktif']] as $stat)
    <div class="col-md-4"><div class="card border-0 shadow-sm stat-card h-100"><div class="card-body"><span class="stat-icon {{ $stat[1] }}"><i class="bi bi-{{ $stat[0] }}"></i></span><strong>{{ $stat[2] }}</strong><span>{{ $stat[3] }}</span></div></div></div>
    @endforeach
  </div>
  <div class="row g-3 mb-4">
    <div class="col-xl-7"><section class="card sp-panel h-100"><div class="card-body p-4">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3"><h2 class="h5 fw-bold mb-0">Hasil Asesmen Terakhir</h2><a class="btn btn-sm btn-outline-primary" href="{{ route('assessment') }}">Asesmen &amp; Hasil</a></div>
      @if($lastAssessment)
        <div class="d-flex gap-3 align-items-center mb-3"><strong class="sp-result-score" style="font-size:2.8rem">{{ number_format((float)$lastAssessment->score,1,',','.') }}</strong><div><strong>{{ $lastAssessment->profession_title }}</strong><div class="text-secondary small">{{ $lastAssessment->package === 'A' ? 'Asesmen Awal' : 'Tes Ulang' }} · {{ \Carbon\Carbon::parse($lastAssessment->submitted_at)->translatedFormat('d M Y') }}</div></div></div>
        @foreach($lastScores as $score)
          @php($pct=(float)$score['percent'])
          <div class="mb-3"><div class="d-flex justify-content-between"><span>{{ $score['competency_code'] }}</span><strong>{{ number_format($pct,0,',','.') }}%</strong></div><div class="sp-mini-progress mt-2"><span style="width:{{ max(0,min(100,$pct)) }}%;background:{{ $pct<60?'#D99500':($pct<80?'#2563EB':'#16A34A') }}"></span></div></div>
        @endforeach
        <a href="{{ url('/assessment-result?id='.$lastAssessment->attempt_id) }}" class="btn btn-sm btn-primary">Lihat Hasil Lengkap</a>
      @else<p class="text-secondary mb-3">Belum ada hasil ujian. Kamu bisa mulai dari Asesmen Awal atau mempelajari materinya lebih dahulu.</p><a href="{{ route('assessment') }}" class="btn btn-primary btn-sm">Buka Asesmen</a>@endif
    </div></section></div>
    <div class="col-xl-5"><section class="card sp-panel h-100"><div class="card-body p-4">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3"><h2 class="h5 fw-bold mb-0">Rencana Belajar</h2><a href="{{ route('assignments') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a></div>
      @if($nextLessons->count())
        @foreach($nextLessons as $lesson)<a class="sp-assignment-link mb-2" href="{{ url('/lesson?id='.rawurlencode($lesson->lesson_code)) }}"><div><strong>{{ $lesson->lesson_title }}</strong><div class="text-secondary small">{{ $lesson->competency_title }}</div></div><i class="bi bi-arrow-right"></i></a>@endforeach
      @else<p class="text-secondary">Belum ada tugas belajar aktif. Rekomendasi muncul setelah kamu menyelesaikan asesmen.</p>@endif
      <a href="{{ route('professions') }}" class="small text-decoration-none d-inline-block mt-2">Jelajahi profesi lainnya</a>
    </div></section></div>
  </div>
  <section class="card sp-panel mb-4"><div class="card-body p-4"><h2 class="h5 fw-bold mb-3">Tahapan Belajarmu</h2><div class="row g-3">
   @foreach ([['1','Pilih profesi','professions'],['2','Ikuti Asesmen Awal','assessment'],['3','Lihat hasil tes','assessment'],['4','Pelajari materi rekomendasi','assignments'],['5','Coba Tes Ulang','assessment']] as $step)
     <div class="col-md"><a class="sp-onboarding-item text-decoration-none h-100" href="{{ route($step[2]) }}"><span class="sp-code-pill">{{ $step[0] }}</span><span>{{ $step[1] }}</span></a></div>
   @endforeach
  </div></div></section>
      <div class="modal fade sp-onboarding-modal" id="spOnboardingModal" tabindex="-1" aria-labelledby="spOnboardingTitle" aria-hidden="true"
           data-onboarding-modal
           data-onboarding-auto="{{ $onboardingAuto?'1':'0' }}"
           data-onboarding-status="{{ $onboardingState->status }}"
           data-onboarding-step="{{ (int)$onboardingState->current_step }}"
           data-onboarding-csrf="{{ csrf_token() }}">
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content">
            <div class="modal-body">
              <div class="sp-onboarding-head">
                <img src="/assets/images/pathy/curious.png" alt="Pathy bertanya-tanya" style="width:120px;">
                <div>
                  <span class="sp-eyebrow">PANDUAN PENGGUNAAN SKILLPATH</span>
                  <h2 class="h4 fw-bold mb-2" id="spOnboardingTitle" data-onboarding-title>Kenalan dulu dengan SkillPath?</h2>
                  <p class="text-secondary mb-0" data-onboarding-intro>Lihat lima langkah utama SkillPath. Tutorial dapat dilewati kapan saja.</p>
                </div>
              </div>
              <div data-onboarding-welcome>
                <div class="sp-onboarding-stage">
                  <h3>Mulai dari kebutuhanmu</h3>
                  <p>Kamu bebas melewati tutorial dan kembali membukanya dari Beranda.</p>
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
                  <h3 data-onboarding-step-title>Jelajahi pilihan karier</h3>
                  <p data-onboarding-step-description>Pilih profesi untuk melihat tiga kompetensi dasar dan materi belajarnya.</p>
                </div>
                <div class="sp-onboarding-footer">
                  <button type="button" class="btn btn-link text-secondary" data-onboarding-skip>Lewati tutorial</button>
                  <div class="sp-onboarding-actions">
                    <button type="button" class="btn btn-outline-secondary" data-onboarding-prev disabled>Kembali</button>
                    <button type="button" class="btn btn-primary" data-onboarding-next>Lanjut <i class="bi bi-arrow-right ms-1"></i></button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
</main>
</div>
</section>
@endsection
