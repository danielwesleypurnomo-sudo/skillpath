{{-- Rencana Belajar dengan filter status & profesi --}}
@extends('layouts.skillpath')

@section('page_title', 'Rencana Belajar | SkillPath')
@section('breadcrumb', 'Rencana Belajar')

@section('content')
<div class="sp-learn-hero">
  <h1>Rencana Belajarmu</h1>
  <p>Materi ini ditugaskan dari skor per kompetensi. Pelajari materi yang disarankan, lalu coba Tes Ulang. Menandai materi selesai bukan bukti penguasaan.</p>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div class="d-flex flex-wrap gap-2" role="group" aria-label="Filter status tugas belajar">
    <a href="{{ route('assignments', array_filter(['profession_id' => $professionFilter ?: null])) }}"
       class="btn btn-sm {{ $statusFilter === '' ? 'btn-primary' : 'btn-outline-primary' }}">
      Semua ({{ (int)($allCounts->total ?? 0) }})
    </a>
    <a href="{{ route('assignments', array_filter(['status' => 'assigned', 'profession_id' => $professionFilter ?: null])) }}"
       class="btn btn-sm {{ $statusFilter === 'assigned' ? 'btn-primary' : 'btn-outline-primary' }}">
      Ditugaskan ({{ (int)($allCounts->assigned_cnt ?? 0) }})
    </a>
    <a href="{{ route('assignments', array_filter(['status' => 'completed', 'profession_id' => $professionFilter ?: null])) }}"
       class="btn btn-sm {{ $statusFilter === 'completed' ? 'btn-primary' : 'btn-outline-primary' }}">
      Selesai ({{ (int)($allCounts->completed_cnt ?? 0) }})
    </a>
  </div>

  <div class="d-flex align-items-center gap-2 flex-wrap">
    @if ($availableProfessions->count() > 1)
      <form method="get" class="d-inline-flex align-items-center gap-2">
        @if ($statusFilter !== '')<input type="hidden" name="status" value="{{ $statusFilter }}">@endif
        <select name="profession_id" class="form-select form-select-sm" aria-label="Filter profesi" onchange="this.form.submit()">
          <option value="">Semua profesi</option>
          @foreach ($availableProfessions as $ap)
            <option value="{{ (int)$ap->profession_id }}" {{ (int)$professionFilter === (int)$ap->profession_id ? 'selected' : '' }}>{{ $ap->title }}</option>
          @endforeach
        </select>
      </form>
    @endif
    <a href="{{ route('assessment') }}" class="btn btn-sm btn-outline-primary">Buka Asesmen</a>
  </div>
</div>

@if(!$rows->count())
  <div class="sp-empty-panel">
    <h2>{{ ($allCounts->total ?? 0) > 0 ? 'Tidak ada materi pada filter ini' : 'Belum ada rencana belajar' }}</h2>
    <p>{{ ($allCounts->total ?? 0) > 0 ? 'Coba pilih filter status atau profesi lain untuk melihat seluruh tugas belajarmu.' : 'Ikuti Asesmen Awal untuk mendapat rekomendasi materi sesuai hasilmu.' }}</p>
    @if (($allCounts->total ?? 0) > 0)
      <a class="btn btn-outline-primary" href="{{ route('assignments') }}">Tampilkan Semua</a>
    @else
      <a class="btn btn-primary" href="{{ route('assessment') }}">Buka Asesmen</a>
    @endif
  </div>
@else
<div class="row g-3">
@foreach($rows as $r)
<div class="col-lg-6"><article class="card sp-panel h-100"><div class="card-body p-4"><div class="d-flex justify-content-between gap-2 align-items-start"><span class="sp-code-pill">{{ $r->profession_title }} · {{ $r->competency_code }}</span><span class="badge {{ $r->status==='completed' ? 'text-bg-success' : 'text-bg-primary' }}">{{ $r->status==='completed' ? 'Selesai' : 'Ditugaskan' }}</span></div><h2 class="h5 mt-3">{{ $r->lesson_title }}</h2><p class="small text-secondary mb-2">Kompetensi: {{ $r->competency_title }}</p><p class="small text-secondary mb-3">Skor dari {{ \App\Services\AssessmentHelper::packageLabel($r->package) }}: {{ $r->source_score }}% · {{ ['dasar'=>'Pelajari dasar','penguatan'=>'Latihan penguatan','lanjutan'=>'Tantangan lanjutan'][$r->recommendation_type] ?? $r->recommendation_type }}</p><a class="btn btn-sm btn-primary" href="{{ route('lesson', ['id' => $r->lesson_code]) }}">{{ $r->status==='completed' ? 'Ulas Materi' : 'Pelajari Materi' }}</a> <a class="btn btn-sm btn-outline-secondary" href="{{ url('/assessment-result?id='.(int)$r->attempt_id) }}">Lihat Hasil</a></div></article></div>
@endforeach
</div>
@endif
@endsection
