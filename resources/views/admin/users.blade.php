{{-- Admin Pengguna dengan pencarian, filter, sorting, dan pagination --}}
@extends('admin.layout')

@section('page_title', 'Pengguna Terdaftar | SkillPath Admin')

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
<div class="mb-4">
  <h1 class="h2 fw-bold mb-1">Pengguna Terdaftar</h1>
  <p class="text-secondary mb-0">Pantau akun, profesi aktif, dan catatan pengalaman pengguna (read-only; pengelolaan kredensial akun dikelola oleh layanan SSO).</p>
</div>

<form method="get" class="card border-0 shadow-sm mb-3" role="search">
  <div class="card-body p-3">
    <div class="row g-2 align-items-center">
      <div class="col-md-5">
        <input name="q" class="form-control form-control-sm" value="{{ $q }}" placeholder="Cari nama atau email..." aria-label="Cari nama atau email">
      </div>
      <div class="col-6 col-md-2">
        <select name="role" class="form-select form-select-sm" aria-label="Filter role" onchange="this.form.submit()">
          <option value="">Semua role</option>
          <option value="user" {{ $role === 'user' ? 'selected' : '' }}>Mahasiswa (user)</option>
          <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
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
        @if ($q !== '' || $role !== '')
          <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        @endif
      </div>
    </div>
  </div>
</form>

<div class="card border-0 shadow-sm"><div class="card-body p-3 p-xl-4">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 small text-secondary">
    <span>Menampilkan <strong>{{ $rows->firstItem() ?? 0 }}–{{ $rows->lastItem() ?? 0 }}</strong> dari <strong>{{ $rows->total() }}</strong> pengguna</span>
    <span>Halaman {{ $rows->currentPage() }} dari {{ $rows->lastPage() }}</span>
  </div>
  <div class="table-responsive"><table class="table table-sm align-middle mb-0">
    <thead>
      <tr>
        <th><a href="{{ $sortLink('name') }}" class="text-decoration-none text-reset d-inline-flex align-items-center gap-1">Nama <i class="bi {{ $sortIcon('name') }}"></i></a></th>
        <th><a href="{{ $sortLink('email') }}" class="text-decoration-none text-reset d-inline-flex align-items-center gap-1">Email <i class="bi {{ $sortIcon('email') }}"></i></a></th>
        <th>Profesi Aktif</th>
        <th class="text-center"><a href="{{ $sortLink('experience_count') }}" class="text-decoration-none text-reset d-inline-flex align-items-center gap-1">Pengalaman <i class="bi {{ $sortIcon('experience_count') }}"></i></a></th>
        <th><a href="{{ $sortLink('role') }}" class="text-decoration-none text-reset d-inline-flex align-items-center gap-1">Role <i class="bi {{ $sortIcon('role') }}"></i></a></th>
        <th class="text-nowrap"><a href="{{ $sortLink('created_at') }}" class="text-decoration-none text-reset d-inline-flex align-items-center gap-1">Terdaftar <i class="bi {{ $sortIcon('created_at') }}"></i></a></th>
      </tr>
    </thead>
    <tbody>
    @foreach ($rows as $r)
    <tr>
      <td><strong>{{ $r->name }}</strong><div class="small text-secondary">{{ $r->university ?: '-' }}</div></td>
      <td class="small text-break">{{ $r->email }}</td>
      <td class="small">{{ $r->active_profession ?: 'Belum memilih' }}</td>
      <td class="text-center text-nowrap">{{ (int)$r->experience_count }}</td>
      <td><span class="badge {{ $r->role === 'admin' ? 'text-bg-warning' : 'text-bg-primary' }}">{{ $r->role }}</span></td>
      <td class="small text-nowrap">{{ \Carbon\Carbon::parse($r->created_at)->translatedFormat('d M Y') }}</td>
    </tr>
    @endforeach
    @if (!$rows->count())<tr><td colspan="6" class="text-center text-secondary py-4">Tidak ada akun yang cocok dengan pencarian.</td></tr>@endif
    </tbody>
  </table></div>
  @if ($rows->hasPages())
    <div class="mt-3 d-flex justify-content-end">
      {{ $rows->links() }}
    </div>
  @endif
</div></div>
@endsection
