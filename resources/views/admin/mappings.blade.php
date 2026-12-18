{{-- V3.0.0 M4 — Admin Mapping Skill: porting dari admin/mappings.php V2.6.6 --}}
@extends('admin.layout')

@section('page_title', 'SkillPath Admin')

@section('content')
<div class="mb-3"><h1 class="h2 fw-bold mb-1">{{ $isActivity ? 'Activity–Skill Mapping' : 'Profession–Skill Mapping' }}</h1><p class="text-secondary mb-0">Atur hubungan keterampilan. Untuk pemetaan profesi, isi sumber dan alasan agar transparansi dapat ditampilkan kepada pengguna.</p></div>
<ul class="nav nav-pills gap-2 mb-4" aria-label="Jenis relasi skill">
  <li class="nav-item">
    <a class="nav-link {{ ! $isActivity ? 'active' : 'bg-body-tertiary text-body border' }}" href="{{ route('admin.mappings', ['type' => 'profession']) }}">Profesi ↔ Keterampilan</a>
  </li>
  <li class="nav-item">
    <a class="nav-link {{ $isActivity ? 'active' : 'bg-body-tertiary text-body border' }}" href="{{ route('admin.mappings', ['type' => 'activity']) }}">Aktivitas ↔ Keterampilan</a>
  </li>
</ul>
<form method="get" class="mb-4"><input type="hidden" name="type" value="{{ $type }}"><label class="form-label">Pilih {{ $isActivity ? 'Activity' : 'Profesi' }}</label><select name="item_id" class="form-select" onchange="this.form.submit()"><option value="">Pilih data</option>@foreach ($items as $i)<option value="{{ (int)$i->id }}" {{ $itemId === (int)$i->id ? 'selected' : '' }}>{{ $i->label }}</option>@endforeach</select></form>
@if ($itemId)
<form method="post"><input type="hidden" name="type" value="{{ $type }}"><input type="hidden" name="item_id" value="{{ $itemId }}">@csrf
<div class="card border-0 shadow-sm"><div class="card-body p-4"><div class="row g-3">
@foreach ($skills as $s)
@php $sid = (int)$s->skill_id; $chosen = in_array($sid, $selected, true); $prov = $provenance[$sid] ?? null; @endphp
<div class="col-md-6 col-xl-4"><div class="admin-check-card h-100">
  <label class="d-flex align-items-start gap-2"><input type="checkbox" class="form-check-input mt-1" name="skill_ids[]" value="{{ $sid }}" {{ $chosen ? 'checked' : '' }}><span><strong>{{ $s->name }}</strong><small class="d-block">{{ $s->description ?? '' }}</small></span></label>
  @if (!$isActivity)
  <div class="mt-2">
    <label class="form-label small mb-1">Sumber pemetaan</label><input class="form-control form-control-sm" name="source_names[{{ $sid }}]" value="{{ old("source_names.$sid", $prov->source_name ?? 'Kurasi internal SkillPath') }}">
    <label class="form-label small mb-1 mt-2">URL sumber (opsional)</label><input class="form-control form-control-sm" type="url" name="source_urls[{{ $sid }}]" value="{{ old("source_urls.$sid", $prov->source_url ?? '') }}" placeholder="https://...">
    <label class="form-label small mb-1 mt-2">Metode</label><input class="form-control form-control-sm" name="mapping_methods[{{ $sid }}]" value="{{ old("mapping_methods.$sid", $prov->mapping_method ?? 'Kurasi administrator') }}">
    <label class="form-label small mb-1 mt-2">Alasan pemetaan</label><textarea class="form-control form-control-sm" name="rationales[{{ $sid }}]" rows="2">{{ old("rationales.$sid", $prov->rationale ?? 'Keterampilan ini dicantumkan pada kebutuhan profesi berdasarkan kurasi internal SkillPath.') }}</textarea>
  </div>
  @endif
</div></div>
@endforeach
</div><button class="btn btn-primary mt-4">Simpan Mapping</button></div></div></form>
@endif
@endsection
