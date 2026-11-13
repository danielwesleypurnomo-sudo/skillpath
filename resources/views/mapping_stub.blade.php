@extends('layouts.skillpath')

@section('page_title', 'Riwayat Pemetaan | SkillPath')
@section('breadcrumb', 'Riwayat Pemetaan')

@section('content')
<section class="app-view">
<div class="app-main">
<main class="container-fluid p-3 p-lg-4">
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4 p-lg-5">
        <h1 class="h3 fw-bold mt-1 mb-1">Riwayat Pemetaan</h1>
        <p class="text-secondary mb-4">Fitur mapping akan tersedia pada M3.</p>
        <a href="{{ route('profile') }}" class="btn btn-outline-primary">Kembali ke Profil</a>
    </div>
</div>
</main>
</div>
</section>
@endsection
