{{-- V3.0.0 M5 — Profesi Tersimpan: porting 1:1 dari saved_professions.php V2.6.6 --}}
@extends('layouts.skillpath')

@section('page_title', 'Profesi Tersimpan | SkillPath')
@section('breadcrumb', 'Profesi Tersimpan')

@section('content')
  <div class="mb-4">
    <h1 class="h2 fw-bold mb-1">Profesi Tersimpan</h1>
    <p class="text-secondary mb-0">Profesi yang kamu simpan untuk dipelajari nanti.</p>
  </div>
  <form class="profession-filter-bar mb-4" method="get">
    <div class="profession-search-group">
      <div class="input-group input-group-lg profession-search-input">
        <span class="input-group-text search-prefix" aria-hidden="true"><i class="bi bi-search"></i></span>
        <input class="form-control" name="q" value="{{ $q }}" placeholder="Cari profesi tersimpan..." aria-label="Cari profesi tersimpan">
        <button class="btn btn-primary profession-search-button" type="submit"><i class="bi bi-search me-2"></i><span>Cari</span></button>
      </div>
    </div>
    <div class="profession-category-group">
      <label for="savedProfessionCategory" class="visually-hidden">Kategori profesi</label>
      <select id="savedProfessionCategory" class="form-select form-select-lg profession-category-select" name="category" aria-label="Filter kategori profesi tersimpan" onchange="this.form.submit()">
        <option value="">Semua kategori</option>
        @foreach ($categories as $c)<option value="{{ $c }}" {{ $category === $c ? 'selected' : '' }}>{{ $c }}</option>@endforeach
      </select>
    </div>
  </form>
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <a class="btn btn-sm btn-outline-primary" href="{{ route('professions') }}"><i class="bi bi-grid me-1"></i>Semua Profesi</a>
    <span class="small text-secondary">{{ count($professions) }} profesi tersimpan</span>
  </div>
  @if (count($professions))
  <form id="savedCompareForm" action="{{ route('compare') }}" method="get" class="sp-compare-toolbar mb-3">
    <span><i class="bi bi-columns-gap me-2"></i>Pilih tepat dua profesi untuk dibandingkan.</span>
    <button class="btn btn-outline-primary btn-sm" id="compareSubmit" type="submit" disabled>Bandingkan (<span id="compareCounter">0</span>/2)</button>
  </form>
  <div class="row g-3">
    @foreach ($professions as $p)
    <div class="col-md-6 col-xl-4"><article class="card border-0 shadow-sm h-100 profession-card-bs"><div class="card-body p-4 d-flex flex-column">
      <div class="d-flex justify-content-between align-items-center gap-2"><label class="small text-secondary d-flex align-items-center gap-2"><input type="checkbox" name="ids[]" class="form-check-input sp-compare-check" form="savedCompareForm" value="{{ (int)$p->profession_id }}">Bandingkan</label><span class="sp-state sp-state-saved"><i class="bi bi-bookmark-fill"></i> Tersimpan</span></div>
      <span class="badge align-self-start mt-2 rounded-pill bg-primary-subtle text-primary-emphasis border">{{ $p->category_name }}</span>
      <h2 class="h5 mt-3">{{ $p->title }}</h2><p class="text-secondary small flex-grow-1">{{ $p->description }}</p>
      <div class="d-flex gap-2 mt-3 flex-wrap"><a class="btn btn-outline-primary rounded-pill px-3" href="{{ route('professions', ['id' => (int)$p->profession_id]) }}#detail-profesi">Lihat Detail</a>
      <form method="post" action="{{ route('bookmark.toggle') }}" class="d-inline">@csrf<input type="hidden" name="profession_id" value="{{ (int)$p->profession_id }}"><input type="hidden" name="intent" value="remove"><input type="hidden" name="return_to" value="saved-professions"><button class="btn btn-light border rounded-pill px-3" type="submit" aria-label="Hapus dari profesi tersimpan"><i class="bi bi-bookmark-fill"></i></button></form></div>
    </div></article></div>
    @endforeach
  </div>
  @else
  <div class="sp-empty-panel mt-3"><h2>Belum ada profesi tersimpan</h2><p>Simpan profesi dari halaman Jelajahi Profesi agar mudah kamu temukan kembali di sini.</p><a href="{{ route('professions') }}" class="btn btn-primary">Jelajahi Profesi</a></div>
  @endif
@endsection
