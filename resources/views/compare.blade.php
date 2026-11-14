{{-- V3.0.0 M5 — Bandingkan Profesi: porting 1:1 dari compare.php V2.6.6 --}}
@extends('layouts.skillpath')

@section('page_title', 'Bandingkan Profesi | SkillPath')
@section('breadcrumb', 'Jelajahi Profesi')

@section('content')
<a class="sp-link-back" href="{{ route('professions') }}"><i class="bi bi-arrow-left me-2"></i>Jelajahi Profesi</a>
<div class="sp-page-intro"><div><h1>Bandingkan Dua Profesi</h1><p>Lihat perbedaan kompetensi dasar dan materi yang tersedia. Ini bukan penilaian kecocokan pribadi.</p></div></div>
@if (! $valid)
<div class="sp-empty-panel"><h2>Pilih dua profesi</h2><p>Pilih tepat dua profesi pada halaman katalog untuk melihat perbandingannya.</p><a class="btn btn-primary" href="{{ route('professions') }}">Jelajahi Profesi</a></div>
@else
<div class="row g-3 mb-4">
@foreach ($professions as $p)
<div class="col-lg-6"><article class="card sp-panel h-100"><div class="card-body p-4"><span class="sp-eyebrow">{{ $p->category_name }}</span><h2 class="h4 mt-2">{{ $p->title }}</h2><p class="text-secondary">{{ $p->description }}</p><h3 class="h6 mt-4 mb-3">Kompetensi yang dipelajari</h3>
@foreach (($competencies[(int)$p->profession_id] ?? []) as $c)<div class="mb-3"><span class="sp-code-pill">{{ $c['competency_code'] }}</span><strong class="d-block mt-2">{{ $c['title'] }}</strong><p class="text-secondary small mb-0">{{ $c['objective'] }}</p></div>@endforeach
<a href="{{ route('learning', ['profession_id' => (int)$p->profession_id]) }}" class="btn btn-primary mt-2">Lihat Materi</a></div></article></div>
@endforeach
</div>
@endif
@endsection
