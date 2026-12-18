{{-- Admin Dashboard dengan kartu statistik interaktif (shortcut) --}}
@extends('admin.layout')

@section('page_title', 'Dashboard Admin | SkillPath')

@section('content')
<div class="mb-4">
  <h1 class="h2 fw-bold mb-1">Dashboard Admin</h1>
  <p class="text-secondary mb-0">Pantau materi, ujian, dan pengguna SkillPath. Klik kartu statistik di bawah sebagai pintasan cepat.</p>
</div>

<div class="row g-3 mb-4">
@foreach ($counts as $label => $count)
  <div class="col-sm-6 col-lg-4 col-xl">
    <a href="{{ $links[$label] ?? route('admin.dashboard') }}" class="text-decoration-none text-reset d-block h-100">
      <div class="card border-0 shadow-sm admin-stat-card h-100" style="transition: transform .15s ease, box-shadow .15s ease;">
        <div class="card-body p-4 d-flex flex-column">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="admin-stat-icon"><i class="bi bi-{{ $icons[$label] }}"></i></span>
            <span class="small text-primary"><i class="bi bi-arrow-up-right"></i></span>
          </div>
          <strong>{{ $count }}</strong>
          <span>{{ $label }}</span>
        </div>
      </div>
    </a>
  </div>
@endforeach
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body p-4">
        <h2 class="h5">Kurikulum dan Bank Soal</h2>
        <p class="text-secondary">Kelola cakupan asesmen dan periksa butir soal sebelum digunakan pada ujian internal.</p>
        <div class="d-flex gap-2 flex-wrap">
          <a class="btn btn-primary btn-sm" href="{{ route('admin.assessments') }}">Buka Materi &amp; Bank Soal</a>
          <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.professions') }}">Kelola Profesi</a>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body p-4">
        <h2 class="h5">Analitik</h2>
        <p class="text-secondary">Lihat ringkasan penggunaan asesmen dan aktivitas eksplorasi.</p>
        <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.analytics') }}">Buka Analitik</a>
      </div>
    </div>
  </div>
</div>

<div class="card border-0 shadow-sm mt-4">
  <div class="card-body p-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
      <div><h2 class="h5 mb-1">Pengguna Terbaru</h2><p class="text-secondary mb-0">10 akun mahasiswa terbaru.</p></div>
      <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.users') }}">Lihat Semua Pengguna</a>
    </div>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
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
@endsection
