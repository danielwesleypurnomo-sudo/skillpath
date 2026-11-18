@extends('layouts.skillpath')

@section('page_title', 'Hasil Asesmen | SkillPath')
@section('breadcrumb', 'Hasil Asesmen')

@section('content')
<div class="sp-learn-hero"><h1>Hasil {{ $attempt->profession_title }}</h1><p>Skor per kompetensi beserta rekomendasi materi. Hasil Asesmen Awal tersimpan terpisah dari Tes Ulang.</p></div>
<div class="alert alert-info sp-assessment-notice" role="note"><strong>Hasil tes pembelajaran SkillPath.</strong> Angka ini bukan tingkat profesional, sertifikasi, atau kredensial pihak ketiga. Materi dan soal masih perlu validasi pakar.</div>
<div class="row g-3 mb-4">
  <div class="col-lg-4"><section class="card sp-panel h-100"><div class="card-body p-4"><p class="sp-eyebrow">SKOR KESELURUHAN</p><strong class="sp-result-score" style="font-size:3rem">{{ number_format((float)$attempt->score, 2, ',', '.') }}</strong><span class="text-secondary">/100</span><p class="small text-secondary mt-2 mb-0">{{ \App\Services\AssessmentHelper::status((float)$attempt->score) }}</p></div></section></div>
  <div class="col-lg-8"><section class="card sp-panel h-100"><div class="card-body p-4"><h2 class="h5">Hasil menurut kompetensi</h2>
    @foreach($scores as $s)
      @php($pct = (float)$s['percent'])
      <div class="mb-3"><div class="d-flex justify-content-between"><span><strong>{{ $s['competency_code'] }}</strong> · {{ $s['title'] }}</span><strong>{{ number_format($pct, 2, ',', '.') }}%</strong></div><div class="sp-mini-progress mt-2"><span style="width:{{ max(0, min(100, $pct)) }}%;background:{{ $pct < 60 ? '#D99500' : ($pct < 80 ? '#2563EB' : '#16A34A') }}"></span></div><p class="small text-secondary mt-1 mb-0">{{ $s['earned'] }}/{{ $s['possible'] }} poin · {{ $s['question_count'] }} soal</p></div>
    @endforeach
  </div></section></div>
</div>
@if ($aiAdvice)
<div class="card sp-panel mb-4"><div class="card-body p-4"><div class="d-flex gap-3 align-items-start">
  <img src="/images/pathy/animated/happy.gif" alt="Pathy" style="width:80px;" class="flex-shrink-0">
  <div><span class="sp-eyebrow">CATATAN PATHY — DIDUKUNG AI</span><p class="mb-0 mt-2">{{ $aiAdvice }}</p>
  <p class="small text-secondary mt-2 mb-0">Saran otomatis berdasarkan skormu. Tetap sampaikan ke mentor/program studi untuk arahan lebih lanjut.</p></div>
</div></div></div>
@endif
<div class="card sp-panel mb-4"><div class="card-body p-4"><div class="d-flex flex-wrap align-items-center justify-content-between gap-3"><div><h2 class="h5 mb-1">Langkah berikutnya</h2><p class="small text-secondary mb-0">Materi direkomendasikan berdasarkan kompetensi dengan skor terendah.</p></div><a href="{{ route('assignments') }}" class="btn btn-primary">Lihat Rencana Belajar</a></div></div></div>
<div class="d-flex flex-wrap gap-2 mb-4"><a class="btn btn-primary" href="{{ route('learning', ['profession_id' => (int)$attempt->profession_id]) }}">Buka Materi Belajar</a><a class="btn btn-outline-primary" href="{{ route('mapping') }}"><i class="bi bi-diagram-3 me-1"></i>Lihat Hasil Pemetaan</a><a class="btn btn-outline-secondary" href="{{ route('profile') }}">Lihat Riwayat</a></div>

<details class="card sp-panel"><summary class="card-body p-4 fw-semibold">Lihat jawaban, kunci dan pembahasan {{ $attempt->attempt_id ? '' : '' }} soal</summary><div class="card-body pt-0">
  @php($items = DB::table('assessment_attempt_items')->where('attempt_id', $attempt->attempt_id)->orderBy('display_order')->get())
  @foreach ($items as $q)
    <div class="border-bottom pb-3 mb-3">
      <strong>{{ $q->display_order }}. {{ $q->stem_snapshot }}</strong>
      <div class="small mt-2">Jawabanmu:
        @if ($q->chosen_option)
          <strong class="{{ $q->is_correct ? 'text-success' : 'text-danger' }}">{{ $q->chosen_option }}</strong>
        @else
          <em class="text-muted">tidak dijawab</em>
        @endif
        · Kunci: <strong>{{ $q->correct_option_snapshot }}</strong>
        · Poin: {{ $q->points_awarded }}/{{ $q->points_max }}
      </div>
    </div>
  @endforeach
</div></details>

<script>try { sessionStorage.removeItem('skillpath_answers_draft_{{ $attempt->attempt_id }}'); } catch (_) {}</script>
@endsection
