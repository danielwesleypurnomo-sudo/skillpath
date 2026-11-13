<?php
// V3.0.0 M1 — DashboardController: porting 1:1 dari dashboard.php V2.6.6
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();
        $user = DB::table('users')->where('user_id', $userId)->first();
        $active = $this->activeProfession($userId);
        $activeLearning = $active ? $this->assProfession((int) $active->profession_id) : null;

        $dashboardPid = (int) ($activeLearning->profession_id ?? 0);
        $dashboardPid0 = $dashboardPid ?: 0;

        $lastAssessment = DB::table('assessment_attempts as a')
            ->join('professions as p', 'p.profession_id', '=', 'a.profession_id')
            ->where('a.user_id', $userId)
            ->where('a.profession_id', $dashboardPid0)
            ->whereIn('a.package', ['A', 'B'])
            ->where('a.status', 'submitted')
            ->orderByDesc('a.submitted_at')
            ->first(['a.attempt_id', 'a.profession_id', 'a.package', 'a.score', 'a.submitted_at', 'p.title as profession_title']);

        $inProgressAttempt = DB::table('assessment_attempts')
            ->where('user_id', $userId)->where('profession_id', $dashboardPid)
            ->where('status', 'started')->orderByDesc('started_at')
            ->first(['attempt_id', 'package']);

        $assessmentCount = DB::table('assessment_attempts')->where('user_id', $userId)->where('status', 'submitted')->count();
        $lessonCount = DB::table('assessment_lesson_progress')->where('user_id', $userId)->count();
        $pendingAssignments = DB::table('assessment_assignments as aa')
            ->join('assessment_attempts as att', 'att.attempt_id', '=', 'aa.attempt_id')
            ->where('aa.user_id', $userId)->where('att.profession_id', $dashboardPid)
            ->where('aa.status', 'assigned')->count();

        $nextLessons = DB::table('assessment_assignments as a')
            ->join('assessment_competencies as c', 'c.competency_code', '=', 'a.competency_code')
            ->join('assessment_lessons as l', 'l.lesson_code', '=', 'a.lesson_code')
            ->join('assessment_attempts as att', 'att.attempt_id', '=', 'a.attempt_id')
            ->where('a.user_id', $userId)->where('att.profession_id', $dashboardPid)
            ->where('a.status', 'assigned')
            ->orderByDesc('a.assigned_at')->orderBy('a.priority_rank')
            ->limit(3)
            ->get(['a.lesson_code', 'a.priority_rank', 'c.title as competency_title', 'l.title as lesson_title']);

        $lastScores = $lastAssessment ? $this->assScores((int) $lastAssessment->attempt_id) : [];

        // Onboarding (fail-safe V2.6.6: tabel tidak ada → default)
        $onboardingState = null;
        try {
            $onboardingState = DB::table('user_onboarding')->where('user_id', $userId)->first();
        } catch (\Throwable $e) {
            $onboardingState = null;
        }
        if (! $onboardingState) {
            try {
                DB::table('user_onboarding')->insert(['user_id' => $userId, 'status' => 'not_started', 'current_step' => 0]);
            } catch (\Throwable $e) { /* tabel hilang: pakai default */ }
            $onboardingState = (object) ['status' => 'not_started', 'current_step' => 0];
        }
        $onboardingAuto = in_array($onboardingState->status, ['not_started', 'in_progress'], true) || $request->get('tutorial') === '1';

        $homeProfessionId = (int) ($activeLearning->profession_id ?? $lastAssessment->profession_id ?? 0);
        if (! $activeLearning) {
            $nextLink = '/professions'; $nextLabel = 'Pilih Profesi'; $nextTitle = 'Mulai dengan memilih profesi'; $nextDesc = 'Lihat profesi yang tersedia dan pilih bidang yang ingin kamu pelajari.';
        } elseif ($inProgressAttempt) {
            $nextLink = '/assessment-take?id='.(int)$inProgressAttempt->attempt_id; $nextLabel = 'Lanjutkan '.($inProgressAttempt->package === 'A' ? 'Asesmen Awal' : 'Tes Ulang'); $nextTitle = 'Selesaikan ujian yang sedang berjalan'; $nextDesc = 'Jawaban pada halaman ujian belum tersimpan otomatis.';
        } elseif (! $lastAssessment) {
            $nextLink = '/assessment?profession_id='.$homeProfessionId; $nextLabel = 'Mulai Asesmen Awal'; $nextTitle = 'Mulai dari Asesmen Awal'; $nextDesc = 'Kerjakan tes awal untuk mendapatkan rekomendasi materi. Kamu juga bisa belajar lebih dahulu.';
        } elseif ($pendingAssignments > 0) {
            $nextLink = '/assignments'; $nextLabel = 'Buka Rencana Belajar'; $nextTitle = 'Lanjutkan materi yang direkomendasikan'; $nextDesc = 'Mulai dari kompetensi dengan skor yang perlu diperkuat.';
        } elseif ($lastAssessment->package === 'A') {
            $nextLink = '/assessment?profession_id='.(int)$lastAssessment->profession_id; $nextLabel = 'Lihat Tes Ulang'; $nextTitle = 'Tinjau perkembanganmu'; $nextDesc = 'Tes Ulang tersedia setelah Asesmen Awal selesai. Soalnya berbeda.';
        } else {
            $nextLink = '/learning?profession_id='.$homeProfessionId; $nextLabel = 'Lihat Materi'; $nextTitle = 'Teruskan pembelajaranmu'; $nextDesc = 'Tinjau hasil dan pilih materi yang ingin kamu pelajari kembali.';
        }

        return view('dashboard', compact(
            'user', 'active', 'activeLearning', 'lastAssessment', 'inProgressAttempt',
            'assessmentCount', 'lessonCount', 'pendingAssignments', 'nextLessons', 'lastScores',
            'onboardingState', 'onboardingAuto', 'homeProfessionId',
            'nextLink', 'nextLabel', 'nextTitle', 'nextDesc'
        ))->with('pageTitle', 'Beranda | SkillPath')->with('breadcrumb', 'Beranda');
    }

    private function activeProfession($userId)
    {
        return DB::table('user_selected_professions as usp')
            ->join('professions as p', 'p.profession_id', '=', 'usp.profession_id')
            ->where('usp.user_id', $userId)->where('usp.is_active', 1)
            ->orderByDesc('usp.selected_at')->orderByDesc('usp.selection_id')
            ->first(['usp.profession_id', 'p.title', 'p.description']);
    }

    private function assProfession(int $professionId)
    {
        return DB::table('assessment_professions as ap')
            ->join('professions as p', 'p.profession_id', '=', 'ap.profession_id')
            ->where('ap.profession_id', $professionId)->where('ap.is_active', 1)
            ->first(['ap.profession_id', 'p.title', 'p.description']);
    }

    private function assScores(int $attemptId): array
    {
        $rows = DB::table('assessment_attempt_items')
            ->where('attempt_id', $attemptId)
            ->groupBy('competency_code')
            ->orderBy('competency_code')
            ->getRawOutput([
                'competency_code',
                DB::raw('SUM(points_awarded) as earned'),
                DB::raw('SUM(points_max) as max'),
            ]);

        $out = [];
        foreach ($rows as $r) {
            $max = (float) $r->max;
            $out[] = [
                'competency_code' => $r->competency_code,
                'percent' => $max > 0 ? 100 * (float) $r->earned / $max : 0,
                'earned' => (float) $r->earned,
                'max' => $max,
            ];
        }
        return $out;
    }
}
