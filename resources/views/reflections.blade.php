@extends('layouts.skillpath')

@section('page_title', 'Refleksi | SkillPath')
@section('breadcrumb', 'Refleksi')

@section('content')
<section class="app-view">
<div class="app-main">
<main class="container-fluid p-3 p-lg-4">
<div class="sp-learn-hero"><span class="sp-eyebrow">REFLEKSI</span><h1>Refleksi Belajar</h1><p>Catatan refleksi tentang pemahamanmu per profesi.</p></div>
@if(!$rows->count())<div class="sp-empty-panel"><h2>Belum ada refleksi</h2><p>Refleksi akan muncul di sini setelah kamu menuliskannya.</p>@else
<div class="row g-3">
@foreach($rows as $r)
<div class="col-lg-6"><article class="card sp-panel h-100"><div class="card-body p-4"><div class="d-flex justify-content-between align-items-start gap-2"><span class="sp-code-pill">{{ $r->profession_title }}</span><span class="small text-secondary">{{ \Carbon\Carbon::parse($r->updated_at)->translatedFormat('d M Y') }}</span></div><h2 class="h5 mt-3">{{ $r->title }}</h2><p class="text-secondary small">{{ \Illuminate\Support\Str::limit($r->content, 160) }}</p></div></article></div>
@endforeach
</div>@endif
</main>
</div>
</section>
@endsection
