@extends('layouts.skillpath')

@section('page_title', 'Jelajahi Profesi | SkillPath')
@section('breadcrumb', 'Jelajahi Profesi')

@section('content')
  {{-- V3.0.1 — banner kontekstual via query param (menggantikan flash yang tidak reliabel di artisan serve) --}}
  @if (request()->query('catatan') === 'pilih-profesi')
  <div class="sp-server-flash alert alert-warning alert-dismissible fade show" role="alert">
    Pilih salah satu dari profesi yang tersedia terlebih dahulu, lalu buka Asesmen &amp; Hasil.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
  </div>
  @endif

  <div class="mb-4"><h1 class="h2 fw-bold mb-1">Jelajahi Profesi</h1><p class="text-secondary mb-0">Pilih satu dari profesi yang tersedia dan lihat kompetensi dasar yang akan dipelajari.</p></div>

  <form class="profession-filter-bar mb-4" method="get">
    <div class="profession-search-group">
      <div class="input-group input-group-lg profession-search-input">
        <span class="input-group-text search-prefix" aria-hidden="true"><i class="bi bi-search"></i></span>
        <input class="form-control" name="q" value="{{ $q }}" placeholder="Cari profesi..." aria-label="Cari profesi">
        <button class="btn btn-primary profession-search-button" type="submit"><i class="bi bi-search me-2"></i><span>Cari</span></button>
      </div>
    </div>
    <div class="profession-category-group">
      <label for="professionCategory" class="visually-hidden">Kategori profesi</label>
      <select id="professionCategory" class="form-select form-select-lg profession-category-select" name="category" aria-label="Filter kategori profesi" onchange="this.form.submit()">
        <option value="">Semua kategori</option>
        @foreach ($categories as $c)
          <option value="{{ $c }}" {{ $category === $c ? 'selected' : '' }}>{{ $c }}</option>
        @endforeach
      </select>
    </div>
  </form>

  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex gap-2" role="group" aria-label="Katalog profesi"><a class="btn btn-sm btn-primary" href="{{ route('professions') }}"><i class="bi bi-grid me-1"></i>Semua Profesi</a><a class="btn btn-sm btn-outline-primary" href="{{ route('saved-professions') }}"><i class="bi bi-bookmark me-1"></i>Tersimpan</a></div>
  </div>

  @if ($detail)
  <div id="detail-profesi" class="card sp-panel border-0 shadow-sm mb-4"><div class="card-body p-4">
    <h2 class="fw-bold mt-1">{{ $detail->title }}</h2>
    <p class="text-secondary">{{ $detail->description }}</p>
    <h3 class="h6 mt-2">Kompetensi dasar yang dipelajari</h3>
    <div class="row g-3 mb-4">@foreach($detailCompetencies as $c)<div class="col-md-4"><div class="sp-competency-tile h-100"><span class="sp-code-pill">{{ $c->competency_code }}</span><strong class="d-block mt-2">{{ $c->title }}</strong><p class="text-secondary small mb-0 mt-2">{{ $c->objective }}</p></div></div>@endforeach</div>
    <form method="post" action="{{ route('professions') }}" class="mt-3" data-sp-loading-title="Memperbarui Profesi Aktif..." data-sp-loading="Menyiapkan halaman asesmen dan pemetaan untuk {{ $detail->title }}.">
      @csrf
      <input type="hidden" name="action" value="select_profession">
      <input type="hidden" name="profession_id" value="{{ (int)$detail->profession_id }}">
      <button class="btn btn-primary rounded-pill px-4" type="submit">Pilih &amp; Mulai Asesmen</button>
    </form>
  </div></div>
  @endif

  <form id="compareForm" action="{{ route('compare') }}" method="get" class="sp-compare-toolbar mb-3">
    <span><i class="bi bi-columns-gap me-2"></i>Bandingkan dua profesi berdasarkan kompetensi yang dipelajari.</span><button class="btn btn-outline-primary btn-sm" id="compareSubmit" type="submit" disabled>Bandingkan (<span id="compareCounter">0</span>/2)</button>
  </form>

  <div class="row g-3">
    @foreach ($professions as $p)
    <div class="col-md-6 col-xl-4">
      <article class="card border-0 shadow-sm h-100 profession-card-bs">
        <div class="card-body p-4 d-flex flex-column">
          <div class="d-flex justify-content-between align-items-center gap-2"><label class="small text-secondary d-flex align-items-center gap-2"><input type="checkbox" name="ids[]" class="form-check-input sp-compare-check" form="compareForm" value="{{ (int)$p->profession_id }}">Bandingkan</label>@if($p->is_saved)<span class="sp-state sp-state-saved"><i class="bi bi-bookmark-fill"></i> Tersimpan</span>@endif</div>
          <span class="badge align-self-start mt-2 rounded-pill bg-primary-subtle text-primary-emphasis border">{{ $p->category_name }}</span>
          <h2 class="h5 mt-3">{{ $p->title }}</h2>
          <p class="text-secondary small flex-grow-1">{{ $p->description }}</p>
          <div class="d-flex gap-2 mt-3 flex-wrap">
            @if ((int)$p->profession_id === $activeProfessionId)
              <span class="badge rounded-pill text-bg-success align-self-center">Profesi aktif</span>
              <a class="btn btn-primary rounded-pill px-3" href="{{ url('/assessment?profession_id='.$p->profession_id) }}">Lanjutkan Asesmen</a>
            @else
              <form method="post" action="{{ route('professions') }}" class="d-inline" data-sp-loading-title="Memperbarui Profesi Aktif..." data-sp-loading="Mengaktifkan {{ $p->title }} dan membuka halaman asesmen.">
                @csrf
                <input type="hidden" name="action" value="select_profession">
                <input type="hidden" name="profession_id" value="{{ (int)$p->profession_id }}">
                <button class="btn btn-primary rounded-pill px-3" type="submit">Pilih &amp; Mulai Asesmen</button>
              </form>
            @endif
            <a class="btn btn-outline-primary rounded-pill px-3" href="{{ route('professions', ['id' => $p->profession_id]) }}#detail-profesi">Lihat Detail</a>
            <form method="post" action="{{ route('bookmark.toggle') }}" class="d-inline">@csrf<input type="hidden" name="profession_id" value="{{ (int)$p->profession_id }}"><input type="hidden" name="intent" value="{{ $p->is_saved ? 'remove' : 'save' }}"><button class="btn btn-light border rounded-pill px-3" type="submit" aria-label="{{ $p->is_saved ? 'Hapus dari tersimpan' : 'Simpan profesi' }}"><i class="bi bi-{{ $p->is_saved ? 'bookmark-fill' : 'bookmark' }}"></i></button></form>
          </div>
        </div>
      </article>
    </div>
    @endforeach
  </div>

  @if(!$professions->count())<div class="sp-empty-panel mt-3"><h2>Belum ada profesi yang cocok</h2><p>Coba ubah kata kunci atau kategori pencarian.</p>@if($q!==''||$category!=='')<a href="{{ route('professions') }}" class="btn btn-outline-primary">Hapus filter</a>@endif</div>@endif
@endsection
