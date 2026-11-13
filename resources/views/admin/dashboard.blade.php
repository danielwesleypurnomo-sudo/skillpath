<x-app-layout>
    <x-slot name="title">Admin</x-slot>

    <div class="card sp-card rounded-4 border-0">
        <div class="card-body p-4 p-lg-5">
            <span class="badge" style="background-color: var(--sp-green);">PANEL ADMIN</span>
            <h1 class="h2 fw-bold mt-2 mb-1 sp-title">Beranda Admin</h1>
            <p class="text-secondary mb-0">
                Login sebagai administrator: <strong>{{ auth()->user()->email }}</strong>
            </p>
            <hr class="my-4">
            <p class="text-secondary small mb-0">
                Halaman ini hanya dijangkau role admin (middleware <code>is_admin</code>).
                Konten admin — profesi, materi, bank soal, hasil ujian, analitik — di-port pada <strong>M4</strong>.
            </p>
        </div>
    </div>
</x-app-layout>
