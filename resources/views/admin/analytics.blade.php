{{-- V3.0.0 M4 — Admin Analitik: porting dari admin/analytics.php V2.6.6 --}}
@extends('admin.layout')

@section('page_title', 'SkillPath Admin')

@section('content')
<div class="mb-4"><h1 class="h2 fw-bold mb-1">Analitik SkillPath</h1><p class="text-secondary mb-0">Ringkasan penggunaan asesmen dan pembelajaran. Akun demo termasuk dalam perhitungan.</p></div>
<div class="row g-3 mb-4">
@foreach (['Ujian selesai' => $assCompleted, 'Pengguna yang diuji' => $assUsers, 'Tugas belajar aktif' => $assAssignment, 'Rata-rata skor' => $assAverage] as $label => $n)
<div class="col-sm-6 col-xl-3"><div class="card sp-panel h-100"><div class="card-body p-4"><span class="text-secondary">{{ $label }}</span><div class="display-6 fw-bold">{{ is_float($n) ? number_format($n, 2, ',', '.') : $n }}</div></div></div></div>
@endforeach
</div>
<h2 class="h5 mb-3">Aktivitas Eksplorasi Pengguna</h2>
<div class="row g-3 mb-4">
@foreach (['Total event' => $eventTotal, 'Profesi dibuka' => $viewTotal, 'Peta keterampilan dibuka' => $mapTotal] as $label => $n)
<div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body p-4"><span class="text-secondary">{{ $label }}</span><div class="display-6 fw-bold">{{ $n }}</div></div></div></div>
@endforeach
</div>
<div class="row g-3">
  <div class="col-lg-6"><div class="card border-0 shadow-sm h-100"><div class="card-body p-4"><h2 class="h5">Profesi paling sering dibuka</h2><div class="table-responsive"><table class="table">
    <thead><tr><th>Profesi</th><th class="text-end">Pembukaan</th></tr></thead>
    <tbody>@foreach ($topProf as $r)<tr><td>{{ $r->title }}</td><td class="text-end">{{ (int)$r->total }}</td></tr>@endforeach
    @if (!$topProf->count())<tr><td colspan="2" class="text-secondary">Belum ada event profesi dibuka.</td></tr>@endif</tbody>
  </table></div></div></div></div>
  <div class="col-lg-6"><div class="card border-0 shadow-sm h-100"><div class="card-body p-4"><h2 class="h5">Keterampilan pada peta yang dibuka</h2><div class="table-responsive"><table class="table">
    <thead><tr><th>Keterampilan</th><th class="text-end">Jumlah konteks peta</th></tr></thead>
    <tbody>@foreach ($topSkills as $r)<tr><td>{{ $r->name }}</td><td class="text-end">{{ (int)$r->total }}</td></tr>@endforeach
    @if (!$topSkills->count())<tr><td colspan="2" class="text-secondary">Belum ada event pemetaan.</td></tr>@endif</tbody>
  </table></div><small class="text-secondary">Angka menghitung keterampilan yang tercantum pada setiap event skill map dibuka, bukan jumlah pengguna yang menguasainya.</small></div></div></div>
  <div class="col-12"><div class="card border-0 shadow-sm"><div class="card-body p-4"><h2 class="h5">Distribusi badge</h2><div class="table-responsive"><table class="table">
    <thead><tr><th>Badge</th><th class="text-end">Perolehan tercatat</th></tr></thead>
    <tbody>@foreach ($badgeRows as $r)<tr><td>{{ $r->title }}</td><td class="text-end">{{ (int)$r->total }}</td></tr>@endforeach</tbody>
  </table></div></div></div></div>
</div>
@endsection
