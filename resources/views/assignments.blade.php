{{-- V3.0.0 M2 — Rencana Belajar: porting dari assignments.php V2.6.6 --}}
@extends('layouts.skillpath')

@section('page_title', 'Rencana Belajar | SkillPath')
@section('breadcrumb', 'Rencana Belajar')

@section('content')
<section class="app-view">
<div class="app-main">
<main class="container-fluid p-3 p-lg-4">
<div class="sp-learn-hero"><span class="sp-eyebrow">RENCANA BELAJAR</span><h1>Rencana Belajarmu</h1><p>Materi ini ditugaskan dari skor per kompetensi. Pelajari materi yang disarankan, lalu coba Tes Ulang. Menandai materi selesai bukan bukti penguasaan.</p></div>
<div class="d-flex flex-wrap gap-2 mb-4"><a href="{{ url('/plans') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-journal-text me-1"></i>Catatan Rencana Pribadi</a><a href="{{ route('assessment') }}" class="btn btn-sm btn-outline-primary">Buka Asesmen</a></div>
@if(!$rows->count())<div class="sp-empty-panel"><h2>Belum ada rencana belajar</h2><p>Ikuti Asesmen Awal untuk mendapat rekomendasi materi sesuai hasilmu.</p><a class="btn btn-primary" href="{{ route('assessment') }}">Buka Asesmen</a></div>@else
<div class="row g-3">
@foreach($rows as $r)
<div class="col-lg-6"><article class="card sp-panel h-100"><div class="card-body p-4"><div class="d-flex justify-content-between gap-2 align-items-start"><span class="sp-code-pill">{{ $r->profession_title }} · {{ $r->competency_code }}</span><span class="badge {{ $r->status==='completed' ? 'text-bg-success' : 'text-bg-primary' }}">{{ $r->status==='completed' ? 'Selesai' : 'Ditugaskan' }}</span></div><h2 class="h5 mt-3">{{ $r->lesson_title }}</h2><p class="small text-secondary mb-2">Kompetensi: {{ $r->competency_title }}</p><p class="small text-secondary mb-3">Skor dari {{ \App\Services\AssessmentHelper::packageLabel($r->package) }}: {{ $r->source_score }}% · {{ ['dasar'=>'Pelajari dasar','penguatan'=>'Latihan penguatan','lanjutan'=>'Tantangan lanjutan'][$r->recommendation_type] ?? $r->recommendation_type }}</p><a class="btn btn-sm btn-primary" href="{{ url("/lesson?id=".rawurlencode($r->lesson_code)) }}"">{{ $r->status==='completed'?'Ulas Materi':'Pelajari Materi' ?></a><a class="btn btn-sm btn-outline-secondary" href="assessment_result.php?id={{ (int)$r->attempt_id }}?>">Lihat Hasil</a></div></article></div>
@endforeach
</div>@endif
</main>
</div>
</section>
@endsection
