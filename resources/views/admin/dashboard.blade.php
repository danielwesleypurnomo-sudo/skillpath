<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Panel') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
<div class="container py-4">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-lg-5">
            <span class="badge bg-success mb-2">PANEL ADMIN</span>
            <h1 class="h2 fw-bold mb-1">Beranda Admin</h1>
            <p class="text-secondary mb-0">Login sebagai administrator: {{ auth()->user()->email }}</p>
            <hr>
            <p class="text-secondary small mb-0">
                Halaman ini hanya dijangkau role admin (middleware <code>is_admin</code>).
                Konten admin (profesi, materi, bank soal, hasil ujian, analitik) di-port pada M4.
            </p>
        </div>
    </div>
</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
