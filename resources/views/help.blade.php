@extends('layouts.skillpath')

@section('page_title', 'Pusat Bantuan | SkillPath')
@section('breadcrumb', 'Pusat Bantuan')

@section('content')
<div class="sp-learn-hero">
  <h1>Pusat Bantuan</h1>
  <p>Panduan penggunaan SkillPath, aturan asesmen internal, asisten Pathy AI, sistem lencana, dan akses Simulasi SSO.</p>
</div>

<div class="row g-3 mb-4">
  <div class="col-lg-6">
    <section class="card sp-panel h-100"><div class="card-body p-4">
      <h2 class="h5 mb-3"><i class="bi bi-signpost-2 text-primary me-2"></i>Alur Belajar di SkillPath</h2>
      <ol class="small text-secondary mb-0 ps-3">
        <li class="mb-2"><strong>Jelajahi &amp; Pilih Profesi:</strong> Buka menu <em>Jelajahi Profesi</em>, pelajari 3 kompetensi dasarnya, lalu klik <strong>Pilih &amp; Mulai Asesmen</strong>.</li>
        <li class="mb-2"><strong>Kerjakan Asesmen Awal (Paket A):</strong> 24 soal terbagi rata (8/8/8) pada 3 kompetensi dengan urutan soal dan opsi A–D yang diacak.</li>
        <li class="mb-2"><strong>Pelajari Materi Rekomendasi:</strong> Buka <em>Rencana Belajar</em> atau <em>Materi Belajar</em>, diskusikan materi dengan <strong>Pathy AI</strong>, lalu tandai materi selesai.</li>
        <li><strong>Evaluasi via Tes Ulang (Paket B):</strong> Kerjakan 24 soal berbeda untuk melihat perbandingan perkembangan skor (+/-) terhadap Asesmen Awal.</li>
      </ol>
    </div></section>
  </div>

  <div class="col-lg-6">
    <section class="card sp-panel h-100"><div class="card-body p-4">
      <h2 class="h5 mb-3"><i class="bi bi-clipboard-check text-primary me-2"></i>Aturan Pengerjaan Ujian</h2>
      <ul class="small text-secondary mb-0">
        <li class="mb-1">Asesmen Awal mengukur kemampuan dasar; Tes Ulang baru terbuka setelah Asesmen Awal selesai dikirim.</li>
        <li class="mb-1">Urutan soal serta pilihan jawaban (A–D) diacak pada setiap percobaan ujian.</li>
        <li class="mb-1">Skor tiap kompetensi dinormalisasi dari bobot soal, lalu ketiga kompetensi dirata-ratakan dengan bobot setara.</li>
        <li class="mb-1">Hasil tes adalah asesmen pembelajaran internal SkillPath, bukan sertifikasi profesi maupun kredensial pihak ketiga.</li>
        <li>Menandai materi selesai hanya mencatat progres belajar mandiri, bukan bukti penguasaan kompetensi.</li>
      </ul>
    </div></section>
  </div>

  <div class="col-lg-6">
    <section class="card sp-panel h-100"><div class="card-body p-4">
      <h2 class="h5 mb-3"><i class="bi bi-stars text-primary me-2"></i>Menggunakan Pathy AI · Asisten Belajar</h2>
      <ul class="small text-secondary mb-0">
        <li class="mb-1">Pathy AI tersedia melalui tombol melayang <strong>Tanya Pathy</strong> di pojok kanan bawah setiap halaman materi.</li>
        <li class="mb-1">Jawaban Pathy AI dibatasi secara ketat (<em>context grounding</em>) hanya berdasarkan isi materi yang sedang kamu buka agar tetap fokus dan akurat.</li>
        <li class="mb-1">Gunakan tombol pertanyaan cepat (<em>Ringkas materi</em>, <em>Beri contoh</em>, <em>Kesalahan umum</em>) atau ketik pertanyaanmu sendiri (maks. 500 karakter, 10 pertanyaan/menit).</li>
        <li>Riwayat chat disimpan sementara di sesi browser untuk setiap materi dan bisa dibersihkan kapan saja lewat ikon tempat sampah.</li>
      </ul>
    </div></section>
  </div>

  <div class="col-lg-6">
    <section class="card sp-panel h-100"><div class="card-body p-4">
      <h2 class="h5 mb-3"><i class="bi bi-award text-primary me-2"></i>Sistem Lencana &amp; Akses SSO</h2>
      <ul class="small text-secondary mb-0">
        <li class="mb-1"><strong>Mulai Jalan:</strong> Buka halaman <em>Hasil Pemetaan</em> setelah memilih profesi aktif.</li>
        <li class="mb-1"><strong>Langkah Pertama &amp; Mulai Klik:</strong> Catat dan simpan pengalaman pertamamu di <em>Profil &amp; Riwayat</em>.</li>
        <li class="mb-1"><strong>Coba Banyak Arah:</strong> Eksplorasi dan pilih 3 profesi berbeda.</li>
        <li class="mb-1"><strong>Jejak Pengalaman:</strong> Dokumentasikan minimal 5 pengalaman proyek/organisasi/magang.</li>
        <li><strong>Akun &amp; Kata Sandi SSO:</strong> Autentikasi menggunakan simulasi Single Sign-On; pengelolaan akun &amp; reset sandi dikelola terpusat oleh layanan SSO, bukan Admin konten SkillPath.</li>
      </ul>
    </div></section>
  </div>
</div>

<div class="d-flex flex-wrap gap-2">
  <a href="{{ route('methodology') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-journal-text me-1"></i>Lihat Metode Penilaian &amp; Sumber</a>
  <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-house-door me-1"></i>Kembali ke Beranda</a>
</div>
@endsection
