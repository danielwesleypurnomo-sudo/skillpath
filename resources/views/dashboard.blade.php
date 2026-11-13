<x-app-layout>
    <x-slot name="title">Beranda</x-slot>

    <div class="card sp-card rounded-4 border-0">
        <div class="card-body p-4 p-lg-5">
            <span class="badge" style="background-color: var(--sp-blue);">M0 · FONDASI LARAVEL</span>
            <h1 class="h2 fw-bold mt-2 mb-1 sp-title">Halo, {{ $user->name }}</h1>
            <p class="text-secondary mb-0">
                Kamu login sebagai <strong>{{ $user->role }}</strong> ({{ $user->email }}).
            </p>
            <hr class="my-4">
            <p class="text-secondary small mb-3">
                Ini dashboard kosong V3.0.0 — titik start migrasi Laravel.
                Fitur V2.6.6 di-port bertahap sesuai menu di sidebar:
            </p>
            <div class="row g-2 small text-secondary">
                <div class="col-md-6"><i class="bi bi-compass me-2" style="color: var(--sp-blue);"></i>M1 · Jelajahi Profesi & Materi</div>
                <div class="col-md-6"><i class="bi bi-clipboard-check me-2" style="color: var(--sp-blue);"></i>M2 · Asesmen & Skor</div>
                <div class="col-md-6"><i class="bi bi-list-check me-2" style="color: var(--sp-blue);"></i>M3 · Rencana Belajar, Profil, CRUD</div>
                <div class="col-md-6"><i class="bi bi-gear me-2" style="color: var(--sp-blue);"></i>M4 · Panel Admin & Gamifikasi</div>
                <div class="col-md-6"><i class="bi bi-palette me-2" style="color: var(--sp-blue);"></i>M5 · Polish & fitur V2.6.6 lainnya</div>
                <div class="col-md-6"><i class="bi bi-chat-dots me-2" style="color: var(--sp-blue);"></i>M6 · AI Chatbot (Pathy)</div>
            </div>
        </div>
    </div>
</x-app-layout>
