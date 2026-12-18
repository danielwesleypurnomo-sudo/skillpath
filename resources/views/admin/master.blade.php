{{-- V3.0.0 M4 — Admin Master Data: porting dari admin/master.php V2.6.6 --}}
@extends('admin.layout')

@section('page_title', 'SkillPath Admin')

@php
$idcol = ['categories' => 'category_id', 'activities' => 'activity_id', 'tools' => 'tool_id', 'skills' => 'skill_id'][$type];
@endphp

@section('content')
<div class="mb-3"><h1 class="h2 fw-bold mb-1">Master Data · {{ $title }}</h1><p class="text-secondary mb-0">Tambah, ubah, atau hapus data master yang digunakan pada SkillPath.</p></div>
<ul class="nav nav-pills gap-2 mb-4" aria-label="Jenis master data">
  @foreach (['categories' => 'Kategori Profesi', 'skills' => 'Keterampilan', 'activities' => 'Aktivitas', 'tools' => 'Perangkat'] as $tabKey => $tabLabel)
    <li class="nav-item">
      <a class="nav-link {{ $type === $tabKey ? 'active' : 'bg-body-tertiary text-body border' }}" href="{{ route('admin.master', ['type' => $tabKey]) }}">{{ $tabLabel }}</a>
    </li>
  @endforeach
</ul>
<div class="row g-3">
  <div class="col-lg-4"><div class="card border-0 shadow-sm"><div class="card-body p-4"><h2 class="h5">{{ $edit ? 'Edit' : 'Tambah' }} {{ $single }}</h2>
    <form method="post">@csrf<input type="hidden" name="type" value="{{ $type }}"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="{{ (int) ($edit->{$idcol} ?? 0) }}">
      <div class="mb-3"><label class="form-label">Nama *</label><input name="name" class="form-control" required value="{{ old('name', $edit->name ?? '') }}"></div>
      <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" rows="3" class="form-control">{{ old('description', $edit->description ?? '') }}</textarea></div>
      @if ($type === 'skills')
      <div class="mb-3"><label class="form-label">Kode Okupasi (Opsional)</label><input name="onet_code" class="form-control" value="{{ old('onet_code', $edit->onet_code ?? '') }}"></div>
      @endif
      <button class="btn btn-primary w-100">{{ $edit ? 'Simpan Perubahan' : 'Tambah' }}</button>
      @if ($edit)<a class="btn btn-outline-secondary w-100 mt-2" href="{{ route('admin.master', ['type' => $type]) }}">Batal Edit</a>@endif
    </form></div></div></div>
  <div class="col-lg-8"><div class="card border-0 shadow-sm"><div class="card-body p-4"><div class="table-responsive"><table class="table align-middle">
    <thead><tr><th>Nama</th><th>Deskripsi</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @foreach ($rows as $r)
    <tr>
      <td><strong>{{ $r->name }}</strong></td>
      <td>{{ $r->description ?? '-' }}</td>
      <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.master', ['type' => $type, 'edit' => (int)$r->{$idcol}]) }}">Edit</a>
        <form method="post" class="d-inline" data-sp-confirm="Hapus data ini?" data-sp-confirm-intent="danger" data-sp-confirm-title="Konfirmasi Penghapusan" data-sp-confirm-cancel="Batal" data-sp-confirm-accept="Ya, Hapus">@csrf<input type="hidden" name="type" value="{{ $type }}"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="{{ (int)$r->{$idcol} }}"><button class="btn btn-sm btn-outline-danger">Hapus</button></form></td>
    </tr>
    @endforeach
    </tbody>
  </table></div></div></div></div>
</div>
@endsection
