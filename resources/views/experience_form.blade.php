{{-- Form Tambah/Edit/Hapus Pengalaman dengan validasi error & loading overlay --}}
@extends('layouts.skillpath')

@section('page_title', ($id ? 'Edit Pengalaman' : 'Tambah Pengalaman') . ' | SkillPath')
@section('breadcrumb', $id ? 'Edit Pengalaman' : 'Tambah Pengalaman')

@section('content')
<a href="{{ route('profile') }}" class="back-button text-decoration-none mb-4"><span class="back-icon"><i class="bi bi-arrow-left"></i></span><span>Kembali</span></a>
<div class="card border-0 shadow-sm"><div class="card-body p-4">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
    <div>
      <h1 class="h4 fw-bold mb-1">{{ $id ? 'Edit Pengalaman' : 'Tambah Pengalaman' }}</h1>
      <p class="text-secondary small mb-0">Tuliskan pengalaman sesuai aktivitas nyata yang pernah kamu jalani. Data ini menjadi konteks pemetaan, bukan penilaian keahlian.</p>
    </div>
    @if ($id)
    <form method="post" action="{{ route('experience.destroy', ['id' => (int)$id]) }}"
          data-sp-confirm="Hapus pengalaman ini dari portofoliomu? Pemetaan keterampilan terkait akan ikut diperbarui."
          data-sp-confirm-intent="danger" data-sp-confirm-title="Hapus Pengalaman?"
          data-sp-confirm-cancel="Batal" data-sp-confirm-accept="Ya, Hapus"
          data-sp-loading-title="Menghapus Pengalaman..." data-sp-loading="Memperbarui portofolio dan pemetaan keterampilanmu.">
      @csrf
      @method('DELETE')
      <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3"><i class="bi bi-trash me-1"></i>Hapus Pengalaman</button>
    </form>
    @endif
  </div>

  @if ($errors->any())
    <div class="alert alert-danger mt-3 mb-3 small" role="alert">
      <strong>Periksa kembali isian formulir:</strong>
      <ul class="mb-0 mt-1 ps-3">
        @foreach ($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <aside class="sp-pathy-card sp-pathy-compact mt-3 mb-4" aria-label="Pesan dari Pathy"><img src="/assets/images/pathy/animated/focus.gif" alt="Pathy" class="sp-pathy-img"><div class="sp-pathy-copy"><p>Catat pengalaman yang benar-benar kamu jalani dan pilih aktivitas yang sesuai. Ini bukan penilaian kemampuanmu.</p></div></aside>

  <form method="post" action="{{ route('experience.store') }}" data-sp-loading-title="Menyimpan Pengalaman..." data-sp-loading="Memperbarui portofolio, pemetaan keterampilan, dan lencana pencapaianmu.">
    @csrf
    <input type="hidden" name="action" value="{{ $id ? 'update' : 'create' }}">
    @if($id)<input type="hidden" name="experience_id" value="{{ (int)$id }}">@endif

    <div class="sp-form-section">
      <div class="sp-section-heading"><span class="sp-step-dot">1</span><div><h2 class="h6 mb-1">Informasi Pengalaman</h2><p class="text-secondary small mb-0">Isi informasi dasar pengalaman yang pernah kamu jalani.</p></div></div>
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label" for="expTitle">Judul Pengalaman *</label><input id="expTitle" name="title" maxlength="160" class="form-control" required value="{{ old('title', $experience->title) }}"></div>
        <div class="col-md-6"><label class="form-label" for="expType">Jenis Pengalaman *</label>
          <select id="expType" name="experience_type" class="form-select" required>
            @foreach (['Academic Project'=>'Proyek Akademik','Organization'=>'Organisasi','Internship'=>'Magang','Coursework'=>'Tugas Perkuliahan','Other'=>'Lainnya'] as $typeKey => $typeLabel)
              <option value="{{ $typeKey }}" {{ old('experience_type', $experience->experience_type) === $typeKey ? 'selected' : '' }}>{{ $typeLabel }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-6"><label class="form-label" for="expInstitution">Institusi / Organisasi *</label><input id="expInstitution" name="institution" maxlength="160" class="form-control" required value="{{ old('institution', $experience->institution) }}"></div>
        <div class="col-md-3"><label class="form-label" for="expStart">Mulai</label><input type="date" id="expStart" name="start_date" class="form-control" value="{{ old('start_date', $experience->start_date) }}"></div>
        <div class="col-md-3"><label class="form-label" for="expEnd">Selesai</label><input type="date" id="expEnd" name="end_date" class="form-control" value="{{ old('end_date', $experience->end_date) }}"></div>
        <div class="col-12"><label class="form-label" for="expDesc">Deskripsi</label><textarea id="expDesc" name="description" rows="3" maxlength="3000" class="form-control">{{ old('description', $experience->description) }}</textarea></div>
        <div class="col-12"><label class="form-label" for="expUrl">Tautan Proyek (opsional)</label><input type="url" id="expUrl" name="project_url" class="form-control" value="{{ old('project_url', $experience->project_url) }}"></div>

        <div class="col-12"><fieldset class="activity-fieldset"><legend class="h6"><span class="sp-step-dot me-2">2</span>Aktivitas yang Dilakukan *</legend><p class="small text-secondary">Pilih minimal satu aktivitas — ini yang menghubungkan pengalaman dengan keterampilan.</p><div class="row g-2">
          @php($checkedActivities = array_map('intval', (array) old('activity_ids', $selectedActivities)))
          @foreach ($activities as $a)<div class="col-md-6"><label class="check-option"><input type="checkbox" class="form-check-input" name="activity_ids[]" value="{{ (int)$a->activity_id }}" {{ in_array((int)$a->activity_id, $checkedActivities, true) ? 'checked' : '' }}><span>{{ $a->name }}</span></label></div>@endforeach
        </div></fieldset></div>

        <div class="col-12"><fieldset class="activity-fieldset"><legend class="h6"><span class="sp-step-dot me-2">3</span>Perangkat yang Digunakan</legend><div class="row g-2">
          @php($checkedTools = array_map('intval', (array) old('tool_ids', $selectedTools)))
          @foreach ($tools as $t)<div class="col-md-4"><label class="check-option"><input type="checkbox" class="form-check-input" name="tool_ids[]" value="{{ (int)$t->tool_id }}" {{ in_array((int)$t->tool_id, $checkedTools, true) ? 'checked' : '' }}><span>{{ $t->name }}</span></label></div>@endforeach
        </div></fieldset></div>
      </div>
    </div>
    <div class="d-flex justify-content-end mt-4 gap-2"><a href="{{ route('profile') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a><button type="submit" class="btn btn-primary rounded-pill px-4">{{ $id ? 'Simpan Perubahan' : 'Simpan Pengalaman' }}</button></div>
  </form>
</div></div>
@endsection
