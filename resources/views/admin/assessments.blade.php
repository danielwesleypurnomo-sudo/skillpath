{{-- Admin Materi & Bank Soal dengan edit seluruh materi (L1/L2) + pagination & filter Bank Soal --}}
@extends('admin.layout')

@section('page_title', 'Materi & Bank Soal | SkillPath Admin')

@section('content')
<div class="mb-4">
  <h1 class="h2 fw-bold mb-1">Materi &amp; Bank Soal</h1>
  <p class="text-secondary">Kelola materi dan periksa soal asesmen internal. Mode saat ini: <strong>{{ $reviewMode }}</strong>. Atur environment <code class="text-break">SKILLPATH_ASSESSMENT_REVIEW_MODE=approved</code> pada server untuk membatasi pemilihan hanya pada butir berstatus approved internal.</p>
</div>

<div class="row g-3 mb-4">
@foreach ($counts as $name => $n)
<div class="col-sm-6 col-xl"><div class="card sp-panel h-100"><div class="card-body p-3"><div class="text-secondary small">{{ $name }}</div><strong class="h3 mb-0">{{ (int)$n }}</strong></div></div></div>
@endforeach
</div>

<div class="mb-4 d-flex gap-2 flex-wrap">
  <a href="{{ route('admin.results') }}" class="btn btn-outline-primary btn-sm">Lihat Hasil Ujian</a>
  <a href="{{ route('admin.analytics') }}" class="btn btn-outline-secondary btn-sm">Lihat Analitik</a>
</div>

<section id="cakupan-modul" class="card sp-panel mb-4" style="scroll-margin-top:88px;"><div class="card-body p-4">
  <h2 class="h5 mb-3">Cakupan Modul dan Soal</h2>
  <div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th>Profesi</th><th>Kompetensi</th><th>Materi (Edit L1 / L2)</th><th>Soal A</th><th>Soal B</th></tr></thead>
    <tbody>
    @foreach ($stats as $s)
      @php($compLessons = $lessonsByComp->get($s->competency_code, collect()))
      <tr>
        <td>{{ $s->title }}</td>
        <td><strong>{{ $s->competency_code }}</strong> · {{ $s->competency_title }}</td>
        <td>
          <div class="d-flex flex-wrap gap-1">
            @foreach ($compLessons as $ls)
              <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.lesson_edit', ['id' => $ls->lesson_code]) }}" title="{{ $ls->title }}">
                <i class="bi bi-pencil-square me-1"></i>{{ $ls->lesson_code }}
              </a>
            @endforeach
            @if ($compLessons->isEmpty())
              <span class="small text-secondary">{{ (int)$s->lessons }} materi</span>
            @endif
          </div>
        </td>
        <td>{{ (int)$s->qa }}</td>
        <td>{{ (int)$s->qb }}</td>
      </tr>
    @endforeach
    </tbody>
  </table></div>
</div></section>

<section id="bank-soal" class="card sp-panel" style="scroll-margin-top:88px;"><div class="card-body p-4">
  <div class="d-flex gap-2 justify-content-between flex-wrap align-items-center mb-3">
    <h2 class="h5 mb-0">Bank Soal Internal</h2>
    <span class="small text-secondary">Menampilkan <strong>{{ $questions->firstItem() ?? 0 }}–{{ $questions->lastItem() ?? 0 }}</strong> dari <strong>{{ $questions->total() }}</strong> soal</span>
  </div>

  <form method="get" action="{{ route('admin.assessments') }}#bank-soal" class="row g-2 align-items-center mb-3" role="search">
    <div class="col-md-4">
      <input name="q" class="form-control form-control-sm" value="{{ $q }}" placeholder="Cari ID atau teks soal..." aria-label="Cari soal">
    </div>
    <div class="col-6 col-md-2">
      <select name="package" class="form-select form-select-sm" aria-label="Filter paket" onchange="this.form.submit()">
        <option value="">Semua paket</option>
        <option value="A" {{ $package === 'A' ? 'selected' : '' }}>Paket A (Awal)</option>
        <option value="B" {{ $package === 'B' ? 'selected' : '' }}>Paket B (Ulang)</option>
      </select>
    </div>
    <div class="col-6 col-md-2">
      <select name="status" class="form-select form-select-sm" aria-label="Filter status" onchange="this.form.submit()">
        <option value="">Semua status</option>
        <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Draft</option>
        <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>Approved</option>
      </select>
    </div>
    <div class="col-6 col-md-2">
      <select name="per_page" class="form-select form-select-sm" aria-label="Jumlah per halaman" onchange="this.form.submit()">
        @foreach ([10, 20, 50] as $pp)
          <option value="{{ $pp }}" {{ (int)$perPage === $pp ? 'selected' : '' }}>{{ $pp }} / halaman</option>
        @endforeach
      </select>
    </div>
    <div class="col-6 col-md-2 d-flex gap-1">
      <button class="btn btn-sm btn-primary flex-grow-1" type="submit">Cari</button>
      @if ($q !== '' || $package !== '' || $status !== '')
        <a href="{{ route('admin.assessments') }}#bank-soal" class="btn btn-sm btn-outline-secondary">Reset</a>
      @endif
    </div>
  </form>

  <p class="small text-secondary">Edit butir untuk percobaan berikutnya. Jawaban dan kunci dari ujian yang sudah dimulai tersimpan sebagai snapshot agar tidak berubah setelah pengeditan.</p>
  <div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>ID</th><th>Paket</th><th>Kompetensi</th><th>Soal</th><th>Bobot</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @foreach ($questions as $x)
      <tr>
        <td class="text-nowrap"><code>{{ $x->question_code }}</code></td>
        <td><span class="badge {{ $x->package === 'A' ? 'bg-primary-subtle text-primary-emphasis border' : 'bg-success-subtle text-success-emphasis border' }}">{{ $x->package }}</span></td>
        <td class="small">{{ $x->competency_title }}</td>
        <td>{{ $x->stem }}</td>
        <td>{{ (int)$x->points }}</td>
        <td><span class="badge {{ $x->review_status === 'approved' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $x->review_status }}</span></td>
        <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.question_edit', ['id' => $x->question_code]) }}">Edit</a></td>
      </tr>
    @endforeach
    @if (!$questions->count())<tr><td colspan="7" class="text-secondary text-center py-4">Tidak ada butir yang cocok.</td></tr>@endif
    </tbody>
  </table></div>

  @if ($questions->hasPages())
    <div class="mt-3 d-flex justify-content-end">
      {{ $questions->fragment('bank-soal')->links() }}
    </div>
  @endif
</div></section>
@endsection
