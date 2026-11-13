@extends('layouts.skillpath')

@section('page_title', 'Asesmen & Hasil | SkillPath')
@section('breadcrumb', 'Asesmen & Hasil')

@section('content')
<section class="app-view">
<div class="app-main">
<main class="container-fluid p-3 p-lg-4">
<div class="sp-learn-hero"><span class="sp-eyebrow">ASESMEN &amp; HASIL</span><h1>Asesmen {{ $profession['title'] }}</h1><p>Kerjakan 24 soal pada tiga kompetensi, lihat skor per kompetensi, dan dapatkan rekomendasi materi.</p></div>
<div class="alert alert-warning sp-assessment-notice" role="note"><strong>{{ $reviewLabel }}.</strong> Hasil tes hanya menunjukkan performa pada soal internal SkillPath, bukan sertifikasi profesi.</div>
<div class="row g-3 mb-4">
@foreach ($competencies as $c)
<div class="col-lg-4"><div class="sp-competency-tile"><span class="sp-code-pill">{{ $c['competency_code'] }}</span><h2 class="h6 mt-2 mb-1">{{ $c['title'] }}</h2><p class="small text-secondary mb-0">{{ $c['objective'] }}</p></div></div>
@endforeach
</div>
<div class="card sp-panel"><div class="card-body p-4"><div class="row g-4"><div class="col-lg-7"><h2 class="h5">Aturan pengerjaan</h2><ul class="small text-secondary"><li>Asesmen Awal membantu mengetahui kemampuan awal. Tes Ulang tersedia setelah Asesmen Awal selesai.</li><li>Alokasikan sekitar 40 menit. Belum ada batas waktu otomatis.</li><li>Setiap soal memiliki satu jawaban benar. Semua jawaban wajib diisi sebelum submit.</li><li>Nilai tiap kompetensi dinormalisasi dari bobot soal, lalu ketiganya dirata-ratakan.</li><li>Setelah dikirim, hasil tersimpan. Setiap tes saat ini hanya dapat diselesaikan satu kali per profesi.</li><li>Tes Ulang berisi soal berbeda. Tingkat kesetaraannya belum divalidasi.</li></ul></div><div class="col-lg-5"><div class="sp-assess-choice"><h3 class="h6">Asesmen Awal</h3><p class="small text-secondary">24 soal · 3 kompetensi</p>@if(!$attemptA)<form method="post">@csrf<input type="hidden" name="action" value="start"><input type="hidden" name="profession_id" value="{{ $pid }}"><input type="hidden" name="package" value="A"><button class="btn btn-primary w-100" type="submit">Mulai Asesmen Awal</button></form>@else<a class="btn w-100 {{ $attemptA['status']==='submitted'?'btn-outline-primary':'btn-primary' }}" href="{{ $attemptA['status']==='submitted' ? '/assessment-result?id=' : '/assessment-take?id=' }}{{ (int)$attemptA['attempt_id'] }}">{{ $attemptA['status']==='submitted'?'Lihat Hasil Asesmen Awal':'Lanjutkan Asesmen Awal' }}</a>@endif</div><div class="sp-assess-choice mt-3"><h3 class="h6">Tes Ulang</h3><p class="small text-secondary">24 soal berbeda</p>@if(!$attemptB)<form method="post">@csrf<input type="hidden" name="action" value="start"><input type="hidden" name="profession_id" value="{{ $pid }}"><input type="hidden" name="package" value="B"><button class="btn btn-primary w-100" type="submit">Mulai Tes Ulang</button></form>@else<a class="btn w-100 {{ $attemptB['status']==='submitted'?'btn-outline-primary':'btn-primary' }}" href="{{ $attemptB['status']==='submitted' ? '/assessment-result?id=' : '/assessment-take?id=' }}{{ (int)$attemptB['attempt_id'] }}">{{ $attemptB['status']==='submitted'?'Lihat Hasil Tes Ulang':'Lanjutkan Tes Ulang' }}</a>@endif</div></div></div></div></div>
</main>
</div>
</section>
@endsection
