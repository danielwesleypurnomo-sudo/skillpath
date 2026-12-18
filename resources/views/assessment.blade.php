@extends('layouts.skillpath')

@section('page_title', 'Asesmen & Hasil | SkillPath')
@section('breadcrumb', 'Asesmen & Hasil')

@php
  $aSubmitted = $attemptA && ($attemptA['status'] ?? null) === 'submitted';
@endphp

@section('content')
<div class="sp-learn-hero">
  <h1>Asesmen {{ $profession['title'] }}</h1>
  <p>Kerjakan 24 soal pada tiga kompetensi (urutan soal dan opsi jawaban A–D diacak), lihat skor per kompetensi, dan dapatkan rekomendasi materi.</p>
</div>
<div class="alert alert-warning sp-assessment-notice" role="note">
  <strong>{{ $reviewLabel }}.</strong> Hasil tes hanya menunjukkan performa pada soal internal SkillPath, bukan sertifikasi profesi.
</div>

@if ($aSubmitted && $pendingA > 0 && ! $attemptB)
<div class="alert alert-info d-flex align-items-center justify-content-between flex-wrap gap-2" role="status">
  <span><i class="bi bi-journal-bookmark me-1"></i>Masih ada <strong>{{ $pendingA }} materi rekomendasi</strong> di Rencana Belajar yang belum ditandai selesai sebelum Tes Ulang.</span>
  <a href="{{ route('assignments') }}" class="btn btn-sm btn-outline-primary">Buka Rencana Belajar</a>
</div>
@endif

<div class="row g-3 mb-4">
@foreach ($competencies as $c)
<div class="col-lg-4"><div class="sp-competency-tile"><span class="sp-code-pill">{{ $c['competency_code'] }}</span><h2 class="h6 mt-2 mb-1">{{ $c['title'] }}</h2><p class="small text-secondary mb-0">{{ $c['objective'] }}</p></div></div>
@endforeach
</div>

<div class="card sp-panel"><div class="card-body p-4"><div class="row g-4">
  <div class="col-lg-7">
    <h2 class="h5">Aturan pengerjaan</h2>
    <ul class="small text-secondary">
      <li>Asesmen Awal membantu mengetahui kemampuan awal. Tes Ulang tersedia setelah Asesmen Awal selesai.</li>
      <li>Urutan soal dan pilihan jawaban (A–D) diacak pada setiap percobaan untuk menjaga objektivitas hasil.</li>
      <li>Alokasikan sekitar 40 menit. Belum ada batas waktu otomatis.</li>
      <li>Setiap soal memiliki satu jawaban benar. Semua jawaban wajib diisi sebelum submit.</li>
      <li>Nilai tiap kompetensi dinormalisasi dari bobot soal, lalu ketiganya dirata-ratakan.</li>
      <li>Setelah dikirim, hasil tersimpan. Setiap tes saat ini hanya dapat diselesaikan satu kali per profesi.</li>
    </ul>
  </div>
  <div class="col-lg-5">
    <div class="sp-assess-choice">
      <h3 class="h6">Asesmen Awal</h3>
      <p class="small text-secondary">24 soal · 3 kompetensi</p>
      @if(!$attemptA)
        <form method="post" data-sp-loading-title="Menyiapkan Soal Asesmen Awal..." data-sp-loading="Mengacak 24 soal dan opsi jawaban untuk {{ $profession['title'] }}.">
          @csrf
          <input type="hidden" name="action" value="start">
          <input type="hidden" name="profession_id" value="{{ $pid }}">
          <input type="hidden" name="package" value="A">
          <button class="btn btn-primary w-100" type="submit">Mulai Asesmen Awal</button>
        </form>
      @else
        <a class="btn w-100 {{ $aSubmitted ? 'btn-outline-primary' : 'btn-primary' }}" href="{{ $aSubmitted ? '/assessment-result?id=' : '/assessment-take?id=' }}{{ (int)$attemptA['attempt_id'] }}">
          {{ $aSubmitted ? 'Lihat Hasil Asesmen Awal (Skor ' . number_format((float)$attemptA['score'], 2, ',', '.') . '/100)' : 'Lanjutkan Asesmen Awal' }}
        </a>
      @endif
    </div>

    <div class="sp-assess-choice mt-3">
      <h3 class="h6">Tes Ulang</h3>
      <p class="small text-secondary">24 soal berbeda · evaluasi perkembangan</p>
      @if(!$attemptB)
        @if($aSubmitted)
          <form method="post" data-sp-loading-title="Menyiapkan Soal Tes Ulang..." data-sp-loading="Mengacak 24 soal baru dan opsi jawaban untuk {{ $profession['title'] }}.">
            @csrf
            <input type="hidden" name="action" value="start">
            <input type="hidden" name="profession_id" value="{{ $pid }}">
            <input type="hidden" name="package" value="B">
            <button class="btn btn-primary w-100" type="submit">Mulai Tes Ulang</button>
          </form>
        @else
          <button class="btn btn-secondary w-100" type="button" disabled aria-disabled="true">
            <i class="bi bi-lock me-1"></i>Mulai Tes Ulang
          </button>
          <p class="small text-secondary mt-2 mb-0">Tersedia setelah kamu menyelesaikan Asesmen Awal.</p>
        @endif
      @else
        <a class="btn w-100 {{ $attemptB['status']==='submitted' ? 'btn-outline-primary' : 'btn-primary' }}" href="{{ $attemptB['status']==='submitted' ? '/assessment-result?id=' : '/assessment-take?id=' }}{{ (int)$attemptB['attempt_id'] }}">
          {{ $attemptB['status']==='submitted' ? 'Lihat Hasil Tes Ulang (Skor ' . number_format((float)$attemptB['score'], 2, ',', '.') . '/100)' : 'Lanjutkan Tes Ulang' }}
        </a>
      @endif
    </div>
  </div>
</div></div></div>
@endsection
