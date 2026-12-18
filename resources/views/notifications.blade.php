@extends('layouts.skillpath')

@section('page_title', 'Notifikasi | SkillPath')
@section('breadcrumb', 'Notifikasi')

@section('content')
<div class="sp-learn-hero"><h1>Notifikasi</h1><p>Aktivitas dan pembaruan akunmu.</p></div>
@if(!$rows->count())
<div class="sp-empty-panel">
  <h2>Belum ada notifikasi</h2>
  <p>Notifikasi akan muncul saat kamu memilih profesi, menyimpan bookmark, atau meraih lencana baru.</p>
</div>
@else
<div class="row g-3">
@foreach($rows as $r)
  <div class="col-lg-6">
    <article class="card sp-panel {{ ($r->read_at ? '' : 'border-primary') }}">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start gap-2">
          <strong>{{ $r->title }}</strong>
          <span class="small text-secondary text-nowrap">{{ \Carbon\Carbon::parse($r->created_at)->translatedFormat('d M Y H:i') }}</span>
        </div>
        <p class="small text-secondary mb-0 mt-1">{{ $r->message }}</p>
      </div>
    </article>
  </div>
@endforeach
</div>
@endif
@endsection
