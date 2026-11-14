{{-- V3.0.0 M1 — Mapping: porting 1:1 dari mapping.php V2.6.6 --}}
@extends('layouts.skillpath')

@section('page_title', 'SkillPath')
@section('breadcrumb', 'Hasil Pemetaan')

@section('content')
<section class="app-view">
<div class="app-main">
<main class="container-fluid p-3 p-lg-4"><a class="sp-link-back" href="{{ route('profile') }}"><i class="bi bi-arrow-left me-1"></i>Profil &amp; Riwayat</a><div class="alert alert-info">Pemetaan pengalaman hanya catatan eksplorasi. Hasil ujian tersedia pada <a href="{{ route('assessment') }}" class="alert-link">Asesmen &amp; Hasil</a>.</div>
  <div class="mb-4"><h1 class="h2 fw-bold mb-1">Riwayat Pemetaan Pengalaman</h1><p class="text-secondary mb-0">Halaman ini menampilkan hubungan antara pengalaman lama dan daftar keterampilan. Untuk skala proyek ini, pemetaan bersifat informasional.</p>
  @if($active)
    @php($lastMapAss = DB::table('assessment_attempts')->where('user_id', auth()->id())->where('profession_id', $active->profession_id)->where('status', 'submitted')->orderByDesc('submitted_at')->orderByDesc('attempt_id')->limit(1)->first())
  @endif

  @if($active)
    <section class="card sp-panel mb-4"><div class="card-body p-4"><span class="sp-eyebrow">BUKTI PENILAIAN</span><h2 class="h5 mt-2">Hasil Tes Kompetensi Dasar</h2>@if($lastMapAss)<p class="mb-2">Skor terakhir {{ \App\Services\AssessmentHelper::packageLabel($lastMapAss->package) }}: <strong>{{ number_format((float)$lastMapAss->score, 2, ',', '.') }} / 100</strong></p><a class="btn btn-sm btn-outline-primary" href="{{ url('/assessment-result?id='.$lastMapAss->attempt_id) }}">Lihat hasil</a>@else<p class="text-secondary mb-2">Belum ada hasil ujian pada profesi ini.</p>@endif</div></section>
  @endif

  @if(!$active)
    <div class="card border-0 shadow-sm text-center"><div class="card-body p-5"><h2 class="h5">Belum ada profesi aktif</h2><p class="text-secondary">Pilih profesi dulu supaya pemetaan bisa dibuat.</p><a href="{{ route('professions') }}" class="btn btn-primary">Jelajahi Profesi</a></div></div>
  @else
    <div class="sp-context-banner"><div><h2 class="h5 mb-1">{{ $active->title }}</h2><p class="mb-0">Pemetaan ini hanya menunjukkan keterkaitan data pengalaman yang kamu catat. Bukan penilaian kompetensi.</p></div></div>
    <div class="mt-3 mb-3">
      <aside class="sp-pathy-card" aria-label="Pesan dari Pathy"><img src="/assets/images/pathy/{{ ($coverage['total'] > 0 && $coverage['reflected'] === $coverage['total']) ? 'celebrate' : 'greeting' }}.png" alt="Pathy" class="sp-pathy-img"><div class="sp-pathy-copy">
      @if($coverage['total'] > 0 && $coverage['reflected'] === $coverage['total'])
        <p>Wah, semua keterampilan di peta ini sudah punya kaitan dengan pengalamanmu! Mau coba eksplorasi profesi lain juga?</p>
        <a class="sp-pathy-link" href="{{ route('professions') }}">Jelajahi profesi lain</a>
      @else
        <p>Peta ini menunjukkan keterampilan yang sudah tercermin dan yang masih bisa kamu tambahkan dari pengalaman.</p>
      @endif
      </div></aside>
    </div>
    <section class="sp-coverage-card mb-4" aria-labelledby="mapTitle">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2"><div><h2 id="mapTitle" class="h5 fw-bold mb-1">Peta Keterampilan Interaktif</h2><p class="text-secondary small mb-0">Cakupan: {{ $coverage['reflected'] }} dari {{ $coverage['total'] }} keterampilan.</p></div></div>
      <div class="sp-coverage-track mt-3" role="progressbar" aria-label="Cakupan keterampilan terkait pengalaman" aria-valuemin="0" aria-valuemax="{{ $coverage['total'] }}" aria-valuenow="{{ $coverage['reflected'] }}"><span style="width:{{ $coverage['total'] > 0 ? round(100 * $coverage['reflected'] / $coverage['total']) : 0 }}%"></span></div>
      @if(!$rows->count())<p class="text-secondary mt-3 mb-0">Profesi ini belum mempunyai pemetaan keterampilan dari administrator.</p>@endif
      <div class="sp-skill-tree">
      @foreach($rows as $skill)
      @php($isReflected = (int)$skill->reflected === 1)
      <article class="sp-tree-node {{ $isReflected ? 'is-reflected' : 'is-unreflected' }}" data-skill-node>
        <div class="sp-node-icon"><i class="bi bi-{{ $isReflected ? 'check2-circle' : 'compass' }}" aria-hidden="true"></i></div>
        <h3>{{ $skill->name }}</h3>
        <span class="sp-node-label">{{ $isReflected ? 'Tercermin dari aktivitas' : 'Belum tercermin' }}</span>
        @if((int)$skill->is_core === 1)<span class="sp-node-label">Keterampilan inti</span>@endif
        @if($skill->description)<p>{{ $skill->description }}</p>@endif
        <details class="mt-2"><summary>Sumber dan alasan pemetaan</summary><p class="small mt-2 mb-1"><strong>Sumber:</strong> {{ $skill->mapping_source }}</p><p class="small mb-1"><strong>Metode:</strong> {{ $skill->mapping_method }}</p>@if($skill->rationale)<p class="small mb-0">{{ $skill->rationale }}</p>@endif</details>
        @if($isReflected)
        <details><summary>Asal pengalaman</summary><ul>@foreach($skill->contexts as $ctx)<li>{{ $ctx->experience_title }}: {{ $ctx->activity_name }}</li>@endforeach</ul></details>
        @else
        <p>Belum ada aktivitas tercatat yang berhubungan. Ini bukan berarti kamu belum mampu.</p>
        @endif
        <div class="d-flex flex-wrap gap-2 mt-3"><a class="btn btn-sm btn-outline-primary" href="{{ url('/resources?skill_id='.((int)$skill->skill_id)) }}">Referensi</a><a class="btn btn-sm btn-light border" href="{{ route('learning') }}">Materi</a></div>
      </article>
      @endforeach
      </div>
    </section>
    @php($already = $rows->where('reflected', 1)) @php($notYet = $rows->where('reflected', 0))
    <div class="row g-4">
      <div class="col-xl-6"><section class="card sp-panel h-100"><div class="card-body p-4"><div class="d-flex gap-2 align-items-center mb-3"><span class="sp-round-icon success"><i class="bi bi-check-circle"></i></span><h2 class="h5 mb-0">Sudah tercermin ({{ count($already) }})</h2></div>
      @foreach($already as $r)<article class="sp-skill-card"><div class="d-flex justify-content-between gap-2"><strong>{{ $r->name }}</strong><span class="sp-state sp-state-completed">Aktif</span></div>@if($r->description)<p class="small text-secondary mb-0">{{ $r->description }}</p>@endif</article>@endforeach
      @if($already->count() === 0)<p class="text-secondary">Belum ada keterampilan yang mempunyai konteks dari aktivitas pengalaman.</p><a href="{{ url('/experience-form') }}" class="btn btn-primary">Catat Pengalaman</a>@endif
      </div></section></div>
      <div class="col-xl-6"><section class="card sp-panel h-100"><div class="card-body p-4"><div class="d-flex gap-2 align-items-center mb-3"><span class="sp-round-icon warning"><i class="bi bi-lightbulb"></i></span><h2 class="h5 mb-0">Belum tercermin ({{ count($notYet) }})</h2></div>
      @foreach($notYet as $r)<article class="sp-skill-card"><div class="d-flex justify-content-between gap-2"><strong>{{ $r->name }}</strong><span class="sp-state sp-state-planned">Belum tercermin</span></div>@if($r->description)<p class="small text-secondary mb-0">{{ $r->description }}</p>@endif</article>@endforeach
      @if($notYet->count() === 0)<p class="text-secondary">Seluruh keterampilan yang tercantum telah mempunyai konteks pengalaman. Tetap periksa kualitas pengalamanmu secara mandiri.</p>@endif
      </div></section></div>
    </div>
  @endif
</main>
</div>
</section>
@endsection
