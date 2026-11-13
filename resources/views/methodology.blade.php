@extends('layouts.skillpath')

@section('page_title', 'Cara Penilaian dan Sumber | SkillPath')
@section('breadcrumb', 'Metode & Sumber')

@section('content')
<section class="app-view">
<div class="app-main">
<main class="container-fluid p-3 p-lg-4">
<div class="sp-learn-hero"><span class="sp-eyebrow">TRANSPARANSI ASESMEN</span><h1>Cara penilaian &amp; sumber</h1><p>Ketahui dasar soal, cara menghitung nilai, serta perbedaan hasil SkillPath dan kredensial IBM.</p></div>
<div class="alert alert-warning sp-assessment-notice"><strong>Status instrumen: {{ \App\Services\AssessmentHelper::reviewModeLabel() }}.</strong> {{ $draftCount }} soal draf dan {{ $approvedCount }} soal telah mendapat persetujuan editorial internal. Belum ada klaim bahwa instrumen telah melalui validasi pakar, analisis kesukaran, reliabilitas, atau penyetaraan Asesmen Awal dan Tes Ulang.</div>
<div class="row g-3 mb-4"><div class="col-lg-7"><section class="card sp-panel h-100"><div class="card-body p-4"><h2 class="h5">Bagaimana nilai dihitung?</h2><p>Setiap jawaban benar memperoleh poin sesuai bobot butir. Skor setiap kompetensi adalah poin yang diperoleh dibagi poin maksimal kompetensi, dikali 100. Skor keseluruhan adalah rata-rata tiga persentase kompetensi, sehingga ketiganya memiliki bobot sama.</p><p>Skor di bawah 60 menghasilkan rekomendasi penguatan dasar, 60–79,99 latihan penerapan, dan 80 ke atas tugas lanjutan. Ambang ini merupakan aturan rekomendasi internal yang belum divalidasi sebagai standar kelulusan profesi.</p><p class="mb-0">Tes Ulang berisi soal berbeda, tetapi kesetaraan tingkat kesulitan dengan Asesmen Awal belum diuji.</p></div></section></div><div class="col-lg-5"><section class="card sp-panel h-100"><div class="card-body p-4"><h2 class="h5">Dasar penyusunan materi</h2><p class="small">Konten SkillPath ditulis orisinal dengan mengacu pada topik katalog publik IBM SkillsBuild. Naskah tidak disalin dari kursus IBM, bukan salinan soal ujian, dan tidak memberikan kredensial.</p></div></section></div></div>
<section class="card sp-panel mb-4"><div class="card-body p-4"><h2 class="h5">Jejak kurikulum per kompetensi</h2><p class="small text-secondary">Judul di bawah adalah kursus atau topik acuan dari katalog publik IBM. Tautan menuju katalog menurut kategori, bukan salinan modul maupun tautan langsung ke ujian IBM.</p><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Profesi</th><th>Kompetensi</th><th>Kursus yang dirujuk</th><th>Verifikasi</th></tr></thead><tbody>
@foreach($sourceRows as $r)
<tr><td>{{ $r['profession'] }}</td><td>{{ $r['competency_code'] }} — {{ $r['competency'] }}</td><td>{{ $r['source_title'] }}<br><a href="{{ $r['source_url'] }}" target="_blank" rel="noopener noreferrer" class="small">{{ $r['source_url'] }}</a></td><td class="small">{{ $r['verification_level'] }}</td></tr>
@endforeach
</tbody></table></div></div></section>
<div class="alert alert-light border"><strong>Cara materi dikembangkan:</strong> tim SkillPath memetakan judul kursus IBM yang tersedia secara publik, menulis tujuan belajar sendiri, menyusun contoh dan latihan baru, kemudian membuat soal asesmen internal.</div>
<div class="alert alert-info"><strong>Acuan resmi yang dapat diperiksa:</strong> <a href="https://skillsbuild.org/learning-catalog" target="_blank" rel="noopener noreferrer">Katalog IBM SkillsBuild</a>, <a href="https://skillsbuild.org/digital-credentials" target="_blank" rel="noopener noreferrer">Daftar kredensial IBM SkillsBuild</a>, dan <a href="https://skillsbuild.org/terms-of-use-students-and-educators" target="_blank" rel="noopener noreferrer">Ketentuan penggunaan IBM</a>.</div>
<div class="mb-4"><a href="{{ route('assessment') }}" class="btn btn-primary">Kembali ke Asesmen</a> <a href="{{ route('resources') }}" class="btn btn-outline-secondary">Referensi per Profesi</a></div>
</main>
</div>
</section>
@endsection
