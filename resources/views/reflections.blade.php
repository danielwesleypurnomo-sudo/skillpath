{{-- V3.0.0 M3 — Refleksi Saya: porting 1:1 dari reflections.php V2.6.6 --}}
@extends('layouts.skillpath')

@section('page_title', 'SkillPath')
@section('breadcrumb', 'Refleksi Saya')

@section('content')
<section class="app-view">
<div class="app-main">
<main class="container-fluid p-3 p-lg-4"><a class="sp-link-back" href="{{ route('profile') }}"><i class="bi bi-arrow-left me-1"></i>Profil &amp; Riwayat</a>
  <div class="mb-4"><h1 class="h2 fw-bold mb-1">Refleksi Saya</h1><p class="text-secondary mb-0">Catat pelajaran dan rencana pribadimu. Refleksi tidak mengubah skor ujian.</p></div>

  <div class="mb-3"><span class="sp-rhythm-mark"><i class="bi bi-calendar-week"></i> Ritme refleksi: {{ $rhythm }} minggu beruntun</span></div>

  @if(!$active)
    <div class="card border-0 shadow-sm text-center"><div class="card-body p-5"><h2 class="h5">Belum ada profesi aktif</h2><p class="text-secondary">Pilih profesi dulu supaya refleksi bisa dicatat.</p><a class="btn btn-primary" href="{{ route('professions') }}">Jelajahi Profesi</a></div></div>
  @else
    <div class="sp-context-banner mb-4"><div><strong>Profesi Aktif:</strong> {{ $active->title }}<p class="mb-0 small">Catat hal yang ingin kamu tingkatkan, pelajaran baru, atau hal yang masih membingungkan.</p></div></div>

    <div class="card border-0 shadow-sm mb-4"><div class="card-body p-4">
      <h2 class="h5">{{ $edit ? 'Edit Refleksi' : 'Tulis Refleksi' }}</h2>
      <form id="reflectionForm" method="post" action="{{ route('reflections.store') }}">
        @csrf
        <input type="hidden" name="action" value="{{ $edit ? 'update' : 'create' }}">
        @if($edit)<input type="hidden" name="reflection_id" value="{{ (int)$edit->reflection_id }}">@endif
        <div class="mb-3"><label class="form-label">Judul *</label><input name="title" class="form-control" required value="{{ $reflectionFormValues['title'] ?? '' }}"></div>
        <div class="mb-3"><label class="form-label">Apa yang kamu pelajari? *</label><textarea name="content" rows="5" class="form-control" required>{{ $reflectionFormValues['content'] ?? '' }}</textarea></div>
        <div class="mb-3"><label class="form-label">Catatan pengembangan pribadi</label><textarea name="development_note" rows="3" class="form-control">{{ $reflectionFormValues['development_note'] ?? '' }}</textarea></div>
        <div class="d-flex gap-2">
          <button class="btn btn-primary rounded-pill px-4">{{ $edit ? 'Simpan Perubahan' : 'Simpan Refleksi' }}</button>
          @if($edit)<a href="{{ route('reflections') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>@endif
        </div>
      </form>
    </div></div>

    <div class="card border-0 shadow-sm"><div class="card-body p-4"><h2 class="h5">Riwayat Refleksi</h2>
      @if(!$items->count())
      <aside class="sp-pathy-card" aria-label="Pesan dari Pathy"><img src="/assets/images/pathy/greeting.png" alt="Pathy" class="sp-pathy-img"><div class="sp-pathy-copy"><p>Belum punya catatan refleksi? Tulis saja hal baru yang kamu temukan. Tidak ada jawaban benar atau salah di sini.</p><a class="sp-pathy-link" href="#reflectionForm">Mulai dari formulir di atas</a></div></aside>
      @endif
      @foreach($items as $r)
      <div class="reflection-item"><div class="item-top"><div><strong>{{ $r->title }}</strong><div class="text-secondary small">{{ \Carbon\Carbon::parse($r->created_at)->translatedFormat('d M Y') }}</div></div><div class="item-actions"><a class="small-btn text-decoration-none" href="{{ route('reflections', ['edit' => (int)$r->reflection_id]) }}">Edit</a><form method="post" action="{{ route('reflections.store') }}" data-sp-confirm="Hapus refleksi ini?" data-sp-confirm-intent="danger" data-sp-confirm-title="Konfirmasi Penghapusan" data-sp-confirm-cancel="Batal" data-sp-confirm-accept="Ya, Hapus">@csrf<input type="hidden" name="action" value="delete"><input type="hidden" name="reflection_id" value="{{ (int)$r->reflection_id }}"><button class="small-btn text-danger" type="submit">Hapus</button></form></div><div class="reflection-content">{{ nl2br(e($r->content)) }}</div>@if($r->development_note)<div class="reflection-note small"><strong>Catatan pengembangan:</strong> {{ $r->development_note }}</div>@endif</div>
      @endforeach
    </div></div>
  @endif
</main>
</div>
</section>
@endsection
