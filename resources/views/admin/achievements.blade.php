{{-- V3.0.0 M4 — Admin Achievement: porting dari admin/achievements.php V2.6.6 --}}
@extends('admin.layout')

@section('page_title', 'SkillPath Admin')

@section('content')
<div class="mb-4"><h1 class="h2 fw-bold">Kelola Achievement</h1><p class="text-secondary">Admin dapat mengubah nama, deskripsi, kategori, ikon, dan status badge. Kode aturan tetap terkunci agar riwayat pencapaian tidak berubah.</p></div>
@if ($edit)
<section class="card border-0 shadow-sm mb-4"><div class="card-body p-4"><h2 class="h5">Edit: {{ $edit->title }}</h2>
<form method="post" class="row g-3">@csrf<input type="hidden" name="action" value="save"><input type="hidden" name="achievement_id" value="{{ (int)$editId }}">
  <div class="col-md-6"><label class="form-label">Kode aturan (tetap)</label><input class="form-control" disabled value="{{ $edit->code }}"></div>
  <div class="col-md-6"><label class="form-label" for="badgeTitle">Judul Badge</label><input class="form-control" id="badgeTitle" name="title" maxlength="100" required value="{{ old('title', $edit->title) }}"></div>
  <div class="col-12"><label class="form-label" for="badgeDesc">Deskripsi</label><textarea class="form-control" id="badgeDesc" name="description" required maxlength="255" rows="2">{{ old('description', $edit->description) }}</textarea></div>
  <div class="col-md-6"><label class="form-label" for="badgeCat">Kategori</label><select id="badgeCat" name="category" class="form-select">
    @foreach ($categories as $key => $label)<option value="{{ $key }}" {{ $key === $edit->category ? 'selected' : '' }}>{{ $label }}</option>@endforeach
  </select></div>
  <div class="col-md-6"><label class="form-label" for="badgeIcon">Bootstrap Icon</label><input id="badgeIcon" class="form-control" name="icon" pattern="[a-z0-9-]{2,60}" value="{{ old('icon', $edit->icon) }}" required><small class="text-secondary">Contoh: award, map, calendar-week</small></div>
  <div class="col-12"><label class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" {{ (int)$edit->is_active === 1 ? 'checked' : '' }}><span class="form-check-label">Aktif ditampilkan dan dapat diperoleh</span></label></div>
  <div class="col-12"><button class="btn btn-primary">Simpan Badge</button><a href="{{ route('admin.achievements') }}" class="btn btn-link">Batal</a></div>
</form></div></section>
@endif
<section class="card border-0 shadow-sm"><div class="card-body p-4"><div class="table-responsive"><table class="table align-middle">
<thead><tr><th>Badge</th><th>Kategori</th><th>Penerima</th><th>Status</th><th>Aksi</th></tr></thead>
<tbody>
@foreach ($badges as $b)
<tr><td><i class="bi bi-{{ $b->icon }} me-2"></i><strong>{{ $b->title }}</strong><div class="small text-secondary">{{ $b->description }}</div><code>{{ $b->code }}</code></td><td>{{ $categories[$b->category] ?? $b->category }}</td><td>{{ (int)$b->earned_count }}</td><td>{{ (int)$b->is_active === 1 ? 'Aktif' : 'Nonaktif' }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.achievements', ['edit' => (int)$b->achievement_id]) }}">Edit</a></td></tr>
@endforeach
</tbody>
</table></div></div></section>
@endsection
