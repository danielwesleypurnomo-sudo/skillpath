@extends('layouts.skillpath')

@section('page_title', 'Referensi IBM SkillsBuild | SkillPath')
@section('breadcrumb', 'Referensi Pembelajaran')

@section('content')
<section class="app-view">
<div class="app-main">
<main class="container-fluid p-3 p-lg-4">
<div class="sp-learn-hero"><span class="sp-eyebrow">REFERENSI KURIKULUM</span><h1>Referensi Pembelajaran</h1><p>SkillPath menyusun materi dan soal sendiri dengan mengacu pada topik pembelajaran IBM SkillsBuild.</p></div>
<div class="d-flex flex-wrap gap-2 mb-4">@foreach($professions as $p)<a class="btn {{ (int)$p['profession_id']===$pid ? 'btn-primary' : 'btn-outline-primary' }} btn-sm rounded-pill" href="{{ url('/resources?profession_id='.((int)$p['profession_id'])) }}">{{ $p['title'] }}</a>@endforeach</div>
@if($profession)
<div class="card sp-panel mb-4"><div class="card-body p-4"><h2 class="h5">{{ $profession['title'] }}</h2><p class="small text-secondary mb-0">Tautan dapat menuju katalog IBM. Sebagian kursus mungkin memerlukan akun atau akses organisasi mitra.</p></div></div>
<div class="row g-3">
@foreach($comp as $c)
<div class="col-lg-4"><article class="card sp-panel h-100"><div class="card-body p-4"><span class="sp-code-pill">{{ $c['competency_code'] }}</span><h3 class="h5 mt-3">{{ $c['title'] }}</h3><p class="small">{{ $c['objective'] }}</p><strong class="small">Kursus yang dijadikan acuan</strong><p class="small text-secondary">{{ $c['source_title'] ?? '-' }}</p>@if(!empty($c['source_url']))<a class="btn btn-sm btn-outline-primary mb-2" target="_blank" rel="noopener noreferrer" href="{{ $c['source_url'] }}">Lihat katalog</a>@endif</div></article></div>
@endforeach
</div>
@else
<p>Belum ada referensi tersedia. Hubungi pengelola SkillPath.</p>
@endif
<div class="alert alert-info mt-4"><strong>Catatan atribusi:</strong> Tautan kursus pada data masih dapat mengarah ke katalog umum, bukan halaman modul langsung. <br><strong>Hubungan dengan IBM:</strong> IBM SkillsBuild merupakan sumber referensi eksternal. SkillPath tidak berafiliasi, disetujui, atau memberikan sertifikat dari IBM.</div>
</main>
</div>
</section>
@endsection
