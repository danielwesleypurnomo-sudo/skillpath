{{-- V3.0.0 M4 — Admin Hasil Asesmen: porting dari admin/results.php V2.6.6 --}}
@extends('admin.layout')

@section('page_title', 'SkillPath Admin')

@section('content')
<div class="sp-page-intro"><div><h1>Hasil Asesmen</h1><p>Riwayat nilai ujian internal yang telah dikirim pengguna.</p></div></div>
<section class="card sp-panel mb-4"><div class="card-body p-4"><h2 class="h5 mb-3">Ringkasan per Profesi</h2><div class="table-responsive"><table class="table align-middle">
<thead><tr><th>Profesi</th><th>Jenis tes</th><th class="text-end">Ujian selesai</th><th class="text-end">Rata-rata skor</th></tr></thead>
<tbody>
@foreach ($summary as $r)
<tr><td>{{ $r->profession_title }}</td><td>{{ $r->package === 'A' ? 'Asesmen Awal' : 'Tes Ulang' }}</td><td class="text-end">{{ (int)$r->participants }}</td><td class="text-end">{{ $r->average_score }}</td></tr>
@endforeach
@if (!$summary->count())<tr><td colspan="4" class="text-secondary text-center">Belum ada hasil asesmen.</td></tr>@endif
</tbody>
</table></div></div></section>
<section class="card sp-panel"><div class="card-body p-4"><h2 class="h5 mb-3">100 Hasil Terbaru</h2><div class="table-responsive"><table class="table align-middle">
<thead><tr><th>Pengguna</th><th>Profesi</th><th>Jenis tes</th><th>Skor</th><th>Selesai</th></tr></thead>
<tbody>
@foreach ($results as $r)
<tr><td><strong>{{ $r->user_name }}</strong><div class="small text-secondary">{{ $r->user_email }}</div></td><td>{{ $r->profession_title }}</td><td>{{ $r->package === 'A' ? 'Asesmen Awal' : 'Tes Ulang' }}</td><td><strong>{{ $r->score }}/100</strong></td><td>{{ \Carbon\Carbon::parse($r->submitted_at)->translatedFormat('d M Y H:i') }}</td></tr>
@endforeach
@if (!$results->count())<tr><td colspan="5" class="text-secondary text-center">Belum ada hasil asesmen.</td></tr>@endif
</tbody>
</table></div></div></section>
<p class="small text-secondary mt-3">Angka mencakup akun demo. Hasil ujian internal bukan sertifikasi pihak ketiga atau bukti kesiapan kerja.</p>
@endsection
