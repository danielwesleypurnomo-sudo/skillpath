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
    // M4 — Dashboard + Users (admin/index.php) + Legacy (admin/legacy.php)
    Route::get('/', [\App\Http\Controllers\Admin\AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/users', [\App\Http\Controllers\Admin\AdminController::class, 'users'])->name('admin.users');
    Route::get('/legacy', [\App\Http\Controllers\Admin\AdminController::class, 'legacy'])->name('admin.legacy');

    // M4 — Profesi (admin/professions.php)
    Route::get('/professions', [\App\Http\Controllers\Admin\ProfessionsAdminController::class, 'index'])->name('admin.professions');
    Route::post('/professions', [\App\Http\Controllers\Admin\ProfessionsAdminController::class, 'index'])->name('admin.professions.store');

    // M4 — Master data (admin/master.php)
    Route::get('/master', [\App\Http\Controllers\Admin\MasterDataAdminController::class, 'index'])->name('admin.master');
    Route::post('/master', [\App\Http\Controllers\Admin\MasterDataAdminController::class, 'index'])->name('admin.master.store');

    // M4 — Materi & Bank Soal + editor (admin/assessments.php, lesson_edit.php, question_edit.php)
    Route::get('/assessments', [\App\Http\Controllers\Admin\AssessmentsAdminController::class, 'index'])->name('admin.assessments');
    Route::get('/lesson-edit', [\App\Http\Controllers\Admin\AssessmentsExtraAdminController::class, 'lessonEdit'])->name('admin.lesson_edit');
    Route::post('/lesson-edit', [\App\Http\Controllers\Admin\AssessmentsExtraAdminController::class, 'lessonEdit'])->name('admin.lesson_edit.store');
    Route::get('/question-edit', [\App\Http\Controllers\Admin\AssessmentsExtraAdminController::class, 'questionEdit'])->name('admin.question_edit');
    Route::post('/question-edit', [\App\Http\Controllers\Admin\AssessmentsExtraAdminController::class, 'questionEdit'])->name('admin.question_edit.store');

    // M4 — Hasil & Analitik (admin/results.php, admin/analytics.php)
    Route::get('/results', [\App\Http\Controllers\Admin\AssessmentsExtraAdminController::class, 'results'])->name('admin.results');
    Route::get('/analytics', [\App\Http\Controllers\Admin\AssessmentsExtraAdminController::class, 'analytics'])->name('admin.analytics');

    // M4 — Mapping skill (admin/mappings.php)
    Route::get('/mappings', [\App\Http\Controllers\Admin\MappingsAdminController::class, 'index'])->name('admin.mappings');
    Route::post('/mappings', [\App\Http\Controllers\Admin\MappingsAdminController::class, 'index'])->name('admin.mappings.store');

    // M4 — Referensi (admin/resources.php)
    Route::get('/resources', [\App\Http\Controllers\Admin\ResourcesAdminController::class, 'index'])->name('admin.resources');
    Route::post('/resources', [\App\Http\Controllers\Admin\ResourcesAdminController::class, 'index'])->name('admin.resources.store');

    // M4 — Achievements (admin/achievements.php)
    Route::get('/achievements', [\App\Http\Controllers\Admin\AchievementsAdminController::class, 'index'])->name('admin.achievements');
    Route::post('/achievements', [\App\Http\Controllers\Admin\AchievementsAdminController::class, 'index'])->name('admin.achievements.store');
});



Route::middleware('auth')->group(function () {
    // V3.0.0 M5-fix — progres tutorial onboarding (JSON, dipakai onboarding.js)
    Route::post('/onboarding', [\App\Http\Controllers\OnboardingController::class, 'store'])->name('onboarding.store');

    Route::get('/profile', [\App\Http\Controllers\ProfileViewController::class, 'show'])->name('profile');
    Route::post('/profile/update', [\App\Http\Controllers\ProfileViewController::class, 'update'])->name('profile.update');
    Route::patch('/profile', [\App\Http\Controllers\ProfileViewController::class, 'update'])->name('profile.patch');
    Route::delete('/profile', function (\Illuminate\Http\Request $request) {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password:web'],
        ]);
        $uid = auth()->id();
        DB::table('users')->where('user_id', $uid)->delete();
        auth()->logout();
        return redirect('/')->with('flash_success', 'Akun berhasil dihapus.');
    })->name('profile.destroy');
});

require __DIR__.'/auth.php';

// =====================================================================
// V3.0.0 M1 — Routes halaman user (porting dari V2.6.6)
// Semua memakai layout asli skillpath.blade.php + middleware auth
// =====================================================================
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfessionsController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\LearningController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\HelpController;

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/professions', [ProfessionsController::class, 'index'])->name('professions');
    Route::post('/professions', [ProfessionsController::class, 'index'])->name('professions.select');
    Route::post('/bookmark', [BookmarkController::class, 'toggle'])->name('bookmark.toggle');
    Route::get('/saved-professions', [\App\Http\Controllers\SavedProfessionsController::class, 'index'])->name('saved-professions');
    Route::get('/compare', [\App\Http\Controllers\CompareController::class, 'index'])->name('compare');

    Route::get('/learning', [LearningController::class, 'learning'])->name('learning');
    Route::get('/lesson/{id}', [LearningController::class, 'lesson'])->name('lesson');
    Route::post('/lesson/{id}', [LearningController::class, 'markLessonComplete'])->name('lesson.complete');
    Route::get('/resources', [LearningController::class, 'resources'])->name('resources');
    Route::get('/methodology', [LearningController::class, 'methodology'])->name('methodology');

    Route::get('/assignments', [AssignmentController::class, 'assignments'])->name('assignments');

    Route::get('/notifications', [HelpController::class, 'notifications'])->name('notifications');
    Route::get('/help', [HelpController::class, 'help'])->name('help');
    Route::get('/reflections', [\App\Http\Controllers\ReflectionController::class, 'index'])->name('reflections');
    Route::post('/reflections', [\App\Http\Controllers\ReflectionController::class, 'store'])->name('reflections.store');
    Route::get('/experience-form', [\App\Http\Controllers\ExperienceController::class, 'form'])->name('experience.form');
    Route::post('/experience-form', [\App\Http\Controllers\ExperienceController::class, 'store'])->name('experience.store');
    Route::delete('/experience/{id}', [\App\Http\Controllers\ExperienceController::class, 'destroy'])->name('experience.destroy');

Route::get('/mapping', [\App\Http\Controllers\MappingController::class, 'index'])->name('mapping');


});

// =====================================================================
// V3.0.0 M2 — Routes Asesmen (porting dari assessment*.php V2.6.6)
// =====================================================================
use App\Http\Controllers\AssessmentController;

Route::middleware(['auth'])->group(function () {
    Route::get('/assessment', [AssessmentController::class, 'choice'])->name('assessment');
    Route::post('/assessment', [AssessmentController::class, 'start'])->name('assessment.start');
    Route::get('/assessment-take', [AssessmentController::class, 'take'])->name('assessment.take');
    Route::post('/assessment-submit', [AssessmentController::class, 'submit'])->name('assessment.submit');
    Route::get('/assessment-result', [AssessmentController::class, 'result'])->name('assessment.result');
});

// V3.0.0 M1 — Plans (catatan rencana pribadi) + plan actions
use App\Http\Controllers\PlansController;
Route::get('/plans', [PlansController::class, 'index'])->name('plans');
Route::post('/plans', [PlansController::class, 'store'])->name('plans.store');
