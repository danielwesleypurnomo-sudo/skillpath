<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// V3.0.0 M0.5b — root = landing SkillPath, porting 1:1 dari V2.6.6
Route::get('/', function () {
    $user = auth()->user();
    $isLoggedIn = (bool) $user;
    $isAdmin = $isLoggedIn && $user->role === 'admin';

    $activeLandingProfession = null;
    if ($isLoggedIn && ! $isAdmin) {
        $activeLandingProfession = DB::table('user_selected_professions')
            ->where('user_id', $user->id)->where('is_active', 1)
            ->orderByDesc('selected_at')->orderByDesc('selection_id')
            ->first();
    }

    $ctaHref = $isAdmin ? '/admin'
        : ($isLoggedIn ? ($activeLandingProfession ? '/dashboard' : '/professions') : '/register');
    $ctaText = $isAdmin ? 'Buka Panel Admin'
        : ($isLoggedIn ? ($activeLandingProfession ? 'Lanjutkan Belajar' : 'Mulai Jelajah Profesi') : 'Mulai Sekarang');
    $ctaIcon = $isAdmin ? 'bi-grid' : ($isLoggedIn ? 'bi-compass' : 'bi-person-plus');
    $secondaryHref = $isLoggedIn ? ($isAdmin ? '/admin' : '/profile') : '/login';
    $secondaryText = $isLoggedIn ? ($isAdmin ? 'Cara Kerja' : 'Lihat Riwayatmu') : 'Sudah punya akun? Masuk di sini';

    $landingStats = [
        'profesi'      => DB::table('assessment_professions')->where('is_active', 1)->count(),
        'keterampilan' => DB::table('assessment_competencies')->count(),
    ];

    $landingFeatured = DB::table('professions as p')
        ->join('assessment_professions as ap', function ($j) {
            $j->on('ap.profession_id', '=', 'p.profession_id')->where('ap.is_active', 1);
        })
        ->leftJoin('profession_categories as c', 'c.category_id', '=', 'p.category_id')
        ->leftJoin('profession_skills as ps', 'ps.profession_id', '=', 'p.profession_id')
        ->groupBy('p.profession_id', 'p.title', 'p.description', 'c.name')
        ->orderBy('p.title')
        ->limit(6)
        ->get([
            'p.profession_id', 'p.title', 'p.description',
            'c.name as category_name',
            DB::raw('COUNT(DISTINCT ps.skill_id) as skill_count'),
        ]);

    $landingPreview = $landingFeatured->first();
    $previewSkills = $landingPreview
        ? DB::table('assessment_competencies')
            ->where('profession_id', $landingPreview->profession_id)
            ->orderBy('sort_order')->pluck('title')->toArray()
        : [];

    return view('landing', compact(
        'isLoggedIn', 'isAdmin', 'ctaHref', 'ctaText', 'ctaIcon',
        'secondaryHref', 'secondaryText', 'landingStats',
        'landingFeatured', 'landingPreview', 'previewSkills'
    ));
});

// V3.0.0 M0 — dashboard kosong sebagai titik start setelah login
Route::get('/dashboard', function () {
    return view('dashboard')
        ->with('user', auth()->user());
})->middleware(['auth'])->name('dashboard');

// V3.0.0 M0 — panel admin dilindungi is_admin (pengganti require_admin V2.6.6)
Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
