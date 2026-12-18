{{-- Admin Hasil Asesmen dengan pencarian, filter paket, sorting, dan pagination --}}
@extends('admin.layout')

@section('page_title', 'Hasil Ujian | SkillPath Admin')

@php
  $sortLink = function (string $col) use ($sort, $dir) {
      $nextDir = ($sort === $col && $dir === 'asc') ? 'desc' : 'asc';
      return request()->fullUrlWithQuery(['sort' => $col, 'dir' => $nextDir, 'page' => 1]);
  };
  $sortIcon = function (string $col) use ($sort, $dir) {
      if ($sort !== $col) return 'bi-arrow-down-up text-muted opacity-50';
      return $dir === 'asc' ? 'bi-sort-up text-primary' : 'bi-sort-down text-primary';
  };
@endphp

@section('content')
<div class="sp-page-intro"><div><h1>Hasil Asesmen</h1><p>Riwayat nilai ujian internal yang telah dikirim pengguna.</p></div></div>

<section class="card sp-panel mb-4"><div class="card-body p-4"><h2 class="h5 mb-3">Ringkasan per Profesi</h2><div class="table-responsive"><table class="table align-middle mb-0">
<thead><tr><th>Profesi</th><th>Jenis tes</th><th class="text-end">Ujian selesai</th><th class="text-end">Rata-rata skor</th></tr></thead>
<tbody>
@foreach ($summary as $r)
<tr><td>{{ $r->profession_title }}</td><td>{{ $r->package === 'A' ? 'Asesmen Awal' : 'Tes Ulang' }}</td><td class="text-end">{{ (int)$r->participants }}</td><td class="text-end"><strong>{{ number_format((float)$r->average_score, 1, ',', '.') }}</strong>/100</td></tr>
@endforeach
@if (!$summary->count())<tr><td colspan="4" class="text-secondary text-center">Belum ada hasil asesmen.</td></tr>@endif
</tbody>
</table></div></div></section>

<section class="card sp-panel"><div class="card-body p-4">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h2 class="h5 mb-0">Daftar Hasil Ujian</h2>
    <span class="small text-secondary">Menampilkan <strong>{{ $results->firstItem() ?? 0 }}–{{ $results->lastItem() ?? 0 }}</strong> dari <strong>{{ $results->total() }}</strong> hasil</span>
  </div>

  <form method="get" class="row g-2 align-items-center mb-3" role="search">
    <div class="col-md-5">
      <input name="q" class="form-control form-control-sm" value="{{ $q }}" placeholder="Cari nama, email, atau profesi..." aria-label="Cari hasil ujian">
    </div>
    <div class="col-6 col-md-2">
      <select name="package" class="form-select form-select-sm" aria-label="Filter jenis tes" onchange="this.form.submit()">
        <option value="">Semua paket</option>
        <option value="A" {{ $package === 'A' ? 'selected' : '' }}>Asesmen Awal (A)</option>
        <option value="B" {{ $package === 'B' ? 'selected' : '' }}>Tes Ulang (B)</option>
      </select>
    </div>
    <div class="col-6 col-md-2">
      <select name="per_page" class="form-select form-select-sm" aria-label="Jumlah per halaman" onchange="this.form.submit()">
        @foreach ([10, 15, 20, 50] as $pp)
          <option value="{{ $pp }}" {{ (int)$perPage === $pp ? 'selected' : '' }}>{{ $pp }} / halaman</option>
        @endforeach
      </select>
    </div>
    <input type="hidden" name="sort" value="{{ $sort }}">
    <input type="hidden" name="dir" value="{{ $dir }}">
    <div class="col-md-3 d-flex gap-2">
      <button class="btn btn-primary btn-sm flex-grow-1" type="submit"><i class="bi bi-search me-1"></i>Cari</button>
      @if ($q !== '' || $package !== '')
        <a href="{{ route('admin.results') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
      @endif
    </div>
  </form>

  <div class="table-responsive"><table class="table align-middle mb-0">
    <thead>
      <tr>
        <th><a href="{{ $sortLink('user_name') }}" class="text-decoration-none text-reset d-inline-flex align-items-center gap-1">Pengguna <i class="bi {{ $sortIcon('user_name') }}"></i></a></th>
        <th><a href="{{ $sortLink('profession_title') }}" class="text-decoration-none text-reset d-inline-flex align-items-center gap-1">Profesi <i class="bi {{ $sortIcon('profession_title') }}"></i></a></th>
        <th>Jenis tes</th>
        <th><a href="{{ $sortLink('score') }}" class="text-decoration-none text-reset d-inline-flex align-items-center gap-1">Skor <i class="bi {{ $sortIcon('score') }}"></i></a></th>
        <th><a href="{{ $sortLink('submitted_at') }}" class="text-decoration-none text-reset d-inline-flex align-items-center gap-1">Selesai <i class="bi {{ $sortIcon('submitted_at') }}"></i></a></th>
      </tr>
    </thead>
    <tbody>
    @foreach ($results as $r)
      <tr>
        <td><strong>{{ $r->user_name }}</strong><div class="small text-secondary">{{ $r->user_email }}</div></td>
        <td>{{ $r->profession_title }}</td>
        <td><span class="badge {{ $r->package === 'A' ? 'bg-primary-subtle text-primary-emphasis border' : 'bg-success-subtle text-success-emphasis border' }}">{{ $r->package === 'A' ? 'Asesmen Awal' : 'Tes Ulang' }}</span></td>
        <td><strong>{{ number_format((float)$r->score, 2, ',', '.') }}</strong>/100</td>
        <td class="text-nowrap">{{ \Carbon\Carbon::parse($r->submitted_at)->translatedFormat('d M Y H:i') }}</td>
      </tr>
    @endforeach
    @if (!$results->count())<tr><td colspan="5" class="text-secondary text-center py-4">Belum ada hasil asesmen yang cocok.</td></tr>@endif
    </tbody>
  </table></div>

  @if ($results->hasPages())
    <div class="mt-3 d-flex justify-content-end">
      {{ $results->links() }}
    </div>
  @endif
</div></section>
<p class="small text-secondary mt-3">Angka mencakup akun demo. Hasil ujian internal bukan sertifikasi pihak ketiga atau bukti kesiapan kerja.</p>
@endsection
