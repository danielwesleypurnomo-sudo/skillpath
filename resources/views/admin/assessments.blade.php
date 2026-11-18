{{-- V3.0.0 M4 — Admin Materi & Bank Soal: porting dari admin/assessments.php V2.6.6 --}}
@extends('admin.layout')

@section('page_title', 'SkillPath Admin')

@section('content')
<div class="mb-4"><h1 class="h2 fw-bold mb-1">Materi & Bank Soal</h1><p class="text-secondary">Kelola materi dan periksa soal asesmen internal. Mode saat ini: {{ $reviewMode }}. Dalam mode uji coba, soal draf masih dapat dikerjakan dengan peringatan. Atur environment SKILLPATH_ASSESSMENT_REVIEW_MODE=approved pada server untuk membatasi pemilihan hanya pada butir berstatus approved internal. Persetujuan editorial tetap bukan validasi pakar atau validasi psikometrik.</p></div>
<div class="row g-3 mb-4">
@foreach ($counts as $name => $n)
<div class="col-sm-6 col-xl"><div class="card sp-panel h-100"><div class="card-body p-3"><div class="text-secondary small">{{ $name }}</div><strong class="h3 mb-0">{{ (int)$n }}</strong></div></div></div>
@endforeach
</div>
<div class="mb-4 d-flex gap-2 flex-wrap"><a href="{{ route('admin.results') }}" class="btn btn-outline-primary btn-sm">Lihat Hasil Ujian</a><a href="{{ route('admin.analytics') }}" class="btn btn-outline-secondary btn-sm">Lihat Analitik</a></div>
<section class="card sp-panel mb-4"><div class="card-body p-4"><h2 class="h5 mb-3">Cakupan modul dan soal</h2><div class="table-responsive"><table class="table table-hover align-middle">
<thead><tr><th>Profesi</th><th>Kompetensi</th><th>Materi</th><th>Soal A</th><th>Soal B</th></tr></thead>
<tbody>
@foreach ($stats as $s)
<tr><td>{{ $s->title }}</td><td>{{ $s->competency_code }} · {{ $s->competency_title }}</td><td><a href="{{ route('admin.lesson_edit', ['id' => $s->competency_code.'-L1']) }}">{{ (int)$s->lessons }} materi · Edit</a></td><td>{{ (int)$s->qa }}</td><td>{{ (int)$s->qb }}</td></tr>
@endforeach
</tbody>
</table></div></div></section>
<section class="card sp-panel"><div class="card-body p-4"><div class="d-flex gap-2 justify-content-between flex-wrap align-items-center mb-3"><h2 class="h5 mb-0">Bank soal internal</h2><form method="get" class="d-flex gap-2"><input name="q" class="form-control form-control-sm" value="{{ $q }}" placeholder="Cari ID atau soal..."><button class="btn btn-sm btn-primary">Cari</button></form></div><p class="small text-secondary">Maksimal 30 hasil ditampilkan. Edit butir untuk percobaan berikutnya. Jawaban dan kunci dari ujian yang sudah dimulai tersimpan sebagai snapshot agar tidak berubah setelah pengeditan.</p><div class="table-responsive"><table class="table align-middle">
<thead><tr><th>ID</th><th>Kompetensi</th><th>Soal</th><th>Bobot</th><th>Status</th><th></th></tr></thead>
<tbody>
@foreach ($questions as $x)
<tr><td class="text-nowrap">{{ $x->question_code }}</td><td>{{ $x->competency_title }}</td><td>{{ $x->stem }}</td><td>{{ (int)$x->points }}</td><td>{{ $x->review_status }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.question_edit', ['id' => $x->question_code]) }}">Edit</a></td></tr>
@endforeach
@if (!$questions->count())<tr><td colspan="6" class="text-secondary text-center">Tidak ada butir yang cocok.</td></tr>@endif
</tbody>
</table></div></div></section>
@endsection
