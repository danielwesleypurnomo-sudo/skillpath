{{-- V3.0.0 M4 — Admin Edit Soal: porting dari admin/question_edit.php V2.6.6 --}}
@extends('admin.layout')

@section('page_title', 'SkillPath Admin')

@section('content')
<a href="{{ route('admin.assessments') }}" class="small">← Kembali ke Bank Soal</a>
<h1 class="h3 fw-bold mt-3">Edit Soal {{ $id }}</h1>
<div class="alert alert-warning">Status "approved" berarti sudah ditinjau secara editorial internal. Jangan menganggapnya sebagai validasi resmi pihak ketiga atau uji validitas instrumen.</div>
<form class="card sp-panel" method="post"><div class="card-body p-4">@csrf<input type="hidden" name="question_code" value="{{ $id }}">
@foreach (['stem' => 'Pertanyaan', 'option_a' => 'Pilihan A', 'option_b' => 'Pilihan B', 'option_c' => 'Pilihan C', 'option_d' => 'Pilihan D', 'indicator' => 'Indikator Soal', 'explanation' => 'Pembahasan'] as $key => $label)
<div class="mb-3"><label class="form-label" for="f_{{ $key }}">{{ $label }}</label><textarea class="form-control" rows="{{ $key === 'stem' || $key === 'explanation' ? 3 : 2 }}" maxlength="5000" id="f_{{ $key }}" name="{{ $key }}" required>{{ old($key, $q->{$key} ?? '') }}</textarea></div>
@endforeach
<div class="row g-3">
  <div class="col-md-6"><label class="form-label" for="key">Kunci Jawaban</label><select class="form-select" name="correct_option" id="key">
    @foreach (['A', 'B', 'C', 'D'] as $k)<option {{ $q->correct_option === $k ? 'selected' : '' }} value="{{ $k }}">{{ $k }}</option>@endforeach
  </select></div>
  <div class="col-md-6"><label class="form-label" for="status">Status Editorial</label><select class="form-select" id="status" name="review_status">
    <option value="draft" {{ $q->review_status === 'draft' ? 'selected' : '' }}>Draft</option>
    <option value="approved" {{ $q->review_status === 'approved' ? 'selected' : '' }}>Approved (internal)</option>
  </select></div>
</div>
<button class="btn btn-primary mt-4">Simpan Butir Soal</button></div></form>
@endsection
