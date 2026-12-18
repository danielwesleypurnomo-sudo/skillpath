{{-- Detail Materi dengan reading progress bar & Pathy AI adaptif tema + quick prompts --}}
@extends('layouts.skillpath')

@section('page_title', $lesson->title . ' | SkillPath')
@section('breadcrumb', 'Materi Belajar')

@section('content')
<style>
  .sp-tutor-panel { z-index: 1080 !important; animation: none !important; background: #ffffff !important; box-shadow: 0 20px 55px rgba(15, 36, 84, .22) !important; }
  html[data-bs-theme="dark"] .sp-tutor-panel { background: #0f1d31 !important; border-color: #2d4463 !important; box-shadow: 0 22px 60px rgba(0, 0, 0, .55) !important; }
  .sp-tutor-bubble-pathy { background: #fbfdff; color: #1e293b; border: 1px solid #dbe7f6; max-width: 92%; }
  html[data-bs-theme="dark"] .sp-tutor-bubble-pathy { background: #162943; color: #eaf3ff; border-color: #2d4463; }
  .sp-tutor-chip { font-size: 12px; padding: 4px 10px; border-radius: 999px; border: 1px solid var(--bs-border-color); background: var(--bs-tertiary-bg); color: var(--bs-body-color); cursor: pointer; transition: border-color .15s, background-color .15s, color .15s; }
  .sp-tutor-chip:hover, .sp-tutor-chip:focus-visible { border-color: #2563EB; color: #2563EB; background: #EFF6FF; outline: none; }
  html[data-bs-theme="dark"] .sp-tutor-chip { background: #162943; border-color: #334e70; color: #dbeafe; }
  html[data-bs-theme="dark"] .sp-tutor-chip:hover, html[data-bs-theme="dark"] .sp-tutor-chip:focus-visible { background: #1e3a5f; border-color: #60a5fa; color: #f0f9ff; }
</style>

<div class="sp-reading-progress" aria-hidden="true"><span id="spReadingFill" style="width:0%"></span></div>
@push('scripts')
<script>
  (function () {
    var fill = document.getElementById('spReadingFill');
    if (!fill) return;
    function update() {
      var h = document.documentElement;
      var max = h.scrollHeight - h.clientHeight;
      var pct = max > 0 ? Math.min(100, Math.round(h.scrollTop / max * 100)) : 100;
      fill.style.width = pct + '%';
    }
    document.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    update();
  })();
</script>
@endpush

<div class="sp-page-intro">
  <div>
    <a class="small text-decoration-none" href="{{ route('assignments') }}"><i class="bi bi-arrow-left me-1"></i>Kembali ke Rencana Belajar</a>
    <p class="sp-eyebrow mt-3 mb-1">{{ $lesson->competency_code }} · {{ $lesson->competency_title ?? '' }}</p>
    <h1>{{ $lesson->title }}</h1>
    <p>Profesi: {{ $lesson->profession_title ?? '-' }}</p>
  </div>
  <span class="badge {{ $isDone ? 'text-bg-success' : 'text-bg-secondary' }} align-self-start">{{ $isDone ? 'Ditandai selesai' : 'Belum selesai' }}</span>
</div>

<div class="row g-4">
  <div class="col-xl-8"><article class="card sp-panel"><div class="card-body p-4 p-lg-5 sp-lesson-copy">
    <h2 class="h5">Materi pembelajaran</h2><p>{!! nl2br(e($lesson->content)) !!}</p>
    @if ($guide)
    <section class="sp-lesson-guided mt-4" aria-labelledby="guided-learning-heading"><h2 class="h5" id="guided-learning-heading">Pelajari lebih dalam</h2>
      <div class="sp-example-box mb-3"><strong>Target belajar</strong><p class="mb-0 mt-2">{{ $guide->learning_target }}</p></div>
      <h3 class="h6 mt-4">Langkah latihan terbimbing</h3><p>{!! nl2br(e($guide->guided_activity)) !!}</p>
      <h3 class="h6 mt-4">Kesalahan yang perlu dihindari</h3><p>{!! nl2br(e($guide->common_mistake)) !!}</p>
      <div class="sp-example-box mt-3"><h3 class="h6">Cek pemahaman</h3><p>{{ $guide->quick_check }}</p>
        <details><summary>Periksa jawaban dan alasannya</summary><p class="mt-2 mb-0">{!! nl2br(e($guide->quick_answer)) !!}</p></details></div>
      <p class="small text-secondary mt-3">Latihan ini untuk belajar mandiri. Jawaban di sini tidak ikut menentukan skor ujian.</p>
    </section>
    @endif
    <h2 class="h5 mt-4">Contoh penerapan</h2><div class="sp-example-box">{!! nl2br(e($lesson->worked_example)) !!}</div>
    <h2 class="h5 mt-4">Latihan mandiri</h2><p>{!! nl2br(e($lesson->practice_prompt)) !!}</p>
    <details class="sp-answer-guide"><summary>Lihat panduan pembahasan latihan</summary><p class="mt-2 mb-0">{!! nl2br(e($lesson->practice_guidance)) !!}</p></details>
    <hr>
    <form method="post" action="{{ route('lesson.complete', ['id' => $lesson->lesson_code]) }}" data-sp-loading-title="Menyimpan Progres Belajar..." data-sp-loading="Menandai materi ini selesai dan memperbarui Rencana Belajarmu.">@csrf<input type="hidden" name="action" value="complete"><button class="btn btn-primary" type="submit">{{ $isDone ? 'Sudah selesai ✓' : 'Tandai materi selesai' }}</button><a class="btn btn-outline-secondary ms-2" href="{{ route('assignments') }}">Kembali ke Rencana Belajar</a></form>
  </div></article></div>

  <div class="col-xl-4">
    <aside class="card sp-panel"><div class="card-body p-4">
      <h2 class="h6">Dasar penyusunan materi</h2>
      <p class="small text-secondary">Konten ini merupakan materi orisinal SkillPath. Struktur kompetensi mengacu pada koleksi terbuka SkillsCommons (CC BY) — SkillPath tidak berafiliasi dengan penyedia kredensial eksternal mana pun.</p>
      @if ($sourceRecord)
      <p class="small mb-1"><strong>Kursus atau topik terkait:</strong> {{ $sourceRecord->catalog_course_titles }}</p>
      <p class="small text-secondary mb-2">{{ $sourceRecord->reference_scope }}</p>
      <a href="{{ $sourceRecord->public_catalog_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">Lihat koleksi terbuka</a>
      <p class="small text-secondary mt-2">Tautan membuka pencarian koleksi terbuka SkillsCommons. Isi koleksi di luar SkillPath belum diperiksa secara menyeluruh.</p>
      @endif
      <hr>
      <p class="small text-secondary mb-2">Latihan mandiri belum dinilai otomatis. Menandai selesai hanya mencatat progres, bukan bukti penguasaan kemampuan.</p>
      <a class="small" href="{{ route('methodology') }}">Metode penilaian dan sumber kredensial</a>
    </div></aside>
  </div>
</div>

{{-- Pathy AI · Asisten Belajar (floating widget di luar grid agar z-index selalu di atas) --}}
<aside class="card sp-panel sp-tutor-panel" id="pathyTutorCard" hidden>
  <div class="card-body p-4">
    <div class="d-flex align-items-center gap-2 mb-3">
      <img src="/assets/images/pathy/animated/happy.gif" alt="Pathy AI" style="width:44px;height:44px;">
      <div><strong>Pathy AI</strong> <span class="badge bg-primary-subtle text-primary-emphasis border ms-1">Asisten Belajar</span></div>
      <button type="button" class="btn btn-sm btn-link text-secondary ms-auto p-1" id="tutorClear" title="Bersihkan riwayat chat" aria-label="Bersihkan riwayat chat"><i class="bi bi-trash3"></i></button>
      <button type="button" class="btn-close" data-tutor-close aria-label="Tutup Pathy AI"></button>
    </div>
    <div id="tutorLog" class="d-grid gap-2 mb-2" style="max-height:300px;overflow-y:auto;">
      <div class="rounded-3 p-2 px-3 small sp-tutor-bubble-pathy">Halo! Aku Pathy. Tanya apa saja tentang materi <strong>{{ $lesson->title }}</strong> — aku jelaskan berdasarkan isinya.</div>
    </div>
    <div class="d-flex flex-wrap gap-1 mb-2" id="tutorQuickPrompts" aria-label="Contoh pertanyaan cepat">
      <button type="button" class="sp-tutor-chip" data-tutor-prompt="Ringkas poin utama materi ini secara singkat.">Ringkas materi</button>
      <button type="button" class="sp-tutor-chip" data-tutor-prompt="Berikan contoh sederhana dari materi ini.">Beri contoh</button>
      <button type="button" class="sp-tutor-chip" data-tutor-prompt="Apa kesalahan umum yang harus dihindari di materi ini?">Kesalahan umum</button>
    </div>
    <form id="tutorForm" class="input-group" data-url="{{ route('lesson.tutor', ['id' => $lesson->lesson_code]) }}" data-lesson-code="{{ $lesson->lesson_code }}">
      <input type="text" id="tutorQuestion" class="form-control" maxlength="500" placeholder="Tanya soal materi belajar..." autocomplete="off">
      <button class="btn btn-primary" type="submit" id="tutorSend" aria-label="Kirim pertanyaan"><i class="bi bi-send"></i></button>
    </form>
    @php $tutorEnabled = app(\App\Services\AiTutorService::class)->enabled(); @endphp
    @if (! $tutorEnabled)
    <p class="small text-secondary mt-2 mb-0"><i class="bi bi-info-circle me-1"></i>Pathy AI belum dikonfigurasi di server ini.</p>
    @endif
  </div>
</aside>

<button type="button" id="pathyFab" class="sp-tutor-fab" aria-expanded="false" aria-controls="pathyTutorCard">
  <img src="/assets/images/pathy/animated/happy.gif" alt="" aria-hidden="true"><span>Tanya Pathy</span>
</button>

<script>
  (function () {
    var fab = document.getElementById('pathyFab');
    var panel = document.getElementById('pathyTutorCard');
    if (!fab || !panel) return;
    function setOpen(open) {
      panel.hidden = !open;
      fab.setAttribute('aria-expanded', open ? 'true' : 'false');
      fab.style.display = open ? 'none' : '';
    }
    fab.addEventListener('click', function () { setOpen(true); });
    panel.querySelector('[data-tutor-close]').addEventListener('click', function () { setOpen(false); });
    setOpen(false);
  })();
</script>
@push('scripts')
<script src="/assets/js/tutor.js"></script>
@endpush
@endsection
