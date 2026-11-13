{{-- V3.0.0 M0.5 — guest layout (auth) dengan brand SkillPath --}}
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
        <div class="min-vh-100 d-flex flex-column justify-content-center align-items-center py-4">
            <a href="/" class="text-decoration-none text-center mb-2">
                <img src="/images/skillpath-logo-horizontal-transparent.png" alt="SkillPath" class="w-auto" style="height: 44px;">
                <div class="small text-muted mt-1" style="letter-spacing: .04em;">Jelajahi, uji, pelajari, tingkatkan</div>
            </a>

            <div class="w-100" style="max-width: 28rem;">
                <div class="card sp-card rounded-4">
                    <div class="card-body p-4 p-lg-5">
                        {{ $slot }}
                    </div>
                </div>
            </div>

            <p class="mt-4 sp-footer mb-0">SkillPath V3.0.0 · Migrasi Laravel</p>
        </div>
    </body>
</html>
