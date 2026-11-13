{{-- V3.0.0 M2 — Profil & Riwayat: porting dari profile.php V2.6.6 --}}
@extends('layouts.skillpath')

@section('page_title', 'Profil & Riwayat | SkillPath')
@section('breadcrumb', 'Profil & Riwayat')

@section('content')
<section class="app-view">
<div class="app-main">
<main class="container-fluid p-3 p-lg-4">

@if($editMode)
  <a href="{{ route('profile') }}" class="back-button text-decoration-none mb-4">
    <span class="back-icon"><i class="bi bi-arrow-left"></i></span><span>Kembali</span>
  </a>

  <div class="card border-0 shadow-sm profile-edit-card">
    <div class="card-body p-4 p-lg-5">
      <h1 class="h3 fw-bold mt-1 mb-1">Perbarui data profil</h1>
      <p class="text-secondary mb-4">Ubah informasi yang ingin kamu tampilkan di SkillPath.</p>

      <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="action" value="update_profile">

        <div class="profile-photo-editor mb-4">
          @if (!empty($user->profile_photo))
            <img src="{{ asset('assets/images/uploads/profiles/'.$user->profile_photo) }}" class="profile-photo-preview" id="profilePhotoPreview" alt="Foto profil">
          @else
            <div class="profile-photo-preview profile-photo-placeholder" id="profilePhotoPlaceholder">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            <img src="" class="profile-photo-preview d-none" id="profilePhotoPreview" alt="Preview foto">
          @endif
          <div>
            <label class="btn btn-outline-primary rounded-pill mb-2" for="profilePhoto"><i class="bi bi-camera me-2"></i>Ganti Foto</label>
            <input id="profilePhoto" type="file" name="profile_photo" class="d-none" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            <div class="small text-secondary">JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
          </div>
        </div>

        <div class="row g-3">
          <div class="col-md-6"><label class="form-label">Nama</label><input name="name" class="form-control" required value="{{ old('name', $user->name) }}"></div>
          <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required value="{{ old('email', $user->email) }}"></div>
          <div class="col-md-6"><label class="form-label">Universitas</label><input name="university" class="form-control" value="{{ old('university', $user->university) }}"></div>
          <div class="col-md-6"><label class="form-label">Program Studi</label><input name="study_program" class="form-control" value="{{ old('study_program', $user->study_program) }}"></div>
          <div class="col-12"><label class="form-label">Tentang Saya</label><textarea name="about_me" class="form-control" rows="4" maxlength="1000" placeholder="Ceritakan sedikit tentang dirimu">{{ old('about_me', $user->about_me) }}</textarea></div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
          <a href="{{ route('profile') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
          <button class="btn btn-primary rounded-pill px-4"><i class="bi bi-check2 me-2"></i>Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>

@else
  <div class="d-flex justify-content-between flex-wrap gap-3 mb-4">
    <div><h1 class="h2 fw-bold mb-1">Profil Saya</h1><p class="text-secondary mb-0">Lihat riwayat asesmen, progres belajar, dan informasi akunmu.</p></div>
    <div class="d-flex gap-2 flex-wrap"><a href="{{ route('profile') }}?edit=1" class="btn btn-outline-primary rounded-pill px-4 align-self-start"><i class="bi bi-pencil-square me-2"></i>Edit Profil</a><a href="{{ route('assignments') }}" class="btn btn-outline-primary rounded-pill px-4 align-self-start"><i class="bi bi-bullseye me-2"></i>Rencana Belajar</a><a href="#catatan-pribadi" class="btn btn-outline-secondary rounded-pill px-4 align-self-start"><i class="bi bi-journal-text me-2"></i>Catatan Pribadi</a></div>
  </div>

  <section class="card sp-panel mb-4"><div class="card-body p-4"><div class="d-flex flex-wrap justify-content-between gap-2 align-items-start"><div><span class="sp-eyebrow">RIWAYAT ASESMEN</span><h2 class="h5 mt-2">Riwayat Hasil Asesmen</h2><p class="small text-secondary mb-0">Riwayat nilai Asesmen Awal dan Tes Ulang.</p></div><a class="btn btn-outline-primary btn-sm" href="{{ route('assessment') }}">Buka Asesmen</a></div>
    @if(!$attempts->count())<p class="small text-secondary mt-3 mb-0">Belum ada hasil ujian.</p>@else
    <div class="row g-2 mt-2">
      @foreach($attempts as $ar)
      <div class="col-md-4"><a class="sp-assignment-link" href="{{ url('/assessment-result?id='.$ar->attempt_id) }}"><div><strong>{{ $ar->profession_title }}</strong><div class="text-secondary small">{{ \App\Services\AssessmentHelper::packageLabel($ar->package) }}</div></div><strong class="sp-result-score">{{ number_format((float)$ar->score, 2, ',', '.') }}</strong></a></div>
      @endforeach
    </div>@endif
  </div></section>

  <div class="row g-3 mb-4">
    <div class="col-lg-7"><div class="card border-0 shadow-sm h-100 app-card"><div class="card-body p-4"><h2 class="h5">Informasi Dasar</h2>
      <div class="profile-identity mb-3">
        @if (!empty($user->profile_photo))
          <img src="{{ asset('assets/images/uploads/profiles/'.$user->profile_photo) }}" class="profile-photo-lg" alt="Foto profil">
        @else
          <div class="profile-photo-lg profile-photo-placeholder">{{ strtoupper(substr($user->name,0,1)) }}</div>
        @endif
        <div><strong>{{ $user->name }}</strong><div class="text-secondary small">{{ $user->email }}</div></div>
      </div>
      <div class="profile-list">
        <div><span>Nama</span><strong>{{ $user->name }}</strong></div>
        <div><span>Email</span><strong>{{ $user->email }}</strong></div>
        <div><span>Universitas</span><strong>{{ $user->university ?: '-' }}</strong></div>
        <div><span>Program Studi</span><strong>{{ $user->study_program ?: '-' }}</strong></div>
        <div><span>Tentang Saya</span><strong>{{ $user->about_me ?: '-' }}</strong></div>
      </div>
    </div></div></div>
    <div class="col-lg-5"><div class="card border-0 shadow-sm h-100 app-card"><div class="card-body p-4"><h2 class="h5">Portofolio Pribadi</h2><p class="display-6 fw-bold mb-1">{{ $experiences->count() }}</p><p class="small text-secondary">pengalaman tercatat</p></div></div></div>
  </div>

  <section id="catatan-pribadi" class="card sp-panel mb-4 sp-profile-quicklinks"><div class="card-body p-4"><h2 class="h5 mb-3">Catatan &amp; Riwayat Lainnya</h2><div class="d-flex gap-2 flex-wrap"><a href="{{ route('reflections') }}" class="btn btn-outline-primary"><i class="bi bi-pencil-square me-1"></i>Refleksi</a><a href="{{ url('/experience-form') }}" class="btn btn-outline-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Pengalaman</a><a href="{{ url('/mapping') }}" class="btn btn-outline-secondary">Riwayat Pemetaan</a><a href="{{ route('plans') }}" class="btn btn-outline-secondary">Rencana Pribadi</a></div></div></section>
@endif
</main>
</div>
</section>
@endsection
