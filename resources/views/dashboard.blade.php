<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Beranda') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
<div class="container py-4">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-lg-5">
            <span class="badge bg-primary mb-2">M0 · FONDASI LARAVEL</span>
            <h1 class="h2 fw-bold mb-1">Halo, {{ $user->name }}</h1>
            <p class="text-secondary mb-0">Kamu login sebagai <strong>{{ $user->role }}</strong> ({{ $user->email }}).</p>
            <hr>
            <p class="text-secondary small mb-0">
                Ini dashboard kosong V3.0.0 M0 — titik start migrasi Laravel.
                Fitur V2.6.6 akan di-port bertahap: M1 Jelajahi Profesi & Materi,
                M2 Asesmen & Skor, M3 Rencana Belajar & CRUD, M4 Admin & Gamifikasi.
            </p>
        </div>
    </div>
</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
