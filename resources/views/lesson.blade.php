{{-- V3.0.0 M5 — Detail Materi: porting 1:1 dari lesson.php V2.6.6 --}}
@extends('layouts.skillpath')

@section('page_title', $lesson->title . ' | SkillPath')
@section('breadcrumb', 'Materi Belajar')

@php
  $comp = DB::table('assessment_competencies')->where('competency_code', $lesson->competency_code)->first();
  $profession = $comp ? DB::table('professions')->where('profession_id', $comp->profession_id)->first() : null;
  $sourceRecord = null;
  try {
      $sourceRecord = DB::table('assessment_source_register')->where('competency_code', $lesson->competency_code)->first();
  } catch (\Throwable $e) { /* tabel sumber belum ada */ }
@endphp

@section('content')
<div class="sp-page-intro"><div><a class="small text-decoration-none" href="{{ route('learning', ['profession_id' => $comp->profession_id ?? null]) }}"><i class="bi bi-arrow-left me-1"></i>Kembali ke Materi Belajar</a><p class="sp-eyebrow mt-3 mb-1">{{ $lesson->competency_code }} · {{ $comp->title ?? '' }}</p><h1>{{ $lesson->title }}</h1><p>Profesi: {{ $profession->title ?? '-' }}</p></div><span class="badge {{ $isDone ? 'text-bg-success' : 'text-bg-secondary' }} align-self-start">{{ $isDone ? 'Ditandai selesai' : 'Belum selesai' }}</span></div>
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
    <form method="post" action="{{ route('lesson.complete', ['id' => $lesson->lesson_code]) }}">@csrf<input type="hidden" name="action" value="complete"><button class="btn btn-primary" type="submit">{{ $isDone ? 'Tandai ulang' : 'Tandai selesai' }}</button><a class="btn btn-outline-secondary ms-2" href="{{ route('assignments') }}">Lihat Rencana Belajar</a></form>
  </div></article></div>
  <div class="col-xl-4"><aside class="card sp-panel"><div class="card-body p-4">
    <h2 class="h6">Dasar penyusunan materi</h2>
    <p class="small text-secondary">Konten ini merupakan materi orisinal SkillPath yang mengikuti topik kursus IBM SkillsBuild. Materi ini tidak diterbitkan, dinilai, atau disertifikasi oleh IBM.</p>
    @if ($sourceRecord)
    <p class="small mb-1"><strong>Kursus atau topik terkait:</strong> {{ $sourceRecord->catalog_course_titles }}</p>
    <p class="small text-secondary mb-2">{{ $sourceRecord->reference_scope }}</p>
    <a href="{{ $sourceRecord->public_catalog_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">Lihat katalog IBM</a>
    <p class="small text-secondary mt-2">Tautan menuju katalog publik, bukan salinan atau jaminan akses ke modul IBM. Isi kursus yang memerlukan login belum diperiksa secara menyeluruh.</p>
    @elseif (!empty($lesson->source_url))
    <a href="{{ $lesson->source_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">Lihat katalog IBM</a>
    @endif
    <hr>
    <p class="small text-secondary mb-2">Latihan mandiri belum dinilai otomatis. Menandai selesai hanya mencatat progres, bukan bukti penguasaan kemampuan.</p>
    <a class="small" href="{{ route('methodology') }}">Metode penilaian dan sumber kredensial</a>
  </div></aside></div>
</div>
@endsection
