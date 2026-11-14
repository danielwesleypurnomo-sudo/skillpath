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
@endsection
