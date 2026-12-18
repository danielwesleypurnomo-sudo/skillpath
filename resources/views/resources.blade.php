@extends('layouts.skillpath')

@section('page_title', 'Referensi Pembelajaran | SkillPath')
@section('breadcrumb', 'Referensi Pembelajaran')

@section('content')
<div class="sp-learn-hero"><h1>Referensi Pembelajaran</h1><p>SkillPath menyusun materi dan soal sendiri. Struktur kompetensi mengacu pada koleksi terbuka SkillsCommons (CC BY, US Department of Labor).</p></div>
<div class="d-flex flex-wrap gap-2 mb-3">@foreach($professions as $p)<a class="btn {{ (int)$p['profession_id']===$pid ? 'btn-primary' : 'btn-outline-primary' }} btn-sm rounded-pill" href="{{ url('/resources?profession_id='.((int)$p['profession_id'])) }}">{{ $p['title'] }}</a>@endforeach</div>
@if(!empty($activeSkill))
<div class="alert alert-primary d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4" role="status">
  <span><i class="bi bi-funnel me-1"></i>Menampilkan rujukan tambahan terkait keterampilan: <strong>{{ $activeSkill->name }}</strong></span>
  <a href="{{ route('resources', ['profession_id' => (int)$pid]) }}" class="btn btn-sm btn-outline-primary">Tampilkan semua rujukan</a>
</div>
@endif
@if($profession)
<div class="card sp-panel mb-4"><div class="card-body p-4"><h2 class="h5">{{ $profession['title'] }}</h2><p class="small text-secondary mb-0">Tautan berikut membuka pencarian koleksi terbuka SkillsCommons untuk topik terkait. Semua koleksi berlisensi CC BY — bebas digunakan dengan atribusi.</p></div></div>
<div class="row g-3">
@foreach($comp as $c)
<div class="col-lg-4"><article class="card sp-panel h-100"><div class="card-body p-4"><span class="sp-code-pill">{{ $c['competency_code'] }}</span><h3 class="h5 mt-3">{{ $c['title'] }}</h3><p class="small">{{ $c['objective'] }}</p><strong class="small">Koleksi terbuka acuan</strong><p class="small text-secondary">{{ $c['source_title'] ?? '-' }}</p>@if(!empty($c['source_url']))<a class="btn btn-sm btn-outline-primary mb-2" target="_blank" rel="noopener noreferrer" href="{{ $c['source_url'] }}">Buka koleksi</a>@endif</div></article></div>
@endforeach
</div>
@else
<p>Belum ada referensi tersedia. Hubungi pengelola SkillPath.</p>
@endif

@if(!empty($extra))
<div class="card sp-panel mt-4 mb-4"><div class="card-body p-4">
  <h2 class="h5">Rujukan tambahan dari pengelola</h2>
  <p class="small text-secondary mb-0">Daftar berikut dikurasi administrator SkillPath untuk profesi ini. Berbeda dari koleksi terbuka di atas, rujukan ini dapat berasal dari dokumentasi resmi atau materi pihak ketiga, dan tidak selalu berlisensi CC BY.</p>
</div></div>
<div class="row g-3">
@foreach($extra as $r)
<div class="col-lg-4"><article class="card sp-panel h-100"><div class="card-body p-4">
  <span class="sp-code-pill">{{ $r['type'] }}</span>
  <h3 class="h6 mt-3">{{ $r['title'] }}</h3>
  @if(!empty($r['description']))<p class="small text-secondary">{{ $r['description'] }}</p>@endif
  @if(!empty($r['skills']))<p class="small mb-2"><strong>Keterampilan terkait:</strong> {{ implode(', ', $r['skills']) }}</p>@endif
  @if(!empty($r['url']))<a class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener noreferrer" href="{{ $r['url'] }}">Buka rujukan</a>@endif
  @if(!empty($r['source']))<p class="small text-secondary mt-2 mb-0">Sumber: {{ $r['source'] }}</p>@endif
</div></article></div>
@endforeach
</div>
@endif
<div class="alert alert-info mt-4"><strong>Atribusi lisensi:</strong> Materi referensi pada SkillsCommons dilisensikan <a href="https://creativecommons.org/licenses/by/4.0/" target="_blank" rel="noopener noreferrer">CC BY 4.0</a> oleh US Department of Labor (program TAACCCT). SkillPath tidak berafiliasi dengan SkillsCommons, US DOL, atau penyedia kredensial pihak ketiga mana pun; konten asesmen dan materi SkillPath adalah karya orisinal tim. <br><strong>Kredensial:</strong> SkillPath tidak menerbitkan kredensial resmi pihak ketiga — skor adalah hasil asesmen internal.</div>
@endsection
