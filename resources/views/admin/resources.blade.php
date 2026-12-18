{{-- V3.0.0 M4 — Admin Referensi: porting dari admin/resources.php V2.6.6 --}}
@extends('admin.layout')

@section('page_title', 'SkillPath Admin')

@section('content')
@if ($formMode)
<a href="{{ route('admin.resources') }}" class="sp-link-back"><i class="bi bi-arrow-left me-2"></i>Kembali ke daftar</a>
<section class="card sp-panel admin-form-card"><div class="card-body p-4 p-lg-5"><h1 class="h3 fw-bold mt-2">{{ $row ? 'Edit Sumber Karier' : 'Tambah Sumber Karier' }}</h1><p class="small text-secondary">Pilih keterampilan yang berkaitan dengan sumber referensi ini agar tampil relevan pada halaman Referensi Pembelajaran mahasiswa.</p>
<form method="post" class="sp-form-stack mt-4">@csrf<input type="hidden" name="action" value="{{ $row ? 'update' : 'create' }}"><input type="hidden" name="id" value="{{ (int) ($row->resource_id ?? 0) }}">
<div class="row g-3">
  <div class="col-md-6"><label class="form-label" for="resourceProfession">Profesi *</label><select id="resourceProfession" data-profession-skill-selector name="profession_id" required class="form-select"><option value="">Pilih profesi</option>@foreach ($professions as $p)<option value="{{ (int)$p->profession_id }}" {{ (int) old('profession_id', $row->profession_id ?? 0) === (int)$p->profession_id ? 'selected' : '' }}>{{ $p->title }}</option>@endforeach</select></div>
  <div class="col-md-6"><label class="form-label" for="resourceTitle">Judul *</label><input id="resourceTitle" name="title" maxlength="180" required class="form-control" value="{{ old('title', $row->title ?? '') }}"></div>
  <div class="col-md-6"><label class="form-label" for="resourceType">Jenis sumber *</label><input id="resourceType" name="type" maxlength="100" required class="form-control" placeholder="Contoh: Referensi Keterampilan" value="{{ old('type', $row->type ?? '') }}"></div>
  <div class="col-md-6"><label class="form-label" for="resourceSource">Penerbit / Penyedia</label><input id="resourceSource" name="source" maxlength="120" class="form-control" value="{{ old('source', $row->source ?? '') }}"></div>
  <div class="col-12"><label class="form-label" for="resourceUrl">URL *</label><input id="resourceUrl" type="url" name="url" maxlength="500" required class="form-control" value="{{ old('url', $row->url ?? '') }}"></div>
  <div class="col-12"><label class="form-label" for="resourceDescription">Deskripsi</label><textarea id="resourceDescription" name="description" class="form-control" rows="3">{{ old('description', $row->description ?? '') }}</textarea></div>
</div>
<fieldset class="sp-resource-skills mt-4"><legend class="h6">Keterampilan yang terkait (opsional)</legend><p class="small text-secondary">Pilih profesi terlebih dahulu agar keterampilan yang tepat muncul. Jika tidak memilih apa pun, sumber menjadi referensi umum profesi.</p><div class="row g-2" id="resourceSkillOptions">
@foreach ($allSkills as $s)
<div class="col-md-6" data-skill-profession="{{ (int)$s->profession_id }}"><label class="check-option"><input type="checkbox" name="skill_ids[]" value="{{ (int)$s->skill_id }}" {{ in_array((int)$s->skill_id, $linked, true) ? 'checked' : '' }} class="form-check-input"><span>{{ $s->name }}</span></label></div>
@endforeach
</div></fieldset>
<div class="d-flex gap-2"><button class="btn btn-primary">Simpan Sumber</button><a href="{{ route('admin.resources') }}" class="btn btn-outline-secondary">Batal</a></div></form></div></section>
@else
<div class="sp-page-intro"><div><h1>Sumber Karier &amp; Referensi</h1><p>Kelola rujukan belajar tambahan yang dikurasi pengelola untuk mendukung setiap profesi dan keterampilan.</p></div><a class="btn btn-primary" href="{{ route('admin.resources', ['form' => 1]) }}"><i class="bi bi-plus-lg me-2"></i>Tambah Sumber</a></div>
<section class="card sp-panel"><div class="card-body p-4"><div class="table-responsive"><table class="table align-middle">
<thead><tr><th>Judul</th><th>Profesi</th><th>Jenis</th><th>Tautan skill</th><th class="text-end">Aksi</th></tr></thead>
<tbody>
@foreach ($rows as $r)
<tr><td><strong>{{ $r->title }}</strong><div class="small text-secondary">{{ $r->source ?: 'Tanpa penyedia' }}</div></td><td>{{ $r->profession_title }}</td><td>{{ $r->type }}</td><td>{{ (int)$r->skill_count }}</td>
  <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.resources', ['form' => 1, 'id' => (int)$r->resource_id]) }}">Edit</a>
  <form method="post" class="d-inline" data-sp-confirm="Hapus referensi ini?" data-sp-confirm-intent="danger" data-sp-confirm-title="Konfirmasi Penghapusan" data-sp-confirm-cancel="Batal" data-sp-confirm-accept="Ya, Hapus">@csrf<input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="{{ (int)$r->resource_id }}"><button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>
@endforeach
@if (!$rows->count())<tr><td colspan="5" class="text-secondary text-center">Belum ada referensi.</td></tr>@endif
</tbody>
</table></div></div></section>
@endif
@endsection
