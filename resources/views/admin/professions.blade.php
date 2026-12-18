{{-- V3.0.0 M4 — Admin Profesi: porting dari admin/professions.php V2.6.6 --}}
@extends('admin.layout')

@section('page_title', 'SkillPath Admin')

@section('content')
@if ($formMode)
<a href="{{ route('admin.professions') }}" class="back-button text-decoration-none mb-4"><span class="back-icon"><i class="bi bi-arrow-left"></i></span><span>Kembali</span></a>
<div class="card border-0 shadow-sm admin-form-card"><div class="card-body p-4 p-lg-5"><h1 class="h3 fw-bold mt-1">{{ $row ? 'Edit Profesi' : 'Tambah Profesi' }}</h1>
<form method="post" class="mt-4">@csrf<input type="hidden" name="id" value="{{ (int) ($row->profession_id ?? 0) }}">
<div class="row g-3">
  <div class="col-md-6"><label class="form-label">Nama Profesi *</label><input name="title" class="form-control" required value="{{ old('title', $row->title ?? '') }}"></div>
  <div class="col-md-6"><label class="form-label">Kategori *</label><select name="category_id" class="form-select" required><option value="">Pilih kategori</option>@foreach ($cats as $c)<option value="{{ (int)$c->category_id }}" {{ (int) old('category_id', $row->category_id ?? 0) === (int)$c->category_id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></div>
  <div class="col-12"><label class="form-label">Deskripsi *</label><textarea name="description" rows="4" class="form-control" required>{{ old('description', $row->description ?? '') }}</textarea></div>
  <div class="col-md-4"><label class="form-label">Kode Okupasi (Opsional)</label><input name="onet_code" class="form-control" value="{{ old('onet_code', $row->onet_code ?? '') }}"></div>
  <div class="col-md-4"><label class="form-label">Sumber</label><input name="source" class="form-control" value="{{ old('source', $row->source ?? 'SkillsCommons') }}"></div>
  <div class="col-md-4"><label class="form-label">Last Updated</label><input type="date" name="last_updated" class="form-control" value="{{ old('last_updated', $row->last_updated ?? '') }}"></div>
  <div class="col-12">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" id="isAssessmentActive" name="is_assessment_active" value="1" {{ old('is_assessment_active', $row ? (int)($row->is_assessment_active ?? 0) : 1) ? 'checked' : '' }}>
      <label class="form-check-label" for="isAssessmentActive">Tampilkan di katalog aktif mahasiswa (<code>assessment_professions</code>)</label>
    </div>
  </div>
</div>
<button class="btn btn-primary rounded-pill px-4 mt-4">Simpan Profesi</button>
@if ($row)<a class="btn btn-outline-primary rounded-pill px-4 mt-4" href="{{ route('admin.mappings', ['type' => 'profession', 'item_id' => (int)$row->profession_id]) }}">Atur Skills</a>@endif
</form></div></div>
@else
<div class="d-flex justify-content-between flex-wrap gap-3 mb-4"><div><h1 class="h2 fw-bold mb-1">Profesi</h1><p class="text-secondary mb-0">Kelola daftar profesi yang tampil pada halaman Jelajahi Profesi.</p></div><a class="btn btn-primary rounded-pill align-self-start" href="{{ route('admin.professions', ['form' => 1]) }}"><i class="bi bi-plus-lg me-2"></i>Tambah Profesi</a></div>
<div class="card border-0 shadow-sm"><div class="card-body p-4"><div class="table-responsive"><table class="table align-middle">
<thead><tr><th>Profesi</th><th>Kategori</th><th>Status Katalog</th><th>Skill</th><th>Sumber</th><th class="text-end">Aksi</th></tr></thead>
<tbody>
@foreach ($rows as $r)
<tr>
  <td><strong>{{ $r->title }}</strong><div class="small text-secondary">{{ mb_strimwidth($r->description, 0, 80, '...') }}</div></td>
  <td>{{ $r->category_name }}</td>
  <td><span class="badge {{ (int)($r->is_assessment_active ?? 0) === 1 ? 'text-bg-success' : 'text-bg-secondary' }}">{{ (int)($r->is_assessment_active ?? 0) === 1 ? 'Aktif' : 'Draft' }}</span></td>
  <td>{{ (int)$r->skill_count }}</td>
  <td>{{ $r->source }}</td>
  <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.professions', ['form' => 1, 'id' => (int)$r->profession_id]) }}">Edit</a>
    <form method="post" class="d-inline" data-sp-confirm="Hapus profesi ini? Pilihan profesi dan pemetaan skill terkait akan ikut terpengaruh." data-sp-confirm-intent="danger" data-sp-confirm-title="Konfirmasi Penghapusan" data-sp-confirm-cancel="Batal" data-sp-confirm-accept="Ya, Hapus">@csrf<input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="{{ (int)$r->profession_id }}"><button class="btn btn-sm btn-outline-danger">Hapus</button></form></td>
</tr>
@endforeach
</tbody>
</table></div></div></div>
@endif
@endsection
