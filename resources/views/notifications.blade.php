@extends('layouts.skillpath')

@section('page_title', 'Notifikasi | SkillPath')
@section('breadcrumb', 'Notifikasi')

@section('content')
<section class="app-view">
<div class="app-main">
<main class="container-fluid p-3 p-lg-4">
<div class="sp-learn-hero"><span class="sp-eyebrow">NOTIFIKASI</span><h1>Notifikasi</h1><p>Aktivitas dan pembaruan akunmu.</p></div>
@if(!$rows->count())<div class="sp-empty-panel"><h2>Belum ada notifikasi</h2><p>Notifikasi akan muncul saat ada aktivitas akun.</p>@else
<div class="row g-3">
@foreach($rows as $r)
<div class="col-lg-6"><article class="card sp-panel {{ $r->is_read ? '' : 'border-primary' }}"><div class="card-body p-4"><div class="d-flex justify-content-between align-items-start gap-2"><strong>{{ $r->title }}</strong><span class="small text-secondary">{{ \Carbon\Carbon::parse($r->created_at)->translatedFormat('d M Y H:i') }}</span></div><p class="small text-secondary mb-0">{{ $r->message }}</p></div></article></div>
@endforeach
</div>@endif
</main>
</div>
</section>
@endsection
