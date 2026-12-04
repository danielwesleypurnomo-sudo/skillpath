{{-- V3.0.0 M4 — Admin Pengguna: porting dari admin/index.php view=users V2.6.6 --}}
@extends('admin.layout')

@section('page_title', 'SkillPath Admin')

@section('content')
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
<div class="card border-0 shadow-sm"><div class="card-body p-3 p-xl-4">
  <div class="table-responsive"><table class="table table-sm align-middle mb-0">
    <thead><tr><th>Nama</th><th>Email</th><th>Profesi Aktif</th><th class="text-center">Pengalaman</th><th>Role</th><th class="text-nowrap">Terdaftar</th></tr></thead>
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
</div></div>
@endsection
