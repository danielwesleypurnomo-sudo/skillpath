{{-- V3.0.0 M0.5 — app layout dengan wajah SkillPath (Bootstrap, sidebar navy) --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SkillPath') }}@isset($title) · {{ $title }}@endisset</title>
        <link rel="icon" href="/images/favicon-180.png" type="image/png">

        @include('layouts.partials.brand')
    </head>
    <body>
        <div class="container-fluid">
            <div class="row">
                {{-- Sidebar navy ala V2.6.6 --}}
                <nav class="col-md-3 col-lg-2 d-none d-md-block sp-sidebar p-3">
                    <a href="{{ route('dashboard') }}" class="d-block mb-4">
                        <img src="/images/skillpath-logo-horizontal-transparent.png" alt="SkillPath" class="img-fluid sp-brand">
                    </a>
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-house-door me-2"></i>Beranda</a></li>
                        <li class="nav-item"><span class="nav-link text-white-50"><i class="bi bi-compass me-2"></i>Jelajahi Profesi <span class="badge text-bg-light ms-1">M1</span></span></li>
                        <li class="nav-item"><span class="nav-link text-white-50"><i class="bi bi-clipboard-check me-2"></i>Asesmen & Hasil <span class="badge text-bg-light ms-1">M2</span></span></li>
                        <li class="nav-item"><span class="nav-link text-white-50"><i class="bi bi-list-check me-2"></i>Rencana Belajar <span class="badge text-bg-light ms-1">M3</span></span></li>
                        <li class="nav-item"><span class="nav-link text-white-50"><i class="bi bi-book me-2"></i>Materi Belajar <span class="badge text-bg-light ms-1">M1</span></span></li>
                        <li class="nav-item"><span class="nav-link text-white-50"><i class="bi bi-person me-2"></i>Profil & Riwayat <span class="badge text-bg-light ms-1">M3</span></span></li>
                        <li class="nav-item"><span class="nav-link text-white-50"><i class="bi bi-question-circle me-2"></i>Pusat Bantuan <span class="badge text-bg-light ms-1">M5</span></span></li>
                    </ul>
                    <hr class="border-secondary">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link text-start w-100" style="color: rgba(255,255,255,.82);">
                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                        </button>
                    </form>
                </nav>

                {{-- Konten utama --}}
                <main class="col-md-9 col-lg-10 ms-sm-auto px-3 px-lg-4 py-4">
                    @if (session('danger'))
                        <div class="alert alert-danger">{{ session('danger') }}</div>
                    @endif
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @isset($header)
                        <header class="mb-4">{{ $header }}</header>
                    @endisset

                    {{ $slot }}
                </main>
            </div>
        </div>

        {{-- Navbar mobile kecil (sidebar hanya desktop di M0.5) --}}
        <nav class="navbar navbar-dark d-md-none" style="background-color: var(--sp-navy);">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ route('dashboard') }}">
                    <img src="/images/skillpath-logo-horizontal-transparent.png" height="28" alt="SkillPath">
                </a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button class="btn btn-sm btn-outline-light" type="submit">Keluar</button>
                </form>
            </div>
        </nav>

        <footer class="text-center py-3 sp-footer">SkillPath V3.0.0 · Migrasi Laravel · M0.5</footer>
    </body>
</html>
