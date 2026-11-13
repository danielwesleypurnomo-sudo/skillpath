{{-- V3.0.0 M0.5 — Landing page SkillPath (root) --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>SkillPath · Jelajahi, uji, pelajari, tingkatkan</title>
        <link rel="icon" href="/images/favicon-180.png" type="image/png">

        @include('layouts.partials.brand')
    </head>
    <body>
        {{-- Hero navy --}}
        <div class="text-center text-white py-5" style="background-color: var(--sp-navy);">
            <div class="container py-lg-4">
                <img src="/images/skillpath-logo-horizontal-transparent.png" alt="SkillPath"
                     class="mx-auto d-block my-3" style="height: 56px;">
                <h1 class="sp-title fw-bold mt-3 mb-2">Jelajahi, uji, pelajari, tingkatkan</h1>
                <p class="lead mb-4" style="color: #CADCFC;">
                    Pendamping eksplorasi profesi dan pembelajaran untuk mahasiswa Sistem Informasi.
                </p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg px-4">Buka Dashboard</a>
                    @endauth
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-light btn-lg px-4">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-lg px-4 sp-btn-primary">Daftar</a>
                    @endguest
                </div>
            </div>
        </div>

        {{-- Empat langkah --}}
        <div class="container py-5">
            <h2 class="sp-title fw-bold text-center mb-4">Satu perjalanan, empat langkah</h2>
            <div class="row g-3 justify-content-center">
                @foreach ([
                    ['1', 'Pilih Profesi', 'Pilih bidang yang ingin dijelajahi'],
                    ['2', 'Asesmen Awal', '24 soal diagnostic test internal'],
                    ['3', 'Hasil & Rencana', 'Skor per kompetensi + materi rekomendasi'],
                    ['4', 'Tes Ulang', 'Uji ulang dengan soal berbeda'],
                ] as [$n, $h, $d])
                    <div class="col-6 col-lg-3">
                        <div class="card sp-card h-100 rounded-4 border-0 text-center">
                            <div class="card-body p-4">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                     style="width: 52px; height: 52px; background-color: var(--sp-blue); color: #fff; font-weight: 700; font-size: 1.3rem;">
                                    {{ $n }}
                                </div>
                                <div class="fw-bold mb-1">{{ $h }}</div>
                                <div class="small text-muted">{{ $d }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Footer --}}
        <footer class="text-center py-4" style="background-color: var(--sp-navy); color: #CADCFC;">
            <div class="container">
                <small>SkillPath V3.0.0 · Migrasi Laravel (M0.5)</small><br>
                <small>Fitur pembelajaran sedang dipindahkan ke framework baru — tersedia bertahap.</small>
            </div>
        </footer>
    </body>
</html>
