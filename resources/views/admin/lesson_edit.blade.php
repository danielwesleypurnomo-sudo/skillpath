{{-- V3.0.0 M4 — Admin Edit Materi: porting dari admin/lesson_edit.php V2.6.6 --}}
@extends('admin.layout')

@section('page_title', 'SkillPath Admin')

@section('content')
<a href="{{ route('admin.assessments') }}" class="small">← Kembali ke Learning &amp; Assessment</a>
<h1 class="h3 fw-bold mt-3">Edit Materi {{ $id }}</h1>
<p class="text-secondary">Semua materi adalah tulisan orisinal SkillPath, bukan salinan materi pihak ketiga.</p>
<form class="card sp-panel" method="post"><div class="card-body p-4">@csrf<input type="hidden" name="lesson_code" value="{{ $id }}">
@foreach (['title' => 'Judul', 'content' => 'Isi Materi', 'worked_example' => 'Contoh Penerapan', 'practice_prompt' => 'Latihan Mandiri', 'practice_guidance' => 'Panduan Pembahasan'] as $field => $label)
<div class="mb-3"><label class="form-label" for="field_{{ $field }}">{{ $label }}</label><textarea id="field_{{ $field }}" name="{{ $field }}" rows="{{ $field === 'content' ? 8 : 4 }}" class="form-control" required>{{ old($field, $lesson->{$field} ?? '') }}</textarea></div>
@endforeach
<button class="btn btn-primary">Simpan Materi</button>
</div></form>
@endsection
