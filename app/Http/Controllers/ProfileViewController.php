<?php
// V3.0.0 M2 — ProfileController: porting dari profile.php V2.6.6
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProfileViewController extends Controller
{
    public function show()
    {
        $userId = auth()->id();
        $user = DB::table('users')->where('user_id', $userId)->first();

        // Semua badge aktif + status earned (native: profile.php query left join)
        $earnedIds = DB::table('user_achievements')->where('user_id', $userId)->pluck('achievement_id')->all();
        $badges = DB::table('achievements')->where('is_active', 1)
            ->orderBy('category')->orderBy('achievement_id')->get()
            ->map(function ($b) use ($earnedIds) {
                $b->earned = in_array($b->achievement_id, $earnedIds) ? 1 : 0;
                return $b;
            });

        $experiences = DB::table('experiences as e')
            ->leftJoin('experience_activities as ea', 'ea.experience_id', '=', 'e.experience_id')
            ->leftJoin('activities as a', 'a.activity_id', '=', 'ea.activity_id')
            ->leftJoin('experience_tools as et', 'et.experience_id', '=', 'e.experience_id')
            ->leftJoin('tools as t', 't.tool_id', '=', 'et.tool_id')
            ->where('e.user_id', $userId)
            ->groupBy('e.experience_id', 'e.user_id', 'e.title', 'e.description', 'e.experience_type', 'e.institution', 'e.start_date', 'e.end_date', 'e.project_url', 'e.created_at', 'e.updated_at')
            ->orderByDesc('e.start_date')
            ->get([
                'e.*',
                DB::raw("GROUP_CONCAT(DISTINCT a.name ORDER BY a.name SEPARATOR ' || ') as activities"),
                DB::raw("GROUP_CONCAT(DISTINCT t.name ORDER BY t.name SEPARATOR ' || ') as tools"),
            ]);

        $attempts = DB::table('assessment_attempts as a')
            ->join('professions as p', 'p.profession_id', '=', 'a.profession_id')
            ->where('a.user_id', $userId)->where('a.status', 'submitted')
            ->orderByDesc('a.submitted_at')
            ->get(['a.attempt_id', 'a.package', 'a.score', 'a.submitted_at', 'p.title as profession_title']);

        $editMode = request()->input('edit') === '1';

        return view('profile', compact('user', 'badges', 'experiences', 'attempts', 'editMode'))
            ->with('pageTitle', 'Profil & Riwayat | SkillPath')->with('breadcrumb', 'Profil & Riwayat');
    }

    public function update(Request $request)
    {
        $userId = auth()->id();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $userId . ',user_id',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $photoFilename = DB::table('users')->where('user_id', $userId)->value('profile_photo');
        $photoNotice = null;
        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$file->getMimeType()] ?? null;
            if (! $ext) {
                return back()->with('flash_danger', 'Format foto harus JPG, PNG, atau WEBP.');
            }
            $newName = 'user_' . $userId . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
            $uploadDir = base_path('public/assets/images/uploads/profiles');
            $canWrite = ! isset($_SERVER['VERCEL'])
                && ((is_dir($uploadDir) && is_writable($uploadDir)) || (! is_dir($uploadDir) && @mkdir($uploadDir, 0755, true)));
            if ($canWrite) {
                $file->move($uploadDir, $newName);
                if ($photoFilename && is_file($uploadDir . '/' . basename($photoFilename))) {
                    @unlink($uploadDir . '/' . basename($photoFilename));
                }
                $photoFilename = $newName;
            } else {
                $photoNotice = 'Upload foto profil tidak tersedia pada lingkungan hosting read-only; perubahan data profil lainnya tetap tersimpan.';
            }
        }

        DB::table('users')->where('user_id', $userId)->update([
            'name' => trim($request->input('name')),
            'email' => trim($request->input('email')),
            'university' => trim($request->input('university')) ?: null,
            'study_program' => trim($request->input('study_program')) ?: null,
            'about_me' => trim($request->input('about_me')) ?: null,
            'profile_photo' => $photoFilename,
            'updated_at' => now(),
        ]);

        return redirect()->route('profile')->with('flash_success', $photoNotice ?: 'Profil berhasil diperbarui.');
    }
}
