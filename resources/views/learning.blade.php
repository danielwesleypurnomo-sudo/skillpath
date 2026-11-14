{{-- V3.0.0 M5 — Materi Belajar: porting 1:1 dari learning.php V2.6.6 --}}
@extends('layouts.skillpath')

@section('page_title', 'Materi Belajar | SkillPath')
@section('breadcrumb', 'Materi Belajar')

@section('content')
<div class="sp-learn-hero"><span class="sp-eyebrow">MATERI BELAJAR</span><h1>Materi Belajar</h1><p>Pilih profesi, baca materi, dan kerjakan latihan. Kamu juga bisa mengikuti asesmen awal sebelum belajar.</p></div>
<div class="d-flex flex-wrap gap-2 mb-4" aria-label="Pilih profesi">
@foreach ($professions as $p)
<a class="btn {{ (int)$p['profession_id'] === $pid ? 'btn-primary' : 'btn-outline-primary' }} btn-sm rounded-pill" href="{{ route('learning', ['profession_id' => (int)$p['profession_id']]) }}">{{ $p['title'] }}</a>
@endforeach
</div>
@if ($profession)
@php
  $lessonsByComp = [];
  foreach ($competencies as $c) {
      $lessonsByComp[$c['competency_code']] = DB::table('assessment_lessons')
          ->where('competency_code', $c['competency_code'])
          ->orderBy('sequence_no')
          ->get(['lesson_code', 'title', 'sequence_no']);
  }
@endphp
<div class="card sp-panel mb-4"><div class="card-body p-4"><div class="d-flex flex-wrap gap-3 align-items-center justify-content-between"><div><span class="sp-eyebrow">MATERI PROFESI YANG SEDANG DILIHAT</span><h2 class="h4 mb-2">{{ $profession['title'] }}</h2><p class="text-secondary mb-2">{{ $profession['description'] }}</p><span class="sp-ibm-label"><i class="bi bi-link-45deg"></i> Referensi topik: IBM SkillsBuild, konten SkillPath orisinal</span><div class="small text-secondary mt-2">Modul yang ditandai selesai tidak berarti kompetensinya sudah terbukti dikuasai. <a href="{{ route('methodology') }}">Dasar penilaian</a>.</div></div><a href="{{ route('assessment', ['profession_id' => $pid]) }}" class="btn btn-primary">Buka Asesmen <i class="bi bi-arrow-right ms-1"></i></a></div>
<div class="mt-3 d-flex flex-wrap gap-2"><a class="btn btn-sm btn-outline-secondary" href="{{ route('assignments') }}">Rencana Belajar</a><a class="btn btn-sm btn-outline-secondary" href="{{ route('resources', ['profession_id' => (int)$pid]) }}">Referensi Materi</a>@if (!empty($last['A']) && ($last['A']['status'] ?? null) === 'submitted')<a class="btn btn-sm btn-outline-primary" href="{{ url('/assessment-result?id='.(int)$last['A']['attempt_id']) }}">Hasil Asesmen Awal · {{ $last['A']['score'] }}/100</a>@endif @if (!empty($last['B']) && ($last['B']['status'] ?? null) === 'submitted')<a class="btn btn-sm btn-outline-success" href="{{ url('/assessment-result?id='.(int)$last['B']['attempt_id']) }}">Hasil Tes Ulang · {{ $last['B']['score'] }}/100</a>@endif</div></div></div>
<div class="row g-3">
@foreach ($competencies as $c)
@php
  $lessons = $lessonsByComp[$c['competency_code']] ?? collect();
  $done = $lessons->filter(fn ($l) => ! empty($progress[$l->lesson_code]))->count();
@endphp
<div class="col-lg-4"><section class="card sp-panel h-100"><div class="card-body p-4"><span class="sp-code-pill">{{ $c['competency_code'] }}</span><h3 class="h5 mt-3">{{ $c['title'] }}</h3><p class="small text-secondary">{{ $c['objective'] }}</p><div class="sp-mini-progress mb-2"><span style="width:{{ count($lessons) ? (int)(100 * $done / count($lessons)) : 0 }}%"></span></div><p class="small text-secondary">{{ $done }} dari {{ count($lessons) }} materi ditandai selesai</p><div class="list-group list-group-flush mb-3">
@foreach ($lessons as $l)
<a class="list-group-item list-group-item-action px-0 d-flex justify-content-between gap-2 align-items-center" href="{{ route('lesson', ['id' => $l->lesson_code]) }}"><span>{{ $l->title }}</span><span class="d-flex gap-2 align-items-center">{{ ($progress[$l->lesson_code] ?? false) ? '<i class="bi bi-check-circle-fill text-success"></i>' : '' }}<i class="bi bi-chevron-right small text-secondary"></i></span></a>
@endforeach
</div></div></section></div>
@endforeach
</div>
@else
<p>Belum ada materi tersedia. Hubungi pengelola SkillPath.</p>
@endif
@endsection
