<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SkillPath') }}</title>
        <link rel="icon" href="/images/favicon-180.png" type="image/png">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            /* V3.0.0 — branding SkillPath untuk halaman auth (pendamping M0; polish penuh di M5) */
            body { background-color: #F8FAFC; }
            .sp-card { border: 1px solid #E2E8F0; box-shadow: 0 12px 40px rgba(15, 36, 84, .07); }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-[#F8FAFC]">
            <div class="flex flex-col items-center">
                <a href="/">
                    <img src="/images/skillpath-logo-horizontal-transparent.png" alt="SkillPath"
                         class="w-44 h-auto mb-2">
                </a>
                <p class="text-sm text-[#64748B] tracking-wide">Jelajahi, uji, pelajari, tingkatkan</p>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white sp-card overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>

            <p class="mt-6 text-xs text-[#94A3B8]">SkillPath V3.0.0 · Migrasi Laravel — M0</p>
        </div>
    </body>
</html>
