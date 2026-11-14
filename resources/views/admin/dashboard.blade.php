{{-- V3.0.0 M4 — Admin Dashboard: porting dari admin/index.php V2.6.6 --}}
@extends('admin.layout')

@section('page_title', 'SkillPath Admin')

@section('content')
@if ($adminSection === 'users')
<div class="mb-4">
  <h1 class="h2 fw-bold mb-1">Pengguna Terdaftar</h1>
  <p class="text-secondary mb-0">Pantau akun, profesi aktif, dan jumlah catatan pengguna. Isi pengalaman serta refleksi tetap milik pengguna.</p>
</div>
<form method="get" class="mb-3" role="search">
  <div class="input-group">
    <input name="q" class="form-control" value="{{ $q }}" placeholder="Cari nama atau email..." aria-label="Cari nama atau email">
    <button class="btn btn-primary" type="submit">Cari</button>
  </div>
</form>
<div class="card border-0 shadow-sm"><div class="card-body p-4">
  <div class="table-responsive"><table class="table align-middle">
    <thead><tr><th>Nama</th><th>Email</th><th>Profesi Aktif</th><th>Pengalaman</th><th>Refleksi</th><th>Role</th><th>Terdaftar</th></tr></thead>
    <tbody>
    @foreach ($rows as $r)
    <tr>
      <td><strong>{{ $r->name }}</strong><div class="small text-secondary">{{ $r->university ?: '-' }}</div></td>
      <td>{{ $r->email }}</td>
      <td>{{ $r->active_profession ?: 'Belum memilih' }}</td>
      <td class="text-nowrap">{{ (int)$r->experience_count }}</td>
      <td class="text-nowrap">{{ (int)$r->reflection_count }}</td>
      <td><span class="badge {{ $r->role === 'admin' ? 'text-bg-warning' : 'text-bg-primary' }}">{{ $r->role }}</span></td>
      <td class="text-nowrap">{{ \Carbon\Carbon::parse($r->created_at)->translatedFormat('d M Y') }}</td>
    </tr>
    @endforeach
    @if (!$rows->count())<tr><td colspan="7" class="text-center text-secondary py-4">Tidak ada akun yang cocok dengan pencarian.</td></tr>@endif
    </tbody>
  </table></div>
</div></div>
@else
<div class="mb-4"><h1 class="h2 fw-bold mb-1">Dashboard Admin</h1><p class="text-secondary mb-0">Pantau materi, ujian, dan pengguna SkillPath.</p></div>
<div class="row g-3 mb-4">
@foreach ($counts as $label => $count)
<div class="col-sm-6 col-lg-4 col-xl"><div class="card border-0 shadow-sm admin-stat-card h-100"><div class="card-body p-4"><span class="admin-stat-icon"><i class="bi bi-{{ $icons[$label] }}"></i></span><strong>{{ $count }}</strong><span>{{ $label }}</span></div></div></div>
@endforeach
</div>
<div class="row g-3">
  <div class="col-lg-7"><div class="card border-0 shadow-sm h-100"><div class="card-body p-4"><h2 class="h5">Kurikulum dan Bank Soal</h2><p class="text-secondary">Kelola cakupan asesmen dan periksa butir soal sebelum digunakan pada ujian internal.</p><div class="d-flex gap-2 flex-wrap"><a class="btn btn-primary btn-sm" href="{{ route('admin.assessments') }}">Buka Materi &amp; Bank Soal</a><a class="btn btn-outline-primary btn-sm" href="{{ route('admin.professions') }}">Kelola Profesi</a></div></div></div></div>
  <div class="col-lg-5"><div class="card border-0 shadow-sm h-100"><div class="card-body p-4"><h2 class="h5">Analitik</h2><p class="text-secondary">Lihat ringkasan penggunaan asesmen dan aktivitas eksplorasi.</p><a class="btn btn-outline-primary btn-sm" href="{{ route('admin.analytics') }}">Buka Analitik</a></div></div></div>
</div>
<div class="card border-0 shadow-sm mt-4">
  <div class="card-body p-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
      <div><h2 class="h5 mb-1">Pengguna Terbaru</h2><p class="text-secondary mb-0">10 akun terbaru.</p></div>
      <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.users') }}">Lihat Semua Pengguna</a>
    </div>
    <div class="table-responsive">
      <table class="table align-middle">
        <thead><tr><th>Nama</th><th>Email</th><th>Profesi Aktif</th></tr></thead>
        <tbody>
          @foreach ($recentUsers as $ru)
            <tr><td>{{ $ru->name }}</td><td>{{ $ru->email }}</td><td>{{ $ru->active_profession ?: 'Belum memilih' }}</td></tr>
          @endforeach
          @if (!$recentUsers->count())<tr><td colspan="3" class="text-center text-secondary">Belum ada pengguna terdaftar.</td></tr>@endif
        </tbody>
      </table>
    </div>
  </div>
</div>
@endif
@endsection
