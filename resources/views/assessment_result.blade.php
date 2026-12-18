@extends('layouts.skillpath')

@section('page_title', 'Hasil Asesmen | SkillPath')
@section('breadcrumb', 'Hasil Asesmen')

@section('content')
<style>
@media print {
  .sidebar, .app-header, .sp-site-footer, .sp-no-print { display: none !important; }
  .app-main, main#main-content { margin: 0 !important; padding: 0 !important; width: 100% !important; max-width: 100% !important; }
  .card { box-shadow: none !important; border: 1px solid #cbd5e1 !important; break-inside: avoid; }
}
</style>

<div class="sp-learn-hero d-flex flex-wrap justify-content-between align-items-start gap-3">
  <div>
    <span class="sp-eyebrow">{{ $attempt->package === 'A' ? 'ASESMEN AWAL' : 'TES ULANG' }}</span>
    <h1 class="mt-1">Hasil {{ $attempt->profession_title }}</h1>
    <p class="mb-0">Skor per kompetensi beserta rekomendasi materi dan pembahasan soal. Hasil Asesmen Awal tersimpan terpisah dari Tes Ulang.</p>
  </div>
  <button type="button" class="btn btn-outline-primary btn-sm sp-no-print" onclick="window.print()">
    <i class="bi bi-printer me-1"></i>Cetak / Simpan PDF
  </button>
</div>

<div class="alert alert-info sp-assessment-notice" role="note">
  <strong>Hasil tes pembelajaran SkillPath.</strong> Angka ini bukan tingkat profesional, sertifikasi, atau kredensial pihak ketiga. Materi dan soal masih perlu validasi pakar.
</div>

@if (!empty($comparison))
<section class="card sp-panel mb-4 border-primary-subtle">
  <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div>
      <span class="sp-eyebrow">PERBANDINGAN PERKEMBANGAN</span>
      <h2 class="h5 mt-1 mb-1">Asesmen Awal vs Tes Ulang</h2>
      <p class="small text-secondary mb-0">
        Skor Asesmen Awal: <strong>{{ number_format($comparison['score_a'], 2, ',', '.') }}/100</strong>
        → Skor Tes Ulang: <strong>{{ number_format($comparison['score_b'], 2, ',', '.') }}/100</strong>
      </p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <span class="badge fs-6 {{ $comparison['delta'] >= 0 ? 'text-bg-success' : 'text-bg-warning' }}">
        {{ $comparison['delta'] >= 0 ? '+' : '' }}{{ number_format($comparison['delta'], 2, ',', '.') }} poin
      </span>
      <a class="btn btn-sm btn-outline-secondary sp-no-print" href="{{ url('/assessment-result?id='.$comparison['attempt_a_id']) }}">Lihat Asesmen Awal</a>
    </div>
  </div>
</section>
@endif

<div class="row g-3 mb-4">
  <div class="col-lg-4">
    <section class="card sp-panel h-100">
      <div class="card-body p-4">
        <p class="sp-eyebrow">SKOR KESELURUHAN</p>
        <div class="d-flex align-items-baseline gap-1">
          <strong class="sp-result-score" style="font-size:3rem">{{ number_format((float)$attempt->score, 2, ',', '.') }}</strong>
          <span class="text-secondary">/100</span>
        </div>
        <p class="small text-secondary mt-2 mb-0">{{ \App\Services\AssessmentHelper::status((float)$attempt->score) }}</p>
      </div>
    </section>
  </div>
  <div class="col-lg-8">
    <section class="card sp-panel h-100">
      <div class="card-body p-4">
        <h2 class="h5">Hasil menurut kompetensi</h2>
        @foreach($scores as $s)
          @php
            $pct = (float) $s['percent'];
            $cDelta = $comparison['competency_deltas'][$s['competency_code']] ?? null;
          @endphp
          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
              <span><strong>{{ $s['competency_code'] }}</strong> · {{ $s['title'] }}</span>
              <span class="d-inline-flex align-items-center gap-2">
                @if ($cDelta !== null)
                  <span class="badge {{ $cDelta >= 0 ? 'bg-success-subtle text-success-emphasis border' : 'bg-warning-subtle text-warning-emphasis border' }}">
                    {{ $cDelta >= 0 ? '+' : '' }}{{ number_format($cDelta, 1, ',', '.') }}%
                  </span>
                @endif
                <strong>{{ number_format($pct, 2, ',', '.') }}%</strong>
              </span>
            </div>
            <div class="sp-mini-progress mt-2"><span style="width:{{ max(0, min(100, $pct)) }}%;background:{{ $pct < 60 ? '#D99500' : ($pct < 80 ? '#2563EB' : '#16A34A') }}"></span></div>
            <p class="small text-secondary mt-1 mb-0">{{ $s['earned'] }}/{{ $s['possible'] }} poin · {{ $s['question_count'] }} soal</p>
          </div>
        @endforeach
      </div>
    </section>
  </div>
</div>

@if ($aiAdvice)
<div class="card sp-panel mb-4"><div class="card-body p-4"><div class="d-flex gap-3 align-items-start">
  <img src="/assets/images/pathy/animated/happy.gif" alt="Pathy" style="width:80px;" class="flex-shrink-0">
  <div><span class="sp-eyebrow">CATATAN PATHY — DIDUKUNG AI</span><p class="mb-0 mt-2">{{ $aiAdvice }}</p>
  <p class="small text-secondary mt-2 mb-0">Saran otomatis berdasarkan skormu. Tetap sampaikan ke mentor/program studi untuk arahan lebih lanjut.</p></div>
</div></div></div>
@endif

<div class="card sp-panel mb-4 sp-no-print"><div class="card-body p-4"><div class="d-flex flex-wrap align-items-center justify-content-between gap-3"><div><h2 class="h5 mb-1">Langkah berikutnya</h2><p class="small text-secondary mb-0">Materi direkomendasikan berdasarkan kompetensi dengan skor terendah.</p></div><a href="{{ route('assignments') }}" class="btn btn-primary">Lihat Rencana Belajar</a></div></div></div>
<div class="d-flex flex-wrap gap-2 mb-4 sp-no-print">
  <a class="btn btn-primary" href="{{ route('learning', ['profession_id' => (int)$attempt->profession_id]) }}">Buka Materi Belajar</a>
  <a class="btn btn-outline-primary" href="{{ route('mapping') }}"><i class="bi bi-diagram-3 me-1"></i>Lihat Hasil Pemetaan</a>
  <a class="btn btn-outline-secondary" href="{{ route('profile') }}">Lihat Riwayat</a>
</div>

<details class="card sp-panel" open>
  <summary class="card-body p-4 fw-semibold">Lihat jawaban, kunci dan pembahasan ({{ $attemptItems->count() }} soal)</summary>
  <div class="card-body pt-0">
    @foreach ($attemptItems as $q)
      @php
        $optMap = [
            'A' => $q->option_a_snapshot ?? '',
            'B' => $q->option_b_snapshot ?? '',
            'C' => $q->option_c_snapshot ?? '',
            'D' => $q->option_d_snapshot ?? '',
        ];
        $chosenText = $q->chosen_option ? ($optMap[$q->chosen_option] ?? '') : null;
        $correctText = $optMap[$q->correct_option_snapshot] ?? '';
      @endphp
      <div class="border-bottom pb-3 mb-3">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
          <strong>{{ $q->display_order }}. {{ $q->stem_snapshot }}</strong>
          <span class="badge flex-shrink-0 {{ $q->is_correct ? 'text-bg-success' : 'text-bg-danger' }}">
            {{ $q->is_correct ? 'Benar' : 'Belum tepat' }} ({{ $q->points_awarded }}/{{ $q->points_max }})
          </span>
        </div>
        <div class="small mt-2">
          <div>Jawabanmu:
            @if ($q->chosen_option)
              <strong class="{{ $q->is_correct ? 'text-success' : 'text-danger' }}">{{ $q->chosen_option }}. {{ $chosenText }}</strong>
            @else
              <em class="text-muted">tidak dijawab</em>
            @endif
          </div>
          @if (! $q->is_correct)
            <div class="mt-1">Kunci jawaban: <strong class="text-success">{{ $q->correct_option_snapshot }}. {{ $correctText }}</strong></div>
          @endif
          @if (!empty($q->explanation_snapshot))
            <div class="mt-2 p-2 px-3 rounded-3 bg-body-tertiary text-secondary">
              <strong class="text-body">Pembahasan:</strong> {{ $q->explanation_snapshot }}
            </div>
          @endif
        </div>
      </div>
    @endforeach
  </div>
</details>

<script>try { sessionStorage.removeItem('skillpath_answers_draft_{{ $attempt->attempt_id }}'); } catch (_) {}</script>
@endsection
