@extends('layouts.skillpath')

@section('page_title', 'Kerjakan Ujian | SkillPath')
@section('breadcrumb', 'Kerjakan Asesmen')

@section('content')
<section class="app-view">
<div class="app-main">
<main class="container-fluid p-3 p-lg-4">
<div class="sp-learn-hero"><span class="sp-eyebrow">{{ $attempt->package === 'A' ? 'ASESMEN AWAL' : 'TES ULANG' }}</span><h1>{{ $attempt->profession_title }}</h1><p>24 soal — kerjakan seluruhnya sebelum kirim.</p></div>
<div class="alert alert-warning" role="note">Ini adalah asesmen pembelajaran internal ({{ $reviewLabel }}), bukan ujian sertifikasi IBM. <a href="{{ route('methodology') }}">Baca metode penilaian</a>.</div>
<div class="alert alert-info" role="note">Jawaban tersimpan sementara pada sesi browser ini saat kamu memilih opsi. Jika membuka perangkat atau sesi browser lain, jawaban perlu diisi kembali. Hasil baru tersimpan di database setelah kamu menekan Kirim Jawaban.</div>

<form method="post" action="{{ url('/assessment-submit') }}" id="assessmentForm" data-assessment-draft="{{ $attempt->attempt_id }}" data-sp-confirm="Kamu akan mengirim jawaban untuk dinilai. Setelah terkirim, jawaban tidak dapat diubah." data-sp-confirm-title="Kirim Jawaban Sekarang?" data-sp-confirm-cancel="Periksa Lagi" data-sp-confirm-accept="Ya, Kirim Jawaban">
@csrf
<input type="hidden" name="attempt_id" value="{{ (int)$attempt->attempt_id }}">

@php($lastCode=''); @php($shown=0)
@foreach($items as $q)
    @php($shown++)
    @if($lastCode !== $q->competency_code)
        @php($lastCode = $q->competency_code)
        <h2 class="h5 mt-4 mb-3">Kompetensi {{ $lastCode }} · {{ $q->competency_title }}</h2>
    @endif
    <fieldset class="card sp-question-card mb-3"><div class="card-body p-4"><legend class="h6 mb-3"><span class="sp-code-pill me-2">{{ $shown }}/{{ $items->count() }}</span>{{ $q->stem_snapshot }}</legend>
    @foreach(['A','B','C','D'] as $opt)
        @php($field='option_'.strtolower($opt).'_snapshot')
        <label class="sp-answer-choice d-flex align-items-start gap-2"><input class="form-check-input mt-1" type="radio" name="answers[{{ $q->question_code }}]" value="{{ $opt }}" required>{{ $opt }}. {{ $q->$field }}</label>
    @endforeach
    </div></fieldset>
@endforeach

<div class="card sp-panel position-sticky bottom-0 shadow-sm"><div class="card-body p-3 d-flex align-items-center justify-content-between gap-3 flex-wrap"><span class="small text-secondary"><strong data-answer-progress>0</strong> dari {{ $items->count() }} soal sudah terjawab.</span><button class="btn btn-primary" type="submit">Kirim Jawaban <i class="bi bi-send ms-2"></i></button></div></div>
</form>

<script src="/assets/js/assessment-draft.js" defer></script>
</main>
</div>
</section>
@endsection
@push('scripts')
<script>
// Progress counter (dari V2.6.6 app.js behavior)
document.addEventListener('change', function (e) {
  if (!e.target.matches('input[type=radio]')) return;
  var form = e.target.closest('form');
  if (!form) return;
  var total = form.querySelectorAll('input[type=radio]').length / 4;
  var answered = new Set();
  form.querySelectorAll('input[type=radio]:checked').forEach(function (r) { answered.add(r.name); });
  var el = document.querySelector('[data-answer-progress]');
  if (el) el.textContent = answered.size;
});
</script>
@endpush
