{{-- V3.0.0 M4 — Admin Data Lama: porting dari admin/legacy.php V2.6.6 --}}
@extends('admin.layout')

@section('page_title', 'SkillPath Admin')

@section('content')
<div class="sp-page-intro"><div><h1>Pengelolaan Data Lama</h1><p>Data berikut dipertahankan untuk riwayat eksplorasi. Kurikulum dan nilai asesmen dikelola melalui Materi &amp; Bank Soal.</p></div></div>
<div class="row g-3">
@foreach ([
    ['Kategori Profesi', route('admin.master', ['type' => 'categories'])],
    ['Keterampilan Lama', route('admin.master', ['type' => 'skills'])],
    ['Aktivitas', route('admin.master', ['type' => 'activities'])],
    ['Perangkat', route('admin.master', ['type' => 'tools'])],
    ['Keterampilan per Profesi', route('admin.mappings', ['type' => 'profession'])],
    ['Keterampilan per Aktivitas', route('admin.mappings', ['type' => 'activity'])],
    ['Referensi Lama', route('admin.resources')],
    ['Badge Aktivitas', route('admin.achievements')],
] as $item)
<div class="col-sm-6 col-lg-4"><a href="{{ $item[1] }}" class="card sp-panel text-decoration-none h-100"><span class="card-body p-4 d-flex align-items-center justify-content-between"><span class="fw-semibold">{{ $item[0] }}</span><i class="bi bi-arrow-right"></i></span></a></div>
@endforeach
</div>
@endsection
